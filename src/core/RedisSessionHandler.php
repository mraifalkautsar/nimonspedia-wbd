<?php

namespace Core;

use SessionHandlerInterface;
use Redis;
use Exception;

/**
 * Redis-based session handler for sharing sessions between PHP and Node.js
 */
class RedisSessionHandler implements SessionHandlerInterface
{
    private ?Redis $redis = null;
    private int $ttl;
    private string $prefix;
    private string $host;
    private int $port;
    private bool $connected = false;

    /**
     * @param string $host Redis host
     * @param int $port Redis port
     * @param int $ttl Session TTL in seconds (default: 30 minutes)
     * @param string $prefix Session key prefix
     */
    public function __construct(
        string $host = 'redis',
        int $port = 6379,
        int $ttl = 1800,
        string $prefix = 'PHPSESSID:'
    ) {
        $this->host = $host;
        $this->port = $port;
        $this->ttl = $ttl;
        $this->prefix = $prefix;
    }

    /**
     * Connect to Redis server
     */
    private function connect(): bool
    {
        if ($this->connected && $this->redis !== null) {
            return true;
        }

        try {
            $this->redis = new Redis();
            $connected = $this->redis->connect($this->host, $this->port, 2.5);
            
            if (!$connected) {
                error_log("RedisSessionHandler: Failed to connect to Redis at {$this->host}:{$this->port}");
                return false;
            }

            // Test connection
            $this->redis->ping();
            $this->connected = true;
            
            return true;
        } catch (Exception $e) {
            error_log("RedisSessionHandler: Connection error - " . $e->getMessage());
            $this->connected = false;
            return false;
        }
    }

    /**
     * Initialize session
     */
    public function open($path, $name): bool
    {
        return $this->connect();
    }

    /**
     * Close session
     */
    public function close(): bool
    {
        // Keep connection alive for performance
        return true;
    }

    /**
     * Read session data
     */
    public function read($id): string|false
    {
        if (!$this->connect()) {
            return '';
        }

        try {
            $key = $this->prefix . $id;
            $data = $this->redis->get($key);
            
            // Redis returns false if key doesn't exist
            if ($data === false) {
                return '';
            }
            
            return $data;
        } catch (Exception $e) {
            error_log("RedisSessionHandler: Read error - " . $e->getMessage());
            return '';
        }
    }

    /**
     * Write session data
     */
    public function write($id, $data): bool
    {
        if (!$this->connect()) {
            return false;
        }

        try {
            $key = $this->prefix . $id;
            
            // Use SETEX for atomic set with expiration
            $result = $this->redis->setex($key, $this->ttl, $data);
            
            return $result !== false;
        } catch (Exception $e) {
            error_log("RedisSessionHandler: Write error - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Destroy session
     */
    public function destroy($id): bool
    {
        if (!$this->connect()) {
            return false;
        }

        try {
            $key = $this->prefix . $id;
            $this->redis->del($key);
            return true;
        } catch (Exception $e) {
            error_log("RedisSessionHandler: Destroy error - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Garbage collection
     * Redis handles TTL automatically, so this is a no-op
     */
    public function gc($max_lifetime): int|false
    {
        // Redis handles TTL-based expiration automatically
        return 0;
    }

    /**
     * Update session TTL (called on activity)
     */
    public function updateTTL(string $id): bool
    {
        if (!$this->connect()) {
            return false;
        }

        try {
            $key = $this->prefix . $id;
            return $this->redis->expire($key, $this->ttl) > 0;
        } catch (Exception $e) {
            error_log("RedisSessionHandler: UpdateTTL error - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if session exists
     */
    public function exists(string $id): bool
    {
        if (!$this->connect()) {
            return false;
        }

        try {
            $key = $this->prefix . $id;
            return $this->redis->exists($key) > 0;
        } catch (Exception $e) {
            error_log("RedisSessionHandler: Exists error - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get session TTL
     */
    public function getTTL(string $id): int
    {
        if (!$this->connect()) {
            return -1;
        }

        try {
            $key = $this->prefix . $id;
            return $this->redis->ttl($key);
        } catch (Exception $e) {
            error_log("RedisSessionHandler: GetTTL error - " . $e->getMessage());
            return -1;
        }
    }

    /**
     * Cleanup on destruct
     */
    public function __destruct()
    {
        if ($this->redis !== null && $this->connected) {
            try {
                $this->redis->close();
            } catch (Exception $e) {
                // Silent cleanup
            }
        }
    }
}

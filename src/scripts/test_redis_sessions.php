<?php

/**
 * Redis Session Test Script
 * Tests Redis-based session storage
 */

// Prevent any output before session_start()
ob_start();

require_once __DIR__ . '/../../config/session.php';

echo "=== Redis Session Test ===\n\n";

// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$sessionId = session_id();
echo "✓ Session started\n";
echo "Session ID: {$sessionId}\n\n";

// Test 1: Write session data
echo "--- Test 1: Writing Session Data ---\n";
$_SESSION['user'] = [
    'user_id' => 999,
    'email' => 'test@example.com',
    'role' => 'BUYER',
    'name' => 'Test User',
    'created_at' => date('Y-m-d H:i:s'),
];

$_SESSION['test_data'] = 'Redis session working!';
$_SESSION['timestamp'] = time();

echo "✓ Session data written\n";
echo "Session data:\n";
print_r($_SESSION);

// Force write to Redis
session_write_close();

// Test 2: Verify in Redis directly
echo "\n--- Test 2: Verifying in Redis ---\n";
try {
    $redis = new Redis();
    $connected = $redis->connect(getenv('REDIS_HOST') ?: 'redis', (int)(getenv('REDIS_PORT') ?: 6379));
    
    if (!$connected) {
        throw new Exception("Failed to connect to Redis");
    }
    
    $sessionKey = 'PHPSESSID:' . $sessionId;
    $rawData = $redis->get($sessionKey);
    
    if ($rawData === false) {
        echo "✗ Session not found in Redis!\n";
    } else {
        echo "✓ Session found in Redis\n";
        echo "Raw Redis data (truncated):\n";
        echo substr($rawData, 0, 200) . "...\n";
    }
    
    // Test 3: Check TTL
    echo "\n--- Test 3: Checking TTL ---\n";
    $ttl = $redis->ttl($sessionKey);
    echo "✓ Session TTL: {$ttl} seconds\n";
    echo "Expected: ~1800 seconds (30 minutes)\n";
    
    if ($ttl > 1700 && $ttl <= 1800) {
        echo "✓ TTL is correct\n";
    } else {
        echo "⚠ TTL seems incorrect (expected ~1800, got {$ttl})\n";
    }
    
    // Test 4: List all session keys
    echo "\n--- Test 4: Active Sessions ---\n";
    $keys = $redis->keys('PHPSESSID:*');
    echo "Active sessions: " . count($keys) . "\n";
    foreach ($keys as $key) {
        $keyTTL = $redis->ttl($key);
        echo "  - {$key} (TTL: {$keyTTL}s)\n";
    }
    
    // Test 5: Restart session and update
    echo "\n--- Test 5: Updating Session ---\n";
    session_start(); // Restart session
    $_SESSION['last_activity'] = time();
    session_write_close();
    
    $newTTL = $redis->ttl($sessionKey);
    echo "✓ Session updated\n";
    echo "New TTL: {$newTTL} seconds\n";
    
    // Test 6: Test session destruction
    echo "\n--- Test 6: Testing Session Destruction ---\n";
    session_start();
    $testSessionId = session_id();
    session_destroy();
    
    $exists = $redis->exists('PHPSESSID:' . $testSessionId);
    echo "✓ Session destroyed\n";
    echo "Session exists in Redis: " . ($exists ? 'YES (ERROR!)' : 'NO (CORRECT!)') . "\n";
    
    $redis->close();
    
} catch (Exception $e) {
    echo "✗ Redis error: " . $e->getMessage() . "\n";
}

// Flush output buffer
ob_end_flush();

echo "\n=== Test Complete ===\n";
echo "\nTo verify from command line:\n";
echo "docker exec -it nimonspedia-redis redis-cli\n";
echo "> KEYS PHPSESSID:*\n";
echo "> GET PHPSESSID:{$sessionId}\n";
echo "> TTL PHPSESSID:{$sessionId}\n";


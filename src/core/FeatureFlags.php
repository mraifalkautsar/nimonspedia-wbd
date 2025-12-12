<?php

namespace Core;

use Redis;
use PDOException;

class FeatureFlags
{
    private static $redis;
    private static $db;
    private static $requestCache = [];

    private const REDIS_HOST = "redis";
    private const REDIS_PORT = 6379;

    // Unified cache configuration matching Node.js service
    private const CACHE_CONFIG = [
        "TTL" => 300, // 5 minutes for all flag keys
        "KEYS" => [
            "USER" => "flag:user:%d:%s", // userId, flagName
            "GLOBAL" => "flag:global:%s", // flagName
        ],
    ];

    // Whitelist of features that can "fail open". Keep this list empty or minimal.
    private const FAIL_OPEN_WHITELIST = [];

    /**
     * The primary public method to check if a feature is enabled for a user.
     */
    public static function checkFeature(int $userId, string $flagName): array
    {
        // 1. Check in-request cache to prevent duplicate work within a single request.
        if (isset(self::$requestCache[$userId][$flagName])) {
            return self::$requestCache[$userId][$flagName];
        }

        try {
            // 2. Attempt to get the flag settings from Redis.
            $result = self::getFromCacheThenDB($userId, $flagName);
        } catch (\Exception $e) {
            // This catches Redis connection failures or other unexpected errors.
            error_log("Feature Flag FATAL ERROR: " . $e->getMessage());
            // Fail-closed for security.
            $result = [
                "enabled" => in_array($flagName, self::FAIL_OPEN_WHITELIST),
                "reason" => "System Error: Could not check feature status.",
                "source" => "error",
            ];
        }

        // Cache the final result for this request.
        self::$requestCache[$userId][$flagName] = $result;
        return $result;
    }

    /**
     * Gets flag state from cache. If not found, falls back to DB and populates cache.
     * This is the core of the robust cache-aside logic.
     */
    private static function getFromCacheThenDB(
        int $userId,
        string $flagName,
    ): array {
        self::initRedis();
        $userKey = sprintf(
            self::CACHE_CONFIG["KEYS"]["USER"],
            $userId,
            $flagName,
        );
        $globalKey = sprintf(self::CACHE_CONFIG["KEYS"]["GLOBAL"], $flagName);

        // Fetch both user and global flags from cache in one go.
        [$userResult, $globalResult] = self::$redis->mget([
            $userKey,
            $globalKey,
        ]);

        $userFlag =
            $userResult !== false
                ? json_decode($userResult, true)
                : self::fetchAndCacheDbFlag("user", $userId, $flagName);
        $globalFlag =
            $globalResult !== false
                ? json_decode($globalResult, true)
                : self::fetchAndCacheDbFlag("global", 0, $flagName);

        // Core Logic: User AND Global must be enabled.
        $finalEnabled = $userFlag["enabled"] && $globalFlag["enabled"];

        return [
            "enabled" => $finalEnabled,
            "reason" => $finalEnabled
                ? null
                : ($userFlag["enabled"]
                    ? $globalFlag["reason"]
                    : $userFlag["reason"]),
            "source" => "system",
        ];
    }

    /**
     * Fetches a single flag setting (user or global) from the database and caches it.
     * This function is only called on a cache miss.
     *
     * @param string $type 'user' or 'global'
     * @param int $userId The user ID (or 0 for global)
     * @param string $flagName The name of the flag
     * @return array The flag structure: ['enabled' => bool, 'reason' => string|null]
     */
    private static function fetchAndCacheDbFlag(
        string $type,
        int $userId,
        string $flagName,
    ): array {
        self::initDB();
        $flag = ["enabled" => true, "reason" => null]; // Default to enabled
        $key = null;

        if ($type === "user") {
            $key = sprintf(
                self::CACHE_CONFIG["KEYS"]["USER"],
                $userId,
                $flagName,
            );
            $stmt = self::$db->prepare(
                "SELECT is_enabled, disabled_reason FROM user_feature_access WHERE user_id = :user_id AND flag_name = :flag_name",
            );
            $stmt->execute([":user_id" => $userId, ":flag_name" => $flagName]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($row) {
                $flag = [
                    "enabled" => (bool) $row["is_enabled"],
                    "reason" => $row["disabled_reason"],
                ];
            }
        } else {
            // global
            $key = sprintf(self::CACHE_CONFIG["KEYS"]["GLOBAL"], $flagName);
            $stmt = self::$db->prepare(
                "SELECT is_enabled, disabled_reason FROM feature_flags WHERE flag_name = :flag_name",
            );
            $stmt->execute([":flag_name" => $flagName]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($row) {
                $flag = [
                    "enabled" => (bool) $row["is_enabled"],
                    "reason" => $row["disabled_reason"],
                ];
            }
        }

        // Cache the result for next time.
        self::$redis->setex(
            $key,
            self::CACHE_CONFIG["TTL"],
            json_encode($flag),
        );

        return $flag;
    }

    /**
     * Initializes the Redis connection object.
     */
    private static function initRedis(): void
    {
        if (self::$redis) {
            return;
        }
        try {
            $redis = new Redis();
            $connected = $redis->connect(
                self::REDIS_HOST,
                self::REDIS_PORT,
                1.0,
            );
            if (!$connected) {
                throw new \Exception("Connection returned false.");
            }
            $redis->ping();
            self::$redis = $redis;
        } catch (\Exception $e) {
            self::$redis = null;
            throw $e;
        }
    }

    /**
     * Initializes the Database connection object.
     */
    private static function initDB(): void
    {
        if (!self::$db) {
            self::$db = \Core\Database::getInstance();
        }
    }

    /**
     * A wrapper for checkFeature that throws an exception if the feature is disabled.
     */
    public static function requireFeature(int $userId, string $flagName): void
    {
        $result = self::checkFeature($userId, $flagName);
        if (!$result["enabled"]) {
            throw new \Exception(
                $result["reason"] ?? "This feature is currently disabled.",
                403,
            );
        }
    }

    /**
     * A helper for views to easily check if a feature is on for the current session user.
     */
    public static function isEnabled(string $flagName): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
        $userId = $_SESSION["user_id"] ?? 0; // Use 0 for guest users
        return self::checkFeature($userId, $flagName)["enabled"];
    }

    /**
     * Clears all feature flag keys from Redis.
     */
    public static function clearCache(): int
    {
        self::initRedis();
        $keys = self::$redis->keys("flag:*");
        if ($keys) {
            return self::$redis->del($keys);
        }
        return 0;
    }
}

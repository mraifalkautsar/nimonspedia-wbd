<?php

namespace Core;

use Redis;

class FeatureFlags
{
    private static $redis;
    private static $db;
    
    // Redis configuration
    private const REDIS_HOST = 'redis';
    private const REDIS_PORT = 6379;
    private const CACHE_TTL = 300; // 5 minutes
    
    // Critical features that should fail open (enabled) if check fails
    private const CRITICAL_FEATURES = ['checkout_enabled', 'cart_enabled', 'auction_enabled'];
    
    // In-request cache to prevent duplicate checks in same request
    private static $requestCache = [];

    /**
     * Initialize Redis connection
     */
    private static function initRedis()
    {
        if (!self::$redis) {
            try {
                self::$redis = new Redis();
                $connected = self::$redis->connect(
                    self::REDIS_HOST, 
                    self::REDIS_PORT, 
                    2.0 // 2 second timeout
                );
                
                if (!$connected) {
                    throw new \Exception("Failed to connect to Redis");
                }
                
                // Test connection
                self::$redis->ping();
            } catch (\Exception $e) {
                error_log("Redis connection failed: " . $e->getMessage());
                self::$redis = null;
                throw $e;
            }
        }
    }

    /**
     * Initialize the database connection (fallback only)
     */
    private static function initDB()
    {
        if (!self::$db) {
            self::$db = \Core\Database::getInstance();
        }
    }

    /**
     * Check if a feature is enabled for a specific user
     * Uses Redis cache with database fallback for performance
     * 
     * @param int $userId User ID to check
     * @param string $flagName Feature flag name
     * @return array ['enabled' => bool, 'reason' => string|null, 'level' => string]
     */
    public static function checkFeature($userId, $flagName)
    {
        // Check in-request cache first (prevents duplicate checks in same request)
        $cacheKey = "{$userId}:{$flagName}";
        if (isset(self::$requestCache[$cacheKey])) {
            return self::$requestCache[$cacheKey];
        }

        // Try Redis cache
        try {
            self::initRedis();
            $result = self::checkFromRedis($userId, $flagName);
            self::$requestCache[$cacheKey] = $result;
            return $result;
        } catch (\Exception $e) {
            error_log("Redis check failed, falling back to DB: " . $e->getMessage());
        }

        // Fallback to database
        $result = self::checkFeatureFromDB($userId, $flagName);
        self::$requestCache[$cacheKey] = $result;
        return $result;
    }

    /**
     * Check feature flag from Redis cache
     * Redis key structure matches Node.js implementation:
     * - Global: feature_flag:{flag_name}
     * - User: user_feature_flag:{user_id}:{flag_name}
     * 
     * @param int $userId User ID
     * @param string $flagName Feature flag name
     * @return array Feature flag result
     */
    private static function checkFromRedis($userId, $flagName)
    {
        // Check user-level override first
        $userKey = "user_feature_flag:{$userId}:{$flagName}";
        $userCache = self::$redis->get($userKey);
        
        // Check global flag
        $globalKey = "feature_flag:{$flagName}";
        $globalCache = self::$redis->get($globalKey);
        
        // If both miss cache, fetch from database and cache
        if ($userCache === false && $globalCache === false) {
            $result = self::checkFeatureFromDB($userId, $flagName);
            self::cacheResultInRedis($userId, $flagName, $result);
            return $result;
        }
        
        // Parse cached values
        $userEnabled = true;
        $userReason = null;
        if ($userCache !== false) {
            $userData = json_decode($userCache, true);
            $userEnabled = $userData['is_enabled'] ?? true;
            $userReason = $userData['disabled_reason'] ?? null;
        }
        
        $globalEnabled = true;
        $globalReason = null;
        if ($globalCache !== false) {
            $globalData = json_decode($globalCache, true);
            $globalEnabled = $globalData['is_enabled'] ?? true;
            $globalReason = $globalData['disabled_reason'] ?? null;
        }
        
        // AND logic: both user and global must be enabled
        $finalEnabled = $userEnabled && $globalEnabled;
        
        return [
            'enabled' => $finalEnabled,
            'reason' => $finalEnabled ? null : ($userReason ?? $globalReason),
            'level' => $userCache !== false ? 'user' : 'global'
        ];
    }

    /**
     * Cache feature flag result in Redis
     */
    private static function cacheResultInRedis($userId, $flagName, $result)
    {
        try {
            $key = $result['level'] === 'user' 
                ? "user_feature_flag:{$userId}:{$flagName}"
                : "feature_flag:{$flagName}";
            
            $data = json_encode([
                'is_enabled' => $result['enabled'],
                'disabled_reason' => $result['reason']
            ]);
            
            self::$redis->setex($key, self::CACHE_TTL, $data);
        } catch (\Exception $e) {
            error_log("Failed to cache in Redis: " . $e->getMessage());
        }
    }

    /**
     * Get all feature flags for a user
     * 
     * @param int $userId User ID
     * @return array Feature flags with enabled status
     */
    public static function getUserFeatureFlags($userId)
    {
        try {
            self::initRedis();
            
            // Try to get all flags from Redis in one go
            $allFlagsKey = "user_all_flags:{$userId}";
            $cached = self::$redis->get($allFlagsKey);
            
            if ($cached !== false) {
                return json_decode($cached, true);
            }
            
            // Fallback to DB and cache result
            $flags = self::getUserFeatureFlagsFromDB($userId);
            self::$redis->setex($allFlagsKey, self::CACHE_TTL, json_encode($flags));
            
            return $flags;
        } catch (\Exception $e) {
            error_log("Get user flags failed, using DB: " . $e->getMessage());
            return self::getUserFeatureFlagsFromDB($userId);
        }
    }

    /**
     * Fallback: Check feature from database directly
     * Used when Node.js API is unavailable
     */
    private static function checkFeatureFromDB($userId, $flagName)
    {
        self::initDB();

        try {
            // Check user-level override first
            $stmt = self::$db->prepare(
                "SELECT is_enabled, disabled_reason 
                 FROM user_feature_access 
                 WHERE user_id = :user_id AND flag_name = :flag_name"
            );
            $stmt->execute([
                ':user_id' => $userId,
                ':flag_name' => $flagName
            ]);
            $userAccess = $stmt->fetch(\PDO::FETCH_ASSOC);

            // Check global flag
            $stmt = self::$db->prepare(
                "SELECT is_enabled, disabled_reason 
                 FROM feature_flags 
                 WHERE flag_name = :flag_name"
            );
            $stmt->execute([':flag_name' => $flagName]);
            $globalFlag = $stmt->fetch(\PDO::FETCH_ASSOC);

            // AND logic: both user and global must be enabled
            $userEnabled = $userAccess ? (bool)$userAccess['is_enabled'] : true;
            $globalEnabled = $globalFlag ? (bool)$globalFlag['is_enabled'] : true;
            $finalEnabled = $userEnabled && $globalEnabled;

            return [
                'enabled' => $finalEnabled,
                'reason' => $finalEnabled ? null : ($userAccess['disabled_reason'] ?? $globalFlag['disabled_reason'] ?? null),
                'level' => $userAccess ? 'user' : 'global'
            ];
        } catch (\PDOException $e) {
            error_log("Feature flag DB check error: " . $e->getMessage());
            
            // Fail open for critical features, fail closed for others
            return [
                'enabled' => in_array($flagName, self::CRITICAL_FEATURES),
                'reason' => 'System error',
                'level' => 'error'
            ];
        }
    }

    /**
     * Fallback: Get all feature flags from database
     */
    private static function getUserFeatureFlagsFromDB($userId)
    {
        self::initDB();

        try {
            $stmt = self::$db->prepare(
                "SELECT 
                    ff.flag_name,
                    COALESCE(ufa.is_enabled, true) as user_enabled,
                    ff.is_enabled as global_enabled,
                    COALESCE(ufa.disabled_reason, ff.disabled_reason) as disabled_reason,
                    CASE 
                        WHEN ufa.user_id IS NOT NULL THEN 'user'
                        ELSE 'global'
                    END as level
                 FROM feature_flags ff
                 LEFT JOIN user_feature_access ufa 
                    ON ff.flag_name = ufa.flag_name AND ufa.user_id = :user_id"
            );
            $stmt->execute([':user_id' => $userId]);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $flags = [];
            foreach ($rows as $row) {
                $finalEnabled = $row['user_enabled'] && $row['global_enabled'];
                $flags[$row['flag_name']] = [
                    'enabled' => $finalEnabled,
                    'reason' => $finalEnabled ? null : $row['disabled_reason'],
                    'level' => $row['level']
                ];
            }

            return $flags;
        } catch (\PDOException $e) {
            error_log("Get user feature flags DB error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Invalidate cache for a specific flag
     * Should be called when flag is updated via admin panel
     */
    public static function invalidateCache($flagName, $userId = null)
    {
        try {
            self::initRedis();
            
            if ($userId) {
                // Invalidate user-specific flag
                $userKey = "user_feature_flag:{$userId}:{$flagName}";
                self::$redis->del($userKey);
                
                // Invalidate user's all flags cache
                self::$redis->del("user_all_flags:{$userId}");
            } else {
                // Invalidate global flag
                $globalKey = "feature_flag:{$flagName}";
                self::$redis->del($globalKey);
                
                // Invalidate all users' combined cache
                // Use Redis SCAN to find and delete all user_all_flags:* keys
                $iterator = null;
                while ($keys = self::$redis->scan($iterator, "user_all_flags:*", 100)) {
                    if ($keys) {
                        self::$redis->del($keys);
                    }
                }
            }
            
            // Clear request cache
            self::$requestCache = [];
        } catch (\Exception $e) {
            error_log("Cache invalidation failed: " . $e->getMessage());
        }
    }

    /**
     * Check if feature is enabled and throw exception if not
     * 
     * @param int $userId User ID to check
     * @param string $flagName Feature flag name
     * @throws \Exception if feature is disabled
     */
    public static function requireFeature($userId, $flagName)
    {
        $result = self::checkFeature($userId, $flagName);
        
        if (!$result['enabled']) {
            throw new \Exception(
                $result['reason'] ?? 'This feature is currently disabled',
                403
            );
        }
    }

    /**
     * Check multiple features at once
     * 
     * @param int $userId User ID
     * @param array $flagNames Array of flag names to check
     * @return array Associative array of flag_name => enabled status
     */
    public static function checkFeatures($userId, array $flagNames)
    {
        $results = [];
        foreach ($flagNames as $flagName) {
            $result = self::checkFeature($userId, $flagName);
            $results[$flagName] = $result['enabled'];
        }
        return $results;
    }

    /**
     * Helper method to be used in views for conditional rendering
     * 
     * @param string $flagName Feature flag name
     * @return bool Whether feature is enabled for current session user
     */
    public static function isEnabled($flagName)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            // Guests: fail open for critical features
            return in_array($flagName, self::CRITICAL_FEATURES);
        }

        $result = self::checkFeature($_SESSION['user_id'], $flagName);
        return $result['enabled'];
    }

    /**
     * Get disabled reason for a feature
     * 
     * @param string $flagName Feature flag name
     * @return string|null Reason why feature is disabled
     */
    public static function getDisabledReason($flagName)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        $result = self::checkFeature($_SESSION['user_id'], $flagName);
        return $result['enabled'] ? null : $result['reason'];
    }

    /**
     * Clear all caches
     */
    public static function clearCache()
    {
        try {
            self::initRedis();
            
            // Clear all feature flag caches
            $iterator = null;
            while ($keys = self::$redis->scan($iterator, "feature_flag:*", 100)) {
                if ($keys) self::$redis->del($keys);
            }
            
            $iterator = null;
            while ($keys = self::$redis->scan($iterator, "user_feature_flag:*", 100)) {
                if ($keys) self::$redis->del($keys);
            }
            
            $iterator = null;
            while ($keys = self::$redis->scan($iterator, "user_all_flags:*", 100)) {
                if ($keys) self::$redis->del($keys);
            }
        } catch (\Exception $e) {
            error_log("Cache clear failed: " . $e->getMessage());
        }
        
        self::$requestCache = [];
    }

    /**
     * Get client-side JavaScript for real-time feature flag management
     * Includes polling and cross-tab synchronization
     * 
     * @return string JavaScript code
     */
    public static function getClientScript()
    {
        return <<<'JAVASCRIPT'
<script>
(function() {
    'use strict';
    
    class FeatureFlagManager {
        constructor() {
            this.flags = {};
            this.pollInterval = 30000; // 30 seconds
            this.apiEndpoint = '/api/feature-flags.php';
            this.listeners = [];
            this.init();
        }
        
        async init() {
            await this.fetchFlags();
            this.startPolling();
            this.listenForStorageEvents();
        }
        
        async fetchFlags() {
            try {
                const response = await fetch(this.apiEndpoint);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                
                const data = await response.json();
                if (!data.success) {
                    throw new Error(data.error || 'Failed to fetch flags');
                }
                
                const oldFlags = {...this.flags};
                this.flags = data.data.flags;
                
                // Detect and notify changes
                this.detectChanges(oldFlags, this.flags);
                
                // Store in localStorage for cross-tab sync
                localStorage.setItem('feature_flags', JSON.stringify({
                    flags: this.flags,
                    timestamp: Date.now()
                }));
                
            } catch (error) {
                console.error('[FeatureFlags] Fetch failed:', error);
            }
        }
        
        detectChanges(oldFlags, newFlags) {
            for (const [flagName, newValue] of Object.entries(newFlags)) {
                const oldValue = oldFlags[flagName];
                
                if (oldValue && oldValue.enabled !== newValue.enabled) {
                    this.handleFlagChange(flagName, newValue);
                }
            }
        }
        
        handleFlagChange(flagName, flagData) {
            console.log(`[FeatureFlags] ${flagName} changed:`, flagData);
            
            // Emit custom event
            const event = new CustomEvent('featureFlagChanged', {
                detail: { flagName, ...flagData }
            });
            window.dispatchEvent(event);
            
            // Call registered listeners
            this.listeners.forEach(listener => {
                try {
                    listener(flagName, flagData);
                } catch (e) {
                    console.error('[FeatureFlags] Listener error:', e);
                }
            });
        }
        
        startPolling() {
            setInterval(() => this.fetchFlags(), this.pollInterval);
        }
        
        listenForStorageEvents() {
            window.addEventListener('storage', (e) => {
                if (e.key === 'feature_flags' && e.newValue) {
                    try {
                        const data = JSON.parse(e.newValue);
                        this.detectChanges(this.flags, data.flags);
                        this.flags = data.flags;
                    } catch (err) {
                        console.error('[FeatureFlags] Storage sync failed:', err);
                    }
                }
            });
        }
        
        isEnabled(flagName) {
            return this.flags[flagName]?.enabled ?? true;
        }
        
        getFlag(flagName) {
            return this.flags[flagName] || { enabled: true, reason: null, level: 'default' };
        }
        
        onChange(callback) {
            this.listeners.push(callback);
        }
    }
    
    // Initialize global instance
    window.featureFlags = new FeatureFlagManager();
    
    // Convenience helper
    window.isFeatureEnabled = (flagName) => window.featureFlags.isEnabled(flagName);
    
})();
</script>
JAVASCRIPT;
    }
}

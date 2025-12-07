<?php

namespace Core;

use Core\Database;

class FeatureFlags
{
    private static $db;
    
    // Node.js API configuration
    private const NODE_API_BASE = 'http://node:3000/api';
    private const SESSION_TTL = 300; // 5 minutes
    private const HTTP_TIMEOUT = 2; // 2 seconds
    private const HTTP_CONNECT_TIMEOUT = 1; // 1 second
    
    // Critical features that should fail open (enabled) if check fails
    private const CRITICAL_FEATURES = ['checkout_enabled', 'cart_enabled'];
    
    // In-request cache to prevent duplicate checks in same request
    private static $requestCache = [];

    /**
     * Initialize the database connection (fallback only)
     */
    private static function initDB()
    {
        if (!self::$db) {
            self::$db = Database::getInstance();
        }
    }

    /**
     * Check if a feature is enabled for a specific user
     * Uses Node.js API with Redis caching for performance
     * 
     * @param int $userId User ID to check
     * @param string $flagName Feature flag name
     * @return array ['enabled' => bool, 'reason' => string|null, 'level' => string]
     */
    public static function checkFeature($userId, $flagName)
    {
        // Check in-request cache first
        $cacheKey = "{$userId}:{$flagName}";
        if (isset(self::$requestCache[$cacheKey])) {
            return self::$requestCache[$cacheKey];
        }

        // Check session cache
        if (self::hasValidSessionCache($flagName)) {
            $result = $_SESSION['feature_flags'][$flagName];
            self::$requestCache[$cacheKey] = $result;
            return $result;
        }

        // Fetch from Node.js API (with Redis caching)
        try {
            $result = self::fetchFromNodeAPI($userId, $flagName);
            self::cacheInSession($flagName, $result);
            self::$requestCache[$cacheKey] = $result;
            return $result;
        } catch (\Exception $e) {
            error_log("Feature flag check failed (Node.js API): " . $e->getMessage());
            
            // Fallback to direct database check
            return self::checkFeatureFromDB($userId, $flagName);
        }
    }

    /**
     * Fetch feature flag from Node.js API
     * 
     * @param int $userId User ID
     * @param string $flagName Feature flag name
     * @return array Feature flag result
     * @throws \Exception if API call fails
     */
    private static function fetchFromNodeAPI($userId, $flagName)
    {
        $url = self::NODE_API_BASE . "/feature-flags/check?user_id={$userId}&flag={$flagName}";
        
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => self::HTTP_TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => self::HTTP_CONNECT_TIMEOUT,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new \Exception("cURL error: {$error}");
        }
        
        if ($httpCode !== 200) {
            throw new \Exception("Node API returned HTTP {$httpCode}");
        }
        
        $data = json_decode($response, true);
        if (!$data || !isset($data['success']) || !$data['success']) {
            throw new \Exception("Invalid API response");
        }
        
        return $data['data']['flag'];
    }

    /**
     * Get all feature flags for a user from Node.js API
     * 
     * @param int $userId User ID
     * @return array Feature flags with enabled status
     */
    public static function getUserFeatureFlags($userId)
    {
        // Check if we have valid session cache for all flags
        if (isset($_SESSION['all_feature_flags']) && 
            isset($_SESSION['all_flags_cached_at']) &&
            (time() - $_SESSION['all_flags_cached_at']) < self::SESSION_TTL) {
            return $_SESSION['all_feature_flags'];
        }

        try {
            $url = self::NODE_API_BASE . "/feature-flags?user_id={$userId}";
            
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => self::HTTP_TIMEOUT,
                CURLOPT_CONNECTTIMEOUT => self::HTTP_CONNECT_TIMEOUT,
                CURLOPT_HTTPHEADER => ['Accept: application/json'],
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                $data = json_decode($response, true);
                if ($data && isset($data['success']) && $data['success']) {
                    $flags = $data['data']['flags'];
                    
                    // Cache in session
                    $_SESSION['all_feature_flags'] = $flags;
                    $_SESSION['all_flags_cached_at'] = time();
                    
                    return $flags;
                }
            }
            
            throw new \Exception("Failed to fetch from Node API");
        } catch (\Exception $e) {
            error_log("Get user feature flags failed (Node.js API): " . $e->getMessage());
            
            // Fallback to database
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
     * Check if session cache is valid for a specific flag
     */
    private static function hasValidSessionCache($flagName)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['feature_flags'][$flagName])) {
            return false;
        }

        $cache = $_SESSION['feature_flags'][$flagName];
        if (!isset($cache['cached_at'])) {
            return false;
        }

        $age = time() - $cache['cached_at'];
        return $age < self::SESSION_TTL;
    }

    /**
     * Cache feature flag result in session
     */
    private static function cacheInSession($flagName, $result)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION['feature_flags'][$flagName] = array_merge($result, [
            'cached_at' => time()
        ]);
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
     * Clear session cache for feature flags
     * Useful when you need to force a fresh check
     */
    public static function clearCache()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        unset($_SESSION['feature_flags']);
        unset($_SESSION['all_feature_flags']);
        unset($_SESSION['all_flags_cached_at']);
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

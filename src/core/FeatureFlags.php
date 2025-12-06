<?php

namespace Core;

use Core\Database;

class FeatureFlags
{
    private static $db;

    /**
     * Initialize the database connection
     */
    private static function initDB()
    {
        if (!self::$db) {
            self::$db = Database::getInstance();
        }
    }

    /**
     * Check if a feature is enabled for a specific user
     * Priority: User-level override > Global flag
     * 
     * @param int $userId User ID to check
     * @param string $flagName Feature flag name
     * @return array ['enabled' => bool, 'reason' => string|null, 'level' => string]
     */
    public static function checkFeature($userId, $flagName)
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

            if ($userAccess) {
                return [
                    'enabled' => (bool)$userAccess['is_enabled'],
                    'reason' => $userAccess['disabled_reason'],
                    'level' => 'user'
                ];
            }

            // Check global flag
            $stmt = self::$db->prepare(
                "SELECT is_enabled, disabled_reason 
                 FROM feature_flags 
                 WHERE flag_name = :flag_name"
            );
            $stmt->execute([':flag_name' => $flagName]);
            $globalFlag = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($globalFlag) {
                return [
                    'enabled' => (bool)$globalFlag['is_enabled'],
                    'reason' => $globalFlag['disabled_reason'],
                    'level' => 'global'
                ];
            }

            // Default: feature is enabled if not defined
            return [
                'enabled' => true,
                'reason' => null,
                'level' => 'default'
            ];
        } catch (\PDOException $e) {
            error_log("Feature flag check error: " . $e->getMessage());
            // Fail open: allow access if check fails
            return [
                'enabled' => true,
                'reason' => null,
                'level' => 'error'
            ];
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
     * Get all feature flags for a user
     * 
     * @param int $userId User ID
     * @return array Feature flags with enabled status
     */
    public static function getUserFeatureFlags($userId)
    {
        self::initDB();

        try {
            $stmt = self::$db->prepare(
                "SELECT 
                    ff.flag_name,
                    COALESCE(ufa.is_enabled, ff.is_enabled) as is_enabled,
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
                $flags[$row['flag_name']] = [
                    'enabled' => (bool)$row['is_enabled'],
                    'reason' => $row['disabled_reason'],
                    'level' => $row['level']
                ];
            }

            return $flags;
        } catch (\PDOException $e) {
            error_log("Get user feature flags error: " . $e->getMessage());
            return [];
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
            return false;
        }

        $result = self::checkFeature($_SESSION['user_id'], $flagName);
        return $result['enabled'];
    }
}

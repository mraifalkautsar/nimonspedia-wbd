const db = require('../config/database');

/**
 * Check if a feature is enabled for a specific user
 * Priority: User-level override > Global flag
 * 
 * @param {number} userId - User ID to check
 * @param {string} flagName - Feature flag name
 * @returns {Object} { enabled: boolean, reason: string|null }
 */
const checkFeatureFlag = async (userId, flagName) => {
  try {
    // Check user-level override first
    const userAccess = await db.query(
      `SELECT is_enabled, disabled_reason 
       FROM user_feature_access 
       WHERE user_id = $1 AND flag_name = $2`,
      [userId, flagName]
    );

    if (userAccess.rows.length > 0) {
      return {
        enabled: userAccess.rows[0].is_enabled,
        reason: userAccess.rows[0].disabled_reason,
        level: 'user',
      };
    }

    // Check global flag
    const globalFlag = await db.query(
      `SELECT is_enabled, disabled_reason 
       FROM feature_flags 
       WHERE flag_name = $1`,
      [flagName]
    );

    if (globalFlag.rows.length > 0) {
      return {
        enabled: globalFlag.rows[0].is_enabled,
        reason: globalFlag.rows[0].disabled_reason,
        level: 'global',
      };
    }

    // Default: feature is enabled if not defined
    return {
      enabled: true,
      reason: null,
      level: 'default',
    };
  } catch (error) {
    console.error('Error checking feature flag:', error);
    // Fail open: allow access if check fails
    return {
      enabled: true,
      reason: null,
      level: 'error',
    };
  }
};

/**
 * Middleware to enforce feature flags
 * Usage: requireFeature('chat_enabled')
 */
const requireFeature = (flagName) => {
  return async (req, res, next) => {
    try {
      const userId = req.user?.user_id || req.session?.user_id;

      if (!userId) {
        return res.status(401).json({
          success: false,
          error: 'Authentication required',
        });
      }

      const flagCheck = await checkFeatureFlag(userId, flagName);

      if (!flagCheck.enabled) {
        return res.status(403).json({
          success: false,
          error: 'Feature disabled',
          reason: flagCheck.reason,
          feature: flagName,
        });
      }

      // Attach flag info to request for logging
      req.featureFlag = flagCheck;
      next();
    } catch (error) {
      console.error('Feature flag middleware error:', error);
      // Fail open in case of errors
      next();
    }
  };
};

/**
 * Get all feature flags for a user (for frontend)
 * @param {number} userId - User ID
 * @returns {Object} Feature flags with enabled status
 */
const getUserFeatureFlags = async (userId) => {
  try {
    const result = await db.query(
      `SELECT 
        ff.flag_name,
        COALESCE(ufa.is_enabled, ff.is_enabled) as is_enabled,
        COALESCE(ufa.disabled_reason, ff.disabled_reason) as disabled_reason,
        CASE 
          WHEN ufa.user_id IS NOT NULL THEN 'user'
          ELSE 'global'
        END as level
      FROM feature_flags ff
      LEFT JOIN user_feature_access ufa 
        ON ff.flag_name = ufa.flag_name AND ufa.user_id = $1`,
      [userId]
    );

    const flags = {};
    result.rows.forEach(row => {
      flags[row.flag_name] = {
        enabled: row.is_enabled,
        reason: row.disabled_reason,
        level: row.level,
      };
    });

    return flags;
  } catch (error) {
    console.error('Error getting user feature flags:', error);
    return {};
  }
};

module.exports = {
  checkFeatureFlag,
  requireFeature,
  getUserFeatureFlags,
};

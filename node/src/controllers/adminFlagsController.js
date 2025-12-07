const db = require('../config/database');
const { invalidateCache } = require('../services/featureFlagService');

/**
 * Get all global feature flags
 * GET /admin/flags
 */
const getGlobalFlags = async (req, res) => {
  try {
    const result = await db.query(
      `SELECT flag_name, is_enabled, disabled_reason, updated_at, updated_by
       FROM feature_flags
       ORDER BY flag_name`
    );

    res.json({
      success: true,
      data: {
        flags: result.rows,
      },
    });
  } catch (error) {
    console.error('Get global flags error:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to fetch feature flags',
    });
  }
};

/**
 * Enable a global feature flag
 * POST /admin/flags/enable
 * Body: { flag_name }
 */
const enableGlobalFlag = async (req, res) => {
  try {
    const { flag_name } = req.body;
    const adminId = req.user.user_id;

    if (!flag_name) {
      return res.status(400).json({
        success: false,
        error: 'flag_name is required',
      });
    }

    await db.query(
      `INSERT INTO feature_flags (flag_name, is_enabled, disabled_reason, updated_by)
       VALUES ($1, TRUE, NULL, $2)
       ON CONFLICT (flag_name)
       DO UPDATE SET 
         is_enabled = TRUE,
         disabled_reason = NULL,
         updated_at = NOW(),
         updated_by = $2`,
      [flag_name, adminId]
    );

    await db.query(
      `INSERT INTO feature_flag_audit (flag_name, action, level, changed_by)
       VALUES ($1, 'enable', 'global', $2)`,
      [flag_name, adminId]
    );

    await invalidateCache({ flagName: flag_name, global: true });

    res.json({
      success: true,
      message: `Feature flag '${flag_name}' enabled globally`,
    });
  } catch (error) {
    console.error('Enable global flag error:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to enable feature flag',
    });
  }
};

/**
 * Disable a global feature flag
 * POST /admin/flags/disable
 * Body: { flag_name, reason }
 */
const disableGlobalFlag = async (req, res) => {
  try {
    const { flag_name, reason } = req.body;
    const adminId = req.user.user_id;

    if (!flag_name) {
      return res.status(400).json({
        success: false,
        error: 'flag_name is required',
      });
    }

    if (!reason || reason.trim().length === 0) {
      return res.status(400).json({
        success: false,
        error: 'reason is required when disabling a feature',
      });
    }

    await db.query(
      `INSERT INTO feature_flags (flag_name, is_enabled, disabled_reason, updated_by)
       VALUES ($1, FALSE, $2, $3)
       ON CONFLICT (flag_name)
       DO UPDATE SET 
         is_enabled = FALSE,
         disabled_reason = $2,
         updated_at = NOW(),
         updated_by = $3`,
      [flag_name, reason, adminId]
    );

    await db.query(
      `INSERT INTO feature_flag_audit (flag_name, action, level, reason, changed_by)
       VALUES ($1, 'disable', 'global', $2, $3)`,
      [flag_name, reason, adminId]
    );

    await invalidateCache({ flagName: flag_name, global: true });

    res.json({
      success: true,
      message: `Feature flag '${flag_name}' disabled globally`,
    });
  } catch (error) {
    console.error('Disable global flag error:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to disable feature flag',
    });
  }
};

/**
 * Get user-specific feature flags (overrides only)
 * GET /admin/users/:id/flags
 */
const getUserFlags = async (req, res) => {
  try {
    const { id } = req.params;

    const result = await db.query(
      `SELECT 
        ff.flag_name,
        ff.is_enabled as global_enabled,
        ff.disabled_reason as global_reason,
        ufa.is_enabled as user_override_enabled,
        ufa.disabled_reason as user_override_reason,
        ufa.updated_at as override_updated_at,
        CASE 
          WHEN ufa.flag_name IS NOT NULL THEN true
          ELSE false
        END as has_override
      FROM feature_flags ff
      LEFT JOIN user_feature_access ufa 
        ON ff.flag_name = ufa.flag_name AND ufa.user_id = $1
      ORDER BY ff.flag_name`,
      [id]
    );

    res.json({
      success: true,
      data: {
        userId: parseInt(id),
        flags: result.rows,
      },
    });
  } catch (error) {
    console.error('Get user flags error:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to fetch user feature flags',
    });
  }
};

/**
 * Disable feature for specific user
 * POST /admin/users/:id/flags/disable
 * Body: { flag_name, reason }
 */
const disableUserFlag = async (req, res) => {
  try {
    const { id } = req.params;
    const { flag_name, reason } = req.body;
    const adminId = req.user.user_id;

    if (!flag_name) {
      return res.status(400).json({
        success: false,
        error: 'flag_name is required',
      });
    }

    if (!reason || reason.trim().length === 0) {
      return res.status(400).json({
        success: false,
        error: 'reason is required when disabling a feature',
      });
    }

    const userCheck = await db.query('SELECT user_id FROM users WHERE user_id = $1', [id]);
    if (userCheck.rows.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'User not found',
      });
    }

    await db.query(
      `INSERT INTO user_feature_access (user_id, flag_name, is_enabled, disabled_reason, updated_by)
       VALUES ($1, $2, FALSE, $3, $4)
       ON CONFLICT (user_id, flag_name)
       DO UPDATE SET 
         is_enabled = FALSE,
         disabled_reason = $3,
         updated_at = NOW(),
         updated_by = $4`,
      [id, flag_name, reason, adminId]
    );

    await db.query(
      `INSERT INTO feature_flag_audit (flag_name, user_id, action, level, reason, changed_by)
       VALUES ($1, $2, 'disable', 'user', $3, $4)`,
      [flag_name, id, reason, adminId]
    );

    await invalidateCache({ userId: parseInt(id), flagName: flag_name });

    res.json({
      success: true,
      message: `Feature flag '${flag_name}' disabled for user ${id}`,
    });
  } catch (error) {
    console.error('Disable user flag error:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to disable user feature flag',
    });
  }
};

/**
 * Enable feature for specific user
 * POST /admin/users/:id/flags/enable
 * Body: { flag_name }
 */
const enableUserFlag = async (req, res) => {
  try {
    const { id } = req.params;
    const { flag_name } = req.body;
    const adminId = req.user.user_id;

    if (!flag_name) {
      return res.status(400).json({
        success: false,
        error: 'flag_name is required',
      });
    }

    const userCheck = await db.query('SELECT user_id FROM users WHERE user_id = $1', [id]);
    if (userCheck.rows.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'User not found',
      });
    }

    await db.query(
      `INSERT INTO user_feature_access (user_id, flag_name, is_enabled, disabled_reason, updated_by)
       VALUES ($1, $2, TRUE, NULL, $3)
       ON CONFLICT (user_id, flag_name)
       DO UPDATE SET 
         is_enabled = TRUE,
         disabled_reason = NULL,
         updated_at = NOW(),
         updated_by = $3`,
      [id, flag_name, adminId]
    );

    await db.query(
      `INSERT INTO feature_flag_audit (flag_name, user_id, action, level, changed_by)
       VALUES ($1, $2, 'enable', 'user', $3)`,
      [flag_name, id, adminId]
    );

    await invalidateCache({ userId: parseInt(id), flagName: flag_name });

    res.json({
      success: true,
      message: `Feature flag '${flag_name}' enabled for user ${id}`,
    });
  } catch (error) {
    console.error('Enable user flag error:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to enable user feature flag',
    });
  }
};

module.exports = {
  getGlobalFlags,
  enableGlobalFlag,
  disableGlobalFlag,
  getUserFlags,
  disableUserFlag,
  enableUserFlag,
};

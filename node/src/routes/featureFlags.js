const express = require('express');
const router = express.Router();
const { checkFeatureFlag, getUserFeatureFlags } = require('../services/featureFlagService');

/**
 * Public API for feature flag checks (used by PHP frontend)
 * No authentication required as it's internal API between services
 */

/**
 * GET /api/feature-flags/check
 * Check a single feature flag for a user
 * Query params: user_id, flag
 */
router.get('/check', async (req, res) => {
  try {
    const { user_id, flag } = req.query;

    if (!user_id || !flag) {
      return res.status(400).json({
        success: false,
        error: 'Missing required parameters: user_id and flag',
      });
    }

    const userId = parseInt(user_id, 10);
    if (isNaN(userId)) {
      return res.status(400).json({
        success: false,
        error: 'Invalid user_id',
      });
    }

    const flagResult = await checkFeatureFlag(userId, flag);

    res.json({
      success: true,
      data: {
        flag: flagResult,
        user_id: userId,
        flag_name: flag,
      },
    });
  } catch (error) {
    console.error('Feature flag check error:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to check feature flag',
    });
  }
});

/**
 * GET /api/feature-flags
 * Get all feature flags for a user
 * Query params: user_id
 */
router.get('/', async (req, res) => {
  try {
    const { user_id } = req.query;

    if (!user_id) {
      return res.status(400).json({
        success: false,
        error: 'Missing required parameter: user_id',
      });
    }

    const userId = parseInt(user_id, 10);
    if (isNaN(userId)) {
      return res.status(400).json({
        success: false,
        error: 'Invalid user_id',
      });
    }

    const flags = await getUserFeatureFlags(userId);

    res.json({
      success: true,
      data: {
        flags,
        user_id: userId,
      },
    });
  } catch (error) {
    console.error('Get user feature flags error:', error);
    res.status(500).json({
      success: false,
      error: 'Failed to get feature flags',
    });
  }
});

module.exports = router;

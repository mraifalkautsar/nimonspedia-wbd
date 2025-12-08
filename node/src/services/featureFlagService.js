const { redis, redisSub } = require('../config/redis');
const db = require('../config/database');

/**
 * Cache configuration
 */
const CACHE_CONFIG = {
  TTL: {
    USER_FLAGS: 300,      // 5 minutes for user-specific flags
    GLOBAL_FLAGS: 600,    // 10 minutes for global flags
    USER_ALL: 300,        // 5 minutes for all user flags
  },
  KEYS: {
    USER_FLAG: (userId, flagName) => `flag:user:${userId}:${flagName}`,
    USER_ALL: (userId) => `flag:user:${userId}:all`,
    GLOBAL_FLAG: (flagName) => `flag:global:${flagName}`,
    GLOBAL_ALL: 'flag:global:all',
  },
  CHANNELS: {
    INVALIDATE: 'flag:invalidate',
  },
};

/**
 * Check if a feature is enabled for a specific user
 * Simple AND logic: always check both user and global
 * 
 * @param {number} userId - User ID to check
 * @param {string} flagName - Feature flag name
 * @returns {Object} { enabled: boolean, reason: string|null, level: string }
 */
const checkFeatureFlag = async (userId, flagName) => {
  try {
    const userKey = CACHE_CONFIG.KEYS.USER_FLAG(userId, flagName);
    const globalKey = CACHE_CONFIG.KEYS.GLOBAL_FLAG(flagName);
    
    const [userCache, globalCache] = await Promise.all([
      redis.get(userKey),
      redis.get(globalKey),
    ]);

    let userFlag = userCache ? JSON.parse(userCache) : null;
    let globalFlag = globalCache ? JSON.parse(globalCache) : null;

    if (!userFlag || !globalFlag) {
      const [fetchedUserFlag, fetchedGlobalFlag] = await fetchFlagFromDB(
        userId,
        flagName,
        userFlag,
        globalFlag
      );
      userFlag = fetchedUserFlag;
      globalFlag = fetchedGlobalFlag;
    }
    
    // AND logic: both must be enabled
    const finalEnabled = userFlag.enabled && globalFlag.enabled;
    
    return {
      enabled: finalEnabled,
      reason: finalEnabled ? null : (userFlag.reason || globalFlag.reason),
      level: finalEnabled ? 'global' : (userFlag.enabled ? 'global' : 'user'),
    };
  } catch (error) {
    console.error('Error checking feature flag:', error);
    return {
      enabled: true,
      reason: null,
      level: 'error',
    };
  }
};

/**
 * Fetch flag from database
 * Only fetch what's not cached, then cache it
 */
const fetchFlagFromDB = async (userId, flagName, cachedUser, cachedGlobal) => {
  let userFlag = cachedUser;
  let globalFlag = cachedGlobal;

  if (!userFlag) {
    const userAccess = await db.query(
      `SELECT is_enabled, disabled_reason 
       FROM user_feature_access 
       WHERE user_id = $1 AND flag_name = $2`,
      [userId, flagName]
    );

    const userEnabled = userAccess.rows.length > 0 ? userAccess.rows[0].is_enabled : true;
    const userReason = userAccess.rows.length > 0 ? userAccess.rows[0].disabled_reason : null;
    
    userFlag = {
      enabled: userEnabled,
      reason: userReason,
      level: userAccess.rows.length > 0 ? 'user' : 'default',
    };

    const userKey = CACHE_CONFIG.KEYS.USER_FLAG(userId, flagName);
    await redis.setex(userKey, CACHE_CONFIG.TTL.USER_FLAGS, JSON.stringify(userFlag));
  }

  if (!globalFlag) {
    const globalResult = await db.query(
      `SELECT is_enabled, disabled_reason 
       FROM feature_flags 
       WHERE flag_name = $1`,
      [flagName]
    );

    const globalEnabled = globalResult.rows.length > 0 ? globalResult.rows[0].is_enabled : true;
    const globalReason = globalResult.rows.length > 0 ? globalResult.rows[0].disabled_reason : null;

    globalFlag = {
      enabled: globalEnabled,
      reason: globalReason,
      level: globalResult.rows.length > 0 ? 'global' : 'default',
    };

    const globalKey = CACHE_CONFIG.KEYS.GLOBAL_FLAG(flagName);
    await redis.setex(globalKey, CACHE_CONFIG.TTL.GLOBAL_FLAGS, JSON.stringify(globalFlag));
  }

  return [userFlag, globalFlag];
};

/**
 * Get all feature flags for a user
 * Simple AND logic
 */
const getUserFeatureFlags = async (userId) => {
  const cacheKey = CACHE_CONFIG.KEYS.USER_ALL(userId);

  try {
    const cached = await redis.get(cacheKey);
    if (cached) {
      return JSON.parse(cached);
    }

    const result = await db.query(
      `SELECT 
        ff.flag_name,
        COALESCE(ufa.is_enabled, true) as user_enabled,
        ff.is_enabled as global_enabled,
        COALESCE(ufa.disabled_reason, ff.disabled_reason) as disabled_reason
      FROM feature_flags ff
      LEFT JOIN user_feature_access ufa 
        ON ff.flag_name = ufa.flag_name AND ufa.user_id = $1`,
      [userId]
    );

    const flags = {};
    result.rows.forEach(row => {
      const finalEnabled = row.user_enabled && row.global_enabled;
      flags[row.flag_name] = {
        enabled: finalEnabled,
        reason: finalEnabled ? null : row.disabled_reason,
        level: row.user_enabled ? 'global' : 'user',
      };
    });

    await redis.setex(cacheKey, CACHE_CONFIG.TTL.USER_ALL, JSON.stringify(flags));
    return flags;
  } catch (error) {
    console.error('Error getting user feature flags:', error);
    return {};
  }
};

const invalidateCache = async (options = {}) => {
  const { userId, flagName, global = false } = options;

  try {
    const keys = [];

    if (userId && flagName) {
      keys.push(CACHE_CONFIG.KEYS.USER_FLAG(userId, flagName));
      keys.push(CACHE_CONFIG.KEYS.USER_ALL(userId));
    } else if (userId) {
      keys.push(CACHE_CONFIG.KEYS.USER_ALL(userId));
      
      const pattern = `${redis.options.keyPrefix}flag:user:${userId}:*`;
      const stream = redis.scanStream({ match: pattern, count: 100 });

      stream.on('data', (resultKeys) => {
        if (resultKeys.length) {
          keys.push(...resultKeys.map(key => key.replace(redis.options.keyPrefix, '')));
        }
      });

      await new Promise((resolve) => stream.on('end', resolve));
    } else if (global || flagName) {
      if (flagName) {
        keys.push(CACHE_CONFIG.KEYS.GLOBAL_FLAG(flagName));
      } else {
        keys.push(CACHE_CONFIG.KEYS.GLOBAL_ALL);
      }
    }

    if (keys.length > 0) {
      const chunkSize = 1000;
      for (let i = 0; i < keys.length; i += chunkSize) {
        const chunk = keys.slice(i, i + chunkSize);
        await redis.del(...chunk);
      }
      
      await redis.publish(
        CACHE_CONFIG.CHANNELS.INVALIDATE,
        JSON.stringify(options)
      );
      
      console.log(`🗑️  Invalidated ${keys.length} cache keys`);
    }
  } catch (error) {
    console.error('Cache invalidation error:', error);
  }
};

/**
 * Warm cache by pre-loading all global flags
 * Call this on server startup
 */
const warmCache = async () => {
  try {
    console.log('🔥 Warming feature flags cache...');

    // Fetch all global flags
    const result = await db.query(
      'SELECT flag_name, is_enabled, disabled_reason FROM feature_flags'
    );

    if (result.rows.length === 0) {
      console.log('⚠️  No feature flags found in database');
      return;
    }

    // Cache each global flag
    const promises = result.rows.map(flag => {
      const flagData = {
        enabled: flag.is_enabled,
        reason: flag.disabled_reason,
        level: 'global',
      };
      
      return redis.setex(
        CACHE_CONFIG.KEYS.GLOBAL_FLAG(flag.flag_name),
        CACHE_CONFIG.TTL.GLOBAL_FLAGS,
        JSON.stringify(flagData)
      );
    });

    await Promise.all(promises);

    // Cache the list of all global flags
    const allFlags = {};
    result.rows.forEach(row => {
      allFlags[row.flag_name] = {
        enabled: row.is_enabled,
        reason: row.disabled_reason,
        level: 'global',
      };
    });

    await redis.setex(
      CACHE_CONFIG.KEYS.GLOBAL_ALL,
      CACHE_CONFIG.TTL.GLOBAL_FLAGS,
      JSON.stringify(allFlags)
    );

    console.log(`✅ Cache warmed with ${result.rows.length} global flags`);
  } catch (error) {
    console.error('❌ Cache warming failed:', error);
  }
};

/**
 * Subscribe to cache invalidation events
 * For multi-server setups to keep caches in sync
 */
const subscribeToInvalidations = () => {
  redisSub.subscribe(CACHE_CONFIG.CHANNELS.INVALIDATE, (err, count) => {
    if (err) {
      console.error('Failed to subscribe to invalidations:', err);
    } else {
      console.log(`📡 Subscribed to ${count} invalidation channel(s)`);
    }
  });

  redisSub.on('message', async (channel, message) => {
    if (channel === `${redis.options.keyPrefix}${CACHE_CONFIG.CHANNELS.INVALIDATE}`) {
      try {
        const options = JSON.parse(message);
        console.log('🔄 Received cache invalidation event:', options);
        
        const keys = [];
        
        if (options.userId && options.flagName) {
          keys.push(CACHE_CONFIG.KEYS.USER_FLAG(options.userId, options.flagName));
          keys.push(CACHE_CONFIG.KEYS.USER_ALL(options.userId));
        } else if (options.userId) {
          keys.push(CACHE_CONFIG.KEYS.USER_ALL(options.userId));
        } else if (options.global || options.flagName) {
          if (options.flagName) {
            keys.push(CACHE_CONFIG.KEYS.GLOBAL_FLAG(options.flagName));
          } else {
            keys.push(CACHE_CONFIG.KEYS.GLOBAL_ALL);
          }
        }

        if (keys.length > 0) {
          await redis.del(...keys);
          console.log(`🗑️  Invalidated ${keys.length} cache keys on subscriber`);
        }
      } catch (error) {
        console.error('Error processing invalidation event:', error);
      }
    }
  });
};

subscribeToInvalidations();

module.exports = {
  checkFeatureFlag,
  getUserFeatureFlags,
  invalidateCache,
  warmCache,
  CACHE_CONFIG,
};

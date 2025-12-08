const Redis = require('ioredis');
require('dotenv').config();

/**
 * Redis client for general operations (caching, etc.)
 */
const redis = new Redis({
  host: process.env.REDIS_HOST || 'redis',
  port: parseInt(process.env.REDIS_PORT || '6379', 10),
  password: process.env.REDIS_PASSWORD || undefined,
  db: parseInt(process.env.REDIS_DB || '0', 10),
  keyPrefix: process.env.REDIS_KEY_PREFIX || 'nimons:',
  retryStrategy: (times) => {
    const delay = Math.min(times * 50, 2000);
    return delay;
  },
  maxRetriesPerRequest: 3,
  enableReadyCheck: true,
  lazyConnect: false,
  reconnectOnError: (err) => {
    const targetError = 'READONLY';
    if (err.message.includes(targetError)) {
      // Reconnect on READONLY error
      return true;
    }
    return false;
  },
});

/**
 * Separate Redis client for Pub/Sub operations
 * (Redis requires separate connections for pub/sub)
 */
const redisSub = redis.duplicate();

// Connection event handlers
redis.on('connect', () => {
  console.log('✅ Redis connected successfully');
});

redis.on('ready', () => {
  console.log('✅ Redis is ready to accept commands');
});

redis.on('error', (err) => {
  console.error('❌ Redis error:', err.message);
});

redis.on('close', () => {
  console.log('⚠️  Redis connection closed');
});

redis.on('reconnecting', (delay) => {
  console.log(`🔄 Redis reconnecting in ${delay}ms...`);
});

redisSub.on('connect', () => {
  console.log('✅ Redis Pub/Sub subscriber connected');
});

redisSub.on('error', (err) => {
  console.error('❌ Redis Pub/Sub error:', err.message);
});

/**
 * Graceful shutdown
 */
const closeRedis = async () => {
  console.log('Closing Redis connections...');
  await Promise.all([
    redis.quit(),
    redisSub.quit(),
  ]);
  console.log('✅ Redis connections closed');
};

// Handle process termination
process.on('SIGINT', async () => {
  await closeRedis();
  process.exit(0);
});

process.on('SIGTERM', async () => {
  await closeRedis();
  process.exit(0);
});

module.exports = {
  redis,
  redisSub,
  closeRedis,
};

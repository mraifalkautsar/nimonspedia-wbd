/**
 * Test script for Redis-based PHP session reading
 * Run with: node src/scripts/test-redis-session.js
 */

const { redisRaw } = require('../config/redis');

async function testRedisSession() {
    console.log('=== Redis Session Read Test ===\n');

    try {
        // Test 1: List all PHP sessions
        console.log('📋 Listing all PHP sessions...');
        const keys = await redisRaw.keys('PHPSESSID:*');
        
        if (keys.length === 0) {
            console.log('⚠️  No PHP sessions found in Redis');
            console.log('   Make sure you have logged in via PHP first!\n');
            process.exit(0);
        }

        console.log(`✅ Found ${keys.length} session(s):\n`);

        // Test 2: Read each session
        for (const key of keys) {
            console.log(`\n--- Session: ${key} ---`);
            
            const sessionData = await redisRaw.get(key);
            console.log('Raw data:', sessionData);
            
            // Parse the session
            const userData = parsePHPSession(sessionData);
            console.log('Parsed user:', JSON.stringify(userData, null, 2));
            
            // Check TTL
            const ttl = await redisRaw.ttl(key);
            console.log(`TTL: ${ttl} seconds (${Math.floor(ttl / 60)} minutes)`);
        }

        console.log('\n=== Test Complete ===\n');
        process.exit(0);
    } catch (error) {
        console.error('❌ Test failed:', error);
        process.exit(1);
    }
}

/**
 * Parse PHP session data format
 */
function parsePHPSession(data) {
    const result = {};

    // Split by variable names (format: varname|serialized_data)
    const parts = data.split(/([a-zA-Z_][a-zA-Z0-9_]*)\|/);

    for (let i = 1; i < parts.length; i += 2) {
        const key = parts[i];
        const value = parts[i + 1];

        if (key === 'user') {
            result[key] = parsePHPArray(value);
        }
    }

    return result;
}

/**
 * Parse PHP serialized array
 */
function parsePHPArray(str) {
    const user = {};

    const userIdMatch = str.match(/s:\d+:"user_id";i:(\d+);/);
    if (userIdMatch) {
        user.user_id = parseInt(userIdMatch[1], 10);
    }

    const roleMatch = str.match(/s:\d+:"role";s:\d+:"([^"]+)";/);
    if (roleMatch) {
        user.role = roleMatch[1];
    }

    const emailMatch = str.match(/s:\d+:"email";s:\d+:"([^"]+)";/);
    if (emailMatch) {
        user.email = emailMatch[1];
    }

    const nameMatch = str.match(/s:\d+:"name";s:\d+:"([^"]+)";/);
    if (nameMatch) {
        user.name = nameMatch[1];
    }

    return user;
}

// Run the test
testRedisSession();

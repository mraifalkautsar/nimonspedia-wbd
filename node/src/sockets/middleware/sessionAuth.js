const { redisRaw } = require('../../config/redis');

/**
 * Socket.IO middleware for Redis-based PHP session authentication
 * Reads PHP sessions from Redis and extracts user_id and role
 * PHP stores sessions in Redis with key format: PHPSESSID:{sessionId}
 */
async function sessionAuth(socket, next) {
    try {
        // Extract cookies from handshake
        const cookies = socket.handshake.headers.cookie;

        if (!cookies) {
            return next(new Error('No session cookie provided'));
        }

        // Parse PHP session cookie (format: PHPSESSID=xxx)
        const sessionMatch = cookies.match(/PHPSESSID=([^;]+)/);

        if (!sessionMatch) {
            return next(new Error('Invalid session cookie'));
        }

        const sessionId = sessionMatch[1];

        // Read from Redis (PHP uses custom prefix PHPSESSID:)
        const sessionKey = `PHPSESSID:${sessionId}`;
        let sessionData;
        
        try {
            // Use redisRaw to bypass keyPrefix
            sessionData = await redisRaw.get(sessionKey);
        } catch (error) {
            console.error('Redis session read error:', error);
            return next(new Error('Session read failed'));
        }

        if (!sessionData) {
            return next(new Error('Session not found or expired'));
        }

        // Parse PHP session data
        // PHP session format: user|a:4:{s:7:"user_id";i:1;s:4:"role";s:5:"BUYER";...}
        const userData = parsePHPSession(sessionData);

        if (!userData || !userData.user || !userData.user.user_id || !userData.user.role) {
            return next(new Error('User not logged in'));
        }

        // Attach user data to socket
        socket.data.userId = userData.user.user_id;
        socket.data.role = userData.user.role;
        socket.data.sessionId = sessionId;

        // Update session TTL (30 minutes = 1800 seconds)
        await redisRaw.expire(sessionKey, 1800);

        next();
    } catch (error) {
        console.error('Session authentication error:', error);
        next(new Error('Authentication failed'));
    }
}

/**
 * Parse PHP session data format
 * PHP serializes session data in a custom format
 * Example: user|a:4:{s:7:"user_id";i:1;s:4:"role";s:5:"BUYER";...}
 */
function parsePHPSession(data) {
    const result = {};

    // Split by variable names (format: varname|serialized_data)
    const parts = data.split(/([a-zA-Z_][a-zA-Z0-9_]*)\|/);

    for (let i = 1; i < parts.length; i += 2) {
        const key = parts[i];
        const value = parts[i + 1];

        if (key === 'user') {
            // Parse the user array
            // Format: a:4:{s:7:"user_id";i:1;s:4:"role";s:5:"BUYER";...}
            result[key] = parsePHPArray(value);
        }
    }

    return result;
}

/**
 * Parse PHP serialized array
 * Extracts user_id, role, email, and name from PHP array format
 */
function parsePHPArray(str) {
    const user = {};

    // Extract user_id (format: s:7:"user_id";i:123;)
    const userIdMatch = str.match(/s:\d+:"user_id";i:(\d+);/);
    if (userIdMatch) {
        user.user_id = parseInt(userIdMatch[1], 10);
    }

    // Extract role (format: s:4:"role";s:5:"BUYER";)
    const roleMatch = str.match(/s:\d+:"role";s:\d+:"([^"]+)";/);
    if (roleMatch) {
        user.role = roleMatch[1];
    }

    // Extract email (format: s:5:"email";s:15:"user@email.com";)
    const emailMatch = str.match(/s:\d+:"email";s:\d+:"([^"]+)";/);
    if (emailMatch) {
        user.email = emailMatch[1];
    }

    // Extract name (format: s:4:"name";s:10:"John Smith";)
    const nameMatch = str.match(/s:\d+:"name";s:\d+:"([^"]+)";/);
    if (nameMatch) {
        user.name = nameMatch[1];
    }

    return user;
}

module.exports = sessionAuth;

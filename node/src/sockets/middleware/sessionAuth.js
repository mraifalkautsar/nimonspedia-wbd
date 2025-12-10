const { redisRaw } = require('../../config/redis');
const { getSessionById, parsePHPSession } = require('../../utils/phpSession');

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
            socket.data.userId = null;
            socket.data.role = 'GUEST';
            socket.data.sessionId = null;
            return next();
        }

        // Parse PHP session cookie (format: PHPSESSID=xxx)
        const sessionMatch = cookies.match(/PHPSESSID=([^;]+)/);

        if (!sessionMatch) {
            socket.data.userId = null;
            socket.data.role = 'GUEST';
            socket.data.sessionId = null;
            return next();
        }

        const sessionId = sessionMatch[1];

        // Read from Redis (PHP uses custom prefix PHPSESSID:)
        const sessionKey = `PHPSESSID:${sessionId}`;
        let sessionData;
        try {
            sessionData = await getSessionById(sessionId);
        } catch (error) {
            console.error('Redis session read error:', error);
            socket.data.userId = null;
            socket.data.role = 'GUEST';
            socket.data.sessionId = null;
            return next();
        }

        if (!sessionData) {
            socket.data.userId = null;
            socket.data.role = 'GUEST';
            socket.data.sessionId = null;
            return next();
        }

        // Parse PHP session data using shared helper
        const parsed = parsePHPSession(sessionData);
        if (!parsed || !parsed.user || !parsed.user.user_id || !parsed.user.role) {
            socket.data.userId = null;
            socket.data.role = 'GUEST';
            socket.data.sessionId = null;
            return next();
        }

        // Attach user data to socket
        socket.data.userId = parsed.user.user_id;
        socket.data.role = parsed.user.role;
        socket.data.sessionId = sessionId;

        // Update session TTL (30 minutes = 1800 seconds)
        try { await redisRaw.expire(sessionKey, 1800); } catch (e) { /* ignore */ }

        next();
    } catch (error) {
        console.error('Session authentication error:', error);
        socket.data.userId = null;
        socket.data.role = 'GUEST';
        socket.data.sessionId = null;
        next();
    }
}

// Parsing is delegated to `node/src/utils/phpSession.js`

module.exports = sessionAuth;

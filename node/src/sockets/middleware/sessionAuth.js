const fs = require('fs').promises;
const path = require('path');

/**
 * Socket.IO middleware for PHP session authentication
 * Reads PHP file-based sessions and extracts user_id and role
 * PHP stores sessions in: /var/lib/php/sessions/sess_{sessionId}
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

        // Read PHP session file
        // Default PHP session path in Docker: /var/lib/php/sessions/
        const sessionPath = path.join('/var/lib/php/sessions', `sess_${sessionId}`);

        let sessionData;
        try {
            sessionData = await fs.readFile(sessionPath, 'utf8');
        } catch (error) {
            if (error.code === 'ENOENT') {
                return next(new Error('Session not found or expired'));
            }
            throw error;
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
 * Extracts user_id and role from PHP array format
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

    return user;
}

module.exports = sessionAuth;

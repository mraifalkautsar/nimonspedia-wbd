const express = require('express');
const router = express.Router();
const { redisRaw } = require('../config/redis');

/**
 * Parse PHP session data format into an object.
 * This is a lightweight parser tailored to extract common keys
 * (user -> array with user_id, role, email, name) from PHP session strings.
 */
function parsePHPSession(data) {
    const result = {};

    if (!data || typeof data !== 'string') return result;

    // Split by variable name patterns: varname|serialized_data
    const parts = data.split(/([a-zA-Z_][a-zA-Z0-9_]*)\|/);

    for (let i = 1; i < parts.length; i += 2) {
        const name = parts[i];
        const value = parts[i + 1] || '';

        if (value.startsWith('a:') || value.startsWith('O:') || value.startsWith('s:')) {
            // Try to extract typical user array blob
            result[name] = parsePHPArray(value);
        } else {
            // Fallback: store raw string
            result[name] = value;
        }
    }

    return result;
}

function parsePHPArray(str) {
    const obj = {};
    if (!str) return obj;

    // user_id: look for patterns like s:7:"user_id";i:123;
    const userIdMatch = str.match(/s:\d+:"user_id";i:(\d+);/);
    if (userIdMatch) obj.user_id = parseInt(userIdMatch[1], 10);

    const roleMatch = str.match(/s:\d+:"role";s:\d+:"([^"]+)";/);
    if (roleMatch) obj.role = roleMatch[1];

    const emailMatch = str.match(/s:\d+:"email";s:\d+:"([^"]+)";/);
    if (emailMatch) obj.email = emailMatch[1];

    const nameMatch = str.match(/s:\d+:"name";s:\d+:"([^"]+)";/);
    if (nameMatch) obj.name = nameMatch[1];

    return obj;
}

// GET /session/check
router.get('/check', async (req, res) => {
    try {
        const cookies = req.headers.cookie;
        if (!cookies) {
            return res.status(400).json({ success: false, error: 'No cookies sent' });
        }

        const sessionMatch = cookies.match(/PHPSESSID=([^;\s]+)/);
        if (!sessionMatch) {
            return res.status(400).json({ success: false, error: 'PHPSESSID cookie not found' });
        }

        const sessionId = sessionMatch[1];
        const key = `PHPSESSID:${sessionId}`;

        const data = await redisRaw.get(key);
        if (!data) {
            return res.status(404).json({ success: false, error: 'Session not found in Redis', sessionKey: key });
        }

        const parsed = parsePHPSession(data);

        return res.json({ success: true, sessionKey: key, raw: data, parsed });
    } catch (err) {
        console.error('Session check error:', err);
        return res.status(500).json({ success: false, error: err.message });
    }
});

module.exports = router;

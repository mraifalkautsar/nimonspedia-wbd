const jwt = require('jsonwebtoken');

/**
 * JWT Authentication Middleware for HTTP REST API
 * Verifies JWT token from Authorization header
 */
function verifyToken(req, res, next) {
    try {
        // Get token from header: "Authorization: Bearer <token>"
        const authHeader = req.headers['authorization'];
        
        if (!authHeader) {
            return res.status(401).json({
                status: 'error',
                message: 'No authorization header provided'
            });
        }

        const token = authHeader.split(' ')[1]; // Extract token after "Bearer "
        
        if (!token) {
            return res.status(401).json({
                status: 'error',
                message: 'No token provided'
            });
        }

        // Verify token
        const decoded = jwt.verify(token, process.env.JWT_SECRET || 'your-secret-key');
        
        // Attach user data to request object
        req.user = {
            user_id: decoded.user_id,
            email: decoded.email,
            role: decoded.role
        };

        next();
    } catch (error) {
        if (error.name === 'TokenExpiredError') {
            return res.status(401).json({
                status: 'error',
                message: 'Token expired'
            });
        }
        
        if (error.name === 'JsonWebTokenError') {
            return res.status(401).json({
                status: 'error',
                message: 'Invalid token'
            });
        }

        return res.status(500).json({
            status: 'error',
            message: 'Authentication failed'
        });
    }
}

/**
 * Optional: Role-based authorization
 */
function requireRole(...allowedRoles) {
    return (req, res, next) => {
        if (!req.user) {
            return res.status(401).json({
                status: 'error',
                message: 'Unauthorized'
            });
        }

        if (!allowedRoles.includes(req.user.role)) {
            return res.status(403).json({
                status: 'error',
                message: 'Forbidden - Insufficient permissions'
            });
        }

        next();
    };
}

module.exports = { verifyToken, requireRole };
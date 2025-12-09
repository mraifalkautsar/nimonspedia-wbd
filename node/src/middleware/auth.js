const { verifyAccessToken } = require('../utils/jwt');

/**
 * Middleware untuk User Biasa (Buyer/Seller)
 */
const verifyToken = (req, res, next) => {
  if (process.env.SKIP_AUTH === 'true') {
    req.user = {
      user_id: 1,
      email: 'admin@dev.local',
      role: 'ADMIN',
      name: 'Dev Admin',
    };
    return next();
  }

  try {
    const authHeader = req.headers.authorization;
    
    if (!authHeader || !authHeader.startsWith('Bearer ')) {
      return res.status(401).json({
        success: false,
        error: 'No token provided',
      });
    }

    const token = authHeader.substring(7); 
    const decoded = verifyAccessToken(token); 
    
    req.user = decoded;
    next();

  } catch (error) {
    return res.status(401).json({
      success: false,
      error: 'Invalid or expired token',
    });
  }
};

const authenticateAdmin = async (req, res, next) => {
  if (process.env.SKIP_AUTH === 'true') {
    req.user = { user_id: 1, email: 'admin@dev.local', role: 'ADMIN', name: 'Dev Admin' };
    return next();
  }

  try {
    const authHeader = req.headers.authorization;
    
    if (!authHeader || !authHeader.startsWith('Bearer ')) {
      return res.status(401).json({ success: false, error: 'No token provided' });
    }

    const token = authHeader.substring(7);
    const decoded = verifyAccessToken(token);
    
    if (decoded.role !== 'ADMIN') {
      return res.status(403).json({ success: false, error: 'Access denied. Admin role required.' });
    }

    req.user = decoded;
    next();
  } catch (error) {
    return res.status(401).json({ success: false, error: error.message || 'Invalid token' });
  }
};

module.exports = {
  verifyToken,      
  authenticateAdmin,
};
const bcrypt = require('bcryptjs');
const db = require('../config/database');
const { 
  generateAccessToken, 
  verifyAccessToken
} = require('../utils/jwt');

/**
 * Admin login
 * POST /admin/auth/login
 */
const login = async (req, res) => {
  try {
    console.log("Login Request Body:", req.body);
    const { email, password } = req.body;

    // Validate input
    if (!email || !password) {
      return res.status(400).json({
        success: false,
        error: 'Email and password are required',
      });
    }

    // Find admin user
    const result = await db.query(
      'SELECT user_id, email, password, role, name FROM users WHERE email = $1 AND role = $2',
      [email, 'ADMIN']
    );

    if (result.rows.length === 0) {
      return res.status(401).json({
        success: false,
        error: 'Invalid credentials',
      });
    }

    const user = result.rows[0];

    // Verify password
    const isValidPassword = await bcrypt.compare(password, user.password);
    if (!isValidPassword) {
      return res.status(401).json({
        success: false,
        error: 'Invalid credentials',
      });
    }

    console.log("Password Validity:", isValidPassword)

    // Generate tokens
    const payload = {
      user_id: user.user_id,
      email: user.email,
      role: user.role,
      name: user.name,
    };

    const accessToken = generateAccessToken(payload);

    res.json({
      success: true,
      data: {
        accessToken,
        user: {
          user_id: user.user_id,
          email: user.email,
          name: user.name,
          role: user.role,
        },
      },
    });
  } catch (error) {
    console.error('Login error:', error);
    res.status(500).json({
      success: false,
      error: 'Login failed',
    });
  }
};

// Note: refresh token flow removed; tokens expire and require re-login.

/**
 * Logout
 * POST /admin/auth/logout
 */
const logout = async (req, res) => {
  // With refresh tokens removed, logout is client-side: clear stored token.
  return res.json({ success: true, message: 'Logged out (client should clear token)' });
};

module.exports = {
  login,
  logout,
};

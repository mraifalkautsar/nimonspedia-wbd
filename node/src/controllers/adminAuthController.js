const bcrypt = require('bcryptjs');
const db = require('../config/database');
const { 
  generateAccessToken, 
  generateRefreshToken, 
  verifyRefreshToken,
  hashToken 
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
    const refreshToken = generateRefreshToken({ user_id: user.user_id });
    
    console.log("Access Token:", accessToken)
    console.log("Refresh Token:", refreshToken)

    // Store refresh token hash in database
    const tokenHash = hashToken(refreshToken);
    const expiresAt = new Date(Date.now() + 7 * 24 * 60 * 60 * 1000); // 7 days

    await db.query(
      'INSERT INTO refresh_tokens (user_id, token_hash, expires_at) VALUES ($1, $2, $3)',
      [user.user_id, tokenHash, expiresAt]
    );

    // Clean up old expired tokens
    await db.query(
      'DELETE FROM refresh_tokens WHERE user_id = $1 AND expires_at < NOW()',
      [user.user_id]
    );

    res.json({
      success: true,
      data: {
        accessToken,
        refreshToken,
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

/**
 * Refresh access token
 * POST /admin/auth/refresh
 */
const refresh = async (req, res) => {
  try {
    const { refreshToken } = req.body;

    if (!refreshToken) {
      return res.status(400).json({
        success: false,
        error: 'Refresh token is required',
      });
    }

    // Verify refresh token
    let decoded;
    try {
      decoded = verifyRefreshToken(refreshToken);
    } catch (error) {
      return res.status(401).json({
        success: false,
        error: 'Invalid or expired refresh token',
      });
    }

    // Check if token exists in database and is not revoked
    const tokenHash = hashToken(refreshToken);
    const tokenResult = await db.query(
      `SELECT rt.*, u.email, u.role, u.name 
       FROM refresh_tokens rt
       JOIN users u ON rt.user_id = u.user_id
       WHERE rt.token_hash = $1 
         AND rt.revoked_at IS NULL 
         AND rt.expires_at > NOW()`,
      [tokenHash]
    );

    if (tokenResult.rows.length === 0) {
      return res.status(401).json({
        success: false,
        error: 'Invalid refresh token',
      });
    }

    const tokenData = tokenResult.rows[0];

    // Generate new access token
    const payload = {
      user_id: tokenData.user_id,
      email: tokenData.email,
      role: tokenData.role,
      name: tokenData.name,
    };

    const accessToken = generateAccessToken(payload);

    res.json({
      success: true,
      data: {
        accessToken,
      },
    });
  } catch (error) {
    console.error('Token refresh error:', error);
    res.status(500).json({
      success: false,
      error: 'Token refresh failed',
    });
  }
};

/**
 * Logout
 * POST /admin/auth/logout
 */
const logout = async (req, res) => {
  try {
    const { refreshToken } = req.body;

    if (!refreshToken) {
      return res.status(400).json({
        success: false,
        error: 'Refresh token is required',
      });
    }

    const tokenHash = hashToken(refreshToken);
    await db.query(
      'UPDATE refresh_tokens SET revoked_at = NOW() WHERE token_hash = $1',
      [tokenHash]
    );

    res.json({
      success: true,
      message: 'Logged out successfully',
    });
  } catch (error) {
    console.error('Logout error:', error);
    res.status(500).json({
      success: false,
      error: 'Logout failed',
    });
  }
};

module.exports = {
  login,
  refresh,
  logout,
};

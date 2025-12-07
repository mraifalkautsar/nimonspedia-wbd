const express = require('express');
const helmet = require('helmet');
const cors = require('cors');
const morgan = require('morgan');
require('dotenv').config();

const app = express();

// Security middleware
app.use(helmet());

// CORS configuration
app.use(cors({
  origin: process.env.CORS_ORIGIN || '*',
  credentials: true,
}));

// Request logging
app.use(morgan('dev'));

// Body parsing middleware
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Import routes
const healthRoutes = require('./routes/health');
const adminAuthRoutes = require('./routes/adminAuth');
const adminUsersRoutes = require('./routes/adminUsers');
const adminFlagsRoutes = require('./routes/adminFlags');
const adminCacheRoutes = require('./routes/adminCache');
const featureFlagsRoutes = require('./routes/featureFlags');

// Mount routes
app.use('/api/health', healthRoutes);
app.use('/api/admin/auth', adminAuthRoutes);
app.use('/api/admin/users', adminUsersRoutes);
app.use('/api/admin/flags', adminFlagsRoutes);
app.use('/api/admin/cache', adminCacheRoutes);
app.use('/api/feature-flags', featureFlagsRoutes);

// Root endpoint
app.get('/api', (req, res) => {
  res.json({
    message: 'Nimonspedia Node.js API',
    version: process.env.API_VERSION || 'v1',
    endpoints: {
      health: '/api/health',
      admin: {
        auth: '/api/admin/auth',
        users: '/api/admin/users',
        flags: '/api/admin/flags',
        cache: '/api/admin/cache',
      },
    },
  });
});

// 404 handler
app.use((req, res) => {
  res.status(404).json({
    success: false,
    error: 'Endpoint not found',
    path: req.path,
  });
});

// Error handling middleware
app.use((err, req, res, next) => {
  console.error('Error:', err);
  
  res.status(err.status || 500).json({
    success: false,
    error: err.message || 'Internal server error',
    ...(process.env.NODE_ENV === 'development' && { stack: err.stack }),
  });
});

module.exports = app;

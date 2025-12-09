const express = require('express');
const helmet = require('helmet');
const cors = require('cors');
const morgan = require('morgan');
const chatRoutes = require('./routes/chat');
require('dotenv').config();

const app = express();

// Trust proxy - required when behind nginx/reverse proxy
app.set('trust proxy', 1);

// Security middleware
app.use(helmet());

// CORS configuration
app.use(cors({
  origin: [process.env.CORS_ORIGIN, 'http://localhost:5173'] || '*',
  credentials: true,
}));

// Request logging
app.use(morgan('dev'));

// Body parsing middleware
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Import routes (IMPORT DULU ROUTE KALIAN DI SINI)
const healthRoutes = require('./routes/health');
const adminAuthRoutes = require('./routes/adminAuth');
const adminUsersRoutes = require('./routes/adminUsers');
const adminFlagsRoutes = require('./routes/adminFlags');
const adminCacheRoutes = require('./routes/adminCache');
const featureFlagsRoutes = require('./routes/featureFlags');
const sessionCheckRoutes = require('./routes/sessionCheck');
const paymentRoutes = require('./routes/paymentRoutes');

// Mount routes (MOUNT DI SINI SETELAH ITU)
app.use('/health', healthRoutes);
app.use('/admin/auth', adminAuthRoutes);
app.use('/admin/users', adminUsersRoutes);
app.use('/admin/flags', adminFlagsRoutes);
app.use('/admin/cache', adminCacheRoutes);
app.use('/feature-flags', featureFlagsRoutes);
app.use('/api/chat', chatRoutes);
app.use('/api/payment', paymentRoutes);
// Lightweight session check endpoint for validating PHP sessions stored in Redis
app.use('/session', sessionCheckRoutes);

// Root endpoint (buat dapetin metadata)
app.get('/api', (req, res) => {
  res.json({
    message: 'Nimonspedia Node.js API',
    version: process.env.API_VERSION || 'v1',
    endpoints: {
      health: '/health',
      admin: {
        auth: '/admin/auth',
        users: '/admin/users',
        flags: '/admin/flags',
        cache: '/admin/cache',
        chat: '/api/chat',
        payment: '/api/payment',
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

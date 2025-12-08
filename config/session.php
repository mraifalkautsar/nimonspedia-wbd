<?php

/**
 * Redis-based session configuration
 * This file initializes the Redis session handler for sharing sessions between PHP and Node.js
 */

// Load the RedisSessionHandler class
require_once __DIR__ . '/../src/core/RedisSessionHandler.php';

use Core\RedisSessionHandler;

// Get Redis configuration from environment
$redisHost = getenv('REDIS_HOST') ?: 'redis';
$redisPort = (int)(getenv('REDIS_PORT') ?: 6379);

// Create Redis session handler
// TTL: 1800 seconds (30 minutes)
// Prefix: 'PHPSESSID:' - matches what Node.js expects
$sessionHandler = new RedisSessionHandler(
    host: $redisHost,
    port: $redisPort,
    ttl: 1800,
    prefix: 'PHPSESSID:'
);

// Register the session handler
// The second parameter (true) ensures that session_write_close() is called on shutdown
session_set_save_handler($sessionHandler, true);

// Configure session parameters
ini_set('session.gc_maxlifetime', '1800'); // 30 minutes
ini_set('session.cookie_lifetime', '0'); // Until browser closes
ini_set('session.cookie_httponly', '1'); // Prevent JavaScript access
ini_set('session.cookie_samesite', 'Lax'); // CSRF protection

// Set session name (optional, but good practice)
session_name('PHPSESSID');

// Configure session cookie parameters
session_set_cookie_params([
    'lifetime' => 0, // Session cookie (expires when browser closes)
    'path' => '/',
    'domain' => '',
    'secure' => false, // Set to true if using HTTPS
    'httponly' => true, // Prevent JavaScript access
    'samesite' => 'Lax', // CSRF protection
]);

// Optional: Add error handler for session errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && strpos($error['message'], 'session') !== false) {
        error_log("Session error: " . $error['message']);
    }
});

// Note: session_start() should be called in index.php or wherever needed
// This file only configures the handler

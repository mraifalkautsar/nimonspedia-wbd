<?php
/**
 * Simple web-based Redis session test
 * Visit this page to test session functionality in browser context
 */

require_once __DIR__ . '/../config/session.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$sessionId = session_id();

// Handle actions
$action = $_GET['action'] ?? 'view';

if ($action === 'set') {
    $_SESSION['test_counter'] = ($_SESSION['test_counter'] ?? 0) + 1;
    $_SESSION['last_visit'] = date('Y-m-d H:i:s');
    $_SESSION['user'] = [
        'user_id' => rand(100, 999),
        'role' => 'BUYER',
        'email' => 'test@example.com',
        'name' => 'Web Test User'
    ];
    $message = "✓ Session data updated!";
} elseif ($action === 'clear') {
    session_destroy();
    session_start();
    $sessionId = session_id();
    $message = "✓ Session cleared!";
}

// Get Redis stats
try {
    $redis = new Redis();
    $redis->connect(getenv('REDIS_HOST') ?: 'redis', (int)(getenv('REDIS_PORT') ?: 6379));
    
    $sessionKey = 'PHPSESSID:' . $sessionId;
    $exists = $redis->exists($sessionKey);
    $ttl = $exists ? $redis->ttl($sessionKey) : -1;
    $allKeys = $redis->keys('PHPSESSID:*');
    
    $redis->close();
} catch (Exception $e) {
    $exists = false;
    $ttl = -1;
    $allKeys = [];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redis Session Test</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        h1 { color: #333; margin-top: 0; }
        h2 { color: #666; font-size: 18px; border-bottom: 2px solid #0ea5a0; padding-bottom: 10px; }
        .info { 
            background: #e3f2fd; 
            padding: 15px; 
            border-radius: 5px; 
            margin: 15px 0;
            border-left: 4px solid #2196F3;
        }
        .success { 
            background: #e8f5e9; 
            padding: 15px; 
            border-radius: 5px; 
            margin: 15px 0;
            border-left: 4px solid #4CAF50;
        }
        .data {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            white-space: pre-wrap;
            margin: 10px 0;
        }
        .actions {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }
        button, a.button {
            background: #0ea5a0;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        button:hover, a.button:hover {
            background: #0c8984;
        }
        .button-secondary {
            background: #666;
        }
        .button-secondary:hover {
            background: #555;
        }
        .stat {
            display: inline-block;
            background: #fff3e0;
            padding: 8px 12px;
            border-radius: 4px;
            margin: 5px;
            border-left: 3px solid #ff9800;
        }
        .stat strong { color: #e65100; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🔴 Redis Session Test</h1>
        
        <?php if (isset($message)): ?>
            <div class="success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <div class="info">
            <strong>Session ID:</strong> <?= htmlspecialchars($sessionId) ?><br>
            <strong>Session exists in Redis:</strong> <?= $exists ? '✓ Yes' : '✗ No' ?><br>
            <strong>TTL:</strong> <?= $ttl > 0 ? $ttl . ' seconds (~' . round($ttl/60) . ' minutes)' : 'N/A' ?><br>
            <strong>Total sessions in Redis:</strong> <?= count($allKeys) ?>
        </div>
        
        <div class="actions">
            <a href="?action=set" class="button">Update Session</a>
            <a href="?action=clear" class="button button-secondary">Clear Session</a>
            <a href="?" class="button button-secondary">Refresh</a>
        </div>
    </div>
    
    <div class="card">
        <h2>Session Data ($_SESSION)</h2>
        <?php if (empty($_SESSION)): ?>
            <p><em>No session data. Click "Update Session" to create some.</em></p>
        <?php else: ?>
            <div class="data"><?= print_r($_SESSION, true) ?></div>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <h2>Redis Statistics</h2>
        <div class="stat">
            <strong>Active Sessions:</strong> <?= count($allKeys) ?>
        </div>
        <div class="stat">
            <strong>Current Session TTL:</strong> <?= $ttl > 0 ? $ttl . 's' : 'N/A' ?>
        </div>
        <div class="stat">
            <strong>Session Counter:</strong> <?= $_SESSION['test_counter'] ?? 0 ?>
        </div>
    </div>
    
    <div class="card">
        <h2>Manual Verification</h2>
        <p>You can verify the session in Redis using:</p>
        <div class="data">docker exec -it nimonspedia-redis redis-cli

# List all sessions
> KEYS PHPSESSID:*

# Get this session
> GET PHPSESSID:<?= $sessionId ?>

# Check TTL
> TTL PHPSESSID:<?= $sessionId ?></div>
    </div>
</body>
</html>

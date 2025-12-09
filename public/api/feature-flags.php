<?php
require_once __DIR__ . '/../../src/core/FeatureFlags.php';

use Core\FeatureFlags;

header('Content-Type: application/json');

// Start session to get user_id
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'error' => 'Authentication required'
    ]);
    exit;
}

try {
    $userId = $_SESSION['user_id'];
    $flags = FeatureFlags::getUserFeatureFlags($userId);

    echo json_encode([
        'success' => true,
        'data' => [
            'flags' => $flags
        ]
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch feature flags'
    ]);
}

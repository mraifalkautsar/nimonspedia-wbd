<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// HANYA izinkan request dengan header khusus
$xhrHeader = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';

if ($xhrHeader !== 'XMLHttpRequest') {
    // Pura-pura endpointnya nggak ada
    http_response_code(404);
    exit;
}

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthenticated']);
    exit;
}

echo json_encode($_SESSION['user']);
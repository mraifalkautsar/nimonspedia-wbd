<?php
declare(strict_types=1);

$host = getenv("DB_HOST") ?: "db";
$db = getenv("DB_NAME") ?: "nimonspedia_db";
$user = getenv("DB_USER") ?: "nimons_user";
$pass = getenv("DB_PASSWORD") ?: "nimons_password";
$port = getenv("DB_PORT") ?: "5432";

$dsn = "pgsql:host={$host};port={$port};dbname={$db};";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Log the actual error to the container's error log
    error_log("DB connection failed: " . $e->getMessage());
    // Show a generic message to the user and halt execution
    http_response_code(503); // Service Unavailable
    die("Service is currently unavailable. Please try again later.");
}

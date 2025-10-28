<?php
namespace Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    // Prevent instantiation
    private function __construct() {}

    /**
     * Return the shared PDO instance, creating it lazily.
     *
     * @return PDO
     * @throws PDOException
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $host = getenv('DB_HOST') ?: 'db';
            $db   = getenv('DB_NAME') ?: 'nimonspedia_db';
            $user = getenv('DB_USER') ?: 'nimons_user';
            $pass = getenv('DB_PASSWORD') ?: 'nimons_password';
            $port = getenv('DB_PORT') ?: '5432';

            $dsn = "pgsql:host={$host};port={$port};dbname={$db};";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            self::$instance = new PDO($dsn, $user, $pass, $options);
        }

        return self::$instance;
    }

    /**
     * Replace the internal PDO instance (useful for tests).
     */
    public static function setInstance(PDO $pdo): void
    {
        self::$instance = $pdo;
    }

    /**
     * Close connection (clear instance). Mostly useful for tests.
     */
    public static function close(): void
    {
        self::$instance = null;
    }
}

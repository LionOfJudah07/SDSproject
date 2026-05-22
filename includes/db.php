<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

final class Database {
    private static ?PDO $instance = null;
    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
            $port = (int)($_ENV['DB_PORT'] ?? 3306);
            $db   = $_ENV['DB_NAME'] ?? 'sds_db';
            $user = $_ENV['DB_USER'] ?? 'root';
            $pass = $_ENV['DB_PASS'] ?? 'root';
            $dsn  = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
            
            $opt = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false,
            ];

            try {
                self::$instance = new PDO($dsn, $user, $pass, $opt);
            } catch (PDOException $e) {
                error_log("DB_CONN_FATAL: " . $e->getMessage());
                http_response_code(503);
                die(json_encode(['error' => 'Database service unavailable']));
            }
        }
        return self::$instance;
    }
}
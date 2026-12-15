<?php
/**
 * Database connection (PDO) for the Book Management System.
 *
 * Usage in any page or class:
 *   require_once __DIR__ . '/../config/db.php';
 *   $pdo = Database::getConnection();
 *
 * Settings come from the environment (.env through docker-compose).
 * Inside Docker the host is the service name 'db', NOT localhost.
 */

declare(strict_types=1);

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $host = getenv('DB_HOST') ?: 'db';
            $port = getenv('DB_PORT') ?: '3306';
            $name = getenv('DB_NAME') ?: 'book_management';
            $user = getenv('DB_USER') ?: 'book_user';
            $pass = getenv('DB_PASSWORD') ?: '';

            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

            try {
                self::$connection = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw on SQL errors
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // rows as ['column' => value]
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // real prepared statements
                ]);
            } catch (PDOException $e) {
                // Log the real error for us; show a safe message to the user
                error_log('Database connection failed: ' . $e->getMessage());
                http_response_code(500);
                exit('Database connection failed. Please try again later.');
            }
        }

        return self::$connection;
    }
}

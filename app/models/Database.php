<?php

namespace Classes\Models;

use PDO;
use PDOException;

class Database
{
    private static string $host = 'localhost';
    private static string $user = 'root';
    private static string $pass = '';
    private static string $db   = 'mydatabase';

    private static ?PDO $connection = null;

    /**
     * connect + create db + create tables
     */
    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        try {
            // connect without DB
            $pdo = new PDO(
                "mysql:host=" . self::$host,
                self::$user,
                self::$pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            // create DB
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . self::$db . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            // connect WITH DB
            self::$connection = new PDO(
                "mysql:host=" . self::$host . ";dbname=" . self::$db . ";charset=utf8mb4",
                self::$user,
                self::$pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            // create tables
            self::createTables();

            return self::$connection;

        } catch (PDOException $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }

    /**
     * create the table
     */
    private static function createTables(): void
    {
        $pdo = self::$connection;

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                login VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL
            );
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS articles (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                content TEXT NOT NULL,
                created_at DATETIME
            );
        ");
    }
    /**
     * INSERT
     */
    public static function query(string $sql, array $params = []): int|bool
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare($sql);

        $stmt->execute($params);

        // Insert: return last ID
        $lastId = $pdo->lastInsertId();
        if ($lastId) {
            return (int)$lastId;
        }

        return $stmt->rowCount() >= 0;
    }

    /**
     * SELECT many rows
     */
    public static function select(string $sql, array $params = []): array
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare($sql);

        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * SELECT one row
     */
    public static function selectOne(string $sql, array $params = []): ?array
    {
        $rows = self::select($sql, $params);
        return $rows[0] ?? null;
    }
}

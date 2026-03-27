<?php

declare(strict_types=1);

namespace Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $connection = null;

    /**
     * Get the database connection instance (singleton).
     *
     * @return PDO
     * @throws \RuntimeException If connection fails
     */
    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $config = require __DIR__ . '/../config/config.php';
        $db = $config['database'] ?? [];

        $driver = $db['driver'] ?? 'mysql';

        if ($driver === 'sqlite') {
            $dsn = 'sqlite:' . ($db['database'] ?? ':memory:');
            $username = null;
            $password = null;
        } else {
            $dsn = sprintf(
                '%s:host=%s;port=%d;dbname=%s;charset=%s',
                $driver,
                $db['host'] ?? '127.0.0.1',
                $db['port'] ?? 3306,
                $db['database'] ?? '',
                $db['charset'] ?? 'utf8mb4'
            );
            $username = (string)($db['username'] ?? '');
            $password = (string)($db['password'] ?? '');
        }

        try {
            self::$connection = new PDO(
                $dsn,
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            throw new \RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
        }

        return self::$connection;
    }

    /**
     * Close the database connection.
     */
    public static function disconnect(): void
    {
        self::$connection = null;
    }

    /**
     * Begin a transaction.
     */
    public static function beginTransaction(): bool
    {
        return self::connection()->beginTransaction();
    }

    /**
     * Commit the current transaction.
     */
    public static function commit(): bool
    {
        return self::connection()->commit();
    }

    /**
     * Roll back the current transaction.
     */
    public static function rollback(): bool
    {
        return self::connection()->rollBack();
    }
}

<?php

declare(strict_types=1);

namespace Core;

use PDO;

abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';

    /**
     * Get the database connection.
     */
    protected static function db(): PDO
    {
        return Database::connection();
    }

    /**
     * Find a record by primary key.
     *
     * @param int|string $id
     * @return array|null
     */
    public static function find(int|string $id): ?array
    {
        $table = static::$table;
        $pk = static::$primaryKey;

        $stmt = self::db()->prepare("SELECT * FROM {$table} WHERE {$pk} = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Get all records.
     *
     * @return array
     */
    public static function all(): array
    {
        $table = static::$table;
        $stmt = self::db()->query("SELECT * FROM {$table}");
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Find records by a specific column value.
     *
     * @param string $column
     * @param mixed $value
     * @return array
     */
    public static function where(string $column, mixed $value): array
    {
        $table = static::$table;
        $stmt = self::db()->prepare("SELECT * FROM {$table} WHERE {$column} = :value");
        $stmt->execute(['value' => $value]);
        return $stmt->fetchAll() ?: [];
    }

    /**
     * Find a single record by column value.
     *
     * @param string $column
     * @param mixed $value
     * @return array|null
     */
    public static function findBy(string $column, mixed $value): ?array
    {
        $table = static::$table;
        $stmt = self::db()->prepare("SELECT * FROM {$table} WHERE {$column} = :value LIMIT 1");
        $stmt->execute(['value' => $value]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Insert a new record.
     *
     * @param array $data Column => value pairs
     * @return int|string Last insert ID
     */
    public static function create(array $data): int|string
    {
        $table = static::$table;
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $stmt = self::db()->prepare($sql);
        $stmt->execute($data);

        return self::db()->lastInsertId();
    }

    /**
     * Update a record by primary key.
     *
     * @param int|string $id
     * @param array $data Column => value pairs
     * @return bool
     */
    public static function update(int|string $id, array $data): bool
    {
        $table = static::$table;
        $pk = static::$primaryKey;

        $setClause = [];
        foreach (array_keys($data) as $column) {
            $setClause[] = "{$column} = :{$column}";
        }
        $setClauseStr = implode(', ', $setClause);

        $data[$pk] = $id;

        $sql = "UPDATE {$table} SET {$setClauseStr} WHERE {$pk} = :{$pk}";
        $stmt = self::db()->prepare($sql);

        return $stmt->execute($data);
    }

    /**
     * Delete a record by primary key.
     *
     * @param int|string $id
     * @return bool
     */
    public static function delete(int|string $id): bool
    {
        $table = static::$table;
        $pk = static::$primaryKey;

        $stmt = self::db()->prepare("DELETE FROM {$table} WHERE {$pk} = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Count all records.
     *
     * @return int
     */
    public static function count(): int
    {
        $table = static::$table;
        $stmt = self::db()->query("SELECT COUNT(*) as count FROM {$table}");
        return (int)($stmt->fetch()['count'] ?? 0);
    }
}

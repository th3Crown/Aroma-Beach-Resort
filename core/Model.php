<?php
namespace Core;

abstract class Model
{
    protected static string $table;
    protected static string $primaryKey = 'id';

    public static function find(int $id): ?array
    {
        return Database::query('SELECT * FROM ' . static::$table . ' WHERE ' . static::$primaryKey . ' = ?', [$id])->fetch() ?: null;
    }

    public static function all(): array { return Database::query('SELECT * FROM ' . static::$table)->fetchAll(); }

    public static function create(array $data): int
    {
        $cols = implode(',', array_keys($data));
        $ph = implode(',', array_fill(0, count($data), '?'));
        Database::query('INSERT INTO ' . static::$table . " ($cols) VALUES ($ph)", array_values($data));
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $set = implode(',', array_map(fn($k) => "$k = ?", array_keys($data)));
        Database::query('UPDATE ' . static::$table . " SET $set WHERE " . static::$primaryKey . ' = ?', [...array_values($data), $id]);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM ' . static::$table . ' WHERE ' . static::$primaryKey . ' = ?', [$id]);
    }
}

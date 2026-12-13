<?php
namespace App\Models;

use Core\{Database, Model};

final class Package extends Model
{
    protected static string $table = 'packages';

    public static function active(): array
    {
        return Database::query("SELECT * FROM packages WHERE status = 'active' ORDER BY price, id")->fetchAll();
    }

    public static function inUse(int $id): bool
    {
        return (bool)Database::query('SELECT 1 FROM reservations WHERE package_id = ? LIMIT 1', [$id])->fetch();
    }
}

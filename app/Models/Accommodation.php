<?php
namespace App\Models;

use Core\{Database, Model};

final class Accommodation extends Model
{
    protected static string $table = 'accommodations';

    public static function active(): array
    {
        return Database::query("SELECT * FROM accommodations WHERE status = 'active' ORDER BY type, id")->fetchAll();
    }
}

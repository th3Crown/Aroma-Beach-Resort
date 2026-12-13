<?php
namespace App\Repositories;

use Core\Database;

final class UserRepository
{
    private function where(string $role, string $q): array
    {
        $c = ['1=1'];
        $p = [];
        if (in_array($role, ['customer', 'staff', 'admin'], true)) { $c[] = 'role = ?'; $p[] = $role; }
        if ($q !== '') { $c[] = '(name LIKE ? OR email LIKE ? OR mobile LIKE ?)'; array_push($p, "%$q%", "%$q%", "%$q%"); }
        return [implode(' AND ', $c), $p];
    }

    public function list(string $role, string $q, int $limit, int $offset): array
    {
        [$w, $p] = $this->where($role, $q);
        return Database::query(
            "SELECT id, name, email, mobile, role, is_active, created_at FROM users WHERE $w ORDER BY FIELD(role,'admin','staff','customer'), name LIMIT $limit OFFSET $offset",
            $p
        )->fetchAll();
    }

    public function count(string $role, string $q): int
    {
        [$w, $p] = $this->where($role, $q);
        return (int)Database::query("SELECT COUNT(*) c FROM users WHERE $w", $p)->fetch()['c'];
    }

    public function counts(): array
    {
        $out = ['all' => 0, 'customer' => 0, 'staff' => 0, 'admin' => 0];
        foreach (Database::query('SELECT role, COUNT(*) c FROM users GROUP BY role')->fetchAll() as $r) {
            $out[$r['role']] = (int)$r['c'];
            $out['all'] += (int)$r['c'];
        }
        return $out;
    }

    public function activeAdmins(): int
    {
        return (int)Database::query("SELECT COUNT(*) c FROM users WHERE role = 'admin' AND is_active = 1")->fetch()['c'];
    }
}

<?php
namespace App\Repositories;

use Core\Database;

final class AccommodationRepository
{
    private function where(string $type, string $q): array
    {
        $c = ['1=1'];
        $p = [];
        if (in_array($type, ['room', 'cottage'], true)) { $c[] = 'type = ?'; $p[] = $type; }
        if ($q !== '') { $c[] = '(name LIKE ? OR description LIKE ?)'; $p[] = "%$q%"; $p[] = "%$q%"; }
        return [implode(' AND ', $c), $p];
    }

    public function list(string $type, string $q, int $limit, int $offset): array
    {
        [$w, $p] = $this->where($type, $q);
        return Database::query("SELECT * FROM accommodations WHERE $w ORDER BY type, id LIMIT $limit OFFSET $offset", $p)->fetchAll();
    }

    public function count(string $type, string $q): int
    {
        [$w, $p] = $this->where($type, $q);
        return (int)Database::query("SELECT COUNT(*) c FROM accommodations WHERE $w", $p)->fetch()['c'];
    }

    public function summary(): array
    {
        $out = ['room' => ['total' => 0, 'active' => 0], 'cottage' => ['total' => 0, 'active' => 0]];
        $rows = Database::query("SELECT type, COUNT(*) total, SUM(status = 'active') active FROM accommodations GROUP BY type")->fetchAll();
        foreach ($rows as $r) $out[$r['type']] = ['total' => (int)$r['total'], 'active' => (int)$r['active']];
        return $out;
    }
}

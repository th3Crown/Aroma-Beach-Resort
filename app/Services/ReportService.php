<?php
namespace App\Services;

use Core\Database;

final class ReportService
{
    public function summary(string $from, string $to): array
    {
        $by = Database::query(
            'SELECT status, COUNT(*) total FROM reservations WHERE check_in BETWEEN ? AND ? GROUP BY status', [$from, $to]
        )->fetchAll();
        $rev = Database::query(
            "SELECT COALESCE(SUM(amount),0) paid FROM payments WHERE status = 'paid' AND paid_at BETWEEN ? AND ?",
            [$from . ' 00:00:00', $to . ' 23:59:59']
        )->fetch();
        return ['by_status' => $by, 'revenue' => (float)$rev['paid']];
    }
}

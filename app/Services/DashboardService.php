<?php
namespace App\Services;

use Core\Database;

final class DashboardService
{
    private const LIVE = "('pending_payment','pending','confirmed','completed')";

    public function occupiedMap(string $date): array
    {
        $rows = Database::query(
            "SELECT r.accommodation_id, u.name guest, r.code
             FROM reservations r
             JOIN accommodations a ON a.id = r.accommodation_id
             JOIN users u ON u.id = r.user_id
             WHERE r.status IN " . self::LIVE . "
             AND r.check_in <= :d1
             AND ((a.type = 'room' AND r.check_out > :d2) OR (a.type = 'cottage' AND r.check_out >= :d3))",
            ['d1' => $date, 'd2' => $date, 'd3' => $date]
        )->fetchAll();
        $map = [];
        foreach ($rows as $r) $map[(int)$r['accommodation_id']] = ['guest' => $r['guest'], 'code' => $r['code']];
        return $map;
    }

    public function units(string $date): array
    {
        $occ = $this->occupiedMap($date);
        $out = ['room' => [], 'cottage' => []];
        $n = ['room' => 0, 'cottage' => 0];
        $all = Database::query("SELECT id, type, name FROM accommodations WHERE status = 'active' ORDER BY type, id")->fetchAll();
        foreach ($all as $a) {
            $n[$a['type']]++;
            $o = $occ[(int)$a['id']] ?? null;
            $out[$a['type']][] = [
                'id' => (int)$a['id'], 'n' => $n[$a['type']], 'name' => $a['name'],
                'occupied' => $o !== null, 'guest' => $o['guest'] ?? null,
            ];
        }
        return $out;
    }

    public function tonight(string $date): array
    {
        $u = $this->units($date);
        $count = fn(array $list) => ['total' => count($list), 'occupied' => count(array_filter($list, fn($x) => $x['occupied']))];
        return ['rooms' => $count($u['room']), 'cottages' => $count($u['cottage'])];
    }

    public function week(string $from, int $days): array
    {
        $to = date('Y-m-d', strtotime("$from +" . ($days - 1) . ' day'));

        $total = (int)Database::query("SELECT COUNT(*) c FROM accommodations WHERE status = 'active'")->fetch()['c'];

        $rows = Database::query(
            "SELECT r.accommodation_id id, a.type, r.check_in, r.check_out
             FROM reservations r
             JOIN accommodations a ON a.id = r.accommodation_id
             WHERE r.status IN " . self::LIVE . " AND r.check_in <= ? AND r.check_out >= ?",
            [$to, $from]
        )->fetchAll();

        $busy = [];
        foreach ($rows as $r) {
            $last = $r['type'] === 'room' ? strtotime($r['check_out'] . ' -1 day') : strtotime($r['check_out']);
            $first = max(strtotime($r['check_in']), strtotime($from));
            for ($t = $first; $t <= min($last, strtotime($to)); $t += 86400) {
                $busy[date('Y-m-d', $t)][$r['id']] = true;
            }
        }

        $out = [];
        for ($i = 0; $i < $days; $i++) {
            $date = date('Y-m-d', strtotime("$from +$i day"));
            $occ = count($busy[$date] ?? []);
            $out[] = [
                'date' => $date, 'label' => date('D j', strtotime($date)), 'long' => date('D j M', strtotime($date)),
                'total' => $total, 'occupied' => $occ, 'free' => $total - $occ,
                'pct' => $total ? (int)round($occ / $total * 100) : 0,
            ];
        }
        return $out;
    }

    public function activity(int $limit = 6): array
    {
        $limit = max(1, $limit);
        return Database::query(
            "SELECT * FROM (
                SELECT 'paid' kind, u.name guest, a.name unit, p.paid_at happened
                FROM payments p
                JOIN reservations r ON r.id = p.reservation_id
                JOIN users u ON u.id = r.user_id
                JOIN accommodations a ON a.id = r.accommodation_id
                WHERE p.paid_at IS NOT NULL
                UNION ALL
                SELECT 'refunded' kind, u.name guest, a.name unit, rf.created_at happened
                FROM refunds rf
                JOIN payments p ON p.id = rf.payment_id
                JOIN reservations r ON r.id = p.reservation_id
                JOIN users u ON u.id = r.user_id
                JOIN accommodations a ON a.id = r.accommodation_id
                WHERE rf.status = 'refunded'
             ) t ORDER BY happened DESC LIMIT $limit"
        )->fetchAll();
    }

    public function paidThisWeek(): int
    {
        return (int)Database::query(
            "SELECT COUNT(*) c FROM payments WHERE status IN ('paid','refunded') AND paid_at >= ?",
            [date('Y-m-d H:i:s', strtotime('-7 days'))]
        )->fetch()['c'];
    }

    public function arrivingToday(): int
    {
        return (int)Database::query(
            "SELECT COUNT(*) c FROM reservations WHERE check_in = ? AND status IN ('pending','confirmed')",
            [date('Y-m-d')]
        )->fetch()['c'];
    }
}

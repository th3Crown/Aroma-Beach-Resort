<?php
namespace App\Repositories;

use Core\Database;

final class ReservationRepository
{
    private const LIVE = "('pending_payment','pending','confirmed')";
    private const LATEST_PAYMENT = 'LEFT JOIN payments p ON p.id = (SELECT MAX(id) FROM payments WHERE reservation_id = r.id)';
    private const ADMIN_FROM = ' FROM reservations r
        JOIN accommodations a ON a.id = r.accommodation_id
        JOIN users u ON u.id = r.user_id
        LEFT JOIN payments p ON p.id = (SELECT MAX(id) FROM payments WHERE reservation_id = r.id)';

    public function isFree(int $accommodationId, string $in, string $out, bool $dayUse, ?int $excludeId = null): bool
    {
        $overlap = $dayUse ? 'check_in <= :out AND check_out >= :in' : 'check_in < :out AND check_out > :in';
        $params = ['a' => $accommodationId, 'in' => $in, 'out' => $out];
        $exclude = '';
        if ($excludeId) {
            $exclude = ' AND id <> :x';
            $params['x'] = $excludeId;
        }
        $row = Database::query(
            "SELECT COUNT(*) c FROM reservations
             WHERE accommodation_id = :a AND status IN " . self::LIVE . " AND $overlap$exclude",
            $params
        )->fetch();
        return (int)$row['c'] === 0;
    }

    public function availableAccommodations(string $type, string $in, string $out): array
    {
        $dayUse = $type === 'cottage';
        $overlap = $dayUse ? 'check_in <= :out AND check_out >= :in' : 'check_in < :out AND check_out > :in';
        return Database::query(
            "SELECT a.* FROM accommodations a
             WHERE a.type = :t AND a.status = 'active' AND a.id NOT IN (
                SELECT accommodation_id FROM reservations
                WHERE status IN " . self::LIVE . " AND $overlap)
             ORDER BY a.id",
            ['t' => $type, 'in' => $in, 'out' => $out]
        )->fetchAll();
    }

    public function forUser(int $userId, int $limit, int $offset): array
    {
        return Database::query(
            'SELECT r.*, a.name accommodation, a.type, p.status payment_status
             FROM reservations r
             JOIN accommodations a ON a.id = r.accommodation_id ' . self::LATEST_PAYMENT . "
             WHERE r.user_id = ? ORDER BY r.created_at DESC LIMIT " . (int)$limit . ' OFFSET ' . (int)$offset,
            [$userId]
        )->fetchAll();
    }

    public function forUserCount(int $userId): int
    {
        return (int)Database::query('SELECT COUNT(*) c FROM reservations WHERE user_id = ?', [$userId])->fetch()['c'];
    }

    private function where(string $filter, string $q): array
    {
        $cond = [];
        $params = [];
        switch ($filter) {
            case 'needs':
                $cond[] = "r.status = 'pending'";
                break;
            case 'awaiting':
                $cond[] = "r.status = 'pending_payment'";
                break;
            case 'refunds':
                $cond[] = "p.status = 'paid' AND r.status IN ('rejected','cancelled')";
                break;
            case 'refunded':
                $cond[] = "p.status = 'refunded'";
                break;
            case 'attention':
                $cond[] = "(r.status = 'pending' OR (p.status = 'paid' AND r.status IN ('rejected','cancelled')))";
                break;
        }
        if ($q !== '') {
            $like = '%' . $q . '%';
            $cond[] = '(u.name LIKE ? OR u.mobile LIKE ? OR a.name LIKE ? OR r.code LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        return [$cond ? ' WHERE ' . implode(' AND ', $cond) : '', $params];
    }

    public function adminList(string $filter = 'all', string $q = '', int $limit = 10, int $offset = 0): array
    {
        [$where, $params] = $this->where($filter, $q);
        $rows = Database::query(
            'SELECT r.*, a.name accommodation, a.type, u.name customer, u.mobile, u.email,
                    p.id payment_id, p.status payment_status' . self::ADMIN_FROM . $where .
            ' ORDER BY r.created_at DESC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset,
            $params
        )->fetchAll();
        foreach ($rows as &$row) $row['pay'] = pay_state($row);
        return $rows;
    }

    public function adminCount(string $filter = 'all', string $q = ''): int
    {
        [$where, $params] = $this->where($filter, $q);
        return (int)Database::query('SELECT COUNT(*) c' . self::ADMIN_FROM . $where, $params)->fetch()['c'];
    }

    public function counts(): array
    {
        $r = Database::query(
            "SELECT COUNT(*) total,
                    SUM(r.status = 'pending') needs,
                    SUM(r.status = 'pending_payment') awaiting,
                    SUM(p.status = 'paid' AND r.status IN ('rejected','cancelled')) refunds,
                    SUM(p.status = 'refunded') refunded" . self::ADMIN_FROM
        )->fetch();
        return [
            'all' => (int)$r['total'], 'needs' => (int)$r['needs'], 'awaiting' => (int)$r['awaiting'],
            'refunds' => (int)$r['refunds'], 'refunded' => (int)$r['refunded'],
        ];
    }

    public function statusCounts(string $from, string $to): array
    {
        $r = Database::query(
            "SELECT COUNT(*) total,
                    SUM(p.status = 'paid' AND r.status NOT IN ('rejected','cancelled')) paid,
                    SUM(r.status = 'pending_payment') awaiting,
                    SUM(p.status = 'paid' AND r.status IN ('rejected','cancelled')) refund,
                    SUM(p.status = 'refunded') refunded" . self::ADMIN_FROM . ' WHERE r.check_in BETWEEN ? AND ?',
            [$from, $to]
        )->fetch();
        return [
            'total' => (int)$r['total'],
            'states' => ['paid' => (int)$r['paid'], 'awaiting' => (int)$r['awaiting'], 'refund' => (int)$r['refund'], 'refunded' => (int)$r['refunded']],
        ];
    }

    public function pendingChanges(): array
    {
        return Database::query(
            "SELECT c.*, r.code, r.check_in, r.check_out, a.name accommodation, a.type acc_type, u.name customer
             FROM change_requests c
             JOIN reservations r ON r.id = c.reservation_id
             JOIN accommodations a ON a.id = r.accommodation_id
             JOIN users u ON u.id = r.user_id
             WHERE c.status = 'pending' ORDER BY c.created_at"
        )->fetchAll();
    }

    public function guestCount(string $q = ''): int
    {
        $where = '';
        $params = [];
        if ($q !== '') {
            $like = '%' . $q . '%';
            $where = ' WHERE (u.name LIKE ? OR u.email LIKE ? OR u.mobile LIKE ?)';
            $params = [$like, $like, $like];
        }
        return (int)Database::query(
            'SELECT COUNT(DISTINCT u.id) c FROM users u JOIN reservations r ON r.user_id = u.id' . $where,
            $params
        )->fetch()['c'];
    }

    public function guests(string $q = '', int $limit = 10, int $offset = 0): array
    {
        $where = '';
        $params = [];
        if ($q !== '') {
            $like = '%' . $q . '%';
            $where = ' WHERE (u.name LIKE ? OR u.email LIKE ? OR u.mobile LIKE ?)';
            $params = [$like, $like, $like];
        }
        $rows = Database::query(
            'SELECT u.id, u.name, u.mobile, u.email, r.status, r.check_in, r.check_out,
                    a.name accommodation, a.type, p.status payment_status,
                    (SELECT COUNT(*) FROM reservations x WHERE x.user_id = u.id) bookings
             FROM users u
             JOIN reservations r ON r.id = (SELECT MAX(id) FROM reservations WHERE user_id = u.id)
             JOIN accommodations a ON a.id = r.accommodation_id ' . self::LATEST_PAYMENT . $where .
            ' ORDER BY r.created_at DESC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset,
            $params
        )->fetchAll();
        foreach ($rows as &$row) $row['pay'] = pay_state($row);
        return $rows;
    }
}

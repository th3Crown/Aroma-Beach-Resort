<?php
define('BASE_PATH', dirname(__DIR__, 2));
require BASE_PATH . '/core/helpers.php';
require BASE_PATH . '/core/Env.php';
Core\Env::load(BASE_PATH . '/.env');
date_default_timezone_set('Asia/Manila');

$c = config('database');
$pdo = new PDO(
    "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset={$c['charset']}",
    $c['user'], $c['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

mt_srand(2026);

$today = date('Y-m-d');
$now = time();
$start = '2026-11-01';
$end = '2026-12-31';

$full = ['2026-11-28', '2026-12-24', '2026-12-25', '2026-12-26', '2026-12-30', '2026-12-31'];
$high = [
    '2026-11-27' => .85, '2026-11-29' => .85, '2026-12-05' => .80, '2026-12-06' => .80, '2026-12-07' => .75,
    '2026-12-08' => .90, '2026-12-27' => .80, '2026-12-28' => .80, '2026-12-29' => .85,
];
$quiet = [
    '2026-11-03', '2026-11-04', '2026-11-05', '2026-11-10', '2026-11-11', '2026-11-12',
    '2026-12-01', '2026-12-02', '2026-12-03', '2026-12-14', '2026-12-15', '2026-12-16', '2026-12-17',
];

function target(string $d, array $full, array $high, array $quiet): float
{
    if (in_array($d, $full, true)) return 1.0;
    if (isset($high[$d])) return $high[$d];
    if (in_array($d, $quiet, true)) return .10;
    return in_array((int)date('N', strtotime($d)), [5, 6, 7], true) ? .60 : .30;
}

function startProb(float $o, float $len): float
{
    if ($o >= 1) return 1.0;
    return min(1.0, $o / ($len * (1 - $o)));
}

$pdo->exec("DELETE rf FROM refunds rf JOIN payments p ON p.id = rf.payment_id JOIN reservations r ON r.id = p.reservation_id JOIN users u ON u.id = r.user_id WHERE u.email LIKE '%@demo.test'");
$pdo->exec("DELETE p FROM payments p JOIN reservations r ON r.id = p.reservation_id JOIN users u ON u.id = r.user_id WHERE u.email LIKE '%@demo.test'");
$pdo->exec("DELETE c FROM change_requests c JOIN reservations r ON r.id = c.reservation_id JOIN users u ON u.id = r.user_id WHERE u.email LIKE '%@demo.test'");
$pdo->exec("DELETE r FROM reservations r JOIN users u ON u.id = r.user_id WHERE u.email LIKE '%@demo.test'");
$pdo->exec("DELETE FROM users WHERE email LIKE '%@demo.test'");

$names = [
    'Rhea Villanueva', 'Mark Dela Cruz', 'Jenny Alcantara', 'Sofia Ocampo', 'Liam Tan', 'Carla Mendoza',
    'Joshua Reyes', 'Angela Bautista', 'Miguel Santos', 'Patricia Garcia', 'Daniel Flores', 'Kristine Navarro',
    'Paolo Castillo', 'Bianca Ramos', 'Gabriel Aquino', 'Isabel Cruz', 'Nathan Domingo', 'Hannah Lim',
    'Rafael Torres', 'Camille Pascual', 'Vincent Salazar', 'Trisha Valdez', 'Ethan Soriano', 'Maricel Padilla',
];
$hash = password_hash('Admin12345!', PASSWORD_DEFAULT);
$insUser = $pdo->prepare("INSERT INTO users (name, mobile, email, password, role) VALUES (?, ?, ?, ?, 'customer')");
$userIds = [];
foreach ($names as $i => $n) {
    $insUser->execute([$n, '0917' . str_pad((string)mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT), 'guest' . ($i + 1) . '@demo.test', $hash]);
    $userIds[] = (int)$pdo->lastInsertId();
}

$staff = $pdo->query("SELECT id FROM users WHERE role IN ('staff','admin') ORDER BY role = 'staff' DESC, id LIMIT 1")->fetch()['id'];
$acc = ['room' => [], 'cottage' => []];
foreach ($pdo->query("SELECT id, type, capacity, rate FROM accommodations WHERE status = 'active' ORDER BY id")->fetchAll() as $a) {
    $acc[$a['type']][] = $a;
}

$busy = [];
foreach ($pdo->query("SELECT accommodation_id, check_in, check_out FROM reservations WHERE status IN ('pending_payment','pending','confirmed','completed')")->fetchAll() as $r) {
    for ($t = strtotime($r['check_in']); $t <= strtotime($r['check_out']); $t += 86400) {
        $busy[$r['accommodation_id']][date('Y-m-d', $t)] = true;
    }
}

$insRes = $pdo->prepare('INSERT INTO reservations (code, user_id, accommodation_id, check_in, check_out, guests, total, status, created_at) VALUES (?,?,?,?,?,?,?,?,?)');
$insPay = $pdo->prepare('INSERT INTO payments (reservation_id, checkout_id, payment_ref, amount, status, paid_at, created_at) VALUES (?,?,?,?,?,?,?)');
$insRef = $pdo->prepare('INSERT INTO refunds (payment_id, amount, reason, gateway_ref, status, approved_by, created_at) VALUES (?,?,?,?,?,?,?)');

$codes = [];
$stats = [];

$pick = function (array $opts) {
    return $opts[mt_rand(0, count($opts) - 1)];
};

$decide = function (string $in, string $out) use ($today) {
    $roll = mt_rand(1, 100);
    if ($out < $today) return $roll <= 90 ? 'completed' : 'cancelled_refunded';
    if ($in <= $today) return 'confirmed';
    $soon = $in <= date('Y-m-d', strtotime('+25 days'));
    $near = $in <= date('Y-m-d', strtotime('+14 days'));
    if ($roll <= 4) return 'cancelled_due';
    if ($roll <= 8) return 'cancelled_refunded';
    if ($near && $roll <= 16) return 'pending_payment';
    if ($soon && $roll <= 40) return 'pending';
    return 'confirmed';
};

$pdo->beginTransaction();

for ($d = strtotime($start); $d <= strtotime($end); $d += 86400) {
    $date = date('Y-m-d', $d);
    $o = target($date, $full, $high, $quiet);
    foreach (['room', 'cottage'] as $type) {
        $oo = $type === 'cottage' && $o < 1 ? $o * .85 : $o;
        $len = $type === 'room' ? 2.0 : 1.2;
        $p = startProb($oo, $len);
        foreach ($acc[$type] as $a) {
            $id = (int)$a['id'];
            if (isset($busy[$id][$date])) continue;
            if (mt_rand(0, 9999) / 10000 >= $p) continue;

            if ($type === 'room') {
                $nights = $pick([1, 2, 2, 3]);
                $outDate = date('Y-m-d', strtotime("$date +$nights day"));
                $mark = [];
                for ($t = strtotime($date); $t < strtotime($outDate); $t += 86400) $mark[] = date('Y-m-d', $t);
                $free = [];
                foreach ($mark as $m) {
                    if (isset($busy[$id][$m])) break;
                    $free[] = $m;
                }
                if (!$free) continue;
                $nights = count($free);
                $outDate = date('Y-m-d', strtotime("$date +$nights day"));
                $units = $nights;
            } else {
                $days = $pick([1, 1, 1, 1, 2]);
                $outDate = date('Y-m-d', strtotime("$date +" . ($days - 1) . ' day'));
                $mark = [];
                for ($t = strtotime($date); $t <= strtotime($outDate); $t += 86400) $mark[] = date('Y-m-d', $t);
                $free = [];
                foreach ($mark as $m) {
                    if (isset($busy[$id][$m])) break;
                    $free[] = $m;
                }
                if (!$free) continue;
                $outDate = end($free);
                $units = count($free);
            }

            $kind = $decide($date, $outDate);
            if (str_starts_with($kind, 'cancelled') && count(array_intersect($free, $full))) {
                $kind = $outDate < $today ? 'completed' : 'confirmed';
            }
            $live = !str_starts_with($kind, 'cancelled');
            if ($live) foreach ($free as $m) $busy[$id][$m] = true;

            do { $code = 'D' . strtoupper(bin2hex(random_bytes(4)))[0] . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6)); } while (isset($codes[$code]));
            $codes[$code] = true;

            $status = match ($kind) {
                'completed' => 'completed', 'confirmed' => 'confirmed', 'pending' => 'pending',
                'pending_payment' => 'pending_payment', default => 'cancelled',
            };
            $total = round((float)$a['rate'] * $units, 2);

            $paid = $kind !== 'pending_payment';
            if ($paid) {
                if ($kind === 'completed' || $kind === 'cancelled_refunded' && $outDate < $today) {
                    $paidAt = strtotime($date) - mt_rand(3, 30) * 86400 + mt_rand(8, 20) * 3600;
                } elseif ($kind === 'pending') {
                    $paidAt = $now - mt_rand(1, 60) * 3600;
                } else {
                    $paidAt = $now - mt_rand(1, 20 * 24) * 3600;
                }
                $paidAt = min($paidAt, $now - 600);
                $created = $paidAt - mt_rand(2, 30) * 60;
            } else {
                $created = $now - mt_rand(1, 20) * 3600;
            }

            $insRes->execute([$code, $userIds[mt_rand(0, count($userIds) - 1)], $id, $date, $outDate, mt_rand(1, (int)$a['capacity']), $total, $status, date('Y-m-d H:i:s', $created)]);
            $rid = (int)$pdo->lastInsertId();

            if ($kind === 'pending_payment') {
                $insPay->execute([$rid, "DEMO-$code", null, $total, 'pending', null, date('Y-m-d H:i:s', $created)]);
            } else {
                $payStatus = $kind === 'cancelled_refunded' ? 'refunded' : 'paid';
                $insPay->execute([$rid, "DEMO-$code", "pay_demo_$code", $total, $payStatus, date('Y-m-d H:i:s', $paidAt), date('Y-m-d H:i:s', $created)]);
                if ($kind === 'cancelled_refunded') {
                    $pid = (int)$pdo->lastInsertId();
                    $insRef->execute([$pid, $total, 'Cancelled by guest', "refund_demo_$code", 'refunded', $staff, date('Y-m-d H:i:s', min($now, $paidAt + mt_rand(1, 5) * 86400))]);
                }
            }
            $stats[$kind] = ($stats[$kind] ?? 0) + 1;
        }
    }
}

$pdo->commit();

ksort($stats);
echo "demo reservations: " . array_sum($stats) . "\n";
foreach ($stats as $k => $v) echo str_pad($k, 20) . $v . "\n";

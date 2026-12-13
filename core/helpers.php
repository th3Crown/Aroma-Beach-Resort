<?php
function env(string $key, mixed $default = null): mixed { return $_ENV[$key] ?? $default; }

function config(string $key, mixed $default = null): mixed
{
    static $cache = [];
    [$file, $item] = array_pad(explode('.', $key, 2), 2, null);
    $cache[$file] ??= is_file(BASE_PATH . "/config/$file.php") ? require BASE_PATH . "/config/$file.php" : [];
    return $item === null ? $cache[$file] : ($cache[$file][$item] ?? $default);
}

function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/'); }
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = BASE_PATH . '/public/assets/' . $path;
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return url('assets/' . $path) . $v;
}
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function csrf_token(): string { return $_SESSION['_csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">'; }
function old(string $key, string $default = ''): string { return e($_SESSION['_old'][$key] ?? $default); }
function money(float $amount): string { return config('app.currency') . ' ' . number_format($amount, 2); }

function auth_user(): ?array { return $_SESSION['user'] ?? null; }
function flash(string $key, ?string $msg = null): ?string
{
    if ($msg !== null) { $_SESSION['_flash'][$key] = $msg; return null; }
    $v = $_SESSION['_flash'][$key] ?? null; unset($_SESSION['_flash'][$key]); return $v;
}

function pay_state(array $r): string
{
    $p = $r['payment_status'] ?? null;
    if ($p === 'refunded') return 'refunded';
    if ($p === 'paid') return in_array($r['status'], ['rejected', 'cancelled'], true) ? 'refund' : 'paid';
    return $r['status'] === 'pending_payment' ? 'awaiting' : 'closed';
}

function pay_label(string $s): string
{
    return [
        'paid' => 'Paid via GCash', 'awaiting' => 'Awaiting payment', 'refund' => 'Refund due',
        'refunded' => 'Refunded to GCash', 'closed' => 'No payment',
    ][$s] ?? $s;
}

function chip(string $state): string
{
    return '<span class="chip" data-pay="' . e($state) . '"><span class="dot" aria-hidden="true"></span>' . e(pay_label($state)) . '</span>';
}

function status_label(array $r): string
{
    if (($r['pay'] ?? '') === 'refunded') return 'Refund sent';
    return [
        'pending_payment' => 'Awaiting guest payment', 'pending' => 'Awaiting approval', 'confirmed' => 'Approved',
        'completed' => 'Completed', 'rejected' => 'Rejected', 'cancelled' => 'Cancelled',
    ][$r['status']] ?? $r['status'];
}

function initials(string $name): string
{
    $p = preg_split('/\s+/', trim(str_replace('.', '', $name)));
    $a = strtoupper(substr($p[0] ?? '', 0, 1));
    $b = count($p) > 1 ? strtoupper(substr(end($p), 0, 1)) : '';
    return $a . $b;
}

function fmt_stay(array $r): string
{
    $a = strtotime($r['check_in']);
    $b = strtotime($r['check_out']);
    $day = ($r['type'] ?? 'room') === 'cottage';
    if ($a === $b) return date('j M', $a) . ($day ? ', day use' : '');
    $span = date('m', $a) === date('m', $b) ? date('j', $a) . '–' . date('j M', $b) : date('j M', $a) . '–' . date('j M', $b);
    return $span . ($day ? ', day use' : '');
}

function fmt_when(string $dt): string
{
    $t = strtotime($dt);
    if (date('Y-m-d', $t) === date('Y-m-d')) return date('H:i', $t);
    if (date('Y-m-d', $t) === date('Y-m-d', strtotime('-1 day'))) return 'yesterday';
    return date('j M', $t);
}

function back_to(string $fallback): never
{
    $b = $_POST['back'] ?? '';
    redirect(in_array($b, ['/admin', '/admin/reservations', '/admin/payments'], true) ? $b : $fallback);
}

function page_url(array $set): string
{
    $path = strtok($_SERVER['REQUEST_URI'], '?');
    return $path . '?' . http_build_query(array_filter(array_merge($_GET, $set), fn($v) => $v !== '' && $v !== null));
}

function here(array $set = []): string
{
    $base = rawurldecode(parse_url(config('app.url'), PHP_URL_PATH) ?? '');
    $uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    $path = '/' . trim(substr($uri, strlen($base)), '/');
    $q = array_filter(array_merge($_GET, $set), fn($v) => $v !== '' && $v !== null);
    return $q ? $path . '?' . http_build_query($q) : $path;
}

function back_within(string $prefix, string $fallback): never
{
    $b = (string)($_POST['back'] ?? '');
    $ok = str_starts_with($b, $prefix) && !str_contains($b, '//') && !preg_match('/[\r\n]/', $b);
    redirect($ok ? $b : $fallback);
}

function form_text(array $in, string $key, int $max): string
{
    return mb_substr(trim((string)($in[$key] ?? '')), 0, $max);
}

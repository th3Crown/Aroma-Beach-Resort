<?php
$user = auth_user();
$active = $active ?? 'ov';
$icons = [
    'ov' => '<rect x="3" y="3" width="7" height="9" rx="1.5"></rect><rect x="14" y="3" width="7" height="5" rx="1.5"></rect><rect x="14" y="12" width="7" height="9" rx="1.5"></rect><rect x="3" y="16" width="7" height="5" rx="1.5"></rect>',
    'req' => '<rect x="4" y="5" width="16" height="16" rx="2"></rect><path d="M8 3v4M16 3v4M4 10h16"></path>',
    'pay' => '<rect x="3" y="6" width="18" height="13" rx="2"></rect><path d="M3 10h18M7 15h3"></path>',
    'room' => '<path d="M3 11l9-7 9 7"></path><path d="M5 10v10h14V10"></path><path d="M10 20v-6h4v6"></path>',
    'guests' => '<circle cx="9" cy="8" r="3.5"></circle><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"></path><path d="M16 4.6a3.5 3.5 0 010 6.8M18 14.4c2 .7 3.5 2.4 3.5 5.6"></path>',
    'acc' => '<path d="M20 12l-8 8-9-9V3h8z"></path><circle cx="7.5" cy="7.5" r="1.2"></circle>',
    'content' => '<path d="M6 3h9l4 4v14H6z"></path><path d="M15 3v4h4M9 12h7M9 16h7"></path>',
    'users' => '<path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"></path><path d="M9 12l2 2 4-4"></path>',
    'rep' => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path>',
];
$items = [
    'ov' => ['Overview', '/admin'],
    'req' => ['Reservations', '/admin/reservations'],
    'pay' => ['Payments', '/admin/payments'],
    'room' => ['Rooms and cottages', '/admin/rooms'],
    'guests' => ['Guests', '/admin/guests'],
];
if (($user['role'] ?? '') === 'admin') {
    $items['acc'] = ['Accommodations', '/admin/accommodations'];
    $items['content'] = ['Resort content', '/admin/content'];
    $items['users'] = ['Users', '/admin/users'];
    $items['rep'] = ['Reports', '/admin/reports'];
}
$index = array_search($active, array_keys($items), true);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Staff') ?> · <?= e(config('app.name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Fraunces:opsz,wght@9..144,400;9..144,500&display=swap">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<div class="shell">
  <aside class="side">
    <a class="brand" href="<?= url('/admin') ?>"><b>Aroma Beach</b><i>Reservations</i></a>
    <nav class="nav navwrap" aria-label="Main">
      <span class="navpill" data-i="<?= (int)$index ?>" style="--i:<?= (int)$index ?>" aria-hidden="true"></span>
      <?php foreach ($items as $key => [$label, $href]): ?>
        <a href="<?= url($href) ?>" <?= $key === $active ? 'aria-current="page"' : '' ?>>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icons[$key] ?></svg>
          <?= e($label) ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="userbox">
      <span class="av" aria-hidden="true"><?= e(initials($user['name'] ?? '')) ?></span>
      <span class="who"><span><?= e($user['name'] ?? '') ?></span><span><?= e(ucfirst($user['role'] ?? '')) ?> account</span></span>
      <form class="inl" method="post" action="<?= url('/logout') ?>"><?= csrf_field() ?><button>Log out</button></form>
    </div>
  </aside>
  <main class="main"><?= $content ?></main>
</div>
<div id="flash" hidden data-success="<?= e(flash('success')) ?>" data-error="<?= e(flash('error')) ?>"></div>
<div id="toast" class="toast" role="status" data-show="false"></div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>

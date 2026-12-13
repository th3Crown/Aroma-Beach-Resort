<?php
$u = auth_user();
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$on = fn(string $needle) => str_contains($path, $needle) ? 'aria-current="page"' : '';
?>
<header class="site<?= !empty($overlay) ? ' site-over' : '' ?>">
  <a class="brand" href="<?= url('/') ?>"><b>Aroma Beach</b><i>Resort</i></a>
  <nav class="sitenav" aria-label="Main">
    <a href="<?= url('/availability?type=room') ?>" <?= $on('availability') ?>>Check availability</a>
    <?php if ($u): ?>
      <a href="<?= url('/my/reservations') ?>" <?= $on('/my/') ?>>My reservations</a>
      <?php if (in_array($u['role'], ['staff', 'admin'], true)): ?><a href="<?= url('/admin') ?>">Staff area</a><?php endif; ?>
      <form method="post" action="<?= url('/logout') ?>"><?= csrf_field() ?><button>Log out</button></form>
    <?php else: ?>
      <a href="<?= url('/login') ?>" <?= $on('/login') ?>>Log in</a>
      <a class="btn btn-s" href="<?= url('/register') ?>">Create account</a>
    <?php endif; ?>
  </nav>
</header>

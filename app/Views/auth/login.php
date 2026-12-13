<div class="view authwrap">
  <header class="hdl"><span class="eyebrow">Welcome back</span><h1 class="h1">Log in</h1></header>
  <form class="card form" method="post" action="<?= url('/login') ?>">
    <?= csrf_field() ?>
    <div class="fld"><label for="email">Email</label><input id="email" class="field" type="email" name="email" autocomplete="email" required></div>
    <div class="fld"><label for="password">Password</label><input id="password" class="field" type="password" name="password" autocomplete="current-password" required></div>
    <button class="btn">Log in</button>
    <span class="muted small">No account yet? <a href="<?= url('/register') ?>">Create one</a></span>
  </form>
</div>

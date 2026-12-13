<div class="view authwrap">
  <header class="hdl"><span class="eyebrow">New guest</span><h1 class="h1">Create account</h1></header>
  <form class="card form" method="post" action="<?= url('/register') ?>">
    <?= csrf_field() ?>
    <div class="fld"><label for="name">Full name</label><input id="name" class="field" name="name" value="<?= old('name') ?>" autocomplete="name" required></div>
    <div class="fld"><label for="mobile">Mobile number</label><input id="mobile" class="field" name="mobile" value="<?= old('mobile') ?>" autocomplete="tel" required></div>
    <div class="fld"><label for="email">Email</label><input id="email" class="field" type="email" name="email" value="<?= old('email') ?>" autocomplete="email" required></div>
    <div class="fld"><label for="password">Password, at least 8 characters</label><input id="password" class="field" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
    <button class="btn">Create account</button>
    <span class="muted small">Already registered? <a href="<?= url('/login') ?>">Log in</a></span>
  </form>
</div>

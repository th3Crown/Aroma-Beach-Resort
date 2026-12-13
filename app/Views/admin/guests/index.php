<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">Guests</span><h1 class="h1">Everyone with a booking</h1></div>
    <form class="hdr" method="get" action="<?= url('/admin/guests') ?>" role="search">
      <label for="q" style="position:absolute;left:-9999px">Search guests</label>
      <input id="q" class="field searchbox" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email or mobile">
      <button class="btn btn-o btn-s">Search</button>
    </form>
  </header>

  <section>
    <div class="grid stagger">
      <?php foreach ($guests as $g): ?>
        <div class="card gcard">
          <span class="avatar" aria-hidden="true"><?= e(initials($g['name'])) ?></span>
          <span class="body">
            <strong><?= e($g['name']) ?></strong>
            <span class="muted small"><?= e($g['accommodation']) ?> · <?= e(fmt_stay($g)) ?></span>
            <span class="muted small"><?= e($g['mobile'] ?: $g['email']) ?> · <?= (int)$g['bookings'] ?> booking<?= (int)$g['bookings'] === 1 ? '' : 's' ?></span>
            <span><?= chip($g['pay']) ?></span>
          </span>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if (!$guests): ?><p class="muted">No guests match.</p><?php endif; ?>
    <div class="card" style="margin-top:16px"><?php require BASE_PATH . '/app/Views/partials/pagination.php'; ?></div>
  </section>
</div>

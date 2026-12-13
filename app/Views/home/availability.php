<?php
$in = $in ?? '';
$out = $out ?? '';
$q = fn(string $t) => url('/availability?' . http_build_query(['type' => $t, 'check_in' => $in, 'check_out' => $out]));
$day = $type === 'cottage';
?>
<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">Availability</span><h1 class="h1">What is free on your dates</h1></div>
  </header>

  <section class="card cardbd">
    <div role="group" aria-label="Type" class="hdr">
      <a class="tab" href="<?= $q('room') ?>" aria-pressed="<?= $type === 'room' ? 'true' : 'false' ?>">Rooms, overnight</a>
      <a class="tab" href="<?= $q('cottage') ?>" aria-pressed="<?= $type === 'cottage' ? 'true' : 'false' ?>">Cottages, day use</a>
    </div>
    <form method="get" action="<?= url('/availability') ?>" class="inline">
      <input type="hidden" name="type" value="<?= e($type) ?>">
      <div class="fld"><label for="ci"><?= $day ? 'Date' : 'Check-in' ?></label><input id="ci" class="field" type="date" name="check_in" value="<?= e($in) ?>" min="<?= date('Y-m-d') ?>" required></div>
      <div class="fld"><label for="co"><?= $day ? 'Until (same day or later)' : 'Check-out' ?></label><input id="co" class="field" type="date" name="check_out" value="<?= e($out) ?>" min="<?= date('Y-m-d') ?>" required></div>
      <button class="btn">Search</button>
    </form>
  </section>

  <?php if ($in && $out): ?>
    <section aria-live="polite">
      <h2 class="h2"><?= count($results) ?> available</h2>
      <?php if (!$results): ?>
        <p class="muted">Nothing is free for those dates. Try different dates or the other type.</p>
      <?php endif; ?>
    </section>
    <section class="grid stagger">
      <?php foreach ($results as $a): ?>
        <div class="card ucard">
          <div class="top"><span class="name"><?= e($a['name']) ?></span><span class="price"><?= money((float)$a['rate']) ?></span></div>
          <span class="muted small">Up to <?= (int)$a['capacity'] ?> guests · <?= $day ? 'per day' : 'per night' ?></span>
          <?php if (auth_user()): ?>
            <form method="post" action="<?= url('/reservations') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="accommodation_id" value="<?= (int)$a['id'] ?>">
              <input type="hidden" name="check_in" value="<?= e($in) ?>">
              <input type="hidden" name="check_out" value="<?= e($out) ?>">
              <input class="field" type="number" name="guests" value="1" min="1" max="<?= (int)$a['capacity'] ?>" aria-label="Guests">
              <?php if ($packages): ?>
                <select class="field" name="package_id" aria-label="Package" style="width:100%">
                  <option value="">No package</option>
                  <?php foreach ($packages as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?> · <?= money((float)$p['price']) ?></option><?php endforeach; ?>
                </select>
              <?php endif; ?>
              <button class="btn btn-s">Reserve and pay</button>
            </form>
          <?php else: ?>
            <a class="btn btn-o btn-s" href="<?= url('/login') ?>">Log in to reserve</a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</div>

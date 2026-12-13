<?php
$groups = ['room' => [], 'cottage' => []];
foreach ($accommodations as $a) $groups[$a['type']][] = $a;
$summary = function (array $list): array {
    if (!$list) return [0, 0, 0];
    return [count($list), min(array_column($list, 'rate')), max(array_column($list, 'capacity'))];
};
[$rn, $rmin, $rcap] = $summary($groups['room']);
[$cn, $cmin, $ccap] = $summary($groups['cottage']);
$tiers = [];
foreach ($accommodations as $a) {
    $k = $a['type'] . '|' . $a['capacity'] . '|' . $a['rate'] . '|' . $a['description'];
    $tiers[$k] ??= ['type' => $a['type'], 'capacity' => $a['capacity'], 'rate' => $a['rate'], 'description' => $a['description'], 'count' => 0];
    $tiers[$k]['count']++;
}
foreach ($tiers as &$t) $t['label'] = $t['description'] ?: ($t['type'] === 'cottage' ? 'Day cottage' : 'Overnight room');
unset($t);
$today = date('Y-m-d');
?>
<section class="lhero">
  <span class="eyebrow">Barangay Campuyo, Manjuyod</span>
  <h1 class="h1">Rest by the shore, booked in minutes</h1>
  <p>Choose your dates, pay through GCash, and the resort confirms your stay. No messages back and forth.</p>
  <div class="hdr" style="justify-content:center">
    <a class="btn" href="<?= url('/availability?type=room') ?>">Check availability</a>
    <?php if (!auth_user()): ?><a class="btn btn-o" href="<?= url('/register') ?>">Create account</a><?php endif; ?>
  </div>
</section>

<div class="wrap view land">
  <form class="card bookbar" method="get" action="<?= url('/availability') ?>" aria-label="Find a stay">
    <div class="fld"><label for="b-type">Stay</label><select id="b-type" class="field" name="type"><option value="room">Overnight room</option><option value="cottage">Day cottage</option></select></div>
    <div class="fld"><label for="b-in">Check-in</label><input id="b-in" class="field" type="date" name="check_in" min="<?= $today ?>" required></div>
    <div class="fld"><label for="b-out">Check-out</label><input id="b-out" class="field" type="date" name="check_out" min="<?= $today ?>" required></div>
    <button class="btn">Search</button>
  </form>

  <section class="lstats" aria-label="At a glance">
    <div class="lstat"><span class="statn"><?= $rn ?></span><span class="muted small">Overnight rooms</span></div>
    <div class="lstat"><span class="statn"><?= $cn ?></span><span class="muted small">Day cottages</span></div>
    <div class="lstat"><span class="statn"><?= (int)$rcap ?></span><span class="muted small">Guests per room, up to</span></div>
    <div class="lstat"><span class="statn">GCash</span><span class="muted small">Online payment and refunds</span></div>
  </section>

  <section aria-label="Where to stay">
    <div class="lhead"><span class="eyebrow">Stay</span><h2 class="h2">Where to stay</h2></div>
    <div class="stay">
      <div class="card stayc">
        <div class="pic pic-room" role="img" aria-label="Overnight room"></div>
        <div class="stayb">
          <span class="name">Overnight rooms</span>
          <span class="muted">Sleeps up to <?= (int)$rcap ?> guests per room</span>
          <span class="price">From <?= money((float)$rmin) ?> per night</span>
          <a class="btn btn-s" href="<?= url('/availability?type=room') ?>">See free rooms</a>
        </div>
      </div>
      <div class="card stayc">
        <div class="pic pic-cottage" role="img" aria-label="Day cottage"></div>
        <div class="stayb">
          <span class="name">Day cottages</span>
          <span class="muted">Seats up to <?= (int)$ccap ?> guests per cottage</span>
          <span class="price">From <?= money((float)$cmin) ?> per day</span>
          <a class="btn btn-s" href="<?= url('/availability?type=cottage') ?>">See free cottages</a>
        </div>
      </div>
    </div>
  </section>

  <?php if ($tiers): ?>
  <section aria-labelledby="rate-h">
    <div class="lhead"><span class="eyebrow">Rates</span><h2 id="rate-h" class="h2">Rooms, cottages and rates</h2></div>
    <div class="card" style="margin-top:24px;overflow:hidden">
      <div class="rt head"><span class="eyebrow small">Type</span><span class="eyebrow small">Guests</span><span class="eyebrow small">Rate</span><span class="eyebrow small">Available</span></div>
      <?php foreach ($tiers as $t): ?>
        <div class="rt">
          <strong><?= e($t['label']) ?></strong>
          <span>Up to <?= (int)$t['capacity'] ?></span>
          <span class="price"><?= money((float)$t['rate']) ?> <span class="muted small"><?= $t['type'] === 'cottage' ? 'per day' : 'per night' ?></span></span>
          <span><?= (int)$t['count'] ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($facilities || $packages || $policies): ?>
  <section class="l3" aria-label="More about the resort">
    <?php if ($facilities): ?>
    <div class="card cardbd" aria-labelledby="fac-h">
      <h2 id="fac-h" class="h2">Facilities</h2>
      <ul class="list">
        <?php foreach ($facilities as $f): ?>
          <li><strong><?= e($f['name']) ?></strong><br><span class="muted"><?= e($f['description']) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
    <?php if ($packages): ?>
    <div class="card cardbd" aria-labelledby="pkg-h">
      <h2 id="pkg-h" class="h2">Packages</h2>
      <ul class="list">
        <?php foreach ($packages as $p): ?>
          <li><strong><?= e($p['name']) ?></strong> <span class="price">· <?= money((float)$p['price']) ?></span><br><span class="muted"><?= e($p['inclusions']) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
    <?php if ($policies): ?>
    <div class="card cardbd" aria-labelledby="pol-h">
      <h2 id="pol-h" class="h2">Good to know</h2>
      <ul class="list">
        <?php foreach ($policies as $p): ?>
          <li><strong><?= e($p['title']) ?></strong><br><span class="muted"><?= e($p['body']) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
  </section>
  <?php endif; ?>
</div>

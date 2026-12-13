<?php
$sel = array_values(array_filter($week, fn($d) => $d['date'] === $date));
$selLabel = date('D j M', strtotime($date));
$free = fn(array $list) => count(array_filter($list, fn($u) => !$u['occupied']));
$plural = fn(int $n, string $w) => ($n === 0 ? 'no ' : $n . ' ') . $w . ($n === 1 ? '' : 's');
?>
<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">Rooms and cottages</span><h1 class="h1">What is free, day by day</h1></div>
  </header>

  <section class="card" style="padding:12px 16px" aria-label="Pick a day">
    <div class="tablewrap">
      <div role="group" aria-label="Day" class="hdr" style="min-width:560px;justify-content:space-between;gap:4px">
        <?php foreach ($week as $d): ?>
          <a class="tab" href="<?= url('/admin/rooms?date=' . $d['date']) ?>" aria-pressed="<?= $d['date'] === $date ? 'true' : 'false' ?>"><?= e($d['label']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php foreach (['room' => ['Rooms', 'room'], 'cottage' => ['Cottages', 'cottage']] as $type => [$heading, $word]): ?>
    <section class="card cardbd" aria-labelledby="<?= $type ?>-h">
      <div class="hdr" style="justify-content:space-between;align-items:baseline">
        <h2 id="<?= $type ?>-h" class="h2"><?= $heading ?></h2>
        <span class="muted small"><?= e($selLabel) ?>: <?= $plural($free($units[$type]), $word) ?> free of <?= count($units[$type]) ?></span>
      </div>
      <div class="tiles">
        <?php foreach ($units[$type] as $u): ?>
          <?php $detail = $u['name'] . ' on ' . $selLabel . ': ' . ($u['occupied'] ? 'occupied by ' . $u['guest'] . '.' : 'free to book.'); ?>
          <button type="button" class="tile" data-state="<?= $u['occupied'] ? 'occupied' : 'free' ?>" data-detail="<?= e($detail) ?>" aria-label="<?= e($detail) ?>"><?= (int)$u['n'] ?></button>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <div class="hdr" style="justify-content:space-between;gap:20px">
    <p id="unit-detail" style="margin:0" aria-live="polite">Select a room or cottage to see its status on <?= e($selLabel) ?>.</p>
    <div class="legend"><span><i></i>Free</span><span><i class="occ"></i>Occupied</span></div>
  </div>
</div>

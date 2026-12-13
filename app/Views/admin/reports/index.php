<?php
$count = count($days);
$avg = $count ? (int)round(array_sum(array_column($days, 'pct')) / $count) : 0;
$busiest = $days ? array_reduce($days, fn($c, $d) => $c === null || $d['free'] < $c['free'] ? $d : $c) : null;
$full = count(array_filter($days, fn($d) => $d['free'] === 0));
$labels = ['paid' => 'Paid via GCash', 'awaiting' => 'Awaiting payment', 'refund' => 'Refund due', 'refunded' => 'Refunded'];
$hot = array_values(array_filter($days, fn($d) => $d['pct'] >= 90));
usort($hot, fn($a, $b) => $b['pct'] <=> $a['pct']);
?>
<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">Reports</span><h1 class="h1">The period in numbers</h1></div>
  </header>

  <div class="hdr" style="gap:12px">
    <div role="group" aria-label="Period" class="hdr" style="gap:4px">
      <?php foreach ($presets as $label => [$pf, $pt]): ?>
        <a class="tab" href="<?= url('/admin/reports?from=' . $pf . '&to=' . $pt) ?>" aria-pressed="<?= $from === $pf && $to === $pt ? 'true' : 'false' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </div>
    <form class="hdr" method="get" action="<?= url('/admin/reports') ?>" style="gap:8px">
      <label for="from" class="muted small">From</label>
      <input id="from" class="field" style="width:auto" type="date" name="from" value="<?= e($from) ?>">
      <label for="to" class="muted small">To</label>
      <input id="to" class="field" style="width:auto" type="date" name="to" value="<?= e($to) ?>">
      <button class="btn btn-o btn-s">Update</button>
    </form>
  </div>

  <section class="stats" aria-label="Report numbers">
    <div class="card stat"><span class="muted small">Average occupancy</span><span class="statn"><?= $avg ?>%</span><span class="muted small">Rooms and cottages</span></div>
    <div class="card stat"><span class="muted small">Busiest day</span><span class="statn"><?= $busiest ? e(explode(' ', $busiest['label'])[1]) : '–' ?></span><span class="muted small"><?= $busiest ? e($busiest['label']) . ', fewest units left' : 'No data' ?></span></div>
    <div class="card stat"><span class="muted small">Fully booked days</span><span class="statn"><?= $full ?></span><span class="muted small">No room or cottage free</span></div>
    <div class="card stat"><span class="muted small">Collected via GCash</span><span class="statn" style="font-size:32px"><?= money((float)$revenue) ?></span><span class="muted small">Paid in this period</span></div>
  </section>

  <section class="card cardbd" aria-labelledby="oc-h">
    <div class="hdr" style="justify-content:space-between;align-items:baseline">
      <h2 id="oc-h" class="h2">Occupancy by day</h2>
      <div class="legend"><span><i class="ok"></i>Under 90%</span><span><i class="hot"></i>90% or more</span></div>
    </div>
    <div class="chart" role="group" aria-label="Daily occupancy, <?= e(date('j M', strtotime($from))) ?> to <?= e(date('j M Y', strtotime($to))) ?>">
      <div class="yaxis" aria-hidden="true"><span>100%</span><span>50%</span><span>0%</span></div>
      <div class="plotscroll">
        <div class="plot" style="--count:<?= $count ?>">
          <div class="glines" aria-hidden="true"><i style="bottom:50%"></i><i class="hotline" style="bottom:90%"></i></div>
          <?php foreach ($days as $i => $d): $isHot = $d['pct'] >= 90; ?>
            <a class="col" href="<?= url('/admin/rooms?date=' . $d['date']) ?>" data-hot="<?= $isHot ? 'true' : 'false' ?>" style="--h:<?= (int)$d['pct'] ?>%;--n:<?= $i ?>" aria-label="<?= e($d['long']) ?>: <?= (int)$d['pct'] ?> percent occupied">
              <span class="barzone" data-tip="<?= e($d['long']) ?> · <?= (int)$d['pct'] ?>%"><span class="colbar"></span></span>
              <span class="collbl"><?= e(date('j', strtotime($d['date']))) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <span class="muted small">Day of the month along the bottom. Select a day to see its rooms and cottages.</span>
  </section>

  <section class="card cardbd" aria-labelledby="hot-h">
    <div class="hdr" style="justify-content:space-between;align-items:baseline">
      <h2 id="hot-h" class="h2">Hotspots</h2>
      <span class="muted small">Days at 90% or more</span>
    </div>
    <?php if ($hot): ?>
      <div class="hdr stagger" style="gap:10px">
        <?php foreach ($hot as $d): ?>
          <a class="chip" data-pay="refund" href="<?= url('/admin/rooms?date=' . $d['date']) ?>"><?= e($d['long']) ?> · <?= (int)$d['pct'] ?>%</a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <span class="muted">No day in this period reaches 90% occupancy.</span>
    <?php endif; ?>
  </section>

  <section class="card cardbd" aria-labelledby="st-h">
    <h2 id="st-h" class="h2">Reservations by payment status</h2>
    <div class="bars stagger">
      <?php foreach ($statuses as $s => $n): ?>
        <div class="bar2">
          <span class="chipcol"><?= chip($s) ?></span>
          <progress class="reveal" max="<?= max($totalRows, 1) ?>" value="<?= (int)$n ?>" style="flex:1" aria-label="<?= e($labels[$s]) ?>: <?= (int)$n ?>"></progress>
          <span class="val"><?= (int)$n ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

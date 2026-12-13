<?php
$roomPct = $tonight['rooms']['total'] ? round($tonight['rooms']['occupied'] / $tonight['rooms']['total'] * 100) : 0;
$cotPct = $tonight['cottages']['total'] ? round($tonight['cottages']['occupied'] / $tonight['cottages']['total'] * 100) : 0;
$check = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7"></path></svg>';
?>
<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow"><?= date('l, j F') ?></span><h1 class="h1">Today at the resort</h1></div>
  </header>

  <section class="stats" aria-label="Key numbers">
    <div class="card stat"><span class="muted small">Awaiting approval</span><span class="statn"><?= (int)$needs ?></span><span class="muted small">Paid, availability to confirm</span></div>
    <div class="card stat"><span class="muted small">Arriving today</span><span class="statn"><?= (int)$arriving ?></span><span class="muted small">Rooms and cottages combined</span></div>
    <div class="card stat"><span class="muted small">Paid by GCash this week</span><span class="statn"><?= (int)$paidWeek ?></span><span class="muted small">Confirmed automatically</span></div>
    <div class="statdark">
      <span class="small" style="color:#B9C7C4">Occupied tonight</span>
      <div style="display:flex;flex-direction:column;gap:10px">
        <div class="barrow"><span class="lbl">Rooms</span><span class="bar"><span class="reveal" style="width:<?= $roomPct ?>%"></span></span><span class="val"><?= (int)$tonight['rooms']['occupied'] ?>/<?= (int)$tonight['rooms']['total'] ?></span></div>
        <div class="barrow"><span class="lbl">Cottages</span><span class="bar"><span class="reveal" style="width:<?= $cotPct ?>%"></span></span><span class="val"><?= (int)$tonight['cottages']['occupied'] ?>/<?= (int)$tonight['cottages']['total'] ?></span></div>
      </div>
    </div>
  </section>

  <div class="split">
    <section class="card" style="flex:999 1 520px;min-width:0;overflow:hidden" aria-labelledby="att-h">
      <div class="cardhd">
        <h2 id="att-h" class="h2">Needs your attention</h2>
        <a class="link" href="<?= url('/admin/reservations') ?>">View all reservations</a>
      </div>
      <div>
        <?php foreach ($attention as $row): ?>
          <div class="row r3">
            <span class="two"><strong><?= e($row['customer']) ?></strong><span class="muted small"><?= e($row['accommodation']) ?> · <?= e(fmt_stay($row)) ?></span></span>
            <span><?= chip($row['pay']) ?></span>
            <span class="end"><?php $back = '/admin'; require BASE_PATH . '/app/Views/partials/reservation_actions.php'; ?></span>
          </div>
        <?php endforeach; ?>
        <?php if (!$attention): ?><div class="empty">All caught up. Nothing needs approval or a refund.</div><?php endif; ?>
      </div>
    </section>

    <section class="card cardbd" style="flex:1 1 300px;min-width:0" aria-labelledby="pay-h">
      <div class="hdr" style="justify-content:space-between">
        <h2 id="pay-h" class="h2">Payment activity</h2>
        <a class="link" href="<?= url('/admin/payments') ?>">Details</a>
      </div>
      <div class="feeds stagger">
        <?php foreach ($activity as $a): ?>
          <div class="feed">
            <span class="ico" aria-hidden="true"><?= $check ?></span>
            <span class="two" style="display:flex;flex-direction:column"><strong><?= $a['kind'] === 'paid' ? 'Payment confirmed' : 'Refund sent to GCash' ?></strong><span class="muted small"><?= e($a['guest']) ?>, <?= e($a['unit']) ?> · <?= e(fmt_when($a['happened'])) ?></span></span>
          </div>
        <?php endforeach; ?>
        <?php if (!$activity): ?><span class="muted">No payments yet.</span><?php endif; ?>
      </div>
    </section>
  </div>

  <section class="card cardbd" aria-labelledby="wk-h">
    <div class="hdr" style="justify-content:space-between">
      <h2 id="wk-h" class="h2">This week at a glance</h2>
      <span class="muted small">Select a day to open it in Rooms and cottages</span>
    </div>
    <div class="tablewrap pad4">
      <div class="weekgrid">
        <?php foreach ($week as $d): $low = $d['free'] <= 3; ?>
          <a class="day" href="<?= url('/admin/rooms?date=' . $d['date']) ?>">
            <span class="small" style="font-weight:500"><?= e($d['label']) ?></span>
            <progress max="<?= (int)$d['total'] ?>" value="<?= (int)$d['occupied'] ?>" data-low="<?= $low ? 'true' : 'false' ?>" aria-label="<?= e($d['label']) ?>: <?= (int)$d['free'] ?> units free"></progress>
            <span class="lowtxt" data-low="<?= $low ? 'true' : 'false' ?>" style="font-weight:500"><?= $d['free'] === 0 ? 'Full' : (int)$d['free'] . ' units free' ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</div>

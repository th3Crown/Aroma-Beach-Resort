<?php
$notes = ['paid' => 'Paid by GCash', 'awaiting' => 'Waiting for the guest', 'refund' => 'Refund to send', 'refunded' => 'Returned to GCash', 'closed' => 'No payment'];
$check = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7"></path></svg>';
?>
<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">Payments</span><h1 class="h1">GCash, confirmed automatically</h1></div>
  </header>

  <section class="stats" aria-label="Payment numbers">
    <div class="card stat"><span class="muted small">Confirmed this week</span><span class="statn"><?= (int)$paidWeek ?></span><span class="muted small">By the gateway, no manual check</span></div>
    <div class="card stat"><span class="muted small">Awaiting payment</span><span class="statn"><?= (int)$awaiting ?></span><span class="muted small">Guest has not paid yet</span></div>
    <div class="card stat"><span class="muted small">Refunds due</span><span class="statn"><?= (int)$due ?></span><span class="muted small">Cancelled, to return to GCash</span></div>
    <div class="card stat"><span class="muted small">Refunded</span><span class="statn"><?= (int)$refunded ?></span><span class="muted small">Returned to the guest’s GCash</span></div>
  </section>

  <div class="split">
    <section class="card" style="flex:999 1 520px;min-width:0;overflow:hidden" aria-labelledby="tx-h">
      <div class="cardhd"><h2 id="tx-h" class="h2">Payments by reservation</h2></div>
      <div class="stagger">
        <?php foreach ($rows as $row): ?>
          <div class="row r3">
            <span class="two"><strong><?= e($row['customer']) ?></strong><span class="muted small"><?= e($row['accommodation']) ?> · <?= e(fmt_stay($row)) ?></span></span>
            <span><?= chip($row['pay']) ?></span>
            <span class="end">
              <?php if ($row['pay'] === 'refund'): ?>
                <form class="inl" method="post" action="<?= url('/admin/payments/' . (int)$row['payment_id'] . '/refund') ?>" data-busy="Sending…"><?= csrf_field() ?><input type="hidden" name="back" value="/admin/payments"><button class="btn btn-o btn-s">Refund</button></form>
              <?php else: ?>
                <span class="muted small"><?= e($notes[$row['pay']]) ?></span>
              <?php endif; ?>
            </span>
          </div>
        <?php endforeach; ?>
        <?php if (!$rows): ?><div class="empty">No reservations yet.</div><?php endif; ?>
      </div>
      <?php require BASE_PATH . '/app/Views/partials/pagination.php'; ?>
    </section>

    <div style="flex:1 1 300px;min-width:0;display:flex;flex-direction:column;gap:24px">
      <section class="card cardbd" aria-labelledby="gw-h">
        <h2 id="gw-h" class="h2">Payment gateway</h2>
        <div class="barrow" style="gap:10px"><span class="live" aria-hidden="true"></span><strong>Listening for payment notifications</strong></div>
        <div class="kv">
          <div><span class="muted">Mode</span><span><?= e($mode) ?></span></div>
          <div><span class="muted">Method</span><span>GCash only</span></div>
          <div><span class="muted">Last notification</span><span><?= $activity ? e(fmt_when($activity[0]['happened'])) : 'None yet' ?></span></div>
        </div>
        <p class="muted small" style="margin:0;padding-top:14px;border-top:1px solid var(--line2)">Live payments depend on the resort completing the gateway’s account registration.</p>
      </section>

      <section class="card cardbd" aria-labelledby="log-h">
        <h2 id="log-h" class="h2">Notification log</h2>
        <div class="feeds">
          <?php foreach ($activity as $a): ?>
            <div class="feed">
              <span class="ico" aria-hidden="true"><?= $check ?></span>
              <span style="display:flex;flex-direction:column"><strong><?= $a['kind'] === 'paid' ? 'Payment confirmed' : 'Refund sent to GCash' ?></strong><span class="muted small"><?= e($a['guest']) ?>, <?= e($a['unit']) ?> · <?= e(fmt_when($a['happened'])) ?></span></span>
            </div>
          <?php endforeach; ?>
          <?php if (!$activity): ?><span class="muted">Nothing received yet.</span><?php endif; ?>
        </div>
      </section>
    </div>
  </div>
</div>

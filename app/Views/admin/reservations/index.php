<?php
$tabs = [['all', 'All'], ['needs', 'Needs approval'], ['awaiting', 'Awaiting payment'], ['refunds', 'Refunds']];
?>
<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">Reservations</span><h1 class="h1">Every request in one place</h1></div>
  </header>

  <section class="card" style="min-width:0;overflow:hidden" aria-labelledby="req-h">
    <div class="cardhd">
      <h2 id="req-h" class="h2">Reservation requests</h2>
      <div class="hdr">
        <div role="group" aria-label="Filter requests" class="hdr" style="gap:4px">
          <?php foreach ($tabs as [$key, $label]): ?>
            <a class="tab" href="<?= e(page_url(['filter' => $key, 'page' => 1])) ?>" aria-pressed="<?= $filter === $key ? 'true' : 'false' ?>"><?= e($label) ?><span class="n"><?= (int)$counts[$key] ?></span></a>
          <?php endforeach; ?>
        </div>
        <form class="inl" method="get" action="<?= url('/admin/reservations') ?>" role="search" style="gap:8px">
          <input type="hidden" name="filter" value="<?= e($filter) ?>">
          <label for="q" style="position:absolute;left:-9999px">Search by guest, unit or code</label>
          <input id="q" class="field searchbox" type="search" name="q" value="<?= e($q) ?>" placeholder="Search guest, unit or code">
          <button class="btn btn-o btn-s">Search</button>
        </form>
      </div>
    </div>
    <div class="tablewrap">
      <div class="tablemin" role="table" aria-label="Reservation requests">
        <div role="row" class="row r5 head">
          <span role="columnheader" class="eyebrow small">Guest</span>
          <span role="columnheader" class="eyebrow small">Unit</span>
          <span role="columnheader" class="eyebrow small">Stay</span>
          <span role="columnheader" class="eyebrow small">Payment</span>
          <span role="columnheader" class="eyebrow small end">Action</span>
        </div>
        <div class="stagger">
          <?php foreach ($rows as $row): ?>
            <div role="row" class="row r5">
              <span role="cell" class="two"><strong><?= e($row['customer']) ?></strong><span class="muted small"><?= e($row['mobile']) ?></span></span>
              <span role="cell"><?= e($row['accommodation']) ?></span>
              <span role="cell"><?= e(fmt_stay($row)) ?></span>
              <span role="cell"><?= chip($row['pay']) ?></span>
              <span role="cell" class="end"><?php $back = '/admin/reservations'; require BASE_PATH . '/app/Views/partials/reservation_actions.php'; ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (!$rows): ?><div class="empty">Nothing matches right now.</div><?php endif; ?>
      </div>
    </div>
    <?php require BASE_PATH . '/app/Views/partials/pagination.php'; ?>
  </section>

  <?php if ($changes): ?>
  <section class="card" style="overflow:hidden" aria-labelledby="chg-h">
    <div class="cardhd"><h2 id="chg-h" class="h2">Change requests</h2><span class="muted small">Cancellations and new dates asked for by guests</span></div>
    <div class="stagger">
      <?php foreach ($changes as $c): ?>
        <div class="row r3">
          <span class="two"><strong><?= e($c['customer']) ?></strong><span class="muted small"><?= e($c['accommodation']) ?> · <?= e(fmt_stay(['check_in' => $c['check_in'], 'check_out' => $c['check_out'], 'type' => $c['acc_type']])) ?></span></span>
          <span class="two">
            <strong><?= $c['type'] === 'cancel' ? 'Wants to cancel' : 'Wants new dates' ?></strong>
            <span class="muted small">
              <?php if ($c['type'] === 'reschedule' && $c['new_check_in'] && $c['new_check_out']): ?><?= e(fmt_stay(['check_in' => $c['new_check_in'], 'check_out' => $c['new_check_out'], 'type' => $c['acc_type']])) ?> <?php endif; ?>
              <?= e((string)$c['reason']) ?>
            </span>
          </span>
          <span class="end acts">
            <form class="inl" method="post" action="<?= url('/admin/change-requests/' . (int)$c['id'] . '/approve') ?>"><?= csrf_field() ?><button class="btn btn-s">Approve</button></form>
            <form class="inl" method="post" action="<?= url('/admin/change-requests/' . (int)$c['id'] . '/reject') ?>"><?= csrf_field() ?><button class="btn btn-o btn-s">Decline</button></form>
          </span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</div>

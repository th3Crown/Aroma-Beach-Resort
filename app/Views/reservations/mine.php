<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">My reservations</span><h1 class="h1">Your bookings</h1></div>
    <div class="hdr"><a class="btn" href="<?= url('/availability?type=room') ?>">New reservation</a></div>
  </header>

  <section class="card" style="overflow:hidden">
    <div class="tablewrap">
      <div class="tablemin" role="table" aria-label="My reservations">
        <div role="row" class="row r5 head">
          <span role="columnheader" class="eyebrow small">Reservation</span>
          <span role="columnheader" class="eyebrow small">Stay</span>
          <span role="columnheader" class="eyebrow small">Total</span>
          <span role="columnheader" class="eyebrow small">Payment</span>
          <span role="columnheader" class="eyebrow small end">Manage</span>
        </div>
        <div class="stagger">
          <?php foreach ($reservations as $r): $pay = pay_state($r); ?>
            <div role="row" class="row r5">
              <span role="cell" class="two"><strong><?= e($r['accommodation']) ?></strong><span class="muted small"><?= e($r['code']) ?> · <?= e(status_label($r + ['pay' => $pay])) ?></span></span>
              <span role="cell"><?= e(fmt_stay($r)) ?></span>
              <span role="cell"><?= money((float)$r['total']) ?></span>
              <span role="cell"><?= chip($pay) ?></span>
              <span role="cell" class="end">
                <?php if (in_array($r['status'], ['pending', 'confirmed'], true)): ?>
                  <details class="more">
                    <summary class="link">Change or cancel</summary>
                    <div class="panel">
                      <form method="post" action="<?= url('/reservations/' . (int)$r['id'] . '/cancel') ?>">
                        <?= csrf_field() ?>
                        <input class="field" name="reason" placeholder="Reason">
                        <button class="btn btn-o btn-s">Request cancellation</button>
                      </form>
                      <form method="post" action="<?= url('/reservations/' . (int)$r['id'] . '/reschedule') ?>">
                        <?= csrf_field() ?>
                        <input class="field" type="date" name="new_check_in" required aria-label="New check-in">
                        <input class="field" type="date" name="new_check_out" required aria-label="New check-out">
                        <button class="btn btn-o btn-s">Request new dates</button>
                      </form>
                    </div>
                  </details>
                <?php else: ?>
                  <span class="muted small">—</span>
                <?php endif; ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (!$reservations): ?>
          <div class="empty">No reservations yet. <a href="<?= url('/availability?type=room') ?>">Check availability</a> to make your first one.</div>
        <?php endif; ?>
      </div>
    </div>
    <?php require BASE_PATH . '/app/Views/partials/pagination.php'; ?>
  </section>
</div>

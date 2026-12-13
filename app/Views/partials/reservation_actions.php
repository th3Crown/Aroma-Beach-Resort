<?php
$id = (int)$row['id'];
$st = $row['status'];
?>
<?php if ($st === 'pending'): ?>
  <span class="acts">
    <form class="inl" method="post" action="<?= url("/admin/reservations/$id/approve") ?>"><?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>"><button class="btn btn-s">Approve</button></form>
    <form class="inl" method="post" action="<?= url("/admin/reservations/$id/reject") ?>"><?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>"><button class="btn btn-o btn-s">Reject</button></form>
  </span>
<?php elseif ($row['pay'] === 'refund'): ?>
  <form class="inl" method="post" action="<?= url('/admin/payments/' . (int)$row['payment_id'] . '/refund') ?>" data-busy="Sending…"><?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>"><button class="btn btn-o btn-s">Refund</button></form>
<?php elseif ($st === 'confirmed'): ?>
  <form class="inl" method="post" action="<?= url("/admin/reservations/$id/complete") ?>"><?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>"><button class="btn btn-o btn-s">Mark completed</button></form>
<?php else: ?>
  <span class="muted small"><?= e(status_label($row)) ?></span>
<?php endif; ?>

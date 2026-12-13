<?php
$tabs = [['all', 'All'], ['room', 'Rooms'], ['cottage', 'Cottages']];
$isEdit = (bool)$edit;
$back = here(['edit' => null]);
?>
<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">Accommodations</span><h1 class="h1">Rooms, cottages and rates</h1></div>
  </header>

  <section class="stats" aria-label="Totals">
    <div class="card stat"><span class="muted small">Rooms bookable</span><span class="statn"><?= (int)$summary['room']['active'] ?></span><span class="muted small">of <?= (int)$summary['room']['total'] ?> listed</span></div>
    <div class="card stat"><span class="muted small">Cottages bookable</span><span class="statn"><?= (int)$summary['cottage']['active'] ?></span><span class="muted small">of <?= (int)$summary['cottage']['total'] ?> listed</span></div>
  </section>

  <section class="card cardbd" aria-labelledby="form-h">
    <h2 id="form-h" class="h2"><?= $isEdit ? 'Edit ' . e($edit['name']) : 'Add a room or cottage' ?></h2>
    <form class="form" method="post" action="<?= url($isEdit ? '/admin/accommodations/' . (int)$edit['id'] : '/admin/accommodations') ?>" data-busy="Saving…">
      <?= csrf_field() ?>
      <input type="hidden" name="back" value="<?= e($back) ?>">
      <div class="inline">
        <div class="fld">
          <label for="a-type">Type</label>
          <?php if ($isEdit): ?>
            <input id="a-type" class="field" value="<?= $edit['type'] === 'cottage' ? 'Cottage, day use' : 'Room, overnight' ?>" disabled>
          <?php else: ?>
            <select id="a-type" class="field" name="type"><option value="room">Room, overnight</option><option value="cottage">Cottage, day use</option></select>
          <?php endif; ?>
        </div>
        <div class="fld"><label for="a-name">Name</label><input id="a-name" class="field" name="name" maxlength="100" required value="<?= e($edit['name'] ?? '') ?>"></div>
        <div class="fld"><label for="a-cap">Guests (pax)</label><input id="a-cap" class="field" type="number" name="capacity" min="1" max="200" required value="<?= e((string)($edit['capacity'] ?? '')) ?>"></div>
        <div class="fld"><label for="a-rate">Rate (PHP)</label><input id="a-rate" class="field" type="number" name="rate" min="1" step="0.01" required value="<?= e((string)($edit['rate'] ?? '')) ?>"></div>
      </div>
      <div class="fld"><label for="a-desc">Description</label><input id="a-desc" class="field" name="description" maxlength="500" value="<?= e($edit['description'] ?? '') ?>"></div>
      <div class="hdr">
        <button class="btn"><?= $isEdit ? 'Save changes' : 'Add' ?></button>
        <?php if ($isEdit): ?><a class="btn btn-o" href="<?= url($back) ?>">Cancel</a><?php endif; ?>
      </div>
      <p class="muted small" style="margin:0">Rooms are charged per night and cottages per day. A new rate applies to new bookings only, not to bookings already made.</p>
    </form>
  </section>

  <section class="card" style="min-width:0;overflow:hidden" aria-labelledby="acc-h">
    <div class="cardhd">
      <h2 id="acc-h" class="h2">All accommodations</h2>
      <div class="hdr">
        <div role="group" aria-label="Filter" class="hdr" style="gap:4px">
          <?php foreach ($tabs as [$key, $label]): ?>
            <a class="tab" href="<?= e(page_url(['type' => $key, 'page' => 1, 'edit' => null])) ?>" aria-pressed="<?= $type === $key ? 'true' : 'false' ?>"><?= e($label) ?></a>
          <?php endforeach; ?>
        </div>
        <form class="inl" method="get" action="<?= url('/admin/accommodations') ?>" role="search" style="gap:8px">
          <input type="hidden" name="type" value="<?= e($type) ?>">
          <label for="q" style="position:absolute;left:-9999px">Search accommodations</label>
          <input id="q" class="field searchbox" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name">
          <button class="btn btn-o btn-s">Search</button>
        </form>
      </div>
    </div>
    <div class="tablewrap">
      <div class="tablemin" role="table" aria-label="Accommodations">
        <div role="row" class="row r5 head">
          <span role="columnheader" class="eyebrow small">Name</span>
          <span role="columnheader" class="eyebrow small">Guests</span>
          <span role="columnheader" class="eyebrow small">Rate</span>
          <span role="columnheader" class="eyebrow small">Status</span>
          <span role="columnheader" class="eyebrow small end">Action</span>
        </div>
        <div class="stagger">
          <?php foreach ($rows as $a): ?>
            <div role="row" class="row r5">
              <span role="cell" class="two"><strong><?= e($a['name']) ?></strong><span class="muted small"><?= e($a['description']) ?></span></span>
              <span role="cell">Up to <?= (int)$a['capacity'] ?></span>
              <span role="cell"><?= money((float)$a['rate']) ?> <span class="muted small"><?= $a['type'] === 'cottage' ? 'per day' : 'per night' ?></span></span>
              <span role="cell"><?= $a['status'] === 'active' ? 'Bookable' : '<span class="muted">Hidden</span>' ?></span>
              <span role="cell" class="end acts">
                <a class="link" href="<?= e(page_url(['edit' => (int)$a['id']])) ?>">Edit</a>
                <form class="inl" method="post" action="<?= url('/admin/accommodations/' . (int)$a['id'] . '/toggle') ?>" data-busy="Saving…">
                  <?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>">
                  <button class="btn btn-o btn-s"><?= $a['status'] === 'active' ? 'Hide' : 'Show' ?></button>
                </form>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (!$rows): ?><div class="empty">Nothing matches.</div><?php endif; ?>
      </div>
    </div>
    <?php require BASE_PATH . '/app/Views/partials/pagination.php'; ?>
  </section>
</div>

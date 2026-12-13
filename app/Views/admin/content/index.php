<?php
$isEdit = (bool)$edit;
$back = here(['edit' => null]);
$action = $isEdit ? '/admin/content/' . $kind . '/' . (int)$edit['id'] : '/admin/content/' . $kind;
$v = fn(string $k) => e((string)($edit[$k] ?? ''));
?>
<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">Resort content</span><h1 class="h1">What guests read on the website</h1></div>
    <div role="group" aria-label="Content type" class="hdr" style="gap:4px">
      <?php foreach ($kinds as $key => [, $label]): ?>
        <a class="tab" href="<?= e(url('/admin/content?kind=' . $key)) ?>" aria-pressed="<?= $kind === $key ? 'true' : 'false' ?>"><?= e($label) ?><span class="n"><?= (int)$counts[$key] ?></span></a>
      <?php endforeach; ?>
    </div>
  </header>

  <section class="card cardbd" aria-labelledby="form-h">
    <h2 id="form-h" class="h2"><?= $isEdit ? 'Edit' : 'Add' ?> <?= e($kind) ?></h2>
    <form class="form" method="post" action="<?= url($action) ?>" data-busy="Saving…">
      <?= csrf_field() ?>
      <input type="hidden" name="back" value="<?= e($back) ?>">
      <?php if ($kind === 'facility'): ?>
        <div class="fld"><label for="f-name">Name</label><input id="f-name" class="field" name="name" maxlength="120" required value="<?= $v('name') ?>"></div>
        <div class="fld"><label for="f-desc">Description</label><input id="f-desc" class="field" name="description" maxlength="500" value="<?= $v('description') ?>"></div>
      <?php elseif ($kind === 'package'): ?>
        <div class="inline">
          <div class="fld"><label for="p-name">Name</label><input id="p-name" class="field" name="name" maxlength="120" required value="<?= $v('name') ?>"></div>
          <div class="fld"><label for="p-price">Price (PHP, added once per booking)</label><input id="p-price" class="field" type="number" name="price" min="0" step="0.01" required value="<?= $v('price') ?>"></div>
          <div class="fld"><label for="p-status">Status</label>
            <select id="p-status" class="field" name="status">
              <option value="active" <?= ($edit['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Shown and bookable</option>
              <option value="inactive" <?= ($edit['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Hidden</option>
            </select>
          </div>
        </div>
        <div class="fld"><label for="p-inc">Inclusions</label><input id="p-inc" class="field" name="inclusions" maxlength="500" value="<?= $v('inclusions') ?>"></div>
        <div class="fld"><label for="p-desc">Description</label><input id="p-desc" class="field" name="description" maxlength="500" value="<?= $v('description') ?>"></div>
      <?php else: ?>
        <div class="inline">
          <div class="fld"><label for="o-title">Title</label><input id="o-title" class="field" name="title" maxlength="120" required value="<?= $v('title') ?>"></div>
          <div class="fld" style="flex:0 1 120px"><label for="o-order">Order</label><input id="o-order" class="field" type="number" name="sort_order" value="<?= $isEdit ? $v('sort_order') : (int)count($rows) + 1 ?>"></div>
        </div>
        <div class="fld"><label for="o-body">Policy text</label><input id="o-body" class="field" name="body" maxlength="1000" required value="<?= $v('body') ?>"></div>
      <?php endif; ?>
      <div class="hdr">
        <button class="btn"><?= $isEdit ? 'Save changes' : 'Add' ?></button>
        <?php if ($isEdit): ?><a class="btn btn-o" href="<?= url($back) ?>">Cancel</a><?php endif; ?>
      </div>
    </form>
  </section>

  <section class="card" style="overflow:hidden" aria-labelledby="list-h">
    <div class="cardhd"><h2 id="list-h" class="h2"><?= e($kinds[$kind][1]) ?></h2></div>
    <div class="stagger">
      <?php foreach ($rows as $row): ?>
        <div class="row r3">
          <span class="two">
            <strong><?= e($row['name'] ?? $row['title']) ?><?php if ($kind === 'package'): ?> <span class="price">· <?= money((float)$row['price']) ?></span><?php endif; ?></strong>
            <span class="muted small"><?= e((string)($kind === 'package' ? $row['inclusions'] : ($row['description'] ?? $row['body']))) ?></span>
          </span>
          <span class="muted small"><?= $kind === 'package' ? ($row['status'] === 'active' ? 'Shown' : 'Hidden') : ($kind === 'policy' ? 'Order ' . (int)$row['sort_order'] : '') ?></span>
          <span class="end acts">
            <a class="link" href="<?= e(url('/admin/content?kind=' . $kind . '&edit=' . (int)$row['id'])) ?>">Edit</a>
            <form class="inl" method="post" action="<?= url('/admin/content/' . $kind . '/' . (int)$row['id'] . '/delete') ?>" data-busy="Deleting…">
              <?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>">
              <button class="btn btn-o btn-s">Delete</button>
            </form>
          </span>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if (!$rows): ?><div class="empty">Nothing here yet.</div><?php endif; ?>
  </section>
</div>

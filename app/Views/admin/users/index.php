<?php
$tabs = [['all', 'All'], ['customer', 'Customers'], ['staff', 'Staff'], ['admin', 'Admins']];
$back = here();
$me = auth_user()['id'];
?>
<div class="view">
  <header class="hd">
    <div class="hdl"><span class="eyebrow">Users</span><h1 class="h1">Who can sign in and what they can do</h1></div>
  </header>

  <section class="card cardbd" aria-labelledby="new-h">
    <h2 id="new-h" class="h2">Add a staff or admin account</h2>
    <form class="form" method="post" action="<?= url('/admin/users') ?>" data-busy="Creating…" autocomplete="off">
      <?= csrf_field() ?>
      <input type="hidden" name="back" value="<?= e($back) ?>">
      <div class="inline">
        <div class="fld"><label for="u-name">Name</label><input id="u-name" class="field" name="name" maxlength="120" required></div>
        <div class="fld"><label for="u-email">Email</label><input id="u-email" class="field" type="email" name="email" maxlength="160" required></div>
        <div class="fld"><label for="u-mobile">Mobile</label><input id="u-mobile" class="field" name="mobile" maxlength="20"></div>
      </div>
      <div class="inline">
        <div class="fld"><label for="u-pass">Temporary password (8+ characters)</label><input id="u-pass" class="field" type="password" name="password" minlength="8" required autocomplete="new-password"></div>
        <div class="fld"><label for="u-role">Role</label><select id="u-role" class="field" name="role"><option value="staff">Staff</option><option value="admin">Admin</option></select></div>
      </div>
      <div class="hdr"><button class="btn">Create account</button></div>
    </form>
  </section>

  <section class="card" style="min-width:0;overflow:hidden" aria-labelledby="usr-h">
    <div class="cardhd">
      <h2 id="usr-h" class="h2">Accounts</h2>
      <div class="hdr">
        <div role="group" aria-label="Filter" class="hdr" style="gap:4px">
          <?php foreach ($tabs as [$key, $label]): ?>
            <a class="tab" href="<?= e(page_url(['role' => $key, 'page' => 1])) ?>" aria-pressed="<?= $role === $key ? 'true' : 'false' ?>"><?= e($label) ?><span class="n"><?= (int)$counts[$key] ?></span></a>
          <?php endforeach; ?>
        </div>
        <form class="inl" method="get" action="<?= url('/admin/users') ?>" role="search" style="gap:8px">
          <input type="hidden" name="role" value="<?= e($role) ?>">
          <label for="q" style="position:absolute;left:-9999px">Search users</label>
          <input id="q" class="field searchbox" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email or mobile">
          <button class="btn btn-o btn-s">Search</button>
        </form>
      </div>
    </div>
    <div class="tablewrap">
      <div class="tablemin" role="table" aria-label="Accounts">
        <div role="row" class="row r5 head">
          <span role="columnheader" class="eyebrow small">Name</span>
          <span role="columnheader" class="eyebrow small">Role</span>
          <span role="columnheader" class="eyebrow small">Joined</span>
          <span role="columnheader" class="eyebrow small">Status</span>
          <span role="columnheader" class="eyebrow small end">Action</span>
        </div>
        <div class="stagger">
          <?php foreach ($rows as $u): $self = (int)$u['id'] === $me; ?>
            <div role="row" class="row r5">
              <span role="cell" class="two"><strong><?= e($u['name']) ?><?= $self ? ' (you)' : '' ?></strong><span class="muted small"><?= e($u['email']) ?></span></span>
              <span role="cell">
                <form class="inl" method="post" action="<?= url('/admin/users/' . (int)$u['id'] . '/role') ?>" data-busy="Saving…" style="gap:6px">
                  <?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>">
                  <select class="field" name="role" aria-label="Role for <?= e($u['name']) ?>" style="width:auto;min-height:36px" <?= $self ? 'disabled' : '' ?>>
                    <?php foreach (['customer', 'staff', 'admin'] as $ro): ?><option value="<?= $ro ?>" <?= $u['role'] === $ro ? 'selected' : '' ?>><?= ucfirst($ro) ?></option><?php endforeach; ?>
                  </select>
                  <?php if (!$self): ?><button class="btn btn-o btn-s">Save</button><?php endif; ?>
                </form>
              </span>
              <span role="cell"><?= e(date('j M Y', strtotime($u['created_at']))) ?></span>
              <span role="cell"><?= $u['is_active'] ? 'Active' : '<span class="muted">Disabled</span>' ?></span>
              <span role="cell" class="end">
                <?php if (!$self): ?>
                  <form class="inl" method="post" action="<?= url('/admin/users/' . (int)$u['id'] . '/toggle') ?>" data-busy="Saving…">
                    <?= csrf_field() ?><input type="hidden" name="back" value="<?= e($back) ?>">
                    <button class="btn btn-o btn-s"><?= $u['is_active'] ? 'Disable' : 'Enable' ?></button>
                  </form>
                <?php endif; ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (!$rows): ?><div class="empty">No accounts match.</div><?php endif; ?>
      </div>
    </div>
    <?php require BASE_PATH . '/app/Views/partials/pagination.php'; ?>
  </section>
</div>

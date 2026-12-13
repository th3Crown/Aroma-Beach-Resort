<nav class="pager" aria-label="Pages">
  <span class="muted small">Showing <?= $pager->from() ?>–<?= $pager->to() ?> of <?= $pager->total ?></span>
  <?php if ($pager->pages > 1): ?>
    <div class="pages">
      <a class="pg" href="<?= e(page_url(['page' => $pager->page - 1])) ?>" <?= $pager->page === 1 ? 'aria-disabled="true"' : '' ?>>Previous</a>
      <?php foreach ($pager->links() as $i): ?>
        <?php if ($i === null): ?>
          <span class="pgap">…</span>
        <?php else: ?>
          <a class="pg" href="<?= e(page_url(['page' => $i])) ?>" <?= $i === $pager->page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
      <a class="pg" href="<?= e(page_url(['page' => $pager->page + 1])) ?>" <?= $pager->page === $pager->pages ? 'aria-disabled="true"' : '' ?>>Next</a>
    </div>
  <?php endif; ?>
</nav>

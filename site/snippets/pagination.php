<?php if ($pagination->hasPages()): ?>
  <nav class="mt-12 flex items-center justify-between gap-4 border-t border-line pt-6" aria-label="Pagination">
    <?php if ($pagination->hasPrevPage()): ?>
      <a class="btn-secondary" href="<?= $pagination->prevPageUrl() ?>" rel="prev">← Newer</a>
    <?php else: ?>
      <span></span>
    <?php endif ?>

    <p class="text-sm text-ink/70">Page <?= $pagination->page() ?> of <?= $pagination->pages() ?></p>

    <?php if ($pagination->hasNextPage()): ?>
      <a class="btn-secondary" href="<?= $pagination->nextPageUrl() ?>" rel="next">Older →</a>
    <?php else: ?>
      <span></span>
    <?php endif ?>
  </nav>
<?php endif ?>

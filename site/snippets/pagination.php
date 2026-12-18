<?php if ($pagination->hasPages()): ?>
  <nav class="mt-12 flex items-center justify-between gap-4 border-t border-line pt-6" aria-label="<?= esc(t('pagination.label')) ?>">
    <?php if ($pagination->hasPrevPage()): ?>
      <a class="btn-secondary" href="<?= $pagination->prevPageUrl() ?>" rel="prev"><?= esc(t('pagination.newer')) ?></a>
    <?php else: ?>
      <span></span>
    <?php endif ?>

    <p class="text-sm text-ink/70"><?= esc(tt('pagination.summary', replace: ['current' => $pagination->page(), 'total' => $pagination->pages()])) ?></p>

    <?php if ($pagination->hasNextPage()): ?>
      <a class="btn-secondary" href="<?= $pagination->nextPageUrl() ?>" rel="next"><?= esc(t('pagination.older')) ?></a>
    <?php else: ?>
      <span></span>
    <?php endif ?>
  </nav>
<?php endif ?>

<?php
$ancestors = $page->parents()->listed()->flip();

// Only show breadcrumbs on subpages with a visible ancestor below Home.
if ($ancestors->isEmpty()) {
  return;
}
?>
<nav class="container-page pt-6 text-xs text-ink/70" aria-label="<?= esc(t('nav.breadcrumb')) ?>">
  <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
    <li class="inline-flex items-center gap-2">
      <a class="inline-flex min-h-6 items-center hover:text-forest" href="<?= $site->url() ?>"><?= t('nav.home') ?></a>
    </li>
    <?php foreach ($ancestors as $ancestor): ?>
      <li class="inline-flex items-center gap-2">
        <span aria-hidden="true" class="text-ink/40">/</span>
        <a class="inline-flex min-h-6 items-center hover:text-forest" href="<?= $ancestor->url() ?>"><?= esc($ancestor->title()) ?></a>
      </li>
    <?php endforeach ?>
    <li class="inline-flex items-center gap-2">
      <span aria-hidden="true" class="text-ink/40">/</span>
      <span aria-current="page" class="inline-flex min-h-6 items-center text-ink/80"><?= esc($page->title()) ?></span>
    </li>
  </ol>
</nav>

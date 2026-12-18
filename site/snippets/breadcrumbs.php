<?php
$ancestors = $page->parents()->listed()->flip();
?>
<nav class="container-page py-6 text-xs text-ink/70" aria-label="<?= esc(t('nav.breadcrumb')) ?>">
  <ol class="flex flex-wrap items-center gap-2">
    <li><a class="hover:text-forest" href="<?= $site->url() ?>"><?= t('nav.home') ?></a></li>
    <?php foreach ($ancestors as $ancestor): ?>
      <li aria-hidden="true">/</li>
      <li><a class="hover:text-forest" href="<?= $ancestor->url() ?>"><?= $ancestor->title() ?></a></li>
    <?php endforeach ?>
    <?php if (!$page->isHomePage()): ?>
      <li aria-hidden="true">/</li>
      <li aria-current="page" class="text-ink/80"><?= $page->title() ?></li>
    <?php endif ?>
  </ol>
</nav>

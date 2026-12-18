<?php snippet('head') ?>
<?php snippet('breadcrumbs') ?>
<?php snippet('page-hero', ['eyebrow' => t('faculties.eyebrow')]) ?>

<section class="container-page py-14 lg:py-16">
  <?php $faculties = $page->children()->listed(); ?>

  <?php if ($faculties->isNotEmpty()): ?>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($faculties as $faculty): ?>
        <?php snippet('card-page', ['item' => $faculty]) ?>
      <?php endforeach ?>
    </div>
  <?php else: ?>
    <p class="text-ink/70"><?= t('faculties.empty') ?></p>
  <?php endif ?>

  <?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
    <div class="mx-auto mt-16 max-w-4xl">
      <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
    </div>
  <?php endif ?>
</section>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

<?php snippet('head') ?>
<?php snippet('breadcrumbs') ?>
<?php snippet('page-hero', ['eyebrow' => t('people.eyebrow')]) ?>

<section class="container-page py-14 lg:py-16">
  <?php $people = $page->children()->listed(); ?>

  <?php if ($people->isNotEmpty()): ?>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
      <?php foreach ($people as $person): ?>
        <?php snippet('card-person', ['person' => $person]) ?>
      <?php endforeach ?>
    </div>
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

<?php snippet('head') ?>
<?php snippet('page-hero', ['eyebrow' => t('campus.eyebrow')]) ?>
<?php snippet('breadcrumbs') ?>

<section class="container-page py-14 lg:py-16">
  <?php $places = $page->children()->listed(); ?>
  <?php if ($places->isNotEmpty()): ?>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($places as $place): ?>
        <?php snippet('card-page', ['item' => $place]) ?>
      <?php endforeach ?>
    </div>
  <?php endif ?>

  <?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
    <div class="mx-auto mt-16 max-w-4xl">
      <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
    </div>
  <?php endif ?>
</section>

<?php snippet('cta', [
  'eyebrow' => t('campus.cta.eyebrow'),
  'title' => t('campus.cta.title'),
  'text' => t('campus.cta.text'),
  'primaryLabel' => t('campus.cta.primary'),
  'primaryUrl' => $site->find('contact')?->url() ?? $site->url(),
  'secondaryLabel' => t('campus.cta.secondary'),
  'secondaryUrl' => $site->find('contact')?->url() ?? $site->url(),
]) ?>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

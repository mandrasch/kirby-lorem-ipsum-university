<?php snippet('head') ?>
<?php snippet('section-nav') ?>
<?php snippet('breadcrumbs') ?>
<?php snippet('page-hero', ['eyebrow' => 'Campus life']) ?>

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
  'eyebrow' => 'Come and see',
  'title' => 'Book a campus tour.',
  'text' => 'Walk the quad, sit in on a seminar, and meet current students. Tours run every Friday afternoon during term time.',
  'primaryLabel' => 'Book a tour',
  'primaryUrl' => $site->find('contact')?->url() ?? $site->url(),
  'secondaryLabel' => 'Contact us',
  'secondaryUrl' => $site->find('contact')?->url() ?? $site->url(),
]) ?>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

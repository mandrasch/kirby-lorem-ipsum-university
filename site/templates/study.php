<?php snippet('head') ?>
<?php snippet('breadcrumbs') ?>
<?php snippet('page-hero', ['eyebrow' => 'Academics']) ?>

<section class="container-page py-14 lg:py-16">
  <?php $programs = $page->children()->listed(); ?>

  <?php if ($programs->isNotEmpty()): ?>
    <div class="mb-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($programs as $program): ?>
        <?php snippet('card-program', ['program' => $program]) ?>
      <?php endforeach ?>
    </div>
  <?php endif ?>

  <?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
    <div class="mx-auto max-w-4xl">
      <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
    </div>
  <?php endif ?>
</section>

<?php snippet('cta', [
  'eyebrow' => 'Not sure where to start?',
  'title' => 'Talk to our study advisors.',
  'text' => 'Bring your questions about programs, credit transfer, or part-time study. We will help you find the right path.',
  'primaryLabel' => 'Book a consultation',
  'primaryUrl' => $site->find('contact')?->url() ?? $site->url(),
  'secondaryLabel' => 'Admissions',
  'secondaryUrl' => $site->find('admissions')?->url() ?? $site->url(),
]) ?>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

<?php snippet('head') ?>
<?php snippet('page-hero', ['eyebrow' => $page->parent()?->title() ?? t('department.eyebrow')]) ?>
<?php snippet('breadcrumbs') ?>

<section class="container-page py-14 lg:py-16">
  <?php
  $programs = $site->find('study')?->children()->listed()->filter(
    fn ($program) => $program->leadDepartments()->toPages()->has($page->id())
  );
  $people = $site->find('people')?->children()->listed()->filter(
    fn ($person) => $person->department()->toPages()->has($page->id())
  );
  ?>

  <?php if ($programs?->isNotEmpty()): ?>
    <div>
      <p class="eyebrow"><?= t('department.studyEyebrow') ?></p>
      <h2 class="mt-3 font-serif text-3xl font-semibold leading-tight text-ink"><?= t('department.programsTitle') ?></h2>

      <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($programs as $program): ?>
          <?php snippet('card-program', ['program' => $program]) ?>
        <?php endforeach ?>
      </div>
    </div>
  <?php endif ?>

  <?php if ($people?->isNotEmpty()): ?>
    <div class="mt-16">
      <p class="eyebrow"><?= t('department.peopleEyebrow') ?></p>
      <h2 class="mt-3 font-serif text-3xl font-semibold leading-tight text-ink"><?= t('department.peopleTitle') ?></h2>

      <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <?php foreach ($people as $person): ?>
          <?php snippet('card-person', ['person' => $person]) ?>
        <?php endforeach ?>
      </div>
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

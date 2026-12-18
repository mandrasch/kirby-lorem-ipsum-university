<?php snippet('head') ?>
<?php snippet('breadcrumbs') ?>
<?php snippet('page-hero', ['eyebrow' => t('faculty.eyebrow')]) ?>

<section class="container-page py-14 lg:py-16">
  <?php $departments = $page->children()->listed(); ?>

  <?php if ($departments->isNotEmpty()): ?>
    <div class="flex flex-wrap items-end justify-between gap-6">
      <div>
        <p class="eyebrow"><?= t('faculty.structureEyebrow') ?></p>
        <h2 class="mt-3 font-serif text-4xl font-semibold leading-tight text-ink"><?= t('faculty.departmentsTitle') ?></h2>
      </div>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($departments as $department): ?>
        <?php snippet('card-page', ['item' => $department]) ?>
      <?php endforeach ?>
    </div>
  <?php endif ?>

  <?php
  $programs = $site->find('study')?->children()->listed()->filter(
    fn ($program) => $program->leadDepartments()->toPages()->filter(
      fn ($department) => $department->parent()?->id() === $page->id()
    )->isNotEmpty()
  );
  ?>

  <?php if ($programs?->isNotEmpty()): ?>
    <div class="mt-16">
      <div class="flex flex-wrap items-end justify-between gap-6">
        <div>
          <p class="eyebrow"><?= t('faculty.studyEyebrow') ?></p>
          <h2 class="mt-3 font-serif text-4xl font-semibold leading-tight text-ink"><?= t('faculty.programsTitle') ?></h2>
        </div>
        <a class="link-arrow text-sm font-semibold text-forest" href="<?= $site->find('study')?->url() ?? $site->url() ?>"><?= t('faculty.allPrograms') ?></a>
      </div>

      <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($programs as $program): ?>
          <?php snippet('card-program', ['program' => $program]) ?>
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

<?php snippet('head') ?>

<?php $portrait = $page->portrait()->toFiles()->first() ?? $page->images()->first(); ?>
<section class="border-b border-line/70 bg-paper-deep/55">
  <div class="container-page grid gap-10 py-14 lg:grid-cols-[18rem_minmax(0,1fr)] lg:items-center lg:py-16">
    <div>
      <?php if ($portrait): ?>
        <?php snippet('image', [
          'image' => $portrait,
          'ratio' => '4/5',
          'loading' => 'eager',
          'sizes' => '(min-width: 1024px) 288px, 100vw',
        ]) ?>
      <?php endif ?>
    </div>
    <div class="max-w-2xl">
      <?php
      $department = $page->department()->toPages()->first();
      $faculty = $department?->parent();
      ?>
      <?php if ($department): ?>
        <p class="eyebrow">
          <?php if ($faculty?->template()->name() === 'faculty'): ?>
            <?= $faculty->title() ?> ·
          <?php endif ?>
          <a class="hover:text-forest" href="<?= $department->url() ?>"><?= $department->title() ?></a>
        </p>
      <?php elseif ($page->unit()->isNotEmpty()): ?>
        <p class="eyebrow"><?= $page->unit() ?></p>
      <?php endif ?>
      <h1 class="mt-3 font-serif text-5xl font-semibold leading-tight text-ink"><?= $page->title() ?></h1>
      <?php if ($page->role()->isNotEmpty()): ?>
        <p class="mt-3 font-serif text-2xl text-forest"><?= $page->role() ?></p>
      <?php endif ?>

      <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-ink/70">
        <?php if ($page->email()->isNotEmpty()): ?>
          <a class="underline decoration-line underline-offset-4 hover:text-forest" href="mailto:<?= $page->email() ?>"><?= $page->email() ?></a>
        <?php endif ?>
        <?php if ($page->phone()->isNotEmpty()): ?>
          <span><?= $page->phone() ?></span>
        <?php endif ?>
        <?php if ($page->officeHours()->isNotEmpty()): ?>
          <span><?= t('person.officeHours') ?> <?= $page->officeHours() ?></span>
        <?php endif ?>
      </div>

      <?php if ($page->bio()->isNotEmpty()): ?>
        <div class="prose-uni mt-6"><?= $page->bio()->kt() ?></div>
      <?php endif ?>
    </div>
  </div>
</section>

<?php snippet('breadcrumbs') ?>

<?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
  <section class="container-page py-14">
    <div class="mx-auto max-w-4xl">
      <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
    </div>
  </section>
<?php endif ?>

<section class="container-page pb-8">
  <?php $backPage = $department ?? $site->find('faculties'); ?>
  <a class="link-arrow text-sm font-semibold text-forest" href="<?= $backPage?->url() ?? $site->url() ?>">
    <?= $backPage && $backPage->title()->isNotEmpty()
      ? esc(tt('person.backTo', replace: ['title' => $backPage->title()->value()]))
      : t('person.backHome') ?>
  </a>
</section>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

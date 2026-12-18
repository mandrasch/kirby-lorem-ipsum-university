<?php snippet('head') ?>
<?php snippet('page-hero', ['eyebrow' => t('admissions.eyebrow')]) ?>
<?php snippet('breadcrumbs') ?>

<section class="container-page py-14 lg:py-16">
  <?php $deadlines = $page->deadlines()->toStructure(); ?>
  <?php if ($deadlines->isNotEmpty()): ?>
    <div class="mx-auto mb-16 max-w-4xl">
      <p class="eyebrow"><?= t('admissions.deadlinesEyebrow') ?></p>
      <h2 class="mt-3 font-serif text-3xl font-semibold text-ink"><?= t('admissions.deadlinesTitle') ?></h2>
      <div class="mt-6 overflow-hidden rounded-2xl border border-line bg-cream">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-line bg-paper-deep/70 text-xs uppercase tracking-[0.12em] text-ink/70">
            <tr>
              <th class="px-5 py-3 font-semibold"><?= t('admissions.milestone') ?></th>
              <th class="px-5 py-3 font-semibold"><?= t('admissions.date') ?></th>
              <th class="hidden px-5 py-3 font-semibold sm:table-cell"><?= t('admissions.note') ?></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-line/70">
            <?php foreach ($deadlines as $deadline): ?>
              <tr>
                <td class="px-5 py-4 font-medium text-ink"><?= $deadline->label() ?></td>
                <td class="px-5 py-4 text-forest"><?= $deadline->date()->toDate('d MMM y') ?></td>
                <td class="hidden px-5 py-4 text-ink/70 sm:table-cell"><?= $deadline->note() ?></td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif ?>

  <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_20rem] lg:gap-16">
    <div>
      <?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
        <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
      <?php endif ?>
    </div>
    <aside class="lg:sticky lg:top-28 lg:self-start">
      <div class="rounded-2xl border border-line bg-cream p-6">
        <p class="eyebrow"><?= t('admissions.helpEyebrow') ?></p>
        <p class="mt-3 text-sm leading-6 text-ink/70"><?= t('admissions.helpText') ?></p>
        <a class="btn-primary mt-5 w-full" href="<?= $site->find('contact')?->url() ?? $site->url() ?>"><?= t('admissions.contact') ?></a>
      </div>
    </aside>
  </div>
</section>

<?php snippet('cta') ?>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

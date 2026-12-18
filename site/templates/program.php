<?php snippet('head') ?>
<?php snippet('breadcrumbs') ?>
<?php snippet('page-hero', ['eyebrow' => $page->degree()->value()]) ?>

<section class="container-page py-14 lg:py-16">
  <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_20rem] lg:gap-16">
    <div>
      <?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
        <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
      <?php endif ?>

      <?php $teachingTeam = $page->teachingTeam()->toPages(); ?>
      <?php if ($teachingTeam->isNotEmpty()): ?>
        <div class="mt-16">
          <p class="eyebrow"><?= t('program.teachingTeamEyebrow') ?></p>
          <h2 class="mt-3 font-serif text-3xl font-semibold text-ink"><?= t('program.teachingTeamTitle') ?></h2>
          <div class="mt-8 grid gap-6 sm:grid-cols-2">
            <?php foreach ($teachingTeam as $person): ?>
              <?php snippet('card-person', ['person' => $person]) ?>
            <?php endforeach ?>
          </div>
        </div>
      <?php endif ?>
    </div>

    <aside class="lg:sticky lg:top-28 lg:self-start">
      <div class="rounded-2xl border border-line bg-cream p-6">
        <p class="eyebrow"><?= t('program.factsEyebrow') ?></p>
        <dl class="mt-4 space-y-4 text-sm">
          <?php foreach ([
            t('program.factDegree') => $page->degree(),
            t('program.factDuration') => $page->duration(),
            t('program.factCredits') => $page->credits(),
            t('program.factStart') => $page->start(),
            t('program.factMode') => $page->mode(),
            t('program.factTuition') => $page->tuition(),
          ] as $label => $value): ?>
            <?php if ($value->isNotEmpty()): ?>
              <div class="flex justify-between gap-4 border-b border-line/70 pb-4 last:border-0 last:pb-0">
                <dt class="text-ink/70"><?= $label ?></dt>
                <dd class="text-right font-medium text-ink"><?= $value ?></dd>
              </div>
            <?php endif ?>
          <?php endforeach ?>
        </dl>

        <?php $leadDepartments = $page->leadDepartments()->toPages(); ?>
        <?php if ($leadDepartments->isNotEmpty()): ?>
          <div class="mt-6 border-t border-line pt-5">
            <p class="eyebrow"><?= t('program.ledBy') ?></p>
            <ul class="mt-3 space-y-3 text-sm">
              <?php foreach ($leadDepartments as $department): ?>
                <li>
                  <a class="font-medium text-forest underline decoration-line underline-offset-4 hover:decoration-forest" href="<?= $department->url() ?>"><?= $department->title() ?></a>
                  <?php if ($department->parent()?->template()->name() === 'faculty'): ?>
                    <span class="mt-0.5 block text-xs text-ink/60"><?= $department->parent()->title() ?></span>
                  <?php endif ?>
                </li>
              <?php endforeach ?>
            </ul>
          </div>
        <?php endif ?>

        <?php if ($page->applyLink()->isNotEmpty()): ?>
          <a class="btn-primary mt-6 w-full" href="<?= $page->applyLink()->toLocalizedUrl() ?>"><?= t('program.apply') ?></a>
        <?php else: ?>
          <a class="btn-primary mt-6 w-full" href="<?= $site->find('admissions')?->url() ?? $site->url() ?>"><?= t('program.howToApply') ?></a>
        <?php endif ?>
      </div>
    </aside>
  </div>
</section>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

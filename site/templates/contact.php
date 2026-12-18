<?php snippet('head') ?>
<?php snippet('breadcrumbs') ?>
<?php snippet('page-hero', ['eyebrow' => t('contact.eyebrow')]) ?>

<section class="container-page py-14 lg:py-16">
  <div class="grid gap-12 lg:grid-cols-[20rem_minmax(0,1fr)] lg:gap-16">
    <aside>
      <div class="space-y-8 text-sm leading-6">
        <?php if ($page->address()->isNotEmpty()): ?>
          <div>
            <p class="eyebrow"><?= t('contact.visit') ?></p>
            <address class="mt-2 not-italic text-ink/70"><?= nl2br($page->address()->value()) ?></address>
          </div>
        <?php endif ?>

        <?php if ($page->email()->isNotEmpty() || $page->phone()->isNotEmpty()): ?>
          <div>
            <p class="eyebrow"><?= t('contact.contact') ?></p>
            <div class="mt-2 space-y-1 text-ink/70">
              <?php if ($page->email()->isNotEmpty()): ?>
                <a class="block underline decoration-line underline-offset-4 hover:text-forest" href="mailto:<?= $page->email() ?>"><?= $page->email() ?></a>
              <?php endif ?>
              <?php if ($page->phone()->isNotEmpty()): ?>
                <a class="block underline decoration-line underline-offset-4 hover:text-forest" href="tel:<?= preg_replace('/[^0-9+]/', '', $page->phone()->value()) ?>"><?= $page->phone() ?></a>
              <?php endif ?>
            </div>
          </div>
        <?php endif ?>

        <?php if ($page->officeHours()->isNotEmpty()): ?>
          <div>
            <p class="eyebrow"><?= t('contact.officeHours') ?></p>
            <div class="mt-2 text-ink/70"><?= $page->officeHours()->kt() ?></div>
          </div>
        <?php endif ?>
      </div>
    </aside>

    <div>
      <?php $formPage = $page->formPage()->toPage() ?? page('forms/contact'); ?>
      <?php if ($formPage): ?>
        <div class="rounded-2xl border border-line bg-cream p-6 sm:p-8">
          <h2 class="font-serif text-3xl font-semibold text-ink"><?= t('contact.formTitle') ?></h2>
          <p class="mt-2 text-sm leading-6 text-ink/70"><?= t('contact.formNote') ?></p>

          <div class="mt-6">
            <?php snippet('dreamform/form', [
              'form' => $formPage,
              'page' => $page,
              'attr' => [
                'form' => ['class' => 'space-y-5'],
                'row' => ['class' => 'gap-5'],
                'field' => ['class' => 'space-y-1.5'],
                'label' => ['class' => 'field-label'],
                'input' => ['class' => 'field-input'],
                'textarea' => [
                  'input' => ['class' => 'field-input min-h-40'],
                ],
                'button' => ['class' => 'btn-primary w-full sm:w-auto'],
                'error' => ['class' => 'text-sm text-red-700'],
                'success' => ['class' => 'rounded-xl border border-forest/20 bg-forest/5 p-4 text-sm text-forest'],
                'inactive' => ['class' => 'rounded-xl border border-line bg-paper-deep/60 p-4 text-sm text-ink/70'],
              ],
            ]) ?>
          </div>
        </div>
      <?php endif ?>

      <?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
        <div class="mt-12">
          <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
        </div>
      <?php endif ?>
    </div>
  </div>
</section>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

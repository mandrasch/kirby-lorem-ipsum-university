<?php snippet('head') ?>

<section class="container-page flex min-h-[60vh] flex-col items-center justify-center py-20 text-center">
  <p class="eyebrow">404</p>
  <h1 class="mt-4 font-serif text-6xl font-semibold text-ink"><?= $page->title()->or(t('error.title')) ?></h1>
  <div class="prose-uni mt-5 max-w-xl">
    <?= $page->text()->or(t('error.text'))->kt() ?>
  </div>
  <div class="mt-8 flex flex-wrap justify-center gap-3">
    <a class="btn-primary" href="<?= $site->url() ?>"><?= t('error.backHome') ?></a>
    <a class="btn-secondary" href="<?= $site->find('contact')?->url() ?? $site->url() ?>"><?= t('error.contact') ?></a>
  </div>
</section>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

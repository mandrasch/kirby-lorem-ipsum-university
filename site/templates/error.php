<?php snippet('head') ?>

<section class="container-page flex min-h-[60vh] flex-col items-center justify-center py-20 text-center">
  <p class="eyebrow">404</p>
  <h1 class="mt-4 font-serif text-6xl font-semibold text-ink"><?= $page->title()->or('Page not found') ?></h1>
  <div class="prose-uni mt-5 max-w-xl">
    <?= $page->text()->or('The page you are looking for has moved, or never existed. Try the main navigation or head back home.')->kt() ?>
  </div>
  <div class="mt-8 flex flex-wrap justify-center gap-3">
    <a class="btn-primary" href="<?= $site->url() ?>">Back to home</a>
    <a class="btn-secondary" href="<?= $site->find('contact')?->url() ?? $site->url() ?>">Contact us</a>
  </div>
</section>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

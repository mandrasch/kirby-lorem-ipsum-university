<?php snippet('head') ?>

<article>
  <header class="border-b border-line/70 bg-paper-deep/55">
    <div class="container-page py-14 lg:py-16">
      <div class="mx-auto max-w-3xl">
        <div class="flex flex-wrap items-center gap-3 text-xs font-medium uppercase tracking-[0.14em] text-ink/70">
          <?php if ($page->category()->isNotEmpty()): ?>
            <span class="text-gold-ink"><?= $page->category() ?></span>
          <?php endif ?>
          <?php if ($page->date()->isNotEmpty()): ?>
            <span aria-hidden="true">·</span>
            <time datetime="<?= $page->date()->toDate('y-MM-dd') ?>"><?= $page->date()->toDate('d MMMM y') ?></time>
          <?php endif ?>
          <?php if ($page->author()->isNotEmpty()): ?>
            <span aria-hidden="true">·</span>
            <span><?= $page->author() ?></span>
          <?php endif ?>
        </div>

        <h1 class="mt-4 font-serif text-5xl font-semibold leading-tight text-ink sm:text-6xl"><?= $page->title() ?></h1>

        <?php if ($page->intro()->isNotEmpty()): ?>
          <div class="prose-uni mt-5 text-lg leading-8"><?= $page->intro() ?></div>
        <?php endif ?>
      </div>
    </div>
  </header>

  <?php snippet('breadcrumbs') ?>

  <?php if ($cover = $page->cover()->toFiles()->first()): ?>
    <div class="container-page mt-10">
      <div class="mx-auto max-w-5xl">
        <?php snippet('image', [
          'image' => $cover,
          'ratio' => '21/9',
          'loading' => 'eager',
          'sizes' => '(min-width: 1024px) 1024px, 100vw',
        ]) ?>
      </div>
    </div>
  <?php endif ?>

  <div class="container-page py-12">
    <div class="mx-auto max-w-3xl">
      <?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
        <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
      <?php endif ?>

      <div class="mt-14 border-t border-line pt-6">
        <a class="link-arrow text-sm font-semibold text-forest" href="<?= $page->parent()?->url() ?? $site->url() ?>"><?= t('article.backToNews') ?></a>
      </div>
    </div>
  </div>
</article>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

<?php snippet('head') ?>
<?php snippet('breadcrumbs') ?>
<?php snippet('page-hero', ['eyebrow' => t('news.eyebrow')]) ?>

<section class="container-page py-14 lg:py-16">
  <div class="mb-12">
    <form role="search" method="get" action="<?= $page->url() ?>" class="rounded-2xl border border-line bg-cream p-5 sm:p-6">
      <div class="flex flex-col gap-4 md:flex-row md:items-end">
        <div class="min-w-0 flex-1">
          <label for="news-search" class="field-label"><?= esc(t('news.search.label')) ?></label>
          <input
            id="news-search"
            class="field-input"
            type="search"
            name="q"
            value="<?= esc($query) ?>"
            placeholder="<?= esc(t('news.search.placeholder')) ?>"
            autocomplete="off"
          >
        </div>
        <div class="flex flex-col gap-3 sm:flex-row">
          <button class="btn-primary w-full sm:w-auto" type="submit"><?= esc(t('news.search.submit')) ?></button>
          <?php if ($isSearch): ?>
            <a class="btn-secondary w-full sm:w-auto" href="<?= $page->url() ?>"><?= esc(t('news.search.reset')) ?></a>
          <?php endif ?>
        </div>
      </div>
    </form>
  </div>

  <?php if ($isSearch): ?>
    <?php if ($tooShort): ?>
      <p class="text-ink/70"><?= esc(t('news.search.tooShort')) ?></p>
    <?php elseif ($total === 0): ?>
      <p class="text-ink/70"><?= esc(tt('news.search.empty', replace: ['query' => $query])) ?></p>
    <?php else: ?>
      <p class="mb-6 text-sm text-ink/70"><?= esc(tt('news.search.results', replace: ['count' => $total, 'query' => $query])) ?></p>

      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($articles as $article): ?>
          <?php snippet('card-article', ['article' => $article]) ?>
        <?php endforeach ?>
      </div>
      <?php snippet('pagination', ['pagination' => $articles->pagination()]) ?>
    <?php endif ?>
  <?php elseif ($articles->isNotEmpty()): ?>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($articles as $article): ?>
        <?php snippet('card-article', ['article' => $article]) ?>
      <?php endforeach ?>
    </div>
    <?php snippet('pagination', ['pagination' => $articles->pagination()]) ?>
  <?php else: ?>
    <p class="text-ink/70"><?= t('news.empty') ?></p>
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

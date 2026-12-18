<?php snippet('head') ?>
<?php snippet('breadcrumbs') ?>
<?php snippet('page-hero', ['eyebrow' => t('news.eyebrow')]) ?>

<section class="container-page py-14 lg:py-16">
  <?php
  $articles = $page->children()->listed()->sortBy(fn ($article) => $article->date()->toDate('y-MM-dd'), 'desc')->paginate(6);
  ?>

  <?php if ($articles->isNotEmpty()): ?>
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

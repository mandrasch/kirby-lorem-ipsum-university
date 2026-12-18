<?php
/** @var \Kirby\Cms\Page $article */
$cover = $article->cover()->toFiles()->first();
?>
<a class="card group" href="<?= $article->url() ?>">
  <?php if ($cover): ?>
    <div class="aspect-[16/10] overflow-hidden bg-sand">
      <?php snippet('img', [
        'image' => $cover,
        'sizes' => '(min-width: 1280px) 25vw, (min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
        'class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]',
      ]) ?>
    </div>
  <?php endif ?>
  <div class="flex flex-1 flex-col p-6">
    <div class="flex flex-wrap items-center gap-2 text-xs font-medium uppercase tracking-[0.12em] text-ink/70">
      <?php if ($article->category()->isNotEmpty()): ?>
        <span class="text-gold-ink"><?= $article->category() ?></span>
      <?php endif ?>
      <?php if ($article->date()->isNotEmpty()): ?>
        <span aria-hidden="true">·</span>
        <time datetime="<?= $article->date()->toDate('y-MM-dd') ?>"><?= $article->date()->toDate('d MMM y') ?></time>
      <?php endif ?>
    </div>
    <h2 class="mt-3 font-serif text-2xl font-semibold leading-snug text-ink group-hover:text-forest"><?= $article->title() ?></h2>
    <?php if ($article->intro()->isNotEmpty()): ?>
      <p class="mt-3 line-clamp-3 text-sm leading-6 text-ink/70"><?= Str::excerpt($article->intro()->value(), 150) ?></p>
    <?php endif ?>
    <span class="mt-auto pt-5 text-sm font-semibold text-forest link-arrow"><?= t('card.readArticle') ?></span>
  </div>
</a>

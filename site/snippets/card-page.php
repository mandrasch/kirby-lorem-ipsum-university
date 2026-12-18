<?php
/** @var \Kirby\Cms\Page $item */
$cover = $item->cover()->toFiles()->first() ?? $item->images()->first();
?>
<a class="card group" href="<?= $item->url() ?>">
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
    <h2 class="font-serif text-2xl font-semibold leading-snug text-ink group-hover:text-forest"><?= $item->title() ?></h2>
    <?php if ($item->intro()->isNotEmpty()): ?>
      <p class="mt-3 line-clamp-3 text-sm leading-6 text-ink/70"><?= Str::excerpt($item->intro()->value(), 150) ?></p>
    <?php endif ?>
    <span class="mt-auto pt-5 text-sm font-semibold text-forest link-arrow"><?= t('card.explore') ?></span>
  </div>
</a>

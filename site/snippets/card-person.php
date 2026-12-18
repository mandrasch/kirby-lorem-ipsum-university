<?php
/** @var \Kirby\Cms\Page $person */
$portrait = $person->portrait()->toFiles()->first() ?? $person->images()->first();
$department = $person->department()->toPages()->first();
$affiliation = $department ? $department->title() : $person->unit();
?>
<a class="card group" href="<?= $person->url() ?>">
  <?php if ($portrait): ?>
    <div class="aspect-[4/5] overflow-hidden bg-sand">
      <?php snippet('img', [
        'image' => $portrait,
        'sizes' => '(min-width: 1280px) 25vw, (min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
        'alt' => $portrait->alt()->or($person->title()->value())->value(),
        'class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]',
      ]) ?>
    </div>
  <?php else: ?>
    <div class="flex aspect-[4/5] items-center justify-center bg-forest/10 font-serif text-5xl text-forest/30">
      <?= esc(mb_substr($person->title()->value(), 0, 1)) ?>
    </div>
  <?php endif ?>
  <div class="flex flex-1 flex-col p-5">
    <h2 class="font-serif text-xl font-semibold leading-snug text-ink group-hover:text-forest"><?= $person->title() ?></h2>
    <?php if ($person->role()->isNotEmpty()): ?>
      <p class="mt-1 text-sm font-medium text-forest"><?= $person->role() ?></p>
    <?php endif ?>
    <?php if ($affiliation->isNotEmpty()): ?>
      <p class="mt-2 text-xs uppercase tracking-[0.14em] text-ink/70"><?= $affiliation ?></p>
    <?php endif ?>
  </div>
</a>

<?php
$image = $block->image()->toFiles()->first();
$position = $block->position()->or('left')->value();
$title = $block->title()->value();
$text = $block->text()->value();
$link = $block->link();
$reverse = $position === 'right';
?>
<div class="grid gap-8 lg:grid-cols-2 lg:items-center lg:gap-12">
  <?php if ($image): ?>
    <div class="<?= $reverse ? 'lg:order-2' : '' ?>">
      <?php snippet('image', [
        'image' => $image,
        'ratio' => '4/3',
        'sizes' => '(min-width: 1024px) 448px, 100vw',
      ]) ?>
    </div>
  <?php endif ?>

  <div class="<?= $reverse ? 'lg:order-1' : '' ?>">
    <?php if ($title): ?>
      <h2 class="font-serif text-3xl font-semibold leading-tight text-ink"><?= esc($title) ?></h2>
    <?php endif ?>
    <?php if ($text): ?>
      <div class="prose-uni mt-4"><?= $text ?></div>
    <?php endif ?>
    <?php if ($link->isNotEmpty()): ?>
      <?php
      $linkUrl = $link->toUrl();
      $linkLabel = match (true) {
        str_contains($linkUrl, '/contact') => 'Contact us',
        str_contains($linkUrl, '/admissions') => 'How to apply',
        str_contains($linkUrl, '/study') => 'Explore study programs',
        str_contains($linkUrl, '/campus') => 'Explore campus',
        str_contains($linkUrl, '/news') => 'Read the news',
        default => 'Find out more',
      };
      ?>
      <a class="btn-secondary mt-6" href="<?= $linkUrl ?>"><?= $linkLabel ?></a>
    <?php endif ?>
  </div>
</div>

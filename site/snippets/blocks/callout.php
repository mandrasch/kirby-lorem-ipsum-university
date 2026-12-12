<?php
$tone = $block->tone()->or('paper')->value();
$tones = [
  'paper' => 'border-line bg-paper-deep/70 text-ink',
  'forest' => 'border-forest bg-forest text-paper/85',
  'gold' => 'border-gold bg-gold/15 text-ink',
];
$link = $block->link();
?>
<div class="rounded-2xl border p-6 sm:p-8 <?= $tones[$tone] ?? $tones['paper'] ?>">
  <?php if ($block->title()->isNotEmpty()): ?>
    <h3 class="font-serif text-2xl font-semibold <?= $tone === 'forest' ? 'text-paper' : 'text-ink' ?>">
      <?= $block->title() ?>
    </h3>
  <?php endif ?>
  <?php if ($block->text()->isNotEmpty()): ?>
    <div class="mt-3 leading-7 <?= $tone === 'forest' ? 'text-paper/80' : 'text-ink/75' ?>">
      <?= $block->text()->kt() ?>
    </div>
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
    <a class="mt-5 inline-flex text-sm font-semibold underline decoration-gold decoration-2 underline-offset-4 hover:text-gold-ink" href="<?= $linkUrl ?>"><?= $linkLabel ?></a>
  <?php endif ?>
</div>

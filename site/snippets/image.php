<?php
/**
 * Renders an image with an optional caption and photo credit.
 *
 * @var \Kirby\Cms\File|null $image
 * @var string|null $ratio
 * @var string|null $caption
 * @var string|null $class
 * @var string|null $loading
 * @var bool|null $showCredit
 * @var bool|null $frame
 */

$image ??= null;
$ratio ??= '16/9';
$caption ??= null;
$class ??= '';
$loading ??= 'lazy';
$showCredit ??= true;
$frame ??= false;

if (!$image) {
  return;
}

$alt = $image->alt()->or($caption)->or('')->value();
$credit = $image->credit()->value();
$creditUrl = $image->creditUrl()->value();
$imageCaption = $caption ?: $image->caption()->value();
?>
<figure class="<?= esc($class) ?>">
  <div class="<?= $frame ? 'relative' : '' ?>">
    <?php if ($frame): ?>
      <div class="absolute -inset-4 hidden rounded-2xl border border-gold/40 sm:block" aria-hidden="true"></div>
    <?php endif ?>
    <div class="relative overflow-hidden rounded-2xl bg-sand" style="aspect-ratio: <?= esc($ratio) ?>">
      <img
        src="<?= $image->url() ?>"
        alt="<?= esc($alt) ?>"
        loading="<?= esc($loading) ?>"
        decoding="async"
        class="h-full w-full object-cover"
      >
    </div>
  </div>
  <?php if ($imageCaption || ($showCredit && $credit)): ?>
    <figcaption class="mt-3 flex flex-wrap gap-x-2 gap-y-1 text-xs leading-5 text-ink/70">
      <?php if ($imageCaption): ?>
        <span><?= esc($imageCaption) ?></span>
      <?php endif ?>
      <?php if ($showCredit && $credit): ?>
        <span>
          Photo:
          <?php if ($creditUrl): ?>
            <a class="underline decoration-line underline-offset-2 transition-colors hover:text-forest" href="<?= esc($creditUrl) ?>" target="_blank" rel="noopener noreferrer"><?= esc($credit) ?></a>
          <?php else: ?>
            <?= esc($credit) ?>
          <?php endif ?>
          on Unsplash
        </span>
      <?php endif ?>
    </figcaption>
  <?php endif ?>
</figure>

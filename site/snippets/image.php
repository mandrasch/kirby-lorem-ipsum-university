<?php
/**
 * Renders an image with an optional caption and photo credit.
 *
 * @var \Kirby\Cms\File|null $image
 * @var string|null $ratio
 * @var string|null $caption
 * @var string|null $class
 * @var string|null $loading
 * @var string|null $sizes
 * @var bool|null $showCredit
 */

$image ??= null;
$ratio ??= '16/9';
$caption ??= null;
$class ??= '';
$loading ??= 'lazy';
$sizes ??= '100vw';
$showCredit ??= true;

if (!$image) {
  return;
}

$alt = $image->alt()->or($caption)->or('')->value();
$credit = $image->credit()->value();
$creditUrl = $image->creditUrl()->value();
$imageCaption = $caption ?: $image->caption()->value();
?>
<figure class="<?= esc($class) ?>">
  <div class="overflow-hidden rounded-2xl bg-sand" style="aspect-ratio: <?= esc($ratio) ?>">
    <?php snippet('img', ['image' => $image, 'sizes' => $sizes, 'loading' => $loading, 'alt' => $alt]) ?>
  </div>
  <?php if ($imageCaption || ($showCredit && $credit)): ?>
    <figcaption class="mt-3 flex flex-wrap gap-x-2 gap-y-1 text-xs leading-5 text-ink/70">
      <?php if ($imageCaption): ?>
        <span><?= esc($imageCaption) ?></span>
      <?php endif ?>
      <?php if ($showCredit && $credit): ?>
        <span>
          <?= esc(t('image.photo')) ?>
          <?php if ($creditUrl): ?>
            <a class="underline decoration-line underline-offset-2 transition-colors hover:text-forest" href="<?= esc($creditUrl) ?>" target="_blank" rel="noopener noreferrer"><?= esc($credit) ?></a>
          <?php else: ?>
            <?= esc($credit) ?>
          <?php endif ?>
          <?= esc(t('image.onUnsplash')) ?>
        </span>
      <?php endif ?>
    </figcaption>
  <?php endif ?>
</figure>

<?php
/**
 * Renders a responsive image with srcset and sensible loading defaults.
 *
 * @var \Kirby\Cms\File $image
 * @var string|null $sizes
 * @var string|null $loading
 * @var string|null $class
 * @var string|null $alt
 * @var string|null $fetchpriority
 */

$sizes ??= '100vw';
$loading ??= 'lazy';
$class ??= 'h-full w-full object-cover';
$alt ??= $image->alt()->or('')->value();
$fetchpriority ??= $loading === 'eager' ? 'high' : null;

$width = $image->width();

if ($width && $image->isResizable()) {
  $widths = array_values(array_filter(
    [480, 800, 1200, 1600],
    static fn (int $candidate): bool => $candidate < $width
  ));
  $widths[] = $width;
  $srcset = count($widths) > 1 ? $image->srcset($widths) : null;
  $src = $width > 800 ? $image->thumb(['width' => 800])->url() : $image->url();
} else {
  $srcset = null;
  $src = $image->url();
}
?>
<img
  src="<?= esc($src) ?>"
  <?php if ($srcset): ?>srcset="<?= esc($srcset) ?>" sizes="<?= esc($sizes) ?>"<?php endif ?>

  alt="<?= esc($alt) ?>"
  loading="<?= esc($loading) ?>"
  <?php if ($fetchpriority): ?>fetchpriority="<?= esc($fetchpriority) ?>"<?php endif ?>

  decoding="async"
  class="<?= esc($class) ?>"
>

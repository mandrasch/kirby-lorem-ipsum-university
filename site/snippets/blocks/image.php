<?php
$image = $block->image()->toFiles()->first();
$ratio = $block->ratio()->or('16/9')->value();
$caption = $block->caption()->value();
?>
<?php if ($image): ?>
  <?php snippet('image', [
    'image' => $image,
    'ratio' => $ratio,
    'caption' => $caption,
    'sizes' => '(min-width: 1024px) 896px, 100vw',
  ]) ?>
<?php endif ?>

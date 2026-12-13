<?php
$images = $block->images()->toFiles();
$caption = $block->caption()->value();
?>
<?php if ($images->isNotEmpty()): ?>
  <div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($images as $image): ?>
        <?php snippet('image', [
          'image' => $image,
          'ratio' => '1/1',
          'sizes' => '(min-width: 1024px) 288px, (min-width: 640px) 50vw, 100vw',
        ]) ?>
      <?php endforeach ?>
    </div>
    <?php if ($caption): ?>
      <p class="mt-3 text-xs text-ink/70"><?= esc($caption) ?></p>
    <?php endif ?>
  </div>
<?php endif ?>

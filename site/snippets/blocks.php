<?php if ($blocks->isNotEmpty()): ?>
  <div class="space-y-12">
    <?php foreach ($blocks as $block): ?>
      <?php if ($block->isHidden()) continue ?>
      <?php snippet('blocks/' . $block->type(), ['block' => $block]) ?>
    <?php endforeach ?>
  </div>
<?php endif ?>

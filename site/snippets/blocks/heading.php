<?php
$level = $block->level()->or('h2')->value();
$level = in_array($level, ['h2', 'h3', 'h4'], true) ? $level : 'h2';
$text = $block->text()->value();
$anchor = $block->anchor()->value();
?>
<?php if ($text): ?>
  <<?= $level ?><?= $anchor ? ' id="' . esc($anchor) . '"' : '' ?> class="scroll-mt-28 font-serif font-semibold leading-tight text-ink <?= $level === 'h2' ? 'text-3xl sm:text-4xl' : ($level === 'h3' ? 'text-2xl sm:text-3xl' : 'text-xl sm:text-2xl') ?>">
    <?= esc($text) ?>
  </<?= $level ?>>
<?php endif ?>

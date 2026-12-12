<?php if ($block->text()->isNotEmpty()): ?>
  <figure class="border-l-4 border-gold py-2 pl-6 sm:pl-8">
    <blockquote class="font-serif text-2xl leading-relaxed text-forest sm:text-3xl">
      “<?= $block->text() ?>”
    </blockquote>
    <?php if ($block->citation()->isNotEmpty()): ?>
      <figcaption class="mt-4 text-sm font-semibold uppercase tracking-[0.16em] text-ink/70">
        <?= $block->citation() ?>
      </figcaption>
    <?php endif ?>
  </figure>
<?php endif ?>

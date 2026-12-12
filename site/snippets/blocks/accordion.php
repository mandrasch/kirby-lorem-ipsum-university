<?php $items = $block->items()->toStructure(); ?>
<?php if ($items->isNotEmpty()): ?>
  <div class="divide-y divide-line rounded-2xl border border-line bg-cream">
    <?php foreach ($items as $item): ?>
      <details class="group px-5 py-4 sm:px-6">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-ink marker:content-none">
          <span><?= $item->title() ?></span>
          <span class="text-xl leading-none text-gold-ink transition-transform group-open:rotate-45" aria-hidden="true">+</span>
        </summary>
        <div class="prose-uni mt-3 text-[0.98rem] leading-7"><?= $item->text()->kt() ?></div>
      </details>
    <?php endforeach ?>
  </div>
<?php endif ?>

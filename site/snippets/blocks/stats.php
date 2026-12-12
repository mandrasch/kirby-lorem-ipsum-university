<?php $items = $block->items()->toStructure(); ?>
<?php if ($items->isNotEmpty()): ?>
  <dl class="grid gap-px overflow-hidden rounded-2xl border border-line bg-line sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($items as $item): ?>
      <div class="bg-cream px-5 py-6">
        <dt class="font-serif text-3xl font-semibold text-forest"><?= $item->value() ?></dt>
        <dd class="mt-2 text-sm leading-6 text-ink/70"><?= $item->label() ?></dd>
      </div>
    <?php endforeach ?>
  </dl>
<?php endif ?>

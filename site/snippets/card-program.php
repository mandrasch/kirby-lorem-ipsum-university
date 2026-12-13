<?php
/** @var \Kirby\Cms\Page $program */
$cover = $program->cover()->toFiles()->first();
?>
<a class="card group" href="<?= $program->url() ?>">
  <?php if ($cover): ?>
    <div class="aspect-[16/9] overflow-hidden bg-sand">
      <?php snippet('img', [
        'image' => $cover,
        'sizes' => '(min-width: 1280px) 25vw, (min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
        'class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]',
      ]) ?>
    </div>
  <?php else: ?>
    <div class="flex aspect-[16/9] items-center justify-center bg-forest/10 font-serif text-4xl text-forest/30">LIU</div>
  <?php endif ?>
  <div class="flex flex-1 flex-col p-6">
    <?php if ($program->degree()->isNotEmpty()): ?>
      <p class="eyebrow"><?= $program->degree() ?></p>
    <?php endif ?>
    <h2 class="mt-2 font-serif text-2xl font-semibold leading-snug text-ink group-hover:text-forest"><?= $program->title() ?></h2>
    <?php if ($program->intro()->isNotEmpty()): ?>
      <p class="mt-3 line-clamp-3 text-sm leading-6 text-ink/70"><?= Str::excerpt($program->intro()->value(), 150) ?></p>
    <?php endif ?>
    <div class="mt-auto flex flex-wrap gap-x-4 gap-y-1 pt-5 text-xs font-medium uppercase tracking-[0.12em] text-ink/70">
      <?php if ($program->duration()->isNotEmpty()): ?><span><?= $program->duration() ?></span><?php endif ?>
      <?php if ($program->mode()->isNotEmpty()): ?><span><?= $program->mode() ?></span><?php endif ?>
    </div>
  </div>
</a>

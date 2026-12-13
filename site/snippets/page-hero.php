<?php
/**
 * Page intro for interior pages.
 *
 * @var string|null $eyebrow
 * @var string|null $subtitle
 * @var string|null $intro
 * @var \Kirby\Cms\File|null $cover
 * @var string|null $ctaLabel
 * @var string|null $ctaUrl
 */

$eyebrow ??= null;
$subtitle ??= $page->subtitle()->value();
$intro ??= $page->intro()->value();
$cover ??= $page->cover()->toFiles()->first();
$ctaLabel ??= null;
$ctaUrl ??= null;
?>
<section class="border-b border-line/70 bg-paper-deep/55">
  <div class="container-page grid gap-10 py-14 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:py-20">
    <div>
      <?php if ($eyebrow): ?>
        <p class="eyebrow"><?= esc($eyebrow) ?></p>
      <?php endif ?>
      <h1 class="mt-3 font-serif text-5xl font-semibold leading-[1.02] tracking-tight text-ink sm:text-6xl">
        <?= $page->title() ?>
      </h1>
      <?php if ($subtitle): ?>
        <p class="mt-5 max-w-xl font-serif text-2xl leading-snug text-forest"><?= esc($subtitle) ?></p>
      <?php endif ?>
      <?php if ($intro): ?>
        <div class="prose-uni mt-6 max-w-xl">
          <?= $intro ?>
        </div>
      <?php endif ?>
      <?php if ($ctaLabel && $ctaUrl): ?>
        <a class="btn-primary mt-8" href="<?= esc($ctaUrl) ?>"><?= esc($ctaLabel) ?></a>
      <?php endif ?>
    </div>

    <?php if ($cover): ?>
      <div>
        <?php snippet('image', [
          'image' => $cover,
          'ratio' => '4/3',
          'loading' => 'eager',
          'sizes' => '(min-width: 1280px) 544px, (min-width: 1024px) 46vw, 100vw',
        ]) ?>
      </div>
    <?php endif ?>
  </div>
</section>

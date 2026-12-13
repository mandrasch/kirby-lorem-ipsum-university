<?php snippet('head') ?>

<?php
$cover = $page->cover()->toFiles()->first();
$stats = $page->stats()->toStructure();
$featured = $page->featured()->toPages();
$news = $site->find('news')?->children()->listed()->sortBy('date', 'desc')->limit(3);
?>
<section class="relative overflow-hidden border-b border-line/70">
  <div class="container-page grid gap-12 py-16 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:py-24">
    <div class="max-w-2xl">
      <p class="eyebrow"><?= $page->eyebrow()->or('Lorem Ipsum University') ?></p>
      <h1 class="mt-4 font-serif text-5xl font-semibold leading-[0.98] tracking-tight text-ink sm:text-6xl lg:text-7xl">
        <?= $page->heading()->or($page->title()) ?>
      </h1>
      <?php if ($page->intro()->isNotEmpty()): ?>
        <div class="prose-uni mt-6 max-w-xl">
          <?= $page->intro() ?>
        </div>
      <?php endif ?>

      <div class="mt-9 flex flex-wrap gap-3">
        <?php if ($page->ctaLabel()->isNotEmpty() && $page->ctaLink()->isNotEmpty()): ?>
          <a class="btn-primary" href="<?= $page->ctaLink()->toUrl() ?>"><?= $page->ctaLabel() ?></a>
        <?php endif ?>
        <a class="btn-secondary" href="<?= $site->find('campus')?->url() ?? $site->url() ?>">Visit the campus</a>
      </div>

      <?php if ($stats->isNotEmpty()): ?>
        <dl class="mt-12 grid max-w-lg grid-cols-2 gap-x-6 gap-y-6 sm:grid-cols-4">
          <?php foreach ($stats as $stat): ?>
            <div>
              <dt class="font-serif text-3xl font-semibold text-forest"><?= $stat->value() ?></dt>
              <dd class="mt-1 text-xs leading-5 text-ink/70"><?= $stat->label() ?></dd>
            </div>
          <?php endforeach ?>
        </dl>
      <?php endif ?>
    </div>

    <?php if ($cover): ?>
      <?php snippet('image', [
        'image' => $cover,
        'ratio' => '4/5',
        'loading' => 'eager',
        'sizes' => '(min-width: 1280px) 544px, (min-width: 1024px) 46vw, 100vw',
      ]) ?>
    <?php endif ?>
  </div>
</section>

<?php if ($featured->isNotEmpty()): ?>
  <section class="container-page py-16 lg:py-20">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <div class="max-w-2xl">
        <p class="eyebrow">Programs</p>
        <h2 class="mt-3 font-serif text-4xl font-semibold leading-tight text-ink"><?= $page->featuredHeading()->or('Study with us') ?></h2>
        <?php if ($page->featuredIntro()->isNotEmpty()): ?>
          <div class="prose-uni mt-4"><?= $page->featuredIntro() ?></div>
        <?php endif ?>
      </div>
      <a class="link-arrow text-sm font-semibold text-forest" href="<?= $site->find('study')?->url() ?? $site->url() ?>">All study programs</a>
    </div>

    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($featured as $program): ?>
        <?php snippet('card-program', ['program' => $program]) ?>
      <?php endforeach ?>
    </div>
  </section>
<?php endif ?>

<?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
  <section class="container-page pb-4">
    <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
  </section>
<?php endif ?>

<?php if ($news && $news->isNotEmpty()): ?>
  <section class="border-y border-line/70 bg-paper-deep/45">
    <div class="container-page py-16 lg:py-20">
      <div class="flex flex-wrap items-end justify-between gap-6">
        <div>
          <p class="eyebrow">Newsroom</p>
          <h2 class="mt-3 font-serif text-4xl font-semibold text-ink">Things we definitely did not make up.</h2>
        </div>
        <a class="link-arrow text-sm font-semibold text-forest" href="<?= $site->find('news')?->url() ?>">All news</a>
      </div>
      <div class="mt-10 grid gap-6 md:grid-cols-3">
        <?php foreach ($news as $article): ?>
          <?php snippet('card-article', ['article' => $article]) ?>
        <?php endforeach ?>
      </div>
    </div>
  </section>
<?php endif ?>

<?php snippet('cta', [
  'eyebrow' => 'Admissions open',
  'title' => 'Your future called. It wants a decision.',
  'text' => 'Applications for the 2027 intake are open. The deadline is real; the lorem ipsum is not.',
  'primaryLabel' => 'Start your application',
  'secondaryLabel' => 'Ask us anything',
]) ?>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

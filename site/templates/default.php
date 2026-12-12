<?php snippet('head') ?>
<?php snippet('breadcrumbs') ?>
<?php if ($page->parent()?->is('campus')): ?>
  <?php snippet('section-nav') ?>
<?php endif ?>
<?php snippet('page-hero') ?>

<section class="container-page py-14 lg:py-16">
  <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_18rem] lg:gap-16">
    <div>
      <?php if ($page->blocks()->toBlocks()->isNotEmpty()): ?>
        <?php snippet('blocks', ['blocks' => $page->blocks()->toBlocks()]) ?>
      <?php endif ?>

      <?php if ($page->children()->listed()->isNotEmpty()): ?>
        <div class="mt-14 grid gap-6 sm:grid-cols-2">
          <?php foreach ($page->children()->listed() as $child): ?>
            <a class="card group p-6" href="<?= $child->url() ?>">
              <h2 class="font-serif text-2xl font-semibold text-ink group-hover:text-forest"><?= $child->title() ?></h2>
              <?php if ($child->intro()->isNotEmpty()): ?>
                <p class="mt-3 text-sm leading-6 text-ink/70"><?= Str::excerpt($child->intro()->value(), 140) ?></p>
              <?php endif ?>
              <span class="mt-5 text-sm font-semibold text-forest link-arrow">Discover more</span>
            </a>
          <?php endforeach ?>
        </div>
      <?php endif ?>
    </div>

    <?php if ($page->lead()->isNotEmpty()): ?>
      <aside class="lg:pt-2">
        <div class="rounded-2xl border border-line bg-cream p-6">
          <p class="eyebrow">Good to know</p>
          <div class="prose-uni mt-3 text-sm leading-6"><?= $page->lead()->kt() ?></div>
        </div>
      </aside>
    <?php endif ?>
  </div>
</section>

<?php snippet('footer') ?>
<?= vite()->js('index.js') ?>
</body>
</html>

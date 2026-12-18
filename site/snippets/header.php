<?php
$navigation = $site->navigation()->toPages();
?>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-forest focus:px-5 focus:py-2 focus:text-cream">
  <?= t('nav.skipToContent') ?>
</a>

<header class="sticky top-0 z-40 border-b border-line/70 bg-paper/95 backdrop-blur">
  <div class="container-page flex h-20 items-center justify-between gap-6">
    <a href="<?= $site->url() ?>" class="group flex items-center gap-3">
      <span class="flex h-11 w-11 items-center justify-center rounded-full border border-forest/20 bg-forest font-serif text-sm font-bold tracking-tight text-cream transition-colors group-hover:bg-forest-deep">
        <?= $site->shortTitle()->or('LIU') ?>
      </span>
      <span class="leading-tight">
        <span class="block font-serif text-lg font-semibold text-ink"><?= $site->title() ?></span>
        <span class="hidden text-xs uppercase tracking-[0.18em] text-moss sm:block"><?= t('header.established') ?> <?= $site->founded() ?></span>
      </span>
    </a>

    <nav class="hidden items-center gap-7 lg:flex" aria-label="<?= esc(t('nav.main')) ?>">
      <?php foreach ($navigation as $item): ?>
        <a
          href="<?= $item->url() ?>"
          class="text-sm font-medium transition-colors hover:text-gold-ink <?= $item->isOpen() ? 'text-gold-ink' : 'text-ink/75' ?>"
          <?= $item->isActive() ? 'aria-current="page"' : '' ?>
        >
          <?= $item->title() ?>
        </a>
      <?php endforeach ?>
      <?php snippet('language-switcher') ?>
      <a class="btn-primary ml-2" href="<?= $site->find('admissions')?->url() ?? $site->url() ?>"><?= t('nav.applyNow') ?></a>
    </nav>

    <button
      type="button"
      data-nav-toggle
      data-label-open="<?= esc(t('nav.openMenu')) ?>"
      data-label-close="<?= esc(t('nav.closeMenu')) ?>"
      aria-expanded="false"
      aria-controls="mobile-navigation"
      class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-line text-ink lg:hidden"
    >
      <span class="sr-only" data-nav-toggle-label><?= t('nav.openMenu') ?></span>
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true" data-nav-icon-open>
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
      </svg>
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true" data-nav-icon-close>
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18" />
      </svg>
    </button>
  </div>

  <div id="mobile-navigation" data-nav-panel class="max-h-[calc(100dvh-5rem)] overflow-y-auto overscroll-contain border-t border-line bg-paper lg:hidden">
    <nav class="container-page py-5" aria-label="<?= esc(t('nav.mobile')) ?>">
      <ul class="space-y-1">
        <?php snippet('mobile-nav-items', ['items' => $navigation, 'level' => 1]) ?>
      </ul>
      <a class="btn-primary mt-4" href="<?= $site->find('admissions')?->url() ?? $site->url() ?>"><?= t('nav.applyNow') ?></a>
      <?php snippet('language-switcher', ['variant' => 'mobile']) ?>
    </nav>
  </div>
</header>

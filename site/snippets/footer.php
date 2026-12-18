<?php
$footerNavigation = $site->footerNavigation()->toPages();
$socials = $site->socials()->toStructure();
?>
<footer class="mt-24 bg-forest-deep text-paper/75">
  <div class="container-page grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-4">
    <div class="lg:col-span-2">
      <a href="<?= $site->url() ?>" class="flex items-center gap-3 text-paper">
        <span class="flex h-11 w-11 items-center justify-center rounded-full border border-paper/25 font-serif text-sm font-bold">LIU</span>
        <span class="font-serif text-lg font-semibold"><?= $site->title() ?></span>
      </a>
      <?php if ($site->tagline()->isNotEmpty()): ?>
        <p class="mt-3 font-serif text-lg leading-snug text-paper/80"><?= $site->tagline() ?></p>
      <?php endif ?>
      <?php if ($site->footerText()->isNotEmpty()): ?>
        <p class="mt-5 max-w-sm text-sm leading-7"><?= $site->footerText() ?></p>
      <?php endif ?>
      <?php if ($socials->isNotEmpty()): ?>
        <ul class="mt-6 flex flex-wrap gap-4 text-sm">
          <?php foreach ($socials as $social): ?>
            <li>
              <a class="underline decoration-paper/30 underline-offset-4 transition-colors hover:text-gold-soft" href="<?= $social->url() ?>" target="_blank" rel="noopener noreferrer">
                <?= $social->label() ?>
              </a>
            </li>
          <?php endforeach ?>
        </ul>
      <?php endif ?>
    </div>

    <div>
      <h2 class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-soft"><?= t('footer.explore') ?></h2>
      <ul class="mt-5 space-y-3 text-sm">
        <?php foreach ($footerNavigation as $item): ?>
          <li><a class="transition-colors hover:text-paper" href="<?= $item->url() ?>"><?= $item->title() ?></a></li>
        <?php endforeach ?>
      </ul>
    </div>

    <div>
      <h2 class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-soft"><?= t('footer.visit') ?></h2>
      <address class="mt-5 space-y-3 text-sm not-italic leading-6">
        <?php if ($site->address()->isNotEmpty()): ?>
          <p><?= nl2br($site->address()->value()) ?></p>
        <?php endif ?>
        <?php if ($site->email()->isNotEmpty()): ?>
          <p><a class="transition-colors hover:text-paper" href="mailto:<?= $site->email() ?>"><?= $site->email() ?></a></p>
        <?php endif ?>
        <?php if ($site->phone()->isNotEmpty()): ?>
          <p><a class="transition-colors hover:text-paper" href="tel:<?= preg_replace('/[^0-9+]/', '', $site->phone()->value()) ?>"><?= $site->phone() ?></a></p>
        <?php endif ?>
      </address>
    </div>
  </div>

  <div class="border-t border-paper/10">
    <div class="container-page flex flex-col gap-3 py-6 text-xs text-paper/65 sm:flex-row sm:items-center sm:justify-between">
      <p>© <span data-year>2026</span> <?= $site->title() ?>. <?= t('footer.copyright') ?></p>
      <p><?= t('footer.builtWith') ?> <a class="underline decoration-paper/20 underline-offset-4 hover:text-paper" href="https://getkirby.com" target="_blank" rel="noopener noreferrer">Kirby CMS</a> • <?= t('footer.source') ?> <a href="https://github.com/mandrasch/kirby-lorem-ipsum-university" class="underline">mandrasch/kirby-lorem-ipsum-university</a></p>
    </div>
  </div>
</footer>

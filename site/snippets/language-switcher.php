<?php
/**
 * Language switcher.
 *
 * Links to the current page in the selected language if a translation exists,
 * otherwise falls back to the language's home page.
 *
 * @var string|null $variant 'desktop' or 'mobile'
 */

$variant ??= 'desktop';
$languages = $kirby->languages();

if ($languages->count() < 2) {
  return;
}

$current = $kirby->language();
$items = [];

foreach ($languages as $language) {
  $isCurrent = $current !== null && $language->code() === $current->code();
  $exists    = $page->translation($language->code())->exists();

  $items[] = [
    'language' => $language,
    'current'  => $isCurrent,
    'exists'   => $exists,
    'url'      => $isCurrent || $exists
      ? $page->url($language->code())
      : ($site->homePage()?->url($language->code()) ?? $language->url()),
  ];
}
?>
<?php if ($variant === 'mobile'): ?>
  <div class="mt-5 border-t border-line pt-4">
    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-ink/60"><?= esc(t('language.label')) ?></p>
    <ul class="mt-2 flex flex-wrap gap-2">
      <?php foreach ($items as $item): ?>
        <li>
          <a
            href="<?= esc($item['url']) ?>"
            hreflang="<?= esc($item['language']->code()) ?>"
            lang="<?= esc($item['language']->code()) ?>"
            class="inline-flex min-h-9 items-center rounded-full border px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.12em] transition-colors <?= $item['current'] ? 'border-forest bg-forest text-cream' : 'border-line text-ink/75 hover:border-forest hover:text-forest' ?>"
            <?= $item['current'] ? 'aria-current="true"' : '' ?>
          >
            <?= esc($item['language']->name()) ?>
          </a>
        </li>
      <?php endforeach ?>
    </ul>
  </div>
<?php else: ?>
  <details class="group relative">
    <summary class="inline-flex min-h-9 cursor-pointer list-none items-center gap-1.5 rounded-full border border-line px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.12em] text-ink/75 transition-colors hover:border-forest hover:text-forest [&::-webkit-details-marker]:hidden">
      <span class="sr-only"><?= esc(t('language.label')) ?>: </span>
      <?= esc($current?->code() ?? 'en') ?>
      <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
      </svg>
    </summary>
    <ul class="absolute right-0 z-50 mt-2 min-w-40 overflow-hidden rounded-xl border border-line bg-paper p-1.5 shadow-lg">
      <?php foreach ($items as $item): ?>
        <li>
          <a
            href="<?= esc($item['url']) ?>"
            hreflang="<?= esc($item['language']->code()) ?>"
            lang="<?= esc($item['language']->code()) ?>"
            class="flex min-h-9 items-center justify-between gap-3 rounded-lg px-3 py-2 text-sm transition-colors <?= $item['current'] ? 'bg-paper-deep font-semibold text-forest' : 'text-ink/80 hover:bg-paper-deep hover:text-forest' ?>"
            <?= $item['current'] ? 'aria-current="true"' : '' ?>
          >
            <span><?= esc($item['language']->name()) ?></span>
            <?php if ($item['current']): ?>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
              </svg>
            <?php endif ?>
          </a>
        </li>
      <?php endforeach ?>
    </ul>
  </details>
<?php endif ?>

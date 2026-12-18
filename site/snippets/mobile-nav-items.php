<?php
/**
 * Recursively renders mobile navigation entries.
 *
 * @var Kirby\Cms\Pages $items
 * @var int $level
 */

$items ??= null;
$level ??= 1;

if ($items === null || $items->isEmpty()) {
  return;
}
?>
<?php foreach ($items as $item): ?>
  <?php
  $children = $item->children()->listed();
  // Faculties and News are directory listings; link to their overview pages
  // directly instead of duplicating all entries in the mobile navigation.
  $skipNested = $level === 1 && in_array($item->id(), ['faculties', 'news'], true);
  $hasChildren = $children->isNotEmpty() && !$skipNested;
  $isActive = $item->isActive();
  $isOpen = $item->isOpen();
  $submenuId = 'mobile-nav-' . Str::slug($item->id() !== '' ? $item->id() : 'home', '-');
  $linkClass = $level === 1
    ? 'min-h-11 flex flex-1 items-center rounded-xl px-4 py-3 text-base font-medium transition-colors'
    : 'min-h-11 flex flex-1 items-center rounded-xl px-3 py-2.5 text-sm font-medium transition-colors';
  ?>
  <li>
    <div class="flex items-center gap-1">
      <a
        href="<?= $item->url() ?>"
        class="<?= $linkClass ?> <?= $isActive ? 'bg-paper-deep text-forest' : ($isOpen ? 'text-forest hover:bg-paper-deep' : 'text-ink/80 hover:bg-paper-deep') ?>"
        <?= $isActive ? 'aria-current="page"' : '' ?>
      >
        <?= $item->title() ?>
      </a>

      <?php if ($hasChildren): ?>
        <button
          type="button"
          data-mobile-nav-toggle
          aria-expanded="<?= $isOpen ? 'true' : 'false' ?>"
          aria-controls="<?= $submenuId ?>"
          class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-line/70 text-ink/70 transition-colors hover:bg-paper-deep hover:text-forest aria-expanded:bg-paper-deep aria-expanded:text-forest"
        >
          <span class="sr-only"><?= esc(tt('nav.subpagesOf', replace: ['title' => $item->title()->value()])) ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" data-mobile-nav-icon>
            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
          </svg>
        </button>
      <?php endif ?>
    </div>

    <?php if ($hasChildren): ?>
      <ul
        id="<?= $submenuId ?>"
        class="ml-4 mt-1 space-y-1 border-l border-line/70 pl-3"
        data-mobile-nav-submenu
        <?= $isOpen ? 'data-mobile-nav-open' : '' ?>
      >
        <?php snippet('mobile-nav-items', ['items' => $children, 'level' => $level + 1]) ?>
      </ul>
    <?php endif ?>
  </li>
<?php endforeach ?>

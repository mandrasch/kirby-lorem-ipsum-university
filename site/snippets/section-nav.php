<?php
/**
 * Secondary navigation for a top-level section.
 * Renders the section overview and its listed children.
 */

$section = $page;

while ($parent = $section->parent()) {
	if ($parent->isHomePage()) {
		break;
	}

	$section = $parent;
}

$children = $section->children()->listed();

if ($children->isEmpty()) {
	return;
}
?>
<section class="border-b border-line/70 bg-paper-deep/35">
  <nav class="container-page overflow-x-auto py-3 text-sm" aria-label="<?= esc($section->title() . ' navigation') ?>">
    <ul data-section-nav-list class="flex w-max items-center gap-6">
      <li>
        <a
          href="<?= $section->url() ?>"
          class="inline-block whitespace-nowrap border-b-2 pb-1 font-medium transition-colors <?= $section->isActive() ? 'border-gold text-forest' : 'border-transparent text-ink/70 hover:text-forest' ?>"
          <?= $section->isActive() ? 'aria-current="page"' : '' ?>
        >
          <?= $section->title() ?>
        </a>
      </li>

      <?php foreach ($children as $child): ?>
        <li>
          <a
            href="<?= $child->url() ?>"
            class="inline-block whitespace-nowrap border-b-2 pb-1 font-medium transition-colors <?= $child->isActive() ? 'border-gold text-forest' : 'border-transparent text-ink/70 hover:text-forest' ?>"
            <?= $child->isActive() ? 'aria-current="page"' : '' ?>
          >
            <?= $child->title() ?>
          </a>
        </li>
      <?php endforeach ?>
    </ul>
  </nav>
</section>

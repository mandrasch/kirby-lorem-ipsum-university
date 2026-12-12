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
  <nav class="container-page flex items-center gap-6 overflow-x-auto py-3 text-sm" aria-label="<?= esc($section->title() . ' navigation') ?>">
    <a
      href="<?= $section->url() ?>"
      class="whitespace-nowrap border-b-2 pb-1 font-medium transition-colors <?= $section->isActive() ? 'border-gold text-forest' : 'border-transparent text-ink/70 hover:text-forest' ?>"
      <?= $section->isActive() ? 'aria-current="page"' : '' ?>
    >
      <?= $section->title() ?>
    </a>

    <?php foreach ($children as $child): ?>
      <a
        href="<?= $child->url() ?>"
        class="whitespace-nowrap border-b-2 pb-1 font-medium transition-colors <?= $child->isActive() ? 'border-gold text-forest' : 'border-transparent text-ink/70 hover:text-forest' ?>"
        <?= $child->isActive() ? 'aria-current="page"' : '' ?>
      >
        <?= $child->title() ?>
      </a>
    <?php endforeach ?>
  </nav>
</section>

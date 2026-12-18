<?php

use Kirby\Cms\Page;
use Kirby\Toolkit\Str;

return function ($page) {
	$rawQuery = get('q');
	$query    = is_string($rawQuery) ? $rawQuery : '';
	$query    = preg_replace('/[\s\x00-\x1F\x7F]+/u', ' ', $query) ?? '';
	$query    = trim($query);

	// Keep queries bounded so large inputs cannot make matching expensive.
	if (Str::length($query) > 100) {
		$query = trim(Str::substr($query, 0, 100));
	}

	$isSearch = $query !== '';
	$tooShort = $isSearch && Str::length($query) < 2;

	$articles = $page->children()->listed()->sortBy(
		fn ($article) => $article->date()->toDate('y-MM-dd'),
		'desc'
	);

	if ($isSearch) {
		// Search results depend on the query and must never be cached.
		kirby()->response()->cache(false);
		kirby()->response()->header('X-Robots-Tag', 'noindex, follow');
	}

	if ($isSearch && $tooShort === false) {
		$terms = preg_split('/\s+/u', Str::lower(Str::ascii($query))) ?: [];
		$terms = array_slice(array_values(array_unique(array_filter($terms))), 0, 8);

		$skipBlockKeys = ['anchor', 'id', 'image', 'images', 'level', 'link', 'position', 'ratio', 'tone', 'type'];

		$collectText = static function (mixed $value, ?string $key = null) use (&$collectText, $skipBlockKeys): array {
			if ($key !== null && in_array($key, $skipBlockKeys, true) === true) {
				return [];
			}

			if (is_string($value) === true || $value instanceof Stringable) {
				return [(string)$value];
			}

			$parts = [];

			if (is_array($value) === true) {
				foreach ($value as $nestedKey => $nestedValue) {
					$parts = [...$parts, ...$collectText($nestedValue, is_string($nestedKey) ? $nestedKey : null)];
				}
			}

			return $parts;
		};

		$searchText = static function (Page $article) use ($collectText): string {
			$parts = [
				$article->title()->value(),
				$article->intro()->value(),
				$article->category()->value(),
				$article->author()->value(),
			];

			foreach ($article->blocks()->toBlocks() as $block) {
				if ($block->isHidden() === true) {
					continue;
				}

				$parts = [...$parts, ...$collectText($block->content()->toArray())];
			}

			$plain = html_entity_decode(strip_tags(implode(' ', $parts)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

			return Str::lower(Str::ascii(preg_replace('/\s+/u', ' ', $plain) ?? ''));
		};

		$articles = $articles->filter(static function (Page $article) use ($terms, $searchText): bool {
			$text = $searchText($article);

			foreach ($terms as $term) {
				if (Str::contains($text, $term) === false) {
					return false;
				}
			}

			return true;
		});
	}

	if ($tooShort === true) {
		$articles = $articles->limit(0);
	}

	$total    = $articles->count();
	$articles = $articles->paginate(6);

	return [
		'query'    => $query,
		'isSearch' => $isSearch,
		'tooShort' => $tooShort,
		'total'    => $total,
		'articles' => $articles,
	];
};

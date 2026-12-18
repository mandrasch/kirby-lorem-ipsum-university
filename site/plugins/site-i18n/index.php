<?php

use Kirby\Cms\App as Kirby;
use Kirby\Content\Field;
use Kirby\Toolkit\Str;

Kirby::plugin('site/i18n', [
	'fieldMethods' => [
		/**
		 * Localizes root-relative internal links (e.g. `/contact`) so they stay
		 * within the current language prefix (e.g. `/de/contact`).
		 */
		'toLocalizedUrl' => function (Field $field): string|null {
			$url = $field->toUrl();

			if ($url === null || $url === '' || Str::startsWith($url, '/') === false || Str::startsWith($url, '//') === true) {
				return $url;
			}

			$kirby = Kirby::instance();

			if ($kirby->multilang() === false || ($language = $kirby->language()) === null) {
				return $url;
			}

			$prefix = '/' . $language->code();

			if ($url === $prefix || Str::startsWith($url, $prefix . '/') === true || Str::startsWith($url, $prefix . '?') === true || Str::startsWith($url, $prefix . '#') === true) {
				return $url;
			}

			return $prefix . $url;
		},
	],
]);

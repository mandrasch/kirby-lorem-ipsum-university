<?php

use Dotenv\Dotenv;
use Kirby\Toolkit\Str;

// Optional .env support for deployments. Local DDEV values are detected below.
Dotenv::createImmutable(dirname(__DIR__, 2), ['.env', '.env.local'], false)->safeLoad();

$env = static function (string $key, mixed $default = null): mixed {
	$value = getenv($key);

	if ($value !== false) {
		return $value;
	}

	return $_ENV[$key] ?? $_SERVER[$key] ?? $default;
};

$isDdev = $env('IS_DDEV_PROJECT') === 'true';
$appUrl = $isDdev ? ($env('DDEV_PRIMARY_URL') ?: null) : ($env('APP_URL') ?: null);
$environment = $env('KIRBY_ENVIRONMENT', $isDdev ? 'local' : 'production');
$isProduction = $environment === 'production';

$config = [
	'debug' => !$isProduction,
	// Static page cache in production (getkirby/staticache).
	// Keep this as the single `cache.pages` definition: a second one
	// would replace this array and silently drop the prefix and ignore
	// rules. The fixed prefix keeps the cache path independent of the
	// request host (this starter serves a single domain per environment).
	// The error page stays dynamic so 404 responses keep their status and
	// the contact page stays dynamic because its form uses a per-session
	// CSRF token. Kirby flushes the cache when content changes in the Panel.
	'cache' => [
		'pages' => [
			'active' => $isProduction,
			'type'   => 'static',
			'prefix' => 'pages',
			'ignore' => static fn ($page) => $page->isErrorPage() === true
				|| $page->template()->name() === 'contact',
		],
	],
	'tobimori.seo' => [
		'default' => [
			'ogType' => 'website',
			'metaDescription' => static fn ($page) => Str::excerpt(
				$page->description()->or($page->intro())->or($page->site()->description())->value(),
				155
			),
		],
		'sitemap' => [
			'excludeTemplates' => ['error', 'form', 'submission'],
		],
	],
];

if ($appUrl !== null) {
	$config['url'] = $appUrl;
	$config['tobimori.seo']['canonical'] = ['base' => $appUrl];
}

return $config;

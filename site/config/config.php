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
	// Full static cache in production (getkirby/staticache). The plugin
	// writes rendered pages below the web root, mirroring the URL structure
	// (public/__staticache/campus/index.html). The rewrite rules in
	// public/.htaccess serve them directly from Apache before Kirby boots.
	// The error page and the contact page (per-session form token) stay
	// dynamic. Kirby flushes the cache when content changes in the Panel.
	'cache' => [
		'pages' => [
			'active' => $isProduction,
			'type'   => 'static',
			'root'   => dirname(__DIR__, 2) . '/public/__staticache',
			'prefix' => null,
			'ignore' => fn ($page) => $page->isErrorPage() === true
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

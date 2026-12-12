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
	// Static page cache in production (getkirby/staticache). The plugin
    // writes full pages to data/runtime/cache/pages; the loader at the top
    // of public/index.php serves them before Kirby boots. Kirby flushes
    // the cache automatically when content changes in the Panel.
    // The fixed prefix keeps the cache path independent of the request
    // host (this starter serves a single domain per environment).
    // The error page stays dynamic so 404 responses keep their status.
    'cache' => [
        'pages' => [
            'active'  => $isProduction,
            'type'    => 'static',
            'prefix'  => 'pages',
            'headers' => true,
            'ignore'  => fn ($page) => $page->isErrorPage() === true,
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

if ($isProduction) {
	$config['cache'] = [
		'pages' => [
			'active' => true,
			'type' => 'static',
			'ignore' => static fn ($page) => in_array($page->template()->name(), ['contact'], true),
		],
	];
}

return $config;

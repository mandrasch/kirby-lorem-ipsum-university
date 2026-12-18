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
	// Multi-language setup (English default, German and French prefixed).
	'languages'    => true,
	// ICU date formatting for localized month names in secondary languages.
	'date.handler' => 'intl',
	// /people is only a hidden container for profiles. Keep old /faculty URLs
	// working: the directory goes home, individual profiles keep their slug.
	// The language-scoped routes cover the same paths with a language prefix.
	'routes' => [
		[
			'pattern' => 'people',
			'action'  => function () {
				$home = page('home');
				return \Kirby\Http\Response::redirect($home?->url() ?? '/', 302);
			}
		],
		[
			'pattern' => 'faculty',
			'action'  => function () {
				$home = page('home');
				return \Kirby\Http\Response::redirect($home?->url() ?? '/', 301);
			}
		],
		[
			'pattern' => 'faculty/(:any)',
			'action'  => function (string $slug) {
				$person = page('people')?->find($slug);
				$home = page('home');
				return \Kirby\Http\Response::redirect($person?->url() ?? $home?->url() ?? '/', 301);
			}
		],
		[
			'pattern'  => 'people',
			'language' => '*',
			'action'   => function () {
				$home = page('home');
				return \Kirby\Http\Response::redirect($home?->url() ?? '/', 302);
			}
		],
		[
			'pattern'  => 'faculty',
			'language' => '*',
			'action'   => function () {
				$home = page('home');
				return \Kirby\Http\Response::redirect($home?->url() ?? '/', 301);
			}
		],
		[
			'pattern'  => 'faculty/(:any)',
			'language' => '*',
			'action'   => function ($language, string $slug) {
				$person = page('people')?->find($slug);
				$home = page('home');
				return \Kirby\Http\Response::redirect($person?->url() ?? $home?->url() ?? '/', 301);
			}
		]
	],
	// Full static cache in production (getkirby/staticache).
	// Keep this as the single `cache.pages` definition: a second one
	// would replace this array and silently drop the root and ignore
	// rules. Pages are written below the web root, mirroring the URL
	// structure (public/__staticache/campus/index.html), so the rewrite
	// rules in public/.htaccess can serve them before Kirby boots.
	// `prefix => null` keeps the path host-independent (single domain).
	// `compression` writes .gz copies that Apache serves directly.
	// The error page stays dynamic so 404 responses keep their status and
	// the contact page stays dynamic because its form uses a per-session
	// CSRF token. News search requests (?q=) bypass Staticache for /news in
	// public/.htaccess; Kirby also skips caching requests with query data.
	// Kirby flushes the cache when content changes in the Panel.
	'cache' => [
		'pages' => [
			'active'      => $isProduction,
			'type'        => 'static',
			'root'        => dirname(__DIR__, 2) . '/public/__staticache',
			'prefix'      => null,
			'compression' => ['gzip' => 9],
			'ignore'      => static fn ($page) => $page->isErrorPage() === true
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
			'excludeTemplates' => ['error', 'form', 'submission', 'people'],
		],
	],
];

if ($appUrl !== null) {
	$config['url'] = $appUrl;
	$config['tobimori.seo']['canonical'] = ['base' => $appUrl];
}

return $config;

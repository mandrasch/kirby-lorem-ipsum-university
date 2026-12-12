# Lorem Ipsum University

> A content-heavy demo site for Kirby CMS, trying out the new version v6.

[![Kirby 6](https://img.shields.io/badge/Kirby-6-1e3a31)](https://getkirby.com)
[![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777bb4)](https://www.php.net)
[![DDEV](https://img.shields.io/badge/DDEV-ready-02a8e2)](https://ddev.com)
[![Vite](https://img.shields.io/badge/Vite-8-646cff)](https://vite.dev)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-38bdf8)](https://tailwindcss.com)

A fictional university site built to show what a content-heavy Kirby project can feel like: programs, faculty profiles, campus pages, news, admissions, and a contact form. All copy is lorem ipsum; all people and places are invented.

<a href="https://kirby-lorem-ipsum-university.mandrasch.eu/">
  <img src="docs/screenshots/frontend-demo.png" alt="Frontend demo of Lorem Ipsum University" width="640">
</a>

Frontend demo: https://kirby-lorem-ipsum-university.mandrasch.eu/

## The challenge

Build a deeply nested university demo page with Kirby CMS v6.

### Why?

The official Kirby demos – [getkirby/demokit](https://github.com/getkirby/demokit) and [getkirby/starterkit](https://github.com/getkirby/starterkit) – only come with a few content entries. That makes it hard to evaluate Kirby CMS for content-heavy use cases. A complex university is a nice case to check how the Panel UI and the editing experience could look like with many pages in a deep hierarchy.

## Quick start

```bash
git clone https://github.com/mandrasch/kirby-lorem-ipsum-university.git && \
cd kirby-lorem-ipsum-university/ && \
ddev start && \
ddev composer install && \
ddev npm install && \
ddev npm run build && \
ddev launch
```

The site runs at `https://kirby-lorem-ipsum-university.ddev.site`.

Open `/panel` and create the first admin account.

For frontend development with HMR:

```bash
ddev npm run dev
```

Kirby CLI is available as `ddev exec php vendor/bin/kirby`.

## Panel screenshots

A few glimpses of the Panel.

### Site dashboard

![Site dashboard with page, faculty, study program, and news lists](docs/screenshots/panel-dashboard.png)

### News workflow

![News page with draft, review, and published columns](docs/screenshots/panel-news.png)

### Faculty workflow

![Faculty People list with draft, review, and published columns](docs/screenshots/panel-people.png)

### Study program editor

![Study program editor with content fields, facts, cover image, and teaching faculty](docs/screenshots/panel-program.png)

## Plugins

Installed via Composer, matching a typical Kirby v6 setup:

- [Kirby CLI](https://github.com/getkirby/cli) — `ddev exec php vendor/bin/kirby`
- [Kirby Vite](https://github.com/arnoson/kirby-vite) — frontend bundling
- [Kirby SEO](https://github.com/tobimori/kirby-seo) — meta tags, sitemap, robots ($)
- [Retour for Kirby](https://github.com/distantnative/retour-for-kirby) — redirects
- [Backups](https://github.com/sylvainjule/kirby-backups) — Panel backups
- [Kirby Janitor](https://github.com/bnomei/kirby-janitor) — maintenance tools
- [Staticache](https://github.com/getkirby/staticache) — static page cache in production
- [DreamForm](https://github.com/tobimori/kirby-dreamform) — contact form ($)
- [PHP Dotenv](https://github.com/vlucas/phpdotenv) — production environment values

## Structure

```text
site/blueprints/   Page, block, file, and site blueprints
site/templates/    Page templates
site/snippets/     Shared markup and block renderers
src/               Tailwind CSS and frontend JavaScript
data/storage/      Kirby content, accounts, and media
public/            Web root (Kirby's recommended public folder setup)
```

## Deployment

This demo is deployed from GitHub Actions over rsync/SSH to a regular PHP webhosting package at [manitu.de](https://www.manitu.de/webhosting/). See `.github/workflows/deploy.yaml`. No containers or platform-specific runtime are required on the server.

### Content folder is git-tracked for demo purposes

The folder `data/storage/content/` is deliberately **not** gitignored here (see `.gitignore`) - in order to edit it easier locally. Content and Images are git versioned for this demo.

In a real project, it's often the other way round:

- gitignore `content/`, deploy only code, and let content and images live solely on the production server
– or use a plugin like [thathoff/kirby-git-content](https://github.com/thathoff/kirby-git-content) to commit Panel changes back to git

Multiple setups are possible.

> The biggest decision in a Kirby deployment is whether content/ belongs in your Git repository.
https://www.deployhq.com/guides/kirby#handling-the-content-directory

There are also plugins to sync between local, stage and prod. (e.g. https://plugins.getkirby.com/zephir/contentsync).

Images are from [Unsplash](https://unsplash.com) and their photographers are credited below each image.

## Full static caching

In production, [Staticache](https://github.com/getkirby/staticache) renders each page once and writes it below the web root, mirroring the URL structure:

```text
public/__staticache/campus/index.html
```

A rewrite rule in `public/.htaccess` serves these files directly from Apache before PHP and Kirby boot. See the [Staticache web server integration](https://github.com/getkirby/staticache#web-server-integration) docs for details.

Cached responses end with `<!-- static YYYY-MM-DDTHH:MM:SS+00:00 -->`. If you see that comment in the page source, the response came from the static cache.

Requests with a query string, the error page, and the contact page (its form uses a per-session CSRF token) are excluded. Panel edits flush the cache, and deployments clear `public/__staticache` via `rsync --delete`. When testing caching locally, remove `public/__staticache` afterwards — the rewrite does not check `KIRBY_ENVIRONMENT` and would otherwise serve stale files in development.

## AI assistance

This demo was largely built with AI assistance: OpenCode Desktop running on an OpenCode Go subscription, using the DeepSeek V4 Flash 1017 model.

## Technical setup

The site was installed via https://github.com/getkirby/composerkit:

```bash
mkdir my-new-kirby-project
cd my-new-kirby-project/
ddev config --php-version=8.4 --omit-containers=db --webserver-type=apache-fpm
ddev start
ddev composer create-project getkirby/composerkit .
```

`vlucas/phpdotenv` support was added, my first general reference was https://github.com/tobimori/kirby-baukasten.

## License

The demo code is available without copyright protection. Kirby itself is commercial software; see the [Kirby license](https://getkirby.com/license) and buy a license for production use.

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

## Additional resources

- [From Craft CMS to Kirby: philosophical differences (Part 1)](https://matthias-andrasch.eu/blog/2026/from-craft-co-to-kirby-philosophical-differences-part-1/)
- [kirby-ddev-vite-starter](https://github.com/mandrasch/kirby-ddev-vite-starter) — DDEV + Vite starter for Kirby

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

![Site dashboard with Pages and News side by side and content type lists for People, Study Programs, and Faculties](docs/screenshots/panel-dashboard.png)

### News workflow

![News page with draft, review, and published columns](docs/screenshots/panel-news.png)

### Faculty workflow

![Faculty People list with draft, review, and published columns](docs/screenshots/panel-people.png)

### Study program editor

![Study program editor with content fields, facts, cover image, and teaching faculty](docs/screenshots/panel-program.png)

### Multi-language handling

![German translation of the Data Science study program editor with the English, German, and French language switcher](docs/screenshots/panel-multilanguage.png)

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

> **Free alternatives:** for DreamForm, [Uniform](https://github.com/mzur/kirby-uniform) amongst others; for Kirby SEO, [bnomei/kirby-seo](https://github.com/bnomei/kirby-seo) (v6 compatible) or [fabianmichael/kirby-meta](https://github.com/fabianmichael/kirby-meta) (v6 WIP) amongst others.

## Structure

```text
site/blueprints/   Page, block, file, and site blueprints
site/templates/    Page templates
site/snippets/     Shared markup and block renderers
src/               Tailwind CSS and frontend JavaScript
data/storage/      Kirby content, accounts, and media
public/            Web root (Kirby's recommended public folder setup)
```

## Example user roles

The repository ships example user blueprints in `site/blueprints/users/` to demonstrate Kirby's role-based permissions. Assign roles to users in the Panel under **Users**.

| Role | Can do | Cannot do |
| --- | --- | --- |
| **Admin** (built-in) | Everything | — |
| **General Site Editor** | Edit, create, publish, move, duplicate and delete all pages and files; change slugs and templates | Update global site settings, manage users, access system tools, backups, redirects or languages |
| **News Editor** | Access only the News section; create, edit and publish news articles, including draft/review/published status; edit the News landing page | Edit other pages, delete/move/sort pages, change slugs or templates, update global site settings, manage users or access system tools, backups, redirects or languages |
| **Very Limited Editor (Intern)** | Access only the News section; create and edit news articles and their files | Publish or change status, delete, change slugs or templates, edit the News landing page, access other pages or settings, or manage users/system tools |

Notes:

- The **Very Limited Editor** role is deliberately blueprint-only: it has no per-author or per-status restrictions, so it can edit existing article content too, but cannot publish, delete or change status.
- `news-editor` and `limited-editor` are restricted with `options.access` in `news.yml` and `article.yml`; their role permissions set `pages.access: false` for every other template.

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

## AI assistance

This demo was largely built with AI assistance: OpenCode Desktop running on an OpenCode Go subscription, using the DeepSeek V4.1 Flash 1017 model.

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

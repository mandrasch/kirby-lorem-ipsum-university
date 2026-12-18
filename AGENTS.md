# Agent guidelines

These rules apply to this Kirby 6 Composerkit project. They are requirements,
not style suggestions.

## Project layout

- `public/` is the web root (`index.php`, `.htaccess`, `media/`, `dist/`).
- `data/` contains content, accounts, cache, logs, sessions, and the license.
- `site/` contains blueprints, templates, snippets, config, and plugins.
- `src/` contains the Vite entry and Tailwind styles.
- `vendor/` contains Composer dependencies, including the CMS in
  `vendor/getkirby/cms` (`"kirby-cms-path": false`).

There is no root `kirby/` directory. Never add one.

## Frontend tooling (npm / Vite)

`node_modules/` is shared between the host and the DDEV web container via
Mutagen. Vite 8 bundles with rolldown, which ships platform-specific native
binaries, so dependencies MUST be installed for linux/arm64, not macOS.

- Run npm only inside DDEV: `ddev npm install`, `ddev npm ci`,
  `ddev npm run dev`, `ddev npm run build`.
- For frontend-related tasks, ALWAYS check whether the Vite dev server is
  running (`ddev npm run dev`). If it is not running, start it before checking
  the browser preview — otherwise the user does not see the latest styles and
  markup in the browser preview. Do not rely on `ddev npm run build` alone for
  the preview.
- Never run `npm install`, `npm run dev`, `npm run build` or `npm run preview`
  on the host. It replaces the linux-arm64 native packages with darwin-arm64
  ones and breaks the container with "Cannot find native binding".
- Never install platform bindings on the host manually, e.g.
  `npm install --no-save @rolldown/binding-darwin-arm64`. The committed
  `package-lock.json` already lists every platform's optional dependency.
- CI (`ubuntu-latest`) builds the assets for deployment. No local host build is
  needed to deploy — push and let the workflow run.

If the native binding error appears, restore the container packages:

```bash
ddev exec rm -rf node_modules && ddev npm ci
```

## Git worktrees with DDEV

Use `git worktree` when working on multiple branches at the same time. Each
worktree runs as its own DDEV project, named after its directory, with its own
URL (for example `https://kirby-lorem-ipsum-university-feature.ddev.site`).

- Do NOT add a fixed `name:` to `.ddev/config.yaml`; DDEV derives a unique
  project name and hostname for each worktree from its directory name.
- Install dependencies inside each worktree's DDEV project. Do NOT symlink
  `vendor/`, `node_modules/` or `site/plugins/` between worktrees.

  ```bash
  git worktree add ../kirby-lorem-ipsum-university-feature -b feat/feature origin/main
  cd ../kirby-lorem-ipsum-university-feature
  ddev start
  ddev composer install
  ddev npm ci
  ddev npm run build
  ```

- Each worktree serves its own `data/storage/content/`, so content changes in
  one worktree do not affect another.
- Stop a worktree's DDEV project with `ddev stop` from inside that worktree.

## Blueprints — required

All Panel configuration MUST use the Kirby 6 blueprint model described in
<https://getkirby.com/releases/6/blueprints>. Legacy syntax is auto-converted,
but new and edited blueprints MUST use the v6 format.

### 1. Define every field once

- Define each field exactly once under the root `fields:` key of a blueprint.
- `tabs`, `columns` and `sections` MUST only reference fields by name; they MUST
  NOT contain field definitions (`type:`, nested `fields:`).
- Shared fields MUST live in `site/blueprints/fields/<name>.yml` and be pulled
  in with `extends: fields/<name>` or the `name: fields/<name>` shorthand.
- Fields that appear on more than one model (e.g. the shared `blocks` field in
  `fields/blocks.yml`) MUST NOT be copy-pasted between page blueprints.

### 2. Lists are fields

- Use `pagelist`, `filelist`, `info` and `stats`.
- `sections:` with `type: pages|files|info|stats` MUST NOT be used.
- Use `pagepicker`, `filepicker` and `userpicker`. `pages`, `files` and `users`
  are deprecated aliases and MUST NOT be used as field types.
- List fields never store content and MUST NOT be treated as content fields.

### 3. No blueprint presets

- `preset: page`, `preset: pages` and `preset: files` no longer exist.
  Write the full blueprint instead.

### 4. Shared fields stay context-free

- A blueprint in `site/blueprints/fields/` MUST NOT hardcode a concrete page
  (`parent: kirby.page("...")`, `query: page("...")`, etc.).
- Queries that target a specific page MUST be set in the blueprint that uses the
  field, never in the shared field definition.

### 5. Layout

- Use keyed columns with an explicit width, referencing field names:

  ```yaml
  columns:
    main:
      width: 2/3
      fields:
        - blocks
    sidebar:
      width: 1/3
      fields:
        - date
  ```

- Wrap fields in `columns` only when a multi-column layout is needed. A tab with
  one column lists its fields directly.

### 6. Blueprint, template and snippet must stay in sync

- Every field defined in a page blueprint MUST be rendered by its template or a
  snippet, or be removed from the blueprint.
- Every value read in a template MUST exist in the corresponding blueprint.
- Every block blueprint in `site/blueprints/blocks/<type>.yml` MUST have a
  matching `site/snippets/blocks/<type>.php`.
- Sorting MUST match: the `sortBy` of a `pagelist` (e.g. the articles list in
  `site/blueprints/pages/news.yml`) and the frontend sort MUST use the same key
  and direction.
- Generic **Default** pages are recursive: `site/blueprints/pages/default.yml`
  holds the `subpages` pagelist (`blueprints: default`, `status: all`,
  `create: default`) and `site/templates/default.php` renders the children.
- Every page blueprint MUST expose the shared `seo` tab with `seo: seo` in
  `tabs:`.

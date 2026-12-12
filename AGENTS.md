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

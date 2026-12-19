# Roadmap

## Next (high priority)

- [ ] **Form with captcha:** add a captcha to the contact form to prevent spam submissions.
- [ ] **llms.txt solution:** evaluate and implement an `llms.txt` solution for the site.

## Challenges

- [ ] Try out tricky things, like using content items in two or more places?

## Features

- [ ] Check out features added to https://github.com/mandrasch/kirby-ddev-vite-starter, see what we need to implement here (responsive images) size
- [x] Internationalization with more than two languages (English, German and French)
- [ ] Evaluate [Content Translator](https://kirby.tools/content-translator) ([plugin directory](https://plugins.getkirby.com/johannschopplich/content-translator)) for i18n: one-click page translation with DeepL or AI (Kirby Copilot), nested blocks included, translation coverage view and PHP API. An [AI provider](https://kirby.tools/docs/content-translator/providers/ai-translation) via Kirby Copilot is enough — no DeepL needed, if both plugins work together. Both are paid plugins with separate licenses.
- [x] **Search for news (high priority):** server-rendered full-text search on `/news?q=...` (title, intro, category, author and plain text from visible blocks), localized, paginated and accessible. `/news` stays statically cached; `public/.htaccess` bypasses Staticache only for news requests with `q`, and Kirby does not cache search responses. Search result URLs are `noindex`, inputs are validated/bounded, and per-query result caching was intentionally left out to avoid cache flooding and invalidation complexity.
- [ ] **Search and filter interface with multiple filters:** evaluate a search and filter interface with several filters, e.g. for a projects directory or an events calendar with different filters.
- [ ] **2-click solution for videos and maps (low priority):** load embeds such as YouTube, Vimeo or Google Maps only after a user click.
- [ ] **Cookie banner evaluation (medium priority):** evaluate whether a cookie banner is needed, e.g. for a tracking script, and which options fit the site and Staticache.

## Navigation

### Multi-level breadcrumbs

Reference: [uni-koeln.de/forschung/ueberblick/individuelle-foerderung/leibniz-preistraegerinnen](https://uni-koeln.de/forschung/ueberblick/individuelle-foerderung/leibniz-preistraegerinnen)

- [ ] Breadcrumbs built from `$page->parents()` so they work at any depth
- [ ] `<nav aria-label="Breadcrumb">` with an `<ol>`, `aria-current="page"` on the current page, separators hidden from assistive technology
- [ ] Tested on a path at least four levels deep
- [ ] Long paths handled on mobile (wrapping or collapsing) without losing accessibility

## Deployment

- [x] Set up deployment via GitHub Actions

## Caching

- [x] Exclude the contact page (<https://kirby-lorem-ipsum-university.mandrasch.eu/contact>) from the static page cache. Best practice: a `cache.pages.ignore` closure in `site/config/config.php` filtered by template (`contact`). Kirby's automatic session detection is not enough: the first anonymous request carries no session cookie, so the page (including that visitor's CSRF token) would still be written to the cache. After changing ignore rules, clear `public/__staticache` manually — deploys already do this via `rsync --delete`.

## Performance

PageSpeed Insights (desktop) for <https://kirby-lorem-ipsum-university.mandrasch.eu/study/data-science>: [report](https://pagespeed.web.dev/analysis/https-kirby-lorem-ipsum-university-mandrasch-eu-study-data-science/dhldqwhnuvsxbsfjir9v0d?form_factor=desktop)

- [x] Efficient cache lifetimes (est. 911 KiB): `Cache-Control: public, max-age=31536000, immutable` for the hashed `/dist/` and `/media/` URLs in `public/.htaccess`.
- [x] Improve image delivery (est. 795 KiB): `site/snippets/img.php` renders `srcset`/`sizes` with Kirby thumbs, capped at the original width; used by the image snippet, cards and blocks. Hero images load at 800w instead of the full-size original.
- [x] LCP request discovery: eager images get `fetchpriority="high"` and stay in the initial HTML.
- [x] Render-blocking requests (est. 70 ms): evaluated, no action — one hashed CSS file in the head, module JS is deferred; inlining critical CSS is not worth the measured gain.
- [x] Network dependency tree: evaluated, no action — no web fonts or long request chains.
- [ ] Serve WebP/AVIF via `<picture>`: add `thumbs.srcsets` presets per format and put `<source type="image/avif">` / `type="image/webp"` before the `<img>`, with the JPEG as fallback. See [Kirby cookbook: Responsive images](https://getkirby.com/docs/cookbook/performance/responsive-images). Check AVIF support on the host first (GD supports WebP/AVIF in DDEV).
- [ ] Evaluate [timnarr/kirby-imagex](https://github.com/timnarr/kirby-imagex) out of curiosity: it renders `<picture>` with AVIF/WebP, any aspect ratio, art direction, preload links, width/height and focus points, and is built on Kirby's own thumbs. Decide whether we need it or stick close to core with `site/snippets/img.php`; the plugin adds a dependency and requires its head stacks (`imagex-preloads`, `imagex-styles`).
- [ ] Re-run PageSpeed Insights after the next deploy to confirm the improvements.

## Quality

- [ ] Run critical reviews for this repo, check for best practice
- [ ] Accessibility check — keyboard navigation, focus states, color contrast, ARIA labels, and Lighthouse across all templates.
- [ ] Evaluate [Sa11y](https://sa11y.netlify.app/), a customizable open-source accessibility quality assurance tool that highlights content issues in the page with fix hints, for author-facing accessibility checks (found via the [Medienboard Berlin-Brandenburg](https://madewith.getkirby.com/cases/medienboard-berlin-brandenburg) Kirby case study).
- [ ] Evaluate [medienbaecker/kirby-editoria11y](https://github.com/medienbaecker/kirby-editoria11y), a Kirby 6 plugin wrapping [Editoria11y](https://editoria11y.com) (which builds on Sa11y): shows accessibility alerts in the Panel preview and on the preview button badge, has an Accessibility view to scan all pages, stores results per page/language in SQLite under `site/logs/` without touching content files, and needs no configuration. GPL-2.0.

## Optional ideas

### Two-level accessible mega menu

Not wanted for now. The desktop pattern of <https://www.ustp.at/de> is nicer: a simple list, then scroll through the options yourself.

Reference implementations: [arbeiterkind.de](https://arbeiterkind.de/), [imc.ac.at](https://www.imc.ac.at/), [uni-koeln.de](https://uni-koeln.de/).

- [ ] Main navigation with the four main categories "Our university", "Studying", "Research" and "Transfer"
- [ ] Second level as a mega menu panel with grouped links, short descriptions and optional teasers
- [ ] Accessible disclosure pattern: real `<button>` with `aria-expanded`/`aria-controls`, labelled `<nav>`, Escape closes and returns focus, logical tab order, opening not hover-only, usable without JavaScript
- [ ] Visible focus states and `prefers-reduced-motion` respected
- [ ] Mobile variant (accordion or drawer)
- [ ] Verified with keyboard, screen reader (VoiceOver/NVDA), axe and Lighthouse

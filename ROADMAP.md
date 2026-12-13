# Roadmap

## Challenges

- [ ] Try out tricky things, like using content items in two or more places?

## Features

- [ ] Check out features added to https://github.com/mandrasch/kirby-ddev-vite-starter, see what we need to implement here (responsive images) size
- [ ] Internationalization --> test more than two languages

## Navigation

### Two-level accessible mega menu

Reference implementations: [arbeiterkind.de](https://arbeiterkind.de/), [imc.ac.at](https://www.imc.ac.at/), [uni-koeln.de](https://uni-koeln.de/).

- [ ] Main navigation with the four main categories "Our university", "Studying", "Research" and "Transfer"
- [ ] Second level as a mega menu panel with grouped links, short descriptions and optional teasers
- [ ] Accessible disclosure pattern: real `<button>` with `aria-expanded`/`aria-controls`, labelled `<nav>`, Escape closes and returns focus, logical tab order, opening not hover-only, usable without JavaScript
- [ ] Visible focus states and `prefers-reduced-motion` respected
- [ ] Mobile variant (accordion or drawer)
- [ ] Verified with keyboard, screen reader (VoiceOver/NVDA), axe and Lighthouse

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

## Quality

- [ ] Run critical reviews for this repo, check for best practice
- [ ] Accessibility check — keyboard navigation, focus states, color contrast, ARIA labels, and Lighthouse across all templates.

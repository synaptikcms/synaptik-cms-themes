# Axion Theme — Changelog

## [1.0.5] — 2026-11-30

### Added

- **Dark mode** — a light/dark switch next to the search icon, with a neutral anthracite palette that follows the system setting until a visitor picks one.
- **Custom content types on category and tag pages** — items of custom content types now show on category and tag pages, grouped by type, on CMS 1.4.9 and later.

### Changed

- **Smaller card images** — cards now load the thumbnail generated at upload instead of the full-size image on CMS 1.4.9 and later, so list pages load faster. Older versions keep the full-size image.

## [1.0.3] — 2026-08-27

- **Renamed content types not reflected on the homepage/footer** — "Explore Articles", "View Projects", "Latest Articles", "Featured Projects", and "View All Projects" always showed the default English word even if you renamed a content type in Settings → Reading. Now follows your custom name.
- **Pagination fade transition merged into this theme's own script** — previously loaded from a separate core file (`assets/js/page-transitions.js`) on every theme regardless of whether it used it; now part of this theme's own `script.js`, same effect, one less request.

## [1.0.2] — 2026-08-24

# 

- **Front-end security policy compliance** — the async-stylesheet `onload=` handler now uses the shared class-based `css-async.js` instead of inline JS. Theme keeps working under the site's stricter script-loading policy (`script-src` no longer needs `'unsafe-inline'`). No visible change.

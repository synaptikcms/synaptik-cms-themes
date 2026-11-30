# Darkish Theme — Changelog

## [1.3.6] — 2026-11-30

### Added

- **Custom content types on category and tag pages** — items of custom content types now show on category and tag pages, grouped by type, on CMS 1.4.9 and later.

### Changed

- **Smaller card images** — cards now load the thumbnail generated at upload instead of the full-size image on CMS 1.4.9 and later, so list pages load faster. Older versions keep the full-size image.

## [1.3.4] — 2026-08-26

### Changed

- **Fade-in effect merged into this theme's own script** — previously loaded from a separate core file (`assets/js/page-transitions.js`) on every theme regardless of whether it used it; now part of this theme's own `script.js`, same effect, one less request.

# Atrium Theme — Changelog

## [1.0.5] — 2026-11-30

### Added

- **Custom content types on category and tag pages** — items of custom content types now show on category and tag pages, grouped by type, on CMS 1.4.9 and later.

### Changed

- **Smaller card images** — cards now load the thumbnail generated at upload instead of the full-size image on CMS 1.4.9 and later, so list pages load faster. Older versions keep the full-size image.

## [1.0.3] — 2026-08-27

### Fixed

## [1.0.2] — 2026-08-24

### Changed

- **Faster theme preference script** — the pre-paint dark/light script is now inlined directly in the page instead of loaded as a separate file, removing one render-blocking request on every page load. Still fully compliant with the site's strict script-loading policy — allow-listed by a cryptographic hash instead of weakening it.
- **Mobile menu accessibility fix** — the off-canvas menu's links are no longer reachable by keyboard or screen reader while it's closed.

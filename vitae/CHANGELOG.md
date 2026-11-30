# Vitae Theme — Changelog

## [1.0.4] — 2026-11-30

### Added

- **Custom content types on category and tag pages** — items of custom content types now show on category and tag pages, grouped by type, on CMS 1.4.9 and later.
- **Demo content** — install a ready-made CV, skills, timeline, projects, articles and menu in one click from Appearance → Themes, on CMS 1.4.9 and later.

### Changed

- **Smaller card images** — cards now load the thumbnail generated at upload instead of the full-size image on CMS 1.4.9 and later, so list pages load faster. Older versions keep the full-size image.

### Fixed

- **Wrong CV data page** — the home page now prefers the `home-data` page over an `about` page that comes first alphabetically.

## [1.0.2] — 2026-08-26

### Fixed

- **Renamed project type not reflected on the homepage** — the "View All Projects" link always showed the default English word even if you renamed the Project content type in Settings → Reading. Now follows your custom name.

## [1.0.1] — 2026-08-24

### Changed

- **Faster theme/sidebar preference script** — the pre-paint dark/light script is now inlined directly in the page instead of loaded as a separate file, removing one render-blocking request on every page load. Still fully compliant with the site's strict script-loading policy — allow-listed by a cryptographic hash instead of weakening it.
- **Dark/light mode now follows your device's preference** — on a first visit, the theme matches whether your device is set to light or dark mode, instead of always defaulting to dark.

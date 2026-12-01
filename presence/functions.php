<?php
/**
 * Presence Theme — functions.php
 *
 * Icon library (Feather Icons, MIT, stroke-based, viewBox 0 0 24 24) plus the
 * shared helpers used by home.php and the Approach/Sessions page templates to
 * read structured, pipe-delimited content out of plain Custom Fields — the
 * same convention the VitaNaturalis catalogue theme uses, so a non-technical
 * owner can edit everything from Admin → Pages without touching a file.
 */

(function () {
    $locale    = lang_current();
    $themeDir  = __DIR__ . '/lang/';
    $themeLang = $themeDir . $locale . '.json';

    if (!file_exists($themeLang)) {
        $themeLang = $themeDir . 'en.json';
    }
    if (!file_exists($themeLang)) {
        return;
    }

    $strings = json_decode(file_get_contents($themeLang), true);
    if (!is_array($strings)) {
        return;
    }

    unset($strings['_meta']);
    $GLOBALS['_LANG_STRINGS'] = array_merge($strings, lang_load());
})();

function presence_icons(): array {
    return [
        'circle'        => '<circle cx="12" cy="12" r="9"/>',
        'circles'       => '<circle cx="9" cy="12" r="7"/><circle cx="15" cy="12" r="7"/>',
        'heart'         => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
        'compass'       => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
        'anchor'        => '<circle cx="12" cy="5" r="3"/><line x1="12" y1="8" x2="12" y2="21"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/>',
        'message'       => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
        'users'         => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user'          => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'eye'           => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'sun'           => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>',
        'cloud'         => '<path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/>',
        'wind'          => '<path d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2"/>',
        'sliders'       => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
        'check'         => '<polyline points="20 6 9 17 4 12"/>',
        'check-circle'  => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        'arrow-right'   => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
        'calendar'      => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'clock'         => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'map-pin'       => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
        'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.77 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail'          => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
        'star'          => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'book-open'     => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'shield'        => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'target'        => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'layers'        => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
    ];
}

function presence_icon(string $key, int $size = 22): string {
    $icons = presence_icons();
    $path  = $icons[$key] ?? $icons['circle'];
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

function presence_find_data_page(array $slugCandidates): ?array {
    static $cache = [];
    $key = implode('|', $slugCandidates);
    if (array_key_exists($key, $cache)) return $cache[$key];

    $pages = sl_load_index('page');
    $found = null;
    foreach ($slugCandidates as $candidate) {
        foreach ($pages as $p) {
            if (strtolower($p['slug'] ?? '') === $candidate) { $found = $p; break 2; }
        }
    }
    if ($found === null) {
        foreach ($slugCandidates as $candidate) {
            foreach ($pages as $p) {
                if (strpos(strtolower(($p['slug'] ?? '') . ' ' . ($p['title'] ?? '')), $candidate) !== false) { $found = $p; break 2; }
            }
        }
    }

    $item = null;
    if ($found !== null) {
        $fileSlug = $found['_file'] ?? (!empty($found['custom_slug']) ? $found['custom_slug'] : $found['slug']);
        $item = sl_load_item('page', $fileSlug);
    }
    return $cache[$key] = $item;
}

function presence_home_data(): array {
    $page = presence_find_data_page(['home-data', 'homedata', 'about', 'a-propos', 'apropos']);
    return $page['custom_fields'] ?? [];
}

function presence_contact_link(): string {
    static $link = null;
    if ($link !== null) return $link;
    $link = '';
    foreach (sl_load_index('page') as $p) {
        if (stripos($p['slug'] ?? '', 'contact') !== false || stripos($p['title'] ?? '', 'contact') !== false) {
            $link = cleanUrl('page', sl_effective_slug($p));
            break;
        }
    }
    return $link;
}

function presence_contact_details(): array {
    $cf = presence_home_data();
    return [
        'phone'   => trim($cf['phone'] ?? ''),
        'address' => trim($cf['address'] ?? ''),
        'email'   => trim(loadConfig()['contact_email'] ?? ''),
    ];
}

// Splits "value label | value label" into [['value'=>.., 'label'=>..], ...].
function presence_parse_stats(string $raw): array {
    $stats = [];
    foreach (explode('|', $raw) as $chunk) {
        $chunk = trim($chunk);
        if ($chunk === '') continue;
        $space = strpos($chunk, ' ');
        $stats[] = $space !== false
            ? ['value' => substr($chunk, 0, $space), 'label' => trim(substr($chunk, $space + 1))]
            : ['value' => $chunk, 'label' => ''];
    }
    return $stats;
}

// Splits a Long Text field into an array of pipe-delimited rows, one per
// line. Blank lines and lines starting with "#" (comments) are skipped.
// Every row is trimmed and padded to $columns entries so callers can safely
// destructure with list() without notices.
function presence_parse_rows(string $raw, int $columns): array {
    $rows = [];
    foreach (explode("\n", $raw) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        $parts = array_map('trim', explode('|', $line));
        $parts = array_pad($parts, $columns, '');
        $rows[] = $parts;
    }
    return $rows;
}

<?php
if (!defined('MR_LANG_LOADED') && function_exists('lang_current') && function_exists('lang_load')) {
    define('MR_LANG_LOADED', true);
    (function () {
        $dir = __DIR__ . '/lang/';
        $file = $dir . lang_current() . '.json';
        if (!is_file($file)) $file = $dir . 'en.json';
        if (!is_file($file)) return;
        $strings = json_decode((string)file_get_contents($file), true);
        if (!is_array($strings)) return;
        unset($strings['_meta']);
        $GLOBALS['_LANG_STRINGS'] = array_merge($strings, lang_load());
    })();
}

if (!function_exists('mr_body_class')) {
    function mr_body_class(): string
    {
        $classes = ['mr'];
        $type = (string)($_GET['type'] ?? '');
        $slug = (string)($_GET['slug'] ?? '');
        if ($type === '' && $slug === '') $classes[] = 'is-home';
        if ($type !== '') $classes[] = 'is-' . preg_replace('/[^a-z0-9_-]/', '', strtolower($type));
        return implode(' ', $classes);
    }
}

if (!function_exists('mr_link')) {
    function mr_link(string $value): string
    {
        if ($value === '@home') return cleanUrl('home');
        if (preg_match('/^@page:([a-z0-9_-]{1,60})$/', $value, $m)) return cleanUrl('page', $m[1]);
        if ($value === '@articles' || $value === '@projects') return cleanUrl(substr($value, 1));
        return $value;
    }
}

if (!function_exists('mr_img_url')) {
    function mr_img_url(string $src): string
    {
        if ($src === '') return '';
        return preg_match('#^https?://#i', $src) ? $src : getBaseUrl() . ltrim($src, '/');
    }
}

if (!function_exists('mr_icons')) {
    function mr_icons(): array
    {
        return [
            'shield'   => '<path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>',
            'chart'    => '<path d="M4 20V4"/><path d="M4 20h16"/><path d="M8 16v-4"/><path d="M12 16V8"/><path d="M16 16v-6"/>',
            'users'    => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.2a3.2 3.2 0 010 5.6"/><path d="M18 14.3c1.8.8 3 2.7 3 5.7"/>',
            'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c2.8 3 2.8 15 0 18"/><path d="M12 3c-2.8 3-2.8 15 0 18"/>',
            'briefcase'=> '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2"/><path d="M3 13h18"/>',
            'gear'     => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1L7 17M17 7l2.1-2.1"/>',
            'layers'   => '<path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/>',
            'target'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
            'lock'     => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/>',
            'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
            'check'    => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/>',
        ];
    }
}

if (!function_exists('mr_icon')) {
    function mr_icon(string $name): string
    {
        $icons = mr_icons();
        if (!isset($icons[$name])) return '';
        return '<svg class="mr-icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[$name] . '</svg>';
    }
}

if (!function_exists('mr_breadcrumb')) {
    function mr_breadcrumb(array $trail): string
    {
        if (!$trail) return '';
        $out = '<nav class="mr-crumbs" aria-label="' . hsc(__t('mr_breadcrumb', 'Breadcrumb')) . '"><ol>';
        $out .= '<li><a href="' . hsc(cleanUrl('home')) . '">' . hsc(__t('mr_home', 'Home')) . '</a></li>';
        $last = count($trail) - 1;
        foreach ($trail as $i => $crumb) {
            $label = hsc((string)($crumb['label'] ?? ''));
            if ($i === $last || empty($crumb['url'])) {
                $out .= '<li aria-current="page">' . $label . '</li>';
            } else {
                $out .= '<li><a href="' . hsc((string)$crumb['url']) . '">' . $label . '</a></li>';
            }
        }
        return $out . '</ol></nav>';
    }
}

if (!function_exists('mr_item_trail')) {
    function mr_item_trail(array $item, string $type): array
    {
        $trail = [];
        if ($type !== 'page') {
            $trail[] = ['label' => sl_type_label($type, true), 'url' => cleanUrl($type)];
        }
        if (!empty($item['category']) && $type !== 'page') {
            $slug = sanitizeSlug((string)$item['category']);
            if ($slug !== '') {
                $store = sl_load_categories();
                $trail[] = ['label' => $store[$slug]['name'] ?? $item['category'], 'url' => getBaseUrl() . url_slug('category') . '/' . $slug . '/'];
            }
        }
        $trail[] = ['label' => (string)($item['title'] ?? ''), 'url' => ''];
        return $trail;
    }
}

if (!function_exists('mr_reading_time')) {
    function mr_reading_time(array $item): int
    {
        $text = strip_tags((string)($item['content'] ?? ''));
        $words = preg_match_all('/\S+/u', $text);
        return max(1, (int)ceil(($words ?: 0) / 220));
    }
}

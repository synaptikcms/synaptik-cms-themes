<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once dirname(__DIR__) . '/functions.php';

if (!function_exists('mr_section')) {
    function mr_section(array $b, string $extra = ''): string
    {
        $class = 'mr-section' . ($extra !== '' ? ' ' . $extra : '');
        if (in_array($b['_bg'], ['light', 'tint', 'navy', 'steel'], true)) $class .= ' mr-section--' . $b['_bg'];
        $id = !empty($b['anchor']) ? ' id="' . hsc($b['anchor']) . '"' : '';
        return '<section' . $id . ' ' . vpb_attrs($b, $class) . '>';
    }
}

if (!function_exists('mr_head')) {
    function mr_head(array $b, bool $center = false): string
    {
        $eyebrow = $b['eyebrow'] ?? '';
        $title = $b['title'] ?? '';
        $lead = $b['lead'] ?? '';
        if ($eyebrow === '' && $title === '' && $lead === '') return '';
        $out = '<div class="mr-head' . ($center ? ' mr-center' : '') . '">';
        if ($eyebrow !== '') $out .= '<p class="mr-eyebrow">' . hsc($eyebrow) . '</p>';
        if ($title !== '') $out .= '<h2 class="mr-h2">' . hsc($title) . '</h2>';
        if ($lead !== '') $out .= '<p class="mr-lead">' . hsc($lead) . '</p>';
        return $out . '</div>';
    }
}

if (!function_exists('mr_btn')) {
    function mr_btn(string $label, string $url, string $variant = 'primary'): string
    {
        if ($label === '') return '';
        return '<a class="mr-btn mr-btn--' . hsc($variant) . '" href="' . hsc(mr_link($url)) . '">' . hsc($label) . '</a>';
    }
}

if (!function_exists('mr_lines')) {
    function mr_lines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $text) ?: []), fn($l) => $l !== ''));
    }
}

if (!function_exists('mr_sub')) {
    function mr_sub(array $blk): string
    {
        $type = (string)($blk['type'] ?? '');
        $file = __DIR__ . '/blocks/' . $type . '.php';
        if (!preg_match('/^[a-z0-9_-]+$/', $type) || !is_file($file)) return '';
        $render = static function (array $blk, string $file): string {
            ob_start();
            include $file;
            return (string)ob_get_clean();
        };
        return $render($blk, $file);
    }
}

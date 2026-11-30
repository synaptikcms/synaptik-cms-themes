<?php
$mr_type = $type ?? 'article';
$mr_meta = [];
if (!empty($item['date']) && !empty($item['show_date'])) $mr_meta[] = format_date($item['date']);
if ($mr_type === 'article') $mr_meta[] = sprintf(__t('mr_read_time', '%d min read'), mr_reading_time($item));
$mr_eyebrow = '';
if (!empty($item['category'])) {
    $mr_cat_slug = sanitizeSlug((string)$item['category']);
    $mr_eyebrow = sl_load_categories()[$mr_cat_slug]['name'] ?? $item['category'];
}
echo loadThemePartial('page-header', [
    'trail' => mr_item_trail($item, $mr_type),
    'eyebrow' => $mr_eyebrow,
    'title' => (!isset($item['show_title']) || $item['show_title']) ? (string)($item['title'] ?? '') : '',
    'meta' => $mr_meta,
]);
?>
<article class="mr-section mr-article">
    <div class="mr-wrap mr-wrap--read">
        <?php echo render_featured_image($item); ?>
        <div class="mr-prose content-main"><?php echo render_content_html((string)($item['content'] ?? ''), $item); ?></div>
        <?php echo loadThemePartial('item-footer', ['item' => $item, 'type' => $mr_type]); ?>
    </div>
</article>

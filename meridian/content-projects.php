<?php
$mr_meta = [];
if (!empty($item['date']) && !empty($item['show_date'])) $mr_meta[] = format_date($item['date']);
$mr_eyebrow = '';
if (!empty($item['category'])) {
    $mr_cat_slug = sanitizeSlug((string)$item['category']);
    $mr_eyebrow = sl_load_categories()[$mr_cat_slug]['name'] ?? $item['category'];
}
echo loadThemePartial('page-header', [
    'trail' => mr_item_trail($item, 'project'),
    'eyebrow' => $mr_eyebrow,
    'title' => (!isset($item['show_title']) || $item['show_title']) ? (string)($item['title'] ?? '') : '',
    'lead' => !empty($item['description']) ? html_entity_decode(strip_tags((string)$item['description']), ENT_QUOTES | ENT_HTML5, 'UTF-8') : '',
    'meta' => $mr_meta,
]);
$mr_cf = render_item_custom_fields($item, 'project');
$mr_tags = render_content_tags($item);
?>
<article class="mr-section mr-article mr-project">
    <div class="mr-wrap">
        <?php echo render_featured_image($item); ?>
        <div class="mr-project-grid<?php echo ($mr_cf === '' && $mr_tags === '') ? ' mr-project-grid--solo' : ''; ?>">
            <div class="mr-prose content-main"><?php echo render_content_html((string)($item['content'] ?? ''), $item); ?></div>
            <?php if ($mr_cf !== '' || $mr_tags !== ''): ?>
            <aside class="mr-project-aside">
                <?php if ($mr_cf !== ''): ?><div class="mr-aside-box"><h2 class="mr-aside-title"><?php echo hsc(__t('mr_details', 'Details')); ?></h2><?php echo $mr_cf; ?></div><?php endif; ?>
                <?php if ($mr_tags !== ''): ?><div class="mr-aside-box"><h2 class="mr-aside-title"><?php echo hsc(__t('tags_label', 'Tags')); ?></h2><?php echo $mr_tags; ?></div><?php endif; ?>
            </aside>
            <?php endif; ?>
        </div>
        <?php
        $mr_gallery = render_content_gallery($item);
        $mr_related = render_related_items($item);
        ?>
        <?php if ($mr_gallery !== ''): ?><div class="mr-item-block"><?php echo $mr_gallery; ?></div><?php endif; ?>
        <?php if ($mr_related !== ''): ?><div class="mr-item-block"><?php echo $mr_related; ?></div><?php endif; ?>
    </div>
</article>

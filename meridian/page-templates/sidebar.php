<?php
/* Template Name: Meridian – Content with sidebar */
$mr_layout = function_exists('vpb_render_layout') ? vpb_render_layout((string)($item['slug'] ?? ''), $item) : null;
if ($mr_layout !== null) {
    echo $mr_layout;
    return;
}
$mr_recent = array_slice(array_values(sl_load_index('article')), 0, 4);
usort($mr_recent, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
echo loadThemePartial('page-header', [
    'trail' => mr_item_trail($item, 'page'),
    'title' => (string)($item['title'] ?? ''),
]);
?>
<section class="mr-section">
    <div class="mr-wrap mr-sidebar-layout">
        <div>
            <div class="mr-prose"><?php echo render_content_html((string)($item['content'] ?? ''), $item); ?></div>
            <?php echo loadThemePartial('item-footer', ['item' => $item, 'type' => 'page']); ?>
        </div>
        <aside class="mr-sidebar">
            <?php if ($mr_recent): ?>
            <div class="mr-aside-box">
                <h2 class="mr-aside-title"><?php echo hsc(__t('mr_recent', 'Recent articles')); ?></h2>
                <ul class="mr-aside-list">
                    <?php foreach ($mr_recent as $mr_a): ?>
                    <li><a href="<?php echo hsc(cleanUrl('article', sl_effective_slug($mr_a), null, !empty($mr_a['category']) ? sanitizeSlug($mr_a['category']) : null)); ?>"><?php echo hsc($mr_a['title'] ?? ''); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </aside>
    </div>
</section>

<?php
/* Template Name: Meridian – Portfolio (all projects) */
$mr_layout = function_exists('vpb_render_layout') ? vpb_render_layout((string)($item['slug'] ?? ''), $item) : null;
if ($mr_layout !== null) {
    echo $mr_layout;
    return;
}
$mr_all = array_values(sl_load_index('project'));
usort($mr_all, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
echo loadThemePartial('page-header', [
    'trail' => mr_item_trail($item, 'page'),
    'title' => (string)($item['title'] ?? ''),
]);
?>
<section class="mr-section">
    <div class="mr-wrap">
        <?php if (!empty($item['content'])): ?><div class="mr-prose mr-intro"><?php echo render_content_html((string)$item['content'], $item); ?></div><?php endif; ?>
        <?php $GLOBALS['synaptik_card_heading_level'] = 2; ?>
        <div class="projects-grid mr-grid"><?php foreach ($mr_all as $mr_p): echo render_project_card($mr_p); endforeach; ?></div>
    </div>
</section>

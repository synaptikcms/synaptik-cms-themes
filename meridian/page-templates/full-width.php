<?php
/* Template Name: Meridian – Full width */
$mr_layout = function_exists('vpb_render_layout') ? vpb_render_layout((string)($item['slug'] ?? ''), $item) : null;
if ($mr_layout !== null) {
    echo $mr_layout;
    return;
}
echo loadThemePartial('page-header', [
    'trail' => mr_item_trail($item, 'page'),
    'title' => (string)($item['title'] ?? ''),
]);
?>
<section class="mr-section">
    <div class="mr-wrap">
        <div class="mr-prose mr-prose--wide"><?php echo render_content_html((string)($item['content'] ?? ''), $item); ?></div>
        <?php echo loadThemePartial('item-footer', ['item' => $item, 'type' => 'page']); ?>
    </div>
</section>

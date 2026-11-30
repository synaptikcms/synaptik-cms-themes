<?php
echo loadThemePartial('page-header', [
    'trail' => mr_item_trail($item, 'page'),
    'title' => (!isset($item['show_title']) || $item['show_title']) ? (string)($item['title'] ?? '') : '',
]);
?>
<article class="mr-section mr-article">
    <div class="mr-wrap mr-wrap--read">
        <?php echo render_featured_image($item); ?>
        <div class="mr-prose page-content"><?php echo render_content_html((string)($item['content'] ?? ''), $item); ?></div>
        <?php echo loadThemePartial('item-footer', ['item' => $item, 'type' => 'page']); ?>
    </div>
</article>

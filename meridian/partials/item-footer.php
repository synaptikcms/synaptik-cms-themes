<?php
$mr_type = $type ?? 'page';
$mr_cf = render_item_custom_fields($item, $mr_type);
$mr_related = render_related_items($item);
$mr_gallery = render_content_gallery($item);
$mr_tags = !empty($item['show_tags_at_bottom']) ? render_content_tags($item) : '';
?>
<?php if ($mr_gallery !== ''): ?><div class="mr-item-block"><?php echo $mr_gallery; ?></div><?php endif; ?>
<?php if ($mr_cf !== ''): ?><div class="mr-item-block"><?php echo $mr_cf; ?></div><?php endif; ?>
<?php if ($mr_tags !== ''): ?>
<div class="mr-item-block article-footer-tags">
    <h4><?php echo hsc(__t('tags_label', 'Tags')); ?></h4>
    <?php echo $mr_tags; ?>
</div>
<?php endif; ?>
<?php if ($mr_related !== ''): ?><div class="mr-item-block"><?php echo $mr_related; ?></div><?php endif; ?>

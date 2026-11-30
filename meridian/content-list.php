<?php
if ($list_type === 'category') {
    $mr_title = sl_load_categories()[$filter_value]['name'] ?? $filter_value;
    $mr_eyebrow = __t('mr_category', 'Category');
} elseif ($list_type === 'tag') {
    $mr_title = sl_load_tags()[$filter_value]['name'] ?? $filter_value;
    $mr_eyebrow = __t('mr_tag', 'Tag');
} else {
    $mr_title = sl_type_label($list_type, true);
    $mr_eyebrow = '';
}
$mr_articles = $articles ?? [];
$mr_projects = $projects ?? [];
$mr_extra = array_diff_key($by_type ?? [], ['article' => 1, 'project' => 1]);
$mr_both = (int) !empty($mr_articles) + (int) !empty($mr_projects) + count($mr_extra) > 1;
echo loadThemePartial('page-header', [
    'trail' => [['label' => $mr_title, 'url' => '']],
    'eyebrow' => $mr_eyebrow,
    'title' => $mr_title,
]);
?>
<section class="mr-section">
    <div class="mr-wrap">
        <?php if (empty($mr_articles) && empty($mr_projects) && empty($mr_extra)): ?>
        <p class="mr-empty"><?php echo hsc($list_type === 'category' ? __t('no_content_in_category', 'No content in this category.') : ($list_type === 'tag' ? __t('no_content_with_tag', 'No content with this tag.') : sprintf(__t('no_type_found', 'No %s found.'), $list_type))); ?></p>
        <?php else: ?>
            <?php $GLOBALS['synaptik_card_heading_level'] = $mr_both ? 3 : 2; ?>
            <?php if (!empty($mr_articles)): ?>
                <?php if ($mr_both): ?><h2 class="mr-h3 mr-list-title"><?php echo hsc(sl_type_label('article', true)); ?></h2><?php endif; ?>
                <div class="articles-grid mr-grid"><?php foreach ($mr_articles as $mr_a): echo render_article_card($mr_a); endforeach; ?></div>
            <?php endif; ?>
            <?php if (!empty($mr_projects)): ?>
                <?php if ($mr_both): ?><h2 class="mr-h3 mr-list-title"><?php echo hsc(sl_type_label('project', true)); ?></h2><?php endif; ?>
                <div class="projects-grid mr-grid"><?php foreach ($mr_projects as $mr_p): echo render_project_card($mr_p); endforeach; ?></div>
            <?php endif; ?>
            <?php foreach ($mr_extra as $mr_slug => $mr_items): ?>
                <?php if ($mr_both): ?><h2 class="mr-h3 mr-list-title"><?php echo hsc(sl_type_label($mr_slug, true)); ?></h2><?php endif; ?>
                <div class="articles-grid mr-grid"><?php foreach ($mr_items as $mr_i): echo render_article_card($mr_i); endforeach; ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

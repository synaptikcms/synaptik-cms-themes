<?php
$mr_layout = function_exists('vpb_render_layout') ? vpb_render_layout('home') : null;
if ($mr_layout !== null) {
    echo $mr_layout;
    return;
}
$mr_articles = array_slice(array_values(array_filter(sl_load_index('article'), fn($a) => !isset($a['show_on_homepage']) || $a['show_on_homepage'] === true)), 0, 3);
usort($mr_articles, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
$mr_projects = array_slice(array_values(sl_load_index('project')), 0, 3);
?>
<section class="mr-section mr-masthead mr-masthead--center">
    <div class="mr-wrap mr-wrap--read mr-center">
        <h1 class="mr-masthead-title"><?php echo hsc($settings['site_title'] ?? ''); ?></h1>
        <?php if (!empty($settings['site_description'])): ?><p class="mr-lead"><?php echo hsc($settings['site_description']); ?></p><?php endif; ?>
    </div>
</section>
<?php if ($mr_articles): ?>
<section class="mr-section">
    <div class="mr-wrap">
        <h2 class="mr-h2"><?php echo hsc(__t('latest_work', 'Latest')); ?></h2>
        <div class="articles-grid mr-grid"><?php foreach ($mr_articles as $mr_a): echo render_article_card($mr_a); endforeach; ?></div>
    </div>
</section>
<?php endif; ?>
<?php if ($mr_projects): ?>
<section class="mr-section mr-section--tint">
    <div class="mr-wrap">
        <h2 class="mr-h2"><?php echo hsc(__t('featured_projects', 'Featured projects')); ?></h2>
        <div class="projects-grid mr-grid"><?php foreach ($mr_projects as $mr_p): echo render_project_card($mr_p); endforeach; ?></div>
    </div>
</section>
<?php endif; ?>

<?php
$heading = in_array($list_type, ['article', 'page', 'project'], true)
    ? sl_type_label($list_type, true)
    : sl_type_label($list_type, true);
?>
<div class="dispatch-container">
<div class="content-list">
    <h1 class="list-heading"><?php echo hsc($heading); ?></h1>

    <?php if (empty($articles) && empty($projects) && empty($by_type)): ?>
    <p class="empty-state"><?php echo hsc(__t('no_content_yet') ?: 'Nothing here yet.'); ?></p>
    <?php endif; ?>

    <?php if (!empty($articles)): ?>
        <?php echo dispatch_render_timeline($articles); ?>
    <?php endif; ?>

    <?php if (!empty($projects)): ?>
    <div class="projects-grid">
        <?php foreach ($projects as $project): ?>
            <?php echo render_project_card($project); ?>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php foreach (($by_type ?? []) as $typeSlug => $typeItems): ?>
        <?php if ($typeSlug === 'article' || $typeSlug === 'project') continue; ?>
    <h2><?php echo hsc(sl_type_label($typeSlug, true)); ?></h2>
    <div class="articles-grid">
        <?php foreach ($typeItems as $typeItem): ?>
            <?php echo render_article_card($typeItem); ?>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
</div>
</div>

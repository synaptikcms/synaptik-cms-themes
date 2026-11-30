<?php
$mr_level = (int)($GLOBALS['synaptik_card_heading_level'] ?? 3);
$mr_level = $mr_level >= 2 && $mr_level <= 4 ? $mr_level : 3;
$mr_thumb = !empty($project['image']) ? (function_exists('get_thumb_src') ? get_thumb_src($project['image']) : $project['image']) : '';
$mr_alt = !empty($project['image_alt']) ? $project['image_alt'] : ($project['title'] ?? '');
$mr_desc = !empty($project['description']) ? html_entity_decode($project['description'], ENT_QUOTES | ENT_HTML5, 'UTF-8') : (!empty($project['meta_description']) ? html_entity_decode($project['meta_description'], ENT_QUOTES | ENT_HTML5, 'UTF-8') : '');
?>
<article class="<?php echo hsc($card_class); ?> mr-card mr-card--project">
    <?php if ($mr_thumb !== ''): ?>
    <a class="project-thumbnail mr-card-media" href="<?php echo $project_link; ?>" tabindex="-1" aria-hidden="true">
        <img src="<?php echo getBaseUrl() . hsc($mr_thumb); ?>" alt="<?php echo hsc($mr_alt); ?>" loading="lazy"<?php echo function_exists('_image_dimensions_attr') ? _image_dimensions_attr($mr_thumb) : ''; ?>>
    </a>
    <?php endif; ?>
    <div class="project-overlay mr-card-body">
        <?php if (!empty($project['category'])): ?><p class="mr-card-meta"><?php echo hsc($project['category']); ?></p><?php endif; ?>
        <h<?php echo $mr_level; ?> class="mr-card-title"><a href="<?php echo $project_link; ?>"><?php echo hsc($project['title']); ?></a></h<?php echo $mr_level; ?>>
        <?php if ($mr_desc !== ''): ?><div class="project-excerpt mr-card-text"><?php echo $mr_desc; ?></div><?php endif; ?>
        <?php if (!empty($project['tags']) && is_array($project['tags'])): ?>
        <div class="project-tags">
            <?php $mr_tags = sl_load_tags(); foreach ($project['tags'] as $mr_tag):
                $mr_tag_slug = sanitizeSlug($mr_tag);
                if ($mr_tag_slug === '') continue; ?>
            <a href="<?php echo getBaseUrl() . url_slug('tag') . '/' . $mr_tag_slug . '/'; ?>" class="tag-link"><?php echo hsc($mr_tags[$mr_tag_slug]['name'] ?? $mr_tag); ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <a href="<?php echo $project_link; ?>" class="view-project"><?php echo hsc(__t('view_project', 'View project')); ?><span class="sr-only"> <?php echo hsc($project['title']); ?></span></a>
    </div>
</article>

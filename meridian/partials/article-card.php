<?php
$mr_level = (int)($GLOBALS['synaptik_card_heading_level'] ?? 3);
$mr_level = $mr_level >= 2 && $mr_level <= 4 ? $mr_level : 3;
$mr_thumb = !empty($article['image']) ? (function_exists('get_thumb_src') ? get_thumb_src($article['image']) : $article['image']) : '';
$mr_alt = !empty($article['image_alt']) ? $article['image_alt'] : ($article['title'] ?? '');
$mr_summary = get_article_summary($article);
?>
<article class="article-card mr-card">
    <?php if ($mr_thumb !== ''): ?>
    <a class="article-thumbnail mr-card-media" href="<?php echo $article_link; ?>" tabindex="-1" aria-hidden="true">
        <img src="<?php echo getBaseUrl() . hsc($mr_thumb); ?>" alt="<?php echo hsc($mr_alt); ?>" loading="lazy"<?php echo function_exists('_image_dimensions_attr') ? _image_dimensions_attr($mr_thumb) : ''; ?>>
    </a>
    <?php endif; ?>
    <div class="article-details mr-card-body">
        <?php if (!empty($article['date']) && !empty($article['show_date'])): ?>
        <p class="article-date mr-card-meta"><?php echo hsc(format_date($article['date'])); ?></p>
        <?php endif; ?>
        <h<?php echo $mr_level; ?> class="mr-card-title"><a href="<?php echo $article_link; ?>"><?php echo hsc($article['title']); ?></a></h<?php echo $mr_level; ?>>
        <?php if ($mr_summary !== ''): ?><div class="article-summary mr-card-text"><?php echo $mr_summary; ?></div><?php endif; ?>
        <?php if (!empty($article['tags']) && is_array($article['tags'])): ?>
        <div class="article-tags">
            <?php $mr_tags = sl_load_tags(); foreach ($article['tags'] as $mr_tag):
                $mr_tag_slug = sanitizeSlug($mr_tag);
                if ($mr_tag_slug === '') continue; ?>
            <a href="<?php echo getBaseUrl() . url_slug('tag') . '/' . $mr_tag_slug . '/'; ?>" class="tag-link"><?php echo hsc($mr_tags[$mr_tag_slug]['name'] ?? $mr_tag); ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <a href="<?php echo $article_link; ?>" class="read-more"><?php echo hsc(__t('read_more', 'Read more')); ?><span class="sr-only"> <?php echo hsc($article['title']); ?></span></a>
    </div>
</article>

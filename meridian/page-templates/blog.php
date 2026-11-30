<?php
/* Template Name: Meridian – Blog (all articles) */
$mr_layout = function_exists('vpb_render_layout') ? vpb_render_layout((string)($item['slug'] ?? ''), $item) : null;
if ($mr_layout !== null) {
    echo $mr_layout;
    return;
}
$mr_all = array_values(sl_load_index('article'));
usort($mr_all, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
$mr_per = max(1, (int)($settings['articles_per_page'] ?? 9));
$mr_pages = max(1, (int)ceil(count($mr_all) / $mr_per));
$mr_page = min($mr_pages, max(1, (int)($_GET['page'] ?? 1)));
$mr_slice = array_slice($mr_all, ($mr_page - 1) * $mr_per, $mr_per);
echo loadThemePartial('page-header', [
    'trail' => mr_item_trail($item, 'page'),
    'title' => (string)($item['title'] ?? ''),
]);
?>
<section class="mr-section">
    <div class="mr-wrap">
        <?php if (!empty($item['content'])): ?><div class="mr-prose mr-intro"><?php echo render_content_html((string)$item['content'], $item); ?></div><?php endif; ?>
        <?php $GLOBALS['synaptik_card_heading_level'] = 2; ?>
        <div class="articles-grid mr-grid"><?php foreach ($mr_slice as $mr_a): echo render_article_card($mr_a); endforeach; ?></div>
        <?php if ($mr_pages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
            <?php for ($mr_i = 1; $mr_i <= $mr_pages; $mr_i++): ?>
                <?php if ($mr_i === $mr_page): ?><span class="current-page" aria-current="page"><?php echo $mr_i; ?></span>
                <?php else: ?><a class="page-link" href="<?php echo hsc(cleanUrl('page', sl_effective_slug($item)) . '?page=' . $mr_i); ?>"><?php echo $mr_i; ?></a><?php endif; ?>
            <?php endfor; ?>
        </nav>
        <?php endif; ?>
    </div>
</section>

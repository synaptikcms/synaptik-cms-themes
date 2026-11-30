<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
$kind = $b['kind'] === 'project' ? 'project' : 'article';
$count = in_array($b['count'], ['3', '4', '6'], true) ? (int)$b['count'] : 3;
$rows = array_values(sl_load_index($kind));
usort($rows, fn($x, $y) => strcmp($y['date'] ?? '', $x['date'] ?? ''));
$rows = array_slice($rows, 0, $count);
if (!$rows && !vpb_is_preview()) return;
?>
<?php echo mr_section($b); ?>
    <div class="mr-wrap">
        <?php echo mr_head($b); ?>
        <?php $GLOBALS['synaptik_card_heading_level'] = 3; ?>
        <div class="<?php echo $kind === 'project' ? 'projects-grid' : 'articles-grid'; ?> mr-grid">
            <?php foreach ($rows as $row): echo $kind === 'project' ? render_project_card($row) : render_article_card($row); endforeach; ?>
        </div>
        <?php if ($b['link_label'] !== ''): ?><p class="mr-actions mr-actions--center"><a class="mr-btn mr-btn--outline" href="<?php echo hsc(cleanUrl($kind)); ?>"><?php echo hsc($b['link_label']); ?></a></p><?php endif; ?>
    </div>
</section>

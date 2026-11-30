<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
if (!$b['items']) return;
?>
<?php echo mr_section($b); ?>
    <div class="mr-wrap">
        <?php echo mr_head($b, true); ?>
        <div class="mr-cards mr-cards--<?php echo min(4, max(2, count($b['items']))); ?>">
            <?php foreach ($b['items'] as $it): ?>
            <article class="mr-plan<?php echo $it['highlight'] !== '' ? ' mr-plan--hl' : ''; ?>">
                <h3 class="mr-h4"><?php echo hsc($it['name']); ?></h3>
                <p class="mr-plan-price"><strong><?php echo hsc($it['price']); ?></strong><?php if ($it['period'] !== ''): ?> <span><?php echo hsc($it['period']); ?></span><?php endif; ?></p>
                <ul class="mr-checks"><?php foreach (mr_lines($it['features']) as $li): ?><li><?php echo hsc($li); ?></li><?php endforeach; ?></ul>
                <?php if ($it['link_label'] !== ''): ?><p class="mr-actions"><?php echo mr_btn($it['link_label'], $it['url'], $it['highlight'] !== '' ? 'primary' : 'outline'); ?></p><?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
if (!$b['items']) return;
$cols = in_array($b['columns'], ['2', '4'], true) ? (int)$b['columns'] : 3;
?>
<?php echo mr_section($b); ?>
    <div class="mr-wrap">
        <?php echo mr_head($b); ?>
        <div class="mr-cards mr-cards--<?php echo $cols; ?>">
            <?php foreach ($b['items'] as $it): ?>
            <?php $href = mr_link($it['url']); $tag = $href !== '' ? 'a' : 'div'; ?>
            <<?php echo $tag; ?> class="mr-service"<?php echo $href !== '' ? ' href="' . hsc($href) . '"' : ''; ?>>
                <?php if ($it['icon'] !== ''): ?><span class="mr-service-icon"><?php echo mr_icon($it['icon']); ?></span><?php endif; ?>
                <h3 class="mr-h4"><?php echo hsc($it['title']); ?></h3>
                <?php if ($it['text'] !== ''): ?><p><?php echo hsc($it['text']); ?></p><?php endif; ?>
                <?php if ($href !== ''): ?><span class="mr-more" aria-hidden="true"><?php echo hsc(__t('mr_learn_more', 'Learn more')); ?></span><?php endif; ?>
            </<?php echo $tag; ?>>
            <?php endforeach; ?>
        </div>
    </div>
</section>

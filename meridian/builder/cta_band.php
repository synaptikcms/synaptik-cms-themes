<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
?>
<?php echo mr_section($b, 'mr-cta' . ($b['_bg'] === '' ? ' mr-section--navy' : '')); ?>
    <div class="mr-wrap mr-cta-inner">
        <div>
            <h2 class="mr-h2"><?php echo hsc($b['title']); ?></h2>
            <?php if ($b['text'] !== ''): ?><p class="mr-lead"><?php echo hsc($b['text']); ?></p><?php endif; ?>
        </div>
        <?php if ($b['link_label'] !== ''): ?><p class="mr-actions"><?php echo mr_btn($b['link_label'], $b['link_url'], 'light'); ?></p><?php endif; ?>
    </div>
</section>

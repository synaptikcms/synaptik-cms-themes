<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
$src = mr_img_url($b['src']);
?>
<?php echo mr_section($b, 'mr-split' . ($b['reverse'] !== '' ? ' mr-split--rev' : '') . ($src === '' ? ' mr-split--solo' : '')); ?>
    <div class="mr-wrap mr-split-grid">
        <div class="mr-split-copy">
            <?php echo mr_head($b); ?>
            <?php if ($b['text'] !== ''): ?><div class="mr-prose"><?php echo render_content_html($b['text'], ['content_format' => 'markdown']); ?></div><?php endif; ?>
            <?php if ($b['bullets']): ?>
            <ul class="mr-checks"><?php foreach ($b['bullets'] as $li): ?><li><?php echo hsc($li); ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
            <?php if ($b['link_label'] !== ''): ?><p class="mr-actions"><?php echo mr_btn($b['link_label'], $b['link_url'], 'primary'); ?></p><?php endif; ?>
        </div>
        <?php if ($src !== ''): ?><figure class="mr-split-media"><img src="<?php echo hsc($src); ?>" alt="<?php echo hsc($b['alt']); ?>" loading="lazy"></figure><?php endif; ?>
    </div>
</section>

<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
$src = mr_img_url($b['src']);
$center = $b['layout'] === 'center' || $src === '';
?>
<?php echo mr_section($b, 'mr-masthead' . ($center ? ' mr-masthead--center' : '')); ?>
    <div class="mr-wrap mr-masthead-grid">
        <div class="mr-masthead-copy">
            <?php if ($b['eyebrow'] !== ''): ?><p class="mr-eyebrow"><?php echo hsc($b['eyebrow']); ?></p><?php endif; ?>
            <h1 class="mr-masthead-title"><?php echo hsc($b['title']); ?></h1>
            <?php if ($b['lead'] !== ''): ?><p class="mr-lead"><?php echo hsc($b['lead']); ?></p><?php endif; ?>
            <?php if ($b['cta1_label'] !== '' || $b['cta2_label'] !== ''): ?>
            <p class="mr-actions"><?php echo mr_btn($b['cta1_label'], $b['cta1_url'], 'primary'); ?><?php echo mr_btn($b['cta2_label'], $b['cta2_url'], 'outline'); ?></p>
            <?php endif; ?>
        </div>
        <?php if ($src !== '' && !$center): ?><div class="mr-masthead-visual"><img src="<?php echo hsc($src); ?>" alt="<?php echo hsc($b['alt']); ?>"></div><?php endif; ?>
    </div>
</section>

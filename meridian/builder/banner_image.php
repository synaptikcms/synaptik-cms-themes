<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
$src = mr_img_url($b['src']);
$style = $src !== '' ? ' style="background-image:url(' . hsc($src) . ')"' : '';
?>
<section<?php echo !empty($b['anchor']) ? ' id="' . hsc($b['anchor']) . '"' : ''; ?> <?php echo vpb_attrs($b, 'mr-banner' . ($b['shade'] !== '' ? ' mr-banner--shade' : '')); ?>>
    <div class="mr-banner-bg"<?php echo $style; ?>>
        <div class="mr-wrap">
            <?php if ($b['title'] !== ''): ?><h2 class="mr-h2"><?php echo hsc($b['title']); ?></h2><?php endif; ?>
            <?php if ($b['text'] !== ''): ?><p class="mr-lead"><?php echo hsc($b['text']); ?></p><?php endif; ?>
            <?php if ($b['link_label'] !== ''): ?><p class="mr-actions"><?php echo mr_btn($b['link_label'], $b['link_url'], 'light'); ?></p><?php endif; ?>
        </div>
    </div>
</section>

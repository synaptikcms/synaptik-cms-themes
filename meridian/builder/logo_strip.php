<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
if (!$b['items']) return;
?>
<?php echo mr_section($b, 'mr-logos'); ?>
    <div class="mr-wrap">
        <?php if ($b['title'] !== ''): ?><p class="mr-logos-title"><?php echo hsc($b['title']); ?></p><?php endif; ?>
        <div class="mr-logo-row">
            <?php foreach ($b['items'] as $it): ?>
            <?php $src = mr_img_url($it['src']); if ($src === '') continue; ?>
            <img src="<?php echo hsc($src); ?>" alt="<?php echo hsc($it['alt']); ?>" loading="lazy">
            <?php endforeach; ?>
        </div>
    </div>
</section>

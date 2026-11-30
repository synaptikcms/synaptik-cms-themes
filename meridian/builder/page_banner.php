<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
?>
<?php echo mr_section($b, 'mr-pagehead'); ?>
    <div class="mr-wrap">
        <?php if ($b['eyebrow'] !== ''): ?><p class="mr-eyebrow"><?php echo hsc($b['eyebrow']); ?></p><?php endif; ?>
        <h1 class="mr-pagehead-title"><?php echo hsc($b['title']); ?></h1>
        <?php if ($b['lead'] !== ''): ?><p class="mr-lead"><?php echo hsc($b['lead']); ?></p><?php endif; ?>
    </div>
</section>

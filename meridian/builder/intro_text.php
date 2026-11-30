<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
?>
<?php echo mr_section($b); ?>
    <div class="mr-wrap<?php echo $b['width'] === 'wide' ? '' : ' mr-wrap--read'; ?>">
        <?php echo mr_head($b); ?>
        <?php if ($b['body'] !== ''): ?><div class="mr-prose"><?php echo render_content_html($b['body'], ['content_format' => 'markdown']); ?></div><?php endif; ?>
    </div>
</section>

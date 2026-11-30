<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
if (!$b['items']) return;
?>
<?php echo mr_section($b, 'mr-kpis'); ?>
    <div class="mr-wrap">
        <?php echo mr_head($b, true); ?>
        <dl class="mr-kpi-row">
            <?php foreach ($b['items'] as $it): ?>
            <div class="mr-kpi"><dt><?php echo hsc($it['label']); ?></dt><dd><?php echo hsc($it['value']); ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

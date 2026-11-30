<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
$container = 'mr-wrap' . ($b['width'] === 'narrow' ? ' mr-wrap--read' : '');
?>
<?php echo mr_section($b); ?>
    <div class="<?php echo hsc($container); ?>">
        <div class="mr-canvas">
            <?php foreach ($b['blocks'] as $blk): ?>
            <?php
            $cell = 'mr-cell mr-cell-' . (int)$blk['span'];
            if ($blk['align'] !== '') $cell .= ' mr-ca-' . $blk['align'];
            if ($blk['valign'] !== '') $cell .= ' mr-cv-' . $blk['valign'];
            ?>
            <div <?php echo vpb_attrs($blk, $cell); ?>><?php echo mr_sub($blk); ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

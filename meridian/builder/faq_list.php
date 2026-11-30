<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
if (!$b['items']) return;
?>
<?php echo mr_section($b); ?>
    <div class="mr-wrap mr-wrap--read">
        <?php echo mr_head($b); ?>
        <div class="mr-faq">
            <?php foreach ($b['items'] as $it): ?>
            <details class="mr-faq-item">
                <summary><?php echo hsc($it['q']); ?></summary>
                <div class="mr-faq-a"><?php echo nl2br(hsc($it['a'])); ?></div>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
if (!$b['items']) return;
?>
<?php echo mr_section($b); ?>
    <div class="mr-wrap">
        <?php echo mr_head($b); ?>
        <ol class="mr-steps">
            <?php foreach ($b['items'] as $it): ?>
            <li class="mr-step">
                <h3 class="mr-h4"><?php echo hsc($it['title']); ?></h3>
                <?php if ($it['text'] !== ''): ?><p><?php echo hsc($it['text']); ?></p><?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
if (!$b['items']) return;
?>
<?php echo mr_section($b); ?>
    <div class="mr-wrap">
        <?php echo mr_head($b); ?>
        <div class="mr-cards mr-cards--<?php echo min(3, max(1, count($b['items']))); ?>">
            <?php foreach ($b['items'] as $it): ?>
            <figure class="mr-voice">
                <blockquote><p><?php echo hsc($it['text']); ?></p></blockquote>
                <figcaption><strong><?php echo hsc($it['author']); ?></strong><?php if ($it['role'] !== ''): ?><span><?php echo hsc($it['role']); ?></span><?php endif; ?></figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

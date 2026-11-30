<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
if (!$b['items']) return;
?>
<?php echo mr_section($b); ?>
    <div class="mr-wrap">
        <?php echo mr_head($b); ?>
        <div class="mr-cards mr-cards--4">
            <?php foreach ($b['items'] as $it): ?>
            <?php $src = mr_img_url($it['src']); ?>
            <article class="mr-person">
                <?php if ($src !== ''): ?><img src="<?php echo hsc($src); ?>" alt="<?php echo hsc($it['name']); ?>" loading="lazy"><?php else: ?><span class="mr-person-ph" aria-hidden="true"><?php echo hsc(mb_strtoupper(mb_substr($it['name'], 0, 1))); ?></span><?php endif; ?>
                <h3 class="mr-h4"><?php echo hsc($it['name']); ?></h3>
                <?php if ($it['role'] !== ''): ?><p class="mr-person-role"><?php echo hsc($it['role']); ?></p><?php endif; ?>
                <?php if ($it['text'] !== ''): ?><p><?php echo hsc($it['text']); ?></p><?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

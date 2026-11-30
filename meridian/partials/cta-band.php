<section class="mr-section mr-section--navy mr-cta">
    <div class="mr-wrap mr-cta-inner">
        <div>
            <h2 class="mr-h2"><?php echo hsc($title ?? ''); ?></h2>
            <?php if (!empty($text)): ?><p class="mr-lead"><?php echo hsc($text); ?></p><?php endif; ?>
        </div>
        <?php if (!empty($label) && !empty($url)): ?>
        <p class="mr-actions"><a class="mr-btn mr-btn--light" href="<?php echo hsc(mr_link($url)); ?>"><?php echo hsc($label); ?></a></p>
        <?php endif; ?>
    </div>
</section>

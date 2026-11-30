<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once __DIR__ . '/lib.php';
?>
<?php echo mr_section($b); ?>
    <div class="mr-wrap mr-contact-grid">
        <div>
            <?php echo mr_head($b); ?>
            <ul class="mr-contact-list">
                <?php if ($b['address'] !== ''): ?><li><?php echo mr_icon('globe'); ?><span><?php echo nl2br(hsc($b['address'])); ?></span></li><?php endif; ?>
                <?php if ($b['email'] !== ''): ?><li><?php echo mr_icon('mail'); ?><a href="mailto:<?php echo hsc($b['email']); ?>"><?php echo hsc($b['email']); ?></a></li><?php endif; ?>
                <?php if ($b['phone'] !== ''): ?><li><?php echo mr_icon('clock'); ?><a href="tel:<?php echo hsc(preg_replace('/[^0-9+]/', '', $b['phone'])); ?>"><?php echo hsc($b['phone']); ?></a></li><?php endif; ?>
            </ul>
        </div>
        <?php if ($b['form'] !== ''): ?><div class="mr-contact-card"><?php echo render_contact_form_html(); ?></div><?php endif; ?>
    </div>
</section>

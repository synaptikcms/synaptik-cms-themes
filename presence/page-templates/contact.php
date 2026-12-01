<?php
/* Template Name: Contact */

$details     = presence_contact_details();
$hasShortcode = strpos($item['content'] ?? '', '[contact_form]') !== false;
$hasContent  = trim(strip_tags($item['content'] ?? '')) !== '';
?>
<?php if ($hasShortcode): ?>
<div class="pr-container pr-content-wrap">
<article class="content-single pr-template-page">
    <?php echo render_content_title($item); ?>
    <div class="prose-body">
        <?php echo render_content_html($item['content'], $item); ?>
    </div>
</article>
</div>
<?php else: ?>
<section class="pr-section pr-contact">
    <div class="pr-container pr-contact-grid">
        <div class="pr-contact-intro reveal">
            <span class="pr-eyebrow"><?php echo hsc(__t('presence_contact_eyebrow', 'Contact')); ?></span>
            <h1 class="pr-contact-title"><?php echo hsc($item['title']); ?></h1>
            <?php if ($hasContent): ?>
            <div class="prose-body">
                <?php echo render_content_html($item['content'], $item); ?>
            </div>
            <?php endif; ?>
            <?php if ($details['phone'] !== '' || $details['address'] !== '' || $details['email'] !== ''): ?>
            <ul class="pr-contact-list">
                <?php if ($details['address'] !== ''): ?>
                <li><?php echo presence_icon('map-pin', 18); ?><span><?php echo hsc($details['address']); ?></span></li>
                <?php endif; ?>
                <?php if ($details['phone'] !== ''): ?>
                <li><?php echo presence_icon('phone', 18); ?><a href="tel:<?php echo hsc(preg_replace('/[^0-9+]/', '', $details['phone'])); ?>"><?php echo hsc($details['phone']); ?></a></li>
                <?php endif; ?>
                <?php if ($details['email'] !== ''): ?>
                <li><?php echo presence_icon('mail', 18); ?><a href="mailto:<?php echo hsc($details['email']); ?>"><?php echo hsc($details['email']); ?></a></li>
                <?php endif; ?>
            </ul>
            <?php endif; ?>
        </div>
        <div class="pr-contact-card reveal reveal-d1">
            <h2><?php echo hsc(__t('presence_contact_form_title', 'Send a message')); ?></h2>
            <?php echo render_contact_form_html(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

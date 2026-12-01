<!DOCTYPE html>
<html lang="<?php echo hsc($settings['active_language'] ?? 'en'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $metaTitle; ?></title>
    <?php echo render_meta_tags($settings, $metaTitle, $metaDescription); ?>
    <?php echo render_header_scripts($headerScripts); ?>
    <?php echo render_site_favicon($settings); ?>
    <noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>
</head>
<body>
<?php render_adminbar(); ?>
<?php
$__contactLink = presence_contact_link();
$__details     = presence_contact_details();
$__phone       = $__details['phone'];
?>
<?php if ($__details['email'] !== '' || $__phone !== ''): ?>
<div class="pr-topbar">
    <div class="pr-topbar-inner">
        <?php if ($__phone !== ''): ?>
        <a href="tel:<?php echo hsc(preg_replace('/[^0-9+]/', '', $__phone)); ?>" class="pr-topbar-item"><?php echo presence_icon('phone', 13); ?><?php echo hsc($__phone); ?></a>
        <?php endif; ?>
        <?php if ($__details['email'] !== ''): ?>
        <a href="mailto:<?php echo hsc($__details['email']); ?>" class="pr-topbar-item"><?php echo presence_icon('mail', 13); ?><?php echo hsc($__details['email']); ?></a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<input type="checkbox" id="nav-toggle" class="nav-toggle-input">
<header class="pr-header">
    <div class="pr-header-inner">
        <a href="<?php echo cleanUrl('home'); ?>" class="pr-brand">
            <?php echo render_site_logo($settings); ?>
            <?php echo hsc($settings['site_title'] ?? 'My Site'); ?>
        </a>
        <label for="nav-toggle" class="nav-toggle-label" aria-label="Menu">
            <span></span><span></span><span></span>
        </label>
        <nav class="pr-nav" aria-label="Main navigation">
            <?php echo renderHierarchicalMenu($settings, $data); ?>
            <div class="pr-nav-actions">
                <?php if ($__contactLink): ?>
                <a href="<?php echo $__contactLink; ?>" class="pr-btn pr-btn-primary pr-btn-sm"><?php echo hsc(__t('presence_contact', 'Get in touch')); ?></a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>
<main class="site-main" id="main-content">

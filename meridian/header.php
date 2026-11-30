<!DOCTYPE html>
<html lang="<?php echo hsc($settings['active_language'] ?? 'en'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title><?php echo hsc($metaTitle); ?></title>
    <?php echo render_meta_tags($settings, $metaTitle, $metaDescription); ?>
    <?php echo render_header_scripts($headerScripts); ?>
    <?php echo render_site_favicon($settings); ?>
</head>
<body class="<?php echo hsc(mr_body_class()); ?>">
<a class="mr-skip" href="#main-content"><?php echo hsc(__t('mr_skip', 'Skip to content')); ?></a>
<header class="mr-header">
    <div class="mr-wrap mr-header-bar">
        <a href="<?php echo hsc(cleanUrl('home')); ?>" class="mr-brand">
            <?php $mr_logo = render_site_logo($settings); ?>
            <?php if ($mr_logo): ?><span class="mr-brand-logo"><?php echo $mr_logo; ?></span><?php endif; ?>
            <?php if (!$mr_logo || !empty($settings['show_site_title_in_header'])): ?><span class="mr-brand-name"><?php echo hsc($settings['site_title'] ?? ''); ?></span><?php endif; ?>
        </a>
        <input type="checkbox" id="mr-nav-check" class="mr-nav-check" aria-hidden="true" tabindex="-1">
        <label for="mr-nav-check" class="mr-nav-toggle" aria-label="<?php echo hsc(__t('mr_menu', 'Menu')); ?>"><span></span><span></span><span></span></label>
        <nav class="mr-nav" aria-label="<?php echo hsc(__t('mr_nav', 'Main navigation')); ?>">
            <?php echo renderHierarchicalMenu($settings, $data); ?>
        </nav>
    </div>
</header>
<main id="main-content" class="mr-main">

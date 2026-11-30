<?php
/**
 * Axion Theme for Synaptik CMS — header.php
 * Floating pill navigation: brand + menu grouped in a centered capsule,
 * CTA in a separate pill aligned to the right.
 */
?><!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($settings['active_language'] ?? 'en'); ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $metaTitle; ?></title>
  <?php echo render_meta_tags($settings, $metaTitle, $metaDescription); ?>
  <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
  <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Inter:wght@400;500;600;700;800;900&display=swap">
  <?php echo render_site_favicon($settings); ?>
  <script data-key="axion_theme" data-fallback="system">
	(function () {
		var s = document.currentScript;
		if (!s) return;
		var key = s.getAttribute('data-key');
		if (!key) return;
		var mode = s.getAttribute('data-mode') || 'attr';
		var only = s.getAttribute('data-only');
		var fallback = s.getAttribute('data-fallback');
		try {
			var v = localStorage.getItem(key);
			var shouldApply = false;
			if (only !== null) {
				shouldApply = (v === only);
			} else if (v) {
				shouldApply = true;
			} else if (fallback === 'system') {
				v = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
				shouldApply = true;
			} else if (fallback) {
				v = fallback;
				shouldApply = true;
			}
			if (!shouldApply) return;
			if (mode === 'class') {
				document.body.classList.add(s.getAttribute('data-class') || v);
			} else {
				document.documentElement.setAttribute(s.getAttribute('data-attr') || 'data-theme', v);
			}
		} catch (e) {}
	})();
	</script>
  <?php echo render_header_scripts($headerScripts); ?>
</head>
<body class="theme-Axion">
<?php render_adminbar(); ?>
<div class="ax-header" id="ax-header" role="banner">
  <div class="ax-header-row">
    <div class="ax-pill ax-pill--main" id="ax-pill">
      <a href="<?php echo cleanUrl('home'); ?>" class="ax-brand" aria-label="<?php echo htmlspecialchars($settings['site_title']); ?>">
        <?php $logo = render_site_logo($settings); ?>
        <?php if ($logo): ?>
          <span class="ax-brand-logo"><?php echo $logo; ?></span>
        <?php else: ?>
          <span class="ax-brand-mark" aria-hidden="true">
            <svg width="34" height="34" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g stroke="currentColor" stroke-width="0.6" fill="none" opacity="0.85">
                <ellipse cx="32" cy="32" rx="22" ry="9" transform="rotate(0 32 32)"/>
                <ellipse cx="32" cy="32" rx="22" ry="9" transform="rotate(60 32 32)"/>
                <ellipse cx="32" cy="32" rx="22" ry="9" transform="rotate(120 32 32)"/>
                <ellipse cx="32" cy="32" rx="18" ry="7" transform="rotate(30 32 32)" opacity="0.5"/>
                <ellipse cx="32" cy="32" rx="18" ry="7" transform="rotate(90 32 32)" opacity="0.5"/>
                <ellipse cx="32" cy="32" rx="18" ry="7" transform="rotate(150 32 32)" opacity="0.5"/>
              </g>
            </svg>
          </span>
        <?php endif; ?>
        <?php if (!empty($settings['show_site_title_in_header'])): ?>
          <span class="ax-brand-title"><?php echo htmlspecialchars($settings['site_title']); ?></span>
        <?php endif; ?>
      </a>
      <nav class="ax-nav" id="ax-nav" aria-label="Main navigation">
        <?php echo renderHierarchicalMenu($settings, $data); ?>
      </nav>
      <button class="ax-burger" id="ax-burger" aria-controls="ax-nav" aria-expanded="false" aria-label="<?php echo __t('toggle_menu'); ?>">
        <span></span><span></span>
      </button>
    </div>
    <div class="ax-pill ax-pill--cta">
      <?php echo render_search_icon(); ?>
      <button type="button" class="ax-theme-toggle" id="ax-theme-toggle" aria-pressed="false" aria-label="<?php echo hsc(__t('toggle_theme', 'Toggle light/dark mode')); ?>" title="<?php echo hsc(__t('toggle_theme', 'Toggle light/dark mode')); ?>">
        <svg class="ax-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        <svg class="ax-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
      </button>
      <a href="<?php echo cleanUrl('home'); ?>contact" class="ax-cta-link"><?php echo __t('get_in_touch', 'Get in touch'); ?></a>
    </div>
  </div>
</div>
<main id="main-content" class="ax-main">
<?php do_theme_action('before_content'); ?>
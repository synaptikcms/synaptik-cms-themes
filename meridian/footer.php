</main>
<footer class="mr-footer">
    <div class="mr-wrap mr-footer-grid">
        <div class="mr-footer-about">
            <p class="mr-footer-name"><?php echo hsc($settings['site_title'] ?? ''); ?></p>
            <?php if (!empty($settings['site_description'])): ?><p class="mr-footer-desc"><?php echo hsc($settings['site_description']); ?></p><?php endif; ?>
        </div>
        <nav class="mr-footer-nav" aria-label="<?php echo hsc(__t('mr_footer_nav', 'Footer navigation')); ?>">
            <p class="mr-footer-title"><?php echo hsc(__t('mr_explore', 'Explore')); ?></p>
            <?php echo renderHierarchicalMenu($settings, $data); ?>
        </nav>
    </div>
    <div class="mr-footer-bar">
        <div class="mr-wrap mr-footer-inner">
            <?php echo render_footer_content(); ?>
        </div>
    </div>
</footer>
<?php echo render_search_ui(); ?>
</body>
</html>

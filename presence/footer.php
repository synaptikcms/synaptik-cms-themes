    </main>
    <footer class="pr-footer">
        <div class="pr-footer-inner">
            <div class="pr-footer-brand">
                <a href="<?php echo cleanUrl('home'); ?>" class="pr-footer-logo">
                    <?php echo render_site_logo($settings); ?>
                    <?php echo hsc($settings['site_title'] ?? 'My Site'); ?>
                </a>
                <?php if (!empty($settings['site_description'])): ?>
                <p class="pr-footer-tagline"><?php echo hsc($settings['site_description']); ?></p>
                <?php endif; ?>
            </div>
            <nav class="pr-footer-nav" aria-label="Footer navigation">
                <?php echo renderHierarchicalMenu($settings, $data); ?>
            </nav>
            <?php
            $__fDetails = presence_contact_details();
            $__fPhone   = $__fDetails['phone'];
            $__fAddress = $__fDetails['address'];
            $__fEmail   = $__fDetails['email'];
            ?>
            <?php if ($__fPhone !== '' || $__fAddress !== '' || $__fEmail !== ''): ?>
            <div class="pr-footer-contact">
                <span class="pr-footer-heading"><?php echo hsc(__t('presence_contact', 'Get in touch')); ?></span>
                <?php if ($__fAddress !== ''): ?>
                <span class="pr-footer-line"><?php echo presence_icon('map-pin', 15); ?><?php echo hsc($__fAddress); ?></span>
                <?php endif; ?>
                <?php if ($__fPhone !== ''): ?>
                <a href="tel:<?php echo hsc(preg_replace('/[^0-9+]/', '', $__fPhone)); ?>" class="pr-footer-line"><?php echo presence_icon('phone', 15); ?><?php echo hsc($__fPhone); ?></a>
                <?php endif; ?>
                <?php if ($__fEmail !== ''): ?>
                <a href="mailto:<?php echo hsc($__fEmail); ?>" class="pr-footer-line"><?php echo presence_icon('mail', 15); ?><?php echo hsc($__fEmail); ?></a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        <div class="pr-footer-bottom">
            <?php echo render_footer_content(); ?>
        </div>
    </footer>
    <?php echo render_search_ui(); ?>
</body>
</html>

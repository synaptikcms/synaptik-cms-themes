<?php
$home_url = isset($home_url) ? $home_url : cleanUrl('home');
?>
<section class="mr-section mr-notfound">
    <div class="mr-wrap mr-wrap--read mr-center">
        <p class="mr-notfound-code">404</p>
        <h1 class="mr-h2"><?php echo hsc(__t('page_not_found', 'Page not found')); ?></h1>
        <p class="mr-lead"><?php echo hsc(__t('page_not_found_desc', 'The page you are looking for does not exist.')); ?></p>
        <p class="mr-actions mr-actions--center"><a href="<?php echo hsc($home_url); ?>" class="mr-btn mr-btn--primary"><?php echo hsc(__t('back_to_home', 'Back to home')); ?></a></p>
    </div>
</section>

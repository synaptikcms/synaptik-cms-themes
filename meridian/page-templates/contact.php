<?php
/* Template Name: Meridian – Contact */
$mr_layout = function_exists('vpb_render_layout') ? vpb_render_layout((string)($item['slug'] ?? ''), $item) : null;
if ($mr_layout !== null) {
    echo $mr_layout;
    return;
}
echo loadThemePartial('page-header', [
    'trail' => mr_item_trail($item, 'page'),
    'title' => (string)($item['title'] ?? ''),
]);
?>
<section class="mr-section">
    <div class="mr-wrap mr-contact-grid">
        <div class="mr-prose"><?php echo render_content_html((string)($item['content'] ?? ''), $item); ?></div>
        <div class="mr-contact-card"><?php echo render_contact_form_html(); ?></div>
    </div>
</section>

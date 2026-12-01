<?php
/* Template Name: Approach */

/*
 * Custom Fields for this template (Settings → Custom Fields → Pages),
 * prefixed "[Approach]" to find them easily in the editor sidebar:
 *
 *   [Approach] Eyebrow   Short text   Small label above the title.
 *   [Approach] Title     Short text   Section h2. Falls back to the page title.
 *   [Approach] Intro     Long text    Optional paragraph under the title.
 *   [Approach] Items     Long text    One row per line: icon | title | description
 *                                     Icons: see presence_icons() in functions.php.
 *
 * Shared CTA fields (also used by the Sessions template):
 *   [CTA] Title, [CTA] Text, [CTA] Button label
 */

$cf = $item['custom_fields'] ?? [];

$eyebrow = trim($cf['approach_eyebrow'] ?? '');
$title   = trim($cf['approach_title'] ?? '') ?: $item['title'];
$intro   = trim($cf['approach_intro'] ?? '');

$items = [];
foreach (presence_parse_rows(trim($cf['approach_items'] ?? ''), 3) as $row) {
    [$icon, $itemTitle, $desc] = $row;
    if ($itemTitle === '') continue;
    $items[] = ['icon' => $icon ?: 'circle', 'title' => $itemTitle, 'desc' => $desc];
}

$ctaTitle  = trim($cf['cta_title'] ?? '');
$ctaText   = trim($cf['cta_text'] ?? '');
$ctaButton = trim($cf['cta_button'] ?? '');

$contactLink = presence_contact_link();
?>
<div class="pr-container pr-content-wrap">
<article class="content-single pr-template-page">
    <?php echo render_content_title($item); ?>

    <?php if (!empty($item['image']) && !empty($item['show_featured_image'])): ?>
    <figure class="content-featured-image">
        <img src="<?php echo getBaseUrl() . hsc($item['image']); ?>" alt="<?php echo hsc($item['title']); ?>" loading="lazy">
    </figure>
    <?php endif; ?>

    <?php if (!empty($item['content'])): ?>
    <div class="prose-body">
        <?php echo render_content_html($item['content'], $item); ?>
    </div>
    <?php endif; ?>
</article>
</div>

<?php if (!empty($items)): ?>
<section class="pr-section">
    <div class="pr-container">
        <div class="pr-section-head reveal">
            <?php if ($eyebrow !== ''): ?><span class="pr-eyebrow"><?php echo hsc($eyebrow); ?></span><?php endif; ?>
            <h2><?php echo hsc($title); ?></h2>
            <?php if ($intro !== ''): ?><p class="pr-section-lead"><?php echo hsc($intro); ?></p><?php endif; ?>
        </div>
        <div class="pr-approach-grid">
            <?php foreach ($items as $i => $row): ?>
            <div class="pr-approach-card reveal reveal-d<?php echo min(3, ($i % 3) + 1); ?>">
                <div class="pr-approach-icon"><?php echo presence_icon($row['icon']); ?></div>
                <h3><?php echo hsc($row['title']); ?></h3>
                <?php if ($row['desc'] !== ''): ?><p><?php echo hsc($row['desc']); ?></p><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($ctaTitle !== ''): ?>
<section class="pr-cta">
    <div class="pr-container pr-cta-inner reveal">
        <h2><?php echo hsc($ctaTitle); ?></h2>
        <?php if ($ctaText !== ''): ?><p><?php echo hsc($ctaText); ?></p><?php endif; ?>
        <?php if ($contactLink): ?>
        <a href="<?php echo $contactLink; ?>" class="pr-btn pr-btn-on-dark"><?php echo hsc($ctaButton !== '' ? $ctaButton : __t('presence_contact', 'Get in touch')); ?></a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

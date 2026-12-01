<?php
/* Template Name: Sessions */

/*
 * Custom Fields for this template (Settings → Custom Fields → Pages),
 * prefixed "[Sessions]" to find them easily in the editor sidebar:
 *
 *   [Sessions] Eyebrow steps     Short text   Label above the process title.
 *   [Sessions] Title steps       Short text   Section h2 for the process steps.
 *   [Sessions] Steps             Long text    One row per line: title | description
 *
 *   [Sessions] Eyebrow pricing   Short text   Label above the pricing title.
 *   [Sessions] Title pricing     Short text   Section h2 for pricing.
 *   [Sessions] Intro pricing     Long text    Optional paragraph under the title.
 *   [Sessions] Pricing           Long text    One row per line:
 *                                             name | duration | price | note | description | featured
 *                                             - duration: leave blank if not applicable
 *                                             - note: small badge at the top of the card (blank = none)
 *                                             - featured: put the word "featured" in the last column
 *                                               to highlight that card, blank otherwise
 *   [Sessions] Footnote          Long text    Small print under the pricing grid.
 *
 * Shared CTA fields (also used by the Approach template):
 *   [CTA] Title, [CTA] Text, [CTA] Button label
 */

$cf = $item['custom_fields'] ?? [];

$stepsEyebrow = trim($cf['sessions_steps_eyebrow'] ?? '');
$stepsTitle   = trim($cf['sessions_steps_title'] ?? '');

$steps = [];
foreach (presence_parse_rows(trim($cf['sessions_steps'] ?? ''), 2) as $i => $row) {
    [$stepTitle, $stepDesc] = $row;
    if ($stepTitle === '') continue;
    $steps[] = ['num' => $i + 1, 'title' => $stepTitle, 'desc' => $stepDesc];
}

$pricingEyebrow = trim($cf['sessions_pricing_eyebrow'] ?? '');
$pricingTitle   = trim($cf['sessions_pricing_title'] ?? '');
$pricingIntro   = trim($cf['sessions_pricing_intro'] ?? '');
$footnote       = trim($cf['sessions_footnote'] ?? '');

$pricing = [];
foreach (presence_parse_rows(trim($cf['sessions_pricing'] ?? ''), 6) as $row) {
    [$name, $duration, $price, $note, $desc, $featured] = $row;
    if ($name === '') continue;
    $pricing[] = [
        'name'     => $name,
        'duration' => $duration,
        'price'    => $price,
        'note'     => $note,
        'desc'     => $desc,
        'featured' => strtolower($featured) === 'featured',
    ];
}

$ctaTitle  = trim($cf['cta_title'] ?? '');
$ctaText   = trim($cf['cta_text'] ?? '');
$ctaButton = trim($cf['cta_button'] ?? '');

$contactLink = presence_contact_link();
?>
<div class="pr-container pr-content-wrap">
<article class="content-single pr-template-page">
    <?php echo render_content_title($item); ?>

    <?php if (!empty($item['content'])): ?>
    <div class="prose-body">
        <?php echo render_content_html($item['content'], $item); ?>
    </div>
    <?php endif; ?>
</article>
</div>

<?php if (!empty($steps)): ?>
<section class="pr-section pr-section-alt">
    <div class="pr-container">
        <div class="pr-section-head reveal">
            <?php if ($stepsEyebrow !== ''): ?><span class="pr-eyebrow"><?php echo hsc($stepsEyebrow); ?></span><?php endif; ?>
            <?php if ($stepsTitle !== ''): ?><h2><?php echo hsc($stepsTitle); ?></h2><?php endif; ?>
        </div>
        <div class="pr-steps">
            <?php foreach ($steps as $i => $step): ?>
            <div class="pr-step reveal reveal-d<?php echo min(3, ($i % 3) + 1); ?>">
                <div class="pr-step-num"><?php echo str_pad((string)$step['num'], 2, '0', STR_PAD_LEFT); ?></div>
                <div class="pr-step-body">
                    <h3><?php echo hsc($step['title']); ?></h3>
                    <?php if ($step['desc'] !== ''): ?><p><?php echo hsc($step['desc']); ?></p><?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($pricing)): ?>
<section class="pr-section" id="pricing">
    <div class="pr-container">
        <div class="pr-section-head reveal">
            <?php if ($pricingEyebrow !== ''): ?><span class="pr-eyebrow"><?php echo hsc($pricingEyebrow); ?></span><?php endif; ?>
            <?php if ($pricingTitle !== ''): ?><h2><?php echo hsc($pricingTitle); ?></h2><?php endif; ?>
            <?php if ($pricingIntro !== ''): ?><p class="pr-section-lead"><?php echo hsc($pricingIntro); ?></p><?php endif; ?>
        </div>
        <div class="pr-pricing-grid">
            <?php foreach ($pricing as $i => $plan): ?>
            <div class="pr-pricing-card<?php echo $plan['featured'] ? ' pr-pricing-card-featured' : ''; ?> reveal reveal-d<?php echo min(3, ($i % 3) + 1); ?>">
                <?php if ($plan['note'] !== ''): ?><span class="pr-pricing-note"><?php echo hsc($plan['note']); ?></span><?php endif; ?>
                <h3><?php echo hsc($plan['name']); ?></h3>
                <?php if ($plan['duration'] !== ''): ?><span class="pr-pricing-duration"><?php echo presence_icon('clock', 14); ?><?php echo hsc($plan['duration']); ?></span><?php endif; ?>
                <div class="pr-pricing-price"><?php echo hsc($plan['price']); ?></div>
                <?php if ($plan['desc'] !== ''): ?><p><?php echo hsc($plan['desc']); ?></p><?php endif; ?>
                <?php if ($contactLink): ?><a href="<?php echo $contactLink; ?>" class="pr-pricing-cta"><?php echo hsc(__t('presence_contact', 'Get in touch')); ?><?php echo presence_icon('arrow-right', 14); ?></a><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if ($footnote !== ''): ?><p class="pr-pricing-footnote"><?php echo hsc($footnote); ?></p><?php endif; ?>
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

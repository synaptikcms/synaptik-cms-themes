<?php
/*
 * home.php — Presence Theme
 *
 * The homepage reads its hero, stats, approach teaser and testimonials from
 * a dedicated "home data" page — create a page whose slug or title contains
 * "home-data", "about" or "a-propos" (it does not need to be in the menu)
 * and fill in these Custom Fields under Settings → Custom Fields → Pages:
 *
 *   tagline         Short text   Eyebrow line above the headline.
 *   intro           Long text    Main introduction paragraph.
 *   stats           Short text   Pipe-separated "value label" pairs.
 *                                e.g. "15+ years | 500+ sessions | 98% satisfaction"
 *   phone           Short text   Shown in the top bar and footer.
 *   address         Short text   Shown in the footer.
 *   approach_items  Long text    One row per line: icon | title | description
 *                                Icons: see presence_icons() in functions.php.
 *   testimonials    Long text    One row per line: quote | name | role
 *   cta_title       Short text   Call-to-action banner headline.
 *   cta_text        Long text    Call-to-action banner subtext.
 *   cta_button      Short text   Button label (defaults to the Contact page).
 */

$cf       = presence_home_data();

$tagline  = trim($cf['tagline'] ?? '');
$intro    = trim($cf['intro'] ?? '');
$stats    = presence_parse_stats(trim($cf['stats'] ?? ''));

$approachItems = [];
foreach (presence_parse_rows(trim($cf['approach_items'] ?? ''), 3) as $row) {
    [$icon, $title, $desc] = $row;
    if ($title === '') continue;
    $approachItems[] = ['icon' => $icon ?: 'circle', 'title' => $title, 'desc' => $desc];
}

$testimonials = [];
foreach (presence_parse_rows(trim($cf['testimonials'] ?? ''), 3) as $row) {
    [$quote, $name, $role] = $row;
    if ($quote === '') continue;
    $testimonials[] = ['quote' => $quote, 'name' => $name, 'role' => $role];
}

$ctaTitle  = trim($cf['cta_title'] ?? '');
$ctaText   = trim($cf['cta_text'] ?? '');
$ctaButton = trim($cf['cta_button'] ?? '');

$contactLink = presence_contact_link();

$recentArticles = [];
$recentProjects = [];
?>

<section class="pr-hero">
    <div class="pr-hero-motif" aria-hidden="true"><span class="pr-circle pr-circle-a"></span><span class="pr-circle pr-circle-b"></span></div>
    <div class="pr-hero-inner">
        <?php if ($tagline !== ''): ?>
        <span class="pr-eyebrow reveal"><?php echo hsc($tagline); ?></span>
        <?php endif; ?>
        <h1 class="reveal reveal-d1"><?php echo hsc($settings['site_title'] ?? ''); ?></h1>
        <p class="pr-hero-lead reveal reveal-d2"><?php echo hsc($intro !== '' ? $intro : ($settings['site_description'] ?? '')); ?></p>
        <div class="pr-hero-actions reveal reveal-d3">
            <?php if ($contactLink): ?>
            <a href="<?php echo $contactLink; ?>" class="pr-btn pr-btn-primary"><?php echo hsc(__t('presence_contact', 'Get in touch')); ?></a>
            <?php endif; ?>
            <a href="#approach" class="pr-btn pr-btn-outline"><?php echo hsc(__t('presence_learn_more', 'Learn more')); ?></a>
        </div>
        <?php if (!empty($stats)): ?>
        <div class="pr-hero-stats reveal reveal-d3">
            <?php foreach ($stats as $stat): ?>
            <div class="pr-stat">
                <span class="pr-stat-value"><?php echo hsc($stat['value']); ?></span>
                <?php if ($stat['label'] !== ''): ?><span class="pr-stat-label"><?php echo hsc($stat['label']); ?></span><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($approachItems)): ?>
<section class="pr-section" id="approach">
    <div class="pr-container">
        <div class="pr-section-head reveal">
            <span class="pr-eyebrow"><?php echo hsc(__t('presence_approach_label', 'Approach')); ?></span>
            <h2><?php echo hsc(__t('presence_approach_title', 'How I work')); ?></h2>
        </div>
        <div class="pr-approach-grid">
            <?php foreach ($approachItems as $i => $item): ?>
            <div class="pr-approach-card reveal reveal-d<?php echo min(3, $i + 1); ?>">
                <div class="pr-approach-icon"><?php echo presence_icon($item['icon']); ?></div>
                <h3><?php echo hsc($item['title']); ?></h3>
                <?php if ($item['desc'] !== ''): ?><p><?php echo hsc($item['desc']); ?></p><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($testimonials)): ?>
<section class="pr-section pr-section-alt">
    <div class="pr-container">
        <div class="pr-section-head reveal">
            <span class="pr-eyebrow"><?php echo hsc(__t('presence_testimonials_label', 'Testimonials')); ?></span>
            <h2><?php echo hsc(__t('presence_testimonials_title', 'What people say')); ?></h2>
        </div>
        <div class="pr-testimonials-grid">
            <?php foreach ($testimonials as $i => $t): ?>
            <blockquote class="pr-testimonial reveal reveal-d<?php echo min(3, $i + 1); ?>">
                <p>&ldquo;<?php echo hsc($t['quote']); ?>&rdquo;</p>
                <?php if ($t['name'] !== ''): ?>
                <footer><span class="pr-testimonial-name"><?php echo hsc($t['name']); ?></span><?php if ($t['role'] !== ''): ?><span class="pr-testimonial-role"><?php echo hsc($t['role']); ?></span><?php endif; ?></footer>
                <?php endif; ?>
            </blockquote>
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
        <a href="<?php echo $contactLink; ?>" class="pr-btn pr-btn-on-dark"><?php echo hsc($ctaButton !== '' ? $ctaButton : (__t('presence_contact', 'Get in touch'))); ?></a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($settings['show_articles_on_homepage']) && !empty($data['article'])):
    $articlesPerPage = (int)($settings['articles_per_page'] ?? 6);
    $recentArticles  = $data['article'];
    usort($recentArticles, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
    $recentArticles  = array_values(array_filter($recentArticles, fn($a) => !isset($a['show_on_homepage']) || $a['show_on_homepage'] === true));
    $recentArticles  = array_slice($recentArticles, 0, $articlesPerPage);
?>
<?php if (!empty($recentArticles)): ?>
<section class="pr-section pr-section-alt">
    <div class="pr-container">
        <div class="pr-section-head pr-section-head-row reveal">
            <div>
                <span class="pr-eyebrow"><?php echo hsc(sl_type_label('article', true)); ?></span>
                <h2><?php echo hsc(sprintf(__t('latest_articles', 'Latest %s'), sl_type_label('article', true))); ?></h2>
            </div>
            <a href="<?php echo cleanUrl('article'); ?>" class="pr-view-all"><?php echo hsc(__t('view_all', 'View all')); ?><?php echo presence_icon('arrow-right', 14); ?></a>
        </div>
        <div class="articles-grid">
            <?php foreach ($recentArticles as $article): ?>
                <?php echo render_article_card($article); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php endif; ?>

<?php if (!empty($settings['show_projects_on_homepage']) && !empty($data['project'])):
    $projectsPerPage = (int)($settings['projects_per_page'] ?? 3);
    $recentProjects  = $data['project'];
    usort($recentProjects, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
    $recentProjects  = array_values(array_filter($recentProjects, fn($p) => !isset($p['show_on_homepage']) || $p['show_on_homepage'] === true));
    $recentProjects  = array_slice($recentProjects, 0, $projectsPerPage);
?>
<?php if (!empty($recentProjects)): ?>
<section class="pr-section">
    <div class="pr-container">
        <div class="pr-section-head pr-section-head-row reveal">
            <div>
                <span class="pr-eyebrow"><?php echo hsc(sl_type_label('project', true)); ?></span>
                <h2><?php echo hsc(sprintf(__t('latest_articles', 'Latest %s'), sl_type_label('project', true))); ?></h2>
            </div>
            <a href="<?php echo cleanUrl('project'); ?>" class="pr-view-all"><?php echo hsc(__t('view_all', 'View all')); ?><?php echo presence_icon('arrow-right', 14); ?></a>
        </div>
        <div class="projects-grid">
            <?php foreach ($recentProjects as $project): ?>
                <?php echo render_project_card($project); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php endif; ?>

<?php if (empty($recentArticles) && empty($recentProjects) && empty($approachItems) && $tagline === '' && $intro === ''): ?>
<div class="pr-container">
    <p class="empty-state"><?php echo hsc(__t('presence_no_content', 'No content published yet.')); ?></p>
</div>
<?php endif; ?>

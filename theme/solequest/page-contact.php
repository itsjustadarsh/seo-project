<?php
/**
 * Template Name: Contact
 *
 * @package SoleQuest
 */
get_header(); ?>
<div class="page-header">
    <div class="container">
        <?php solequest_breadcrumbs(); ?>
        <span class="eyebrow">We read everything</span>
        <h1 class="page-header__title">Say <span>hello</span></h1>
        <p class="page-header__subtitle">Review requests, corrections, partnerships — or just tell us which shoe you bought.</p>
    </div>
</div>
<div class="container">
    <div class="contact-grid">
        <div class="contact-form prose" data-reveal>
            <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        </div>
        <div class="contact-info" data-stagger=".08">
            <div class="contact-info__card">
                <h3>Get in touch</h3>
                <ul class="contact-info__list">
                    <li><strong>Email:</strong> hello@solequest.in</li>
                    <li><strong>Response time:</strong> within 48 hours</li>
                    <li><strong>Best for:</strong> review requests, corrections, partnerships</li>
                </ul>
            </div>
            <div class="contact-info__card">
                <h3>Follow</h3>
                <?php foreach (array('instagram' => 'Instagram', 'youtube' => 'YouTube', 'twitter' => 'X') as $key => $label) :
                    $url = get_theme_mod("solequest_social_{$key}", '');
                    if (!$url) continue; ?>
                    <a href="<?php echo esc_url($url); ?>" class="contact-info__social" target="_blank" rel="noopener noreferrer"><?php echo esc_html($label); ?> <span>↗</span></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php get_footer();

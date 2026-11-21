<?php
/**
 * Theme Footer (v2)
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

$social_icons = array(
    'instagram' => array('Instagram', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>'),
    'youtube'   => array('YouTube', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9l5 3-5 3z" fill="currentColor"/></svg>'),
    'twitter'   => array('X', '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 3h3.1l-6.8 7.8L22 21h-6.3l-4.9-6.4L5.1 21H2l7.3-8.4L1.5 3H8l4.4 5.8L17.5 3zm-1.1 16.2h1.7L7.2 4.7H5.4l11 14.5z"/></svg>'),
);
$activities = get_terms(array('taxonomy' => 'activity', 'hide_empty' => true));
$brands = get_terms(array('taxonomy' => 'brand', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => 6));
?>
</main><!-- #main -->

<footer class="site-footer">
    <div class="container">
        <div class="site-footer__grid">
            <div class="site-footer__brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="SoleQuest home">
                    <span class="logo__mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16c3 0 4-1 6-4s3-6 5-6c1.5 0 2 1.5 2 3 0 2 2 3 4 3.5V16H3z"/><path d="M3 19h18"/></svg></span>
                    <span class="logo__text">Sole<span>Quest</span></span>
                </a>
                <p class="site-footer__tagline"><?php bloginfo('description'); ?></p>
                <?php $disclosure = get_theme_mod('solequest_affiliate_disclosure_short', ''); if ($disclosure) : ?>
                    <p class="site-footer__disclosure"><?php echo esc_html($disclosure); ?></p>
                <?php endif; ?>
                <div class="site-footer__social">
                    <?php foreach ($social_icons as $key => $s) :
                        $url = get_theme_mod("solequest_social_{$key}", '');
                        if (!$url) continue; ?>
                        <a href="<?php echo esc_url($url); ?>" class="site-footer__social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($s[0]); ?>"><?php echo $s[1]; // static SVG ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <h2 class="site-footer__heading">Shoes by activity</h2>
                <ul class="site-footer__links">
                    <li><a href="<?php echo esc_url(get_post_type_archive_link('shoe')); ?>">All shoes</a></li>
                    <?php if (!is_wp_error($activities)) foreach ($activities as $t) : ?>
                        <li><a href="<?php echo esc_url(get_term_link($t)); ?>"><?php echo esc_html($t->name); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h2 class="site-footer__heading">Top brands</h2>
                <ul class="site-footer__links">
                    <?php if (!is_wp_error($brands)) foreach ($brands as $t) : ?>
                        <li><a href="<?php echo esc_url(get_term_link($t)); ?>"><?php echo esc_html($t->name); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h2 class="site-footer__heading">SoleQuest</h2>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'site-footer__nav',
                    'fallback_cb'    => false,
                    'depth'          => 1,
                ));
                ?>
            </div>
        </div>
    </div>

    <div class="site-footer__big" aria-hidden="true">SoleQuest</div>

    <div class="container">
        <div class="site-footer__bottom">
            <p class="site-footer__copy"><?php echo wp_kses_post(get_theme_mod('solequest_footer_text', '&copy; ' . date('Y') . ' SoleQuest.')); ?></p>
            <span class="site-footer__status"><?php echo esc_html(solequest_shoe_stats()['count']); ?> shoes in the database · updated <?php echo esc_html(date_i18n('M Y')); ?></span>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

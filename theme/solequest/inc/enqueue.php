<?php
/**
 * Enqueue styles and scripts (v2)
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_enqueue_assets() {
    wp_enqueue_style(
        'solequest-fonts',
        'https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap',
        array(),
        null
    );

    wp_enqueue_style('solequest-main', SOLEQUEST_URI . '/assets/css/main.css', array('solequest-fonts'), SOLEQUEST_VERSION);

    wp_enqueue_script('solequest-app', SOLEQUEST_URI . '/assets/js/app.js', array(), SOLEQUEST_VERSION, true);
    wp_localize_script('solequest-app', 'solequest_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('solequest_nonce'),
        'home_url' => untrailingslashit(home_url()),
    ));

    if (is_page_template('page-shoe-finder.php') || is_page('shoe-finder')) {
        wp_enqueue_style('solequest-finder', SOLEQUEST_URI . '/assets/css/shoe-finder.css', array('solequest-main'), SOLEQUEST_VERSION);
        wp_enqueue_script('solequest-finder', SOLEQUEST_URI . '/assets/js/shoe-finder.js', array('solequest-app'), SOLEQUEST_VERSION, true);
    }

    if (is_page_template('page-compare.php') || is_page('compare')) {
        wp_enqueue_style('solequest-comparison', SOLEQUEST_URI . '/assets/css/comparison.css', array('solequest-main'), SOLEQUEST_VERSION);
        wp_enqueue_script('solequest-comparison', SOLEQUEST_URI . '/assets/js/comparison.js', array('solequest-app'), SOLEQUEST_VERSION, true);
    }

    if (is_post_type_archive('shoe') || is_tax(array('activity', 'brand', 'shoe_category'))) {
        wp_enqueue_script('solequest-filters', SOLEQUEST_URI . '/assets/js/filters.js', array('solequest-app'), SOLEQUEST_VERSION, true);
    }
}
add_action('wp_enqueue_scripts', 'solequest_enqueue_assets');

/** Font preconnects + no-FOUC js class. */
function solequest_head_early() {
    echo '<script>document.documentElement.classList.add("js");</script>' . "\n";
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<meta name="theme-color" content="#08080a">' . "\n";
}
add_action('wp_head', 'solequest_head_early', 1);

/** Defer theme scripts. */
function solequest_defer_scripts($tag, $handle) {
    if (strpos($handle, 'solequest-') === 0) {
        return str_replace(' src=', ' defer src=', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'solequest_defer_scripts', 10, 2);

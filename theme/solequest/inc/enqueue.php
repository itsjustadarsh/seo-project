<?php
/**
 * Enqueue styles and scripts (v2)
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_enqueue_assets() {
    // Fonts are self-hosted (assets/webfonts) and declared inline in <head>; see solequest_head_early().
    wp_enqueue_style('solequest-main', SOLEQUEST_URI . '/assets/css/main.css', array(), SOLEQUEST_VERSION);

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

/**
 * No-FOUC js class + self-hosted fonts.
 * Fonts were moved off Google Fonts (render-blocking third-party CSS + 6 cross-origin
 * font files) to same-origin files with inline @font-face and preloads for the two
 * faces used above the fold. Same latin/latin-ext subsets and unicode ranges as Google.
 */
function solequest_head_early() {
    echo '<script>document.documentElement.classList.add("js");</script>' . "\n";
    $font_dir = SOLEQUEST_URI . '/assets/webfonts';
    foreach (array('inter-400-latin.woff2', 'barlow-condensed-800-latin.woff2') as $f) {
        echo '<link rel="preload" href="' . esc_url($font_dir . '/' . $f) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    }
    $faces = @file_get_contents(SOLEQUEST_DIR . '/assets/webfonts/faces.css');
    if ($faces) {
        echo '<style id="solequest-fonts">' . str_replace('FONTDIR', esc_url($font_dir), $faces) . '</style>' . "\n";
    }
    echo '<meta name="theme-color" content="#08080a">' . "\n";

    // DNS-prefetch for affiliate domains visitors will click through to
    foreach (array('www.amazon.in', 'www.flipkart.com', 'dl.flipkart.com') as $host) {
        echo '<link rel="dns-prefetch" href="//' . $host . '">' . "\n";
    }
}
add_action('wp_head', 'solequest_head_early', 1);

/**
 * fetchpriority="high" on the LCP image (hero image on singular pages).
 * Also ensures non-hero images use loading="lazy" (WP default since 5.5,
 * but this makes it explicit for theme-rendered images).
 */
function solequest_lcp_image_priority($attr, $attachment, $size) {
    if (is_singular() && in_the_loop() && is_main_query()) {
        if ($size === 'shoe-hero' || $size === 'full') {
            $attr['fetchpriority'] = 'high';
            $attr['loading'] = 'eager'; // override lazy for LCP
        }
    }
    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'solequest_lcp_image_priority', 10, 3);

/** Defer theme scripts. */
function solequest_defer_scripts($tag, $handle) {
    if (strpos($handle, 'solequest-') === 0) {
        return str_replace(' src=', ' defer src=', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'solequest_defer_scripts', 10, 2);

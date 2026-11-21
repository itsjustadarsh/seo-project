<?php
/**
 * SEO / performance tweaks
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

/** Target India: <html lang="en-IN"> and og:locale en_IN. */
add_filter('language_attributes', function ($output) {
    return str_replace(array('lang="en-US"', 'lang="en"'), 'lang="en-IN"', $output);
});
add_filter('rank_math/opengraph/facebook/og_locale', function () { return 'en_IN'; });

/** Lighter <head>: drop legacy / unused output. */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wp_shortlink_wp_head');
add_filter('emoji_svg_url', '__return_false');

/** No block-library CSS on templates that never render core blocks' styles we rely on. */
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('classic-theme-styles');
    wp_dequeue_style('global-styles');
}, 100);

/** Shoe pages: richer Open Graph type. */
add_filter('rank_math/opengraph/type', function ($type) {
    return is_singular('shoe') ? 'product' : $type;
});

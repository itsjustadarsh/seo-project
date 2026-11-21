<?php
/**
 * SoleQuest Theme Functions
 *
 * @package SoleQuest
 * @version 1.0.0
 */

defined('ABSPATH') || exit;

define('SOLEQUEST_VERSION', '2.0.0');
define('SOLEQUEST_DIR', get_template_directory());
define('SOLEQUEST_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function solequest_setup() {
    // Document title
    add_theme_support('title-tag');

    // Featured images
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(800, 600, true);
    add_image_size('shoe-card', 400, 300, true);
    add_image_size('shoe-hero', 1200, 800, true);

    // Custom logo
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Responsive embeds
    add_theme_support('responsive-embeds');

    // Disable block editor for custom page templates where not needed
    // add_theme_support('editor-styles');
}
add_action('after_setup_theme', 'solequest_setup');

/**
 * Include modular theme files
 */
require_once SOLEQUEST_DIR . '/inc/enqueue.php';
require_once SOLEQUEST_DIR . '/inc/menus.php';
require_once SOLEQUEST_DIR . '/inc/widgets.php';
require_once SOLEQUEST_DIR . '/inc/cpt-shoe.php';
require_once SOLEQUEST_DIR . '/inc/taxonomies.php';
require_once SOLEQUEST_DIR . '/inc/custom-fields.php';
require_once SOLEQUEST_DIR . '/inc/helpers.php';
require_once SOLEQUEST_DIR . '/inc/shoe-data.php';
require_once SOLEQUEST_DIR . '/inc/icons.php';
require_once SOLEQUEST_DIR . '/inc/seo-tweaks.php';
require_once SOLEQUEST_DIR . '/inc/breadcrumbs.php';
require_once SOLEQUEST_DIR . '/inc/structured-data.php';
require_once SOLEQUEST_DIR . '/inc/customizer.php';
require_once SOLEQUEST_DIR . '/inc/shoe-finder-algorithm.php';
require_once SOLEQUEST_DIR . '/inc/shoe-finder-options.php';
require_once SOLEQUEST_DIR . '/inc/comparison-handler.php';

/**
 * AJAX Handlers
 */

// Shoe Finder
add_action('wp_ajax_solequest_find_shoes', 'solequest_ajax_find_shoes');
add_action('wp_ajax_nopriv_solequest_find_shoes', 'solequest_ajax_find_shoes');

function solequest_ajax_find_shoes() {
    check_ajax_referer('solequest_nonce', 'nonce');

    $answers = array();
    $fields = array('activity', 'budget', 'cushioning', 'experience', 'mileage', 'surface', 'width', 'support');

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            $answers[$field] = sanitize_text_field($_POST[$field]);
        }
    }

    // Surface can be multiple values
    if (isset($_POST['surface']) && is_array($_POST['surface'])) {
        $answers['surface'] = array_map('sanitize_text_field', $_POST['surface']);
    }

    $results = solequest_finder_get_recommendations($answers);

    wp_send_json_success($results);
}

// Comparison AJAX search
add_action('wp_ajax_solequest_search_shoes', 'solequest_ajax_search_shoes');
add_action('wp_ajax_nopriv_solequest_search_shoes', 'solequest_ajax_search_shoes');

function solequest_ajax_search_shoes() {
    check_ajax_referer('solequest_nonce', 'nonce');
    $query = isset($_POST['query']) ? sanitize_text_field($_POST['query']) : '';

    if (strlen($query) < 2) {
        wp_send_json_success(array());
        return;
    }

    $shoes = new WP_Query(array(
        'post_type'      => 'shoe',
        'post_status'    => 'publish',
        'posts_per_page' => 10,
        's'              => $query,
    ));

    $results = array();
    if ($shoes->have_posts()) {
        while ($shoes->have_posts()) {
            $shoes->the_post();
            $results[] = array(
                'id'    => get_the_ID(),
                'title' => get_the_title(),
                'slug'  => get_post_field('post_name'),
                'image' => get_the_post_thumbnail_url(get_the_ID(), 'shoe-card'),
                'brand' => solequest_get_field('shoe_brand_name'),
            );
        }
        wp_reset_postdata();
    }

    wp_send_json_success($results);
}

/**
 * Disable comments on shoes
 */
function solequest_disable_shoe_comments($open, $post_id) {
    if (get_post_type($post_id) === 'shoe') {
        return false;
    }
    return $open;
}
add_filter('comments_open', 'solequest_disable_shoe_comments', 10, 2);

/**
 * Customize excerpt length
 */
function solequest_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'solequest_excerpt_length');

/**
 * Customize excerpt more
 */
function solequest_excerpt_more($more) {
    return '&hellip;';
}
add_filter('excerpt_more', 'solequest_excerpt_more');

/**
 * Add body classes
 */
function solequest_body_classes($classes) {
    if (is_singular('shoe')) {
        $classes[] = 'single-shoe-page';
    }
    if (is_page_template('page-shoe-finder.php') || is_page('shoe-finder')) {
        $classes[] = 'shoe-finder-page';
    }
    if (is_page_template('page-compare.php')) {
        $classes[] = 'compare-page';
    }
    return $classes;
}
add_filter('body_class', 'solequest_body_classes');

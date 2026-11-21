<?php
/**
 * Register Custom Taxonomies for Shoes
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_register_taxonomies() {

    // Activity Taxonomy
    register_taxonomy('activity', 'shoe', array(
        'labels' => array(
            'name'          => __('Activities', 'solequest'),
            'singular_name' => __('Activity', 'solequest'),
            'search_items'  => __('Search Activities', 'solequest'),
            'all_items'     => __('All Activities', 'solequest'),
            'edit_item'     => __('Edit Activity', 'solequest'),
            'add_new_item'  => __('Add New Activity', 'solequest'),
            'menu_name'     => __('Activities', 'solequest'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'shoes', 'with_front' => false, 'hierarchical' => true),
    ));

    // Brand Taxonomy
    register_taxonomy('brand', 'shoe', array(
        'labels' => array(
            'name'          => __('Brands', 'solequest'),
            'singular_name' => __('Brand', 'solequest'),
            'search_items'  => __('Search Brands', 'solequest'),
            'all_items'     => __('All Brands', 'solequest'),
            'edit_item'     => __('Edit Brand', 'solequest'),
            'add_new_item'  => __('Add New Brand', 'solequest'),
            'menu_name'     => __('Brands', 'solequest'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'brand', 'with_front' => false),
    ));

    // Shoe Category Taxonomy
    register_taxonomy('shoe_category', 'shoe', array(
        'labels' => array(
            'name'          => __('Shoe Categories', 'solequest'),
            'singular_name' => __('Shoe Category', 'solequest'),
            'search_items'  => __('Search Shoe Categories', 'solequest'),
            'all_items'     => __('All Shoe Categories', 'solequest'),
            'edit_item'     => __('Edit Shoe Category', 'solequest'),
            'add_new_item'  => __('Add New Shoe Category', 'solequest'),
            'menu_name'     => __('Categories', 'solequest'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'shoe-type', 'with_front' => false),
    ));
}
add_action('init', 'solequest_register_taxonomies');

/**
 * The shoe CPT and the activity taxonomy share the /shoes/ base, so the CPT rule
 * (shoes/{slug}/) swallows activity URLs like /shoes/gym/. If no shoe has that slug
 * but an activity term does, serve the activity archive instead.
 */
function solequest_resolve_shoes_base_conflict($vars) {
    if (empty($vars['shoe']) || is_admin()) {
        return $vars;
    }
    $slug = $vars['shoe'];
    if (strpos($slug, '/') !== false || get_page_by_path($slug, OBJECT, 'shoe')) {
        return $vars;
    }
    if (get_term_by('slug', $slug, 'activity')) {
        $vars = array('activity' => $slug);
    }
    return $vars;
}
add_filter('request', 'solequest_resolve_shoes_base_conflict');

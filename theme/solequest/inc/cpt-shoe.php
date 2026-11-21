<?php
/**
 * Register Shoe Custom Post Type
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_register_cpt_shoe() {
    $labels = array(
        'name'               => __('Shoes', 'solequest'),
        'singular_name'      => __('Shoe', 'solequest'),
        'menu_name'          => __('Shoes', 'solequest'),
        'add_new'            => __('Add New Shoe', 'solequest'),
        'add_new_item'       => __('Add New Shoe', 'solequest'),
        'edit_item'          => __('Edit Shoe', 'solequest'),
        'new_item'           => __('New Shoe', 'solequest'),
        'view_item'          => __('View Shoe', 'solequest'),
        'search_items'       => __('Search Shoes', 'solequest'),
        'not_found'          => __('No shoes found', 'solequest'),
        'not_found_in_trash' => __('No shoes found in trash', 'solequest'),
        'all_items'          => __('All Shoes', 'solequest'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'shoes', 'with_front' => false),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-products',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions'),
        'taxonomies'         => array('activity', 'brand', 'shoe_category'),
    );

    register_post_type('shoe', $args);
}
add_action('init', 'solequest_register_cpt_shoe');

/**
 * Flush rewrite rules on theme activation
 */
function solequest_flush_rewrites() {
    solequest_register_cpt_shoe();
    solequest_register_taxonomies();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'solequest_flush_rewrites');

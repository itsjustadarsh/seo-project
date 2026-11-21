<?php
/**
 * Register navigation menus
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'solequest'),
        'footer'  => __('Footer Navigation', 'solequest'),
    ));
}
add_action('init', 'solequest_register_menus');

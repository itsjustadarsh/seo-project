<?php
/**
 * WordPress Customizer Settings
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_customize_register($wp_customize) {
    // Social Media Section
    $wp_customize->add_section('solequest_social', array(
        'title'    => __('Social Media Links', 'solequest'),
        'priority' => 160,
    ));

    $socials = array(
        'instagram' => 'Instagram URL',
        'youtube'   => 'YouTube URL',
        'twitter'   => 'Twitter/X URL',
    );

    foreach ($socials as $key => $label) {
        $wp_customize->add_setting("solequest_social_{$key}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("solequest_social_{$key}", array(
            'label'   => $label,
            'section' => 'solequest_social',
            'type'    => 'url',
        ));
    }

    // Footer Section
    $wp_customize->add_section('solequest_footer', array(
        'title'    => __('Footer Settings', 'solequest'),
        'priority' => 170,
    ));

    $wp_customize->add_setting('solequest_footer_text', array(
        'default'           => '© ' . date('Y') . ' SoleQuest. All rights reserved.',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('solequest_footer_text', array(
        'label'   => __('Footer Copyright Text', 'solequest'),
        'section' => 'solequest_footer',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('solequest_affiliate_disclosure_short', array(
        'default'           => 'SoleQuest is reader-supported. When you buy through links on our site, we may earn an affiliate commission.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('solequest_affiliate_disclosure_short', array(
        'label'   => __('Short Affiliate Disclosure', 'solequest'),
        'section' => 'solequest_footer',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'solequest_customize_register');

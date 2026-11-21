<?php
/**
 * Theme Header (v2)
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('Skip to content', 'solequest'); ?></a>
<?php if (is_singular(array('post', 'shoe'))) : ?><div class="read-progress" aria-hidden="true"></div><?php endif; ?>

<header class="site-header" id="site-header">
    <div class="container site-header__inner">
        <div class="site-header__brand">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" rel="home" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> home">
                    <span class="logo__mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16c3 0 4-1 6-4s3-6 5-6c1.5 0 2 1.5 2 3 0 2 2 3 4 3.5V16H3z"/><path d="M3 19h18"/></svg>
                    </span>
                    <span class="logo__text">Sole<span>Quest</span></span>
                </a>
            <?php endif; ?>
        </div>

        <nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e('Primary Navigation', 'solequest'); ?>">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'site-nav__list',
                'fallback_cb'    => false,
                'depth'          => 1,
            ));
            ?>
        </nav>

        <div class="site-header__actions">
            <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>" class="btn btn--accent btn--sm site-header__finder-cta">
                Find my shoe <span class="arrow">→</span>
            </a>
            <button class="site-header__menu-toggle" id="menu-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle menu', 'solequest'); ?>">
                <span class="hamburger" aria-hidden="true">
                    <span class="hamburger__line"></span>
                    <span class="hamburger__line"></span>
                    <span class="hamburger__line"></span>
                </span>
            </button>
        </div>
    </div>
</header>

<main id="main" class="site-main">

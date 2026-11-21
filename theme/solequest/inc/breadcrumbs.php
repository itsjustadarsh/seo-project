<?php
/**
 * Breadcrumb Navigation
 * Falls back to this if Rank Math breadcrumbs are not enabled.
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_breadcrumbs() {
    // Use Rank Math breadcrumbs if available
    if (function_exists('rank_math_the_breadcrumbs')) {
        rank_math_the_breadcrumbs();
        return;
    }

    // Custom breadcrumbs fallback
    if (is_front_page()) return;

    $items = array();
    $items[] = '<a href="' . esc_url(home_url('/')) . '">Home</a>';

    if (is_singular('shoe')) {
        $items[] = '<a href="' . esc_url(get_post_type_archive_link('shoe')) . '">Shoes</a>';

        // Activity term
        $activities = get_the_terms(get_the_ID(), 'activity');
        if ($activities && !is_wp_error($activities)) {
            $activity = $activities[0];
            $items[] = '<a href="' . esc_url(get_term_link($activity)) . '">' . esc_html($activity->name) . '</a>';
        }

        $items[] = '<span aria-current="page">' . get_the_title() . '</span>';

    } elseif (is_post_type_archive('shoe')) {
        $items[] = '<span aria-current="page">Shoes</span>';

    } elseif (is_tax('activity')) {
        $items[] = '<a href="' . esc_url(get_post_type_archive_link('shoe')) . '">Shoes</a>';
        $items[] = '<span aria-current="page">' . single_term_title('', false) . '</span>';

    } elseif (is_tax('brand')) {
        $items[] = '<a href="' . esc_url(get_post_type_archive_link('shoe')) . '">Shoes</a>';
        $items[] = '<span aria-current="page">' . single_term_title('', false) . '</span>';

    } elseif (is_singular('post')) {
        $categories = get_the_category();
        if ($categories) {
            $cat = $categories[0];
            $items[] = '<a href="' . esc_url(get_category_link($cat)) . '">' . esc_html($cat->name) . '</a>';
        }
        $items[] = '<span aria-current="page">' . get_the_title() . '</span>';

    } elseif (is_category()) {
        $items[] = '<span aria-current="page">' . single_cat_title('', false) . '</span>';

    } elseif (is_page()) {
        $items[] = '<span aria-current="page">' . get_the_title() . '</span>';

    } elseif (is_search()) {
        $items[] = '<span aria-current="page">Search Results</span>';

    } elseif (is_404()) {
        $items[] = '<span aria-current="page">Page Not Found</span>';
    }

    if (count($items) > 1) {
        echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
        echo '<ol class="breadcrumbs__list">';
        foreach ($items as $i => $item) {
            echo '<li class="breadcrumbs__item">' . $item . '</li>';
        }
        echo '</ol>';
        echo '</nav>';
    }
}

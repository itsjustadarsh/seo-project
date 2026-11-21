<?php
/**
 * Shoe type archive.
 *
 * @package SoleQuest
 */
get_header();
$term = get_queried_object();
get_template_part('template-parts/shoe-shop', null, array(
    'eyebrow'  => $term->count . ' shoes',
    'title'    => '<span>' . esc_html($term->name) . '</span>',
    'subtitle' => $term->description ?: '',
    'locked'   => 'type:' . $term->slug,
));
get_footer();

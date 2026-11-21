<?php
/**
 * Brand archive.
 *
 * @package SoleQuest
 */
get_header();
$term = get_queried_object();
get_template_part('template-parts/shoe-shop', null, array(
    'eyebrow'  => $term->count . ' shoes reviewed',
    'title'    => esc_html($term->name) . ' <span>shoes</span>',
    'subtitle' => $term->description ?: 'All ' . $term->name . ' shoes in the SoleQuest database, compared on the numbers.',
    'locked'   => 'brand:' . $term->slug,
));
get_footer();

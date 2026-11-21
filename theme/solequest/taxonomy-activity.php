<?php
/**
 * Activity archive — shop pre-filtered to one activity.
 *
 * @package SoleQuest
 */
get_header();
$term = get_queried_object();
get_template_part('template-parts/shoe-shop', null, array(
    'eyebrow'  => $term->count . ' shoes reviewed',
    'title'    => 'Best <span>' . esc_html($term->name) . '</span> shoes',
    'subtitle' => $term->description ?: 'Every ' . strtolower($term->name) . ' shoe we have reviewed, with real specs and Indian prices. Narrow it down with the filters.',
    'locked'   => 'activity:' . $term->slug,
));
get_footer();

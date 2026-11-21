<?php
/**
 * Shoe archive — all shoes with live filters.
 *
 * @package SoleQuest
 */
get_header();
$stats = solequest_shoe_stats();
get_template_part('template-parts/shoe-shop', null, array(
    'eyebrow'  => $stats['count'] . ' shoes · ' . $stats['brands'] . ' brands',
    'title'    => 'Explore <span>shoes</span>',
    'subtitle' => 'Filter by what actually matters — price, weight, drop, cushioning and support. Results update instantly.',
));
get_footer();

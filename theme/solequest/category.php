<?php
/**
 * Category archive (v2)
 *
 * @package SoleQuest
 */
get_header();
$term = get_queried_object();
get_template_part('template-parts/post-list', null, array(
    'eyebrow'  => $term->count . ' articles',
    'title'    => '<span>' . esc_html($term->name) . '</span>',
    'subtitle' => category_description(),
));
get_footer();

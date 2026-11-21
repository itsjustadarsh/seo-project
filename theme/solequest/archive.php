<?php
/**
 * Generic archive (tags, dates, authors) (v2)
 *
 * @package SoleQuest
 */
get_header();
get_template_part('template-parts/post-list', null, array(
    'eyebrow'  => 'Archive',
    'title'    => wp_strip_all_tags(get_the_archive_title()),
    'subtitle' => get_the_archive_description(),
));
get_footer();

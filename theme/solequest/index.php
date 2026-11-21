<?php
/**
 * Blog index (v2)
 *
 * @package SoleQuest
 */
get_header();
get_template_part('template-parts/post-list', null, array(
    'eyebrow'  => wp_count_posts()->publish . ' articles',
    'title'    => 'The <span>journal</span>',
    'subtitle' => 'Buying guides, head-to-heads and training advice — written for Indian runners and lifters.',
));
get_footer();

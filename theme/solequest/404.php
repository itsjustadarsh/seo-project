<?php
/**
 * 404 (v2)
 *
 * @package SoleQuest
 */
get_header(); ?>
<div class="error-404">
    <div class="container container--narrow">
        <span class="error-404__code" aria-hidden="true">404</span>
        <h1 class="error-404__title">Off course</h1>
        <p class="error-404__text">This page took a wrong turn at the last water station. Let's get you back on the route.</p>
        <div class="error-404__actions">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--accent">Home</a>
            <a href="<?php echo esc_url(get_post_type_archive_link('shoe')); ?>" class="btn btn--outline">Browse shoes</a>
            <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>" class="btn btn--outline">Shoe Finder</a>
        </div>
        <div class="error-404__search"><?php get_search_form(); ?></div>
    </div>
</div>
<?php get_footer();

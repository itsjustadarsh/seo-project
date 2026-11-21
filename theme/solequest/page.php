<?php
/**
 * Default page (v2)
 *
 * @package SoleQuest
 */
get_header();
while (have_posts()) : the_post(); ?>
<div class="page-header">
    <div class="container container--narrow">
        <?php solequest_breadcrumbs(); ?>
        <h1 class="page-header__title"><?php the_title(); ?></h1>
        <?php if (has_excerpt()) : ?><p class="page-header__subtitle"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
    </div>
</div>
<div class="container container--narrow page-body">
    <div class="prose" data-reveal><?php the_content(); ?></div>
</div>
<?php endwhile; get_footer();

<?php
/**
 * Search results (v2)
 *
 * @package SoleQuest
 */
get_header();
global $wp_query;
?>
<div class="page-header">
    <div class="container">
        <?php solequest_breadcrumbs(); ?>
        <span class="eyebrow"><?php echo esc_html($wp_query->found_posts); ?> results</span>
        <h1 class="page-header__title">Search: <span><?php echo esc_html(get_search_query()); ?></span></h1>
        <div style="margin-top:24px;max-width:520px"><?php get_search_form(); ?></div>
    </div>
</div>
<div class="container container--narrow page-body">
    <?php if (have_posts()) : ?>
        <div class="search-results" data-stagger=".05">
            <?php while (have_posts()) : the_post(); $is_shoe = get_post_type() === 'shoe'; ?>
            <article <?php post_class('search-result'); ?>>
                <?php if ($is_shoe) : ?><div class="search-result__art"><?php echo solequest_shoe_art(get_the_ID()); ?></div><?php endif; ?>
                <div class="search-result__body">
                    <span class="search-result__type"><?php echo $is_shoe ? 'Shoe review' : 'Article'; ?></span>
                    <h2 class="search-result__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="search-result__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
                </div>
            </article>
            <?php endwhile; ?>
        </div>
        <nav class="pagination"><?php the_posts_pagination(array('mid_size' => 2, 'prev_text' => '←', 'next_text' => '→')); ?></nav>
    <?php else : ?>
        <div class="no-results">
            <h2>No results</h2>
            <p>Try a brand or model name — or let the finder suggest something.</p>
            <div class="no-results__actions">
                <a href="<?php echo esc_url(get_post_type_archive_link('shoe')); ?>" class="btn btn--outline">Browse shoes</a>
                <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>" class="btn btn--accent">Shoe Finder</a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php get_footer();

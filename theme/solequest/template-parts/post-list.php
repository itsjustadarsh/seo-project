<?php
/**
 * Template Part: post listing with category filter pills.
 * $args: 'title', 'subtitle', 'eyebrow'
 *
 * @package SoleQuest
 */
$cats = get_categories(array('hide_empty' => true));
$current = is_category() ? get_queried_object_id() : 0;
$blog_url = get_permalink(get_option('page_for_posts')) ?: home_url('/blog/');
?>
<div class="page-header">
    <div class="container">
        <?php solequest_breadcrumbs(); ?>
        <?php if (!empty($args['eyebrow'])) : ?><span class="eyebrow"><?php echo esc_html($args['eyebrow']); ?></span><?php endif; ?>
        <h1 class="page-header__title"><?php echo wp_kses($args['title'], array('span' => array())); ?></h1>
        <?php if (!empty($args['subtitle'])) : ?><div class="page-header__subtitle"><?php echo wp_kses_post($args['subtitle']); ?></div><?php endif; ?>
        <div class="filter-chips" style="margin-top:28px">
            <a class="chip<?php echo !$current && !is_tag() && !is_search() ? ' is-active' : ''; ?>" href="<?php echo esc_url($blog_url); ?>">All</a>
            <?php foreach ($cats as $c) : ?>
                <a class="chip<?php echo $current === $c->term_id ? ' is-active' : ''; ?>" href="<?php echo esc_url(get_category_link($c)); ?>"><?php echo esc_html($c->name); ?> <span class="chip__count"><?php echo esc_html($c->count); ?></span></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<div class="container page-body">
    <?php if (have_posts()) : ?>
        <div class="post-grid" data-stagger=".06">
            <?php $i = 0; $paged = max(1, get_query_var('paged'));
            while (have_posts()) : the_post(); $i++;
                get_template_part('template-parts/post-card', null, array('index' => $i + ($paged - 1) * get_option('posts_per_page'), 'feature' => $i === 1 && $paged === 1 && !is_search()));
            endwhile; ?>
        </div>
        <nav class="pagination" aria-label="Posts navigation">
            <?php the_posts_pagination(array('mid_size' => 2, 'prev_text' => '←', 'next_text' => '→')); ?>
        </nav>
    <?php else : ?>
        <div class="no-results"><h2>Nothing here yet</h2><p>New guides land every week.</p></div>
    <?php endif; ?>
</div>

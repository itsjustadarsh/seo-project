<?php
/**
 * Single Blog Post (v2)
 *
 * @package SoleQuest
 */

get_header();
while (have_posts()) : the_post();
$cats = get_the_category();
$cat = $cats ? $cats[0] : null;
$author = get_the_author();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?> data-progress-target>
    <div class="page-header" style="margin-bottom:0;border-bottom:0">
        <div class="container container--narrow">
            <?php solequest_breadcrumbs(); ?>
            <header class="single-post__header" style="padding-top:0">
                <div class="single-post__meta" data-reveal>
                    <?php if ($cat) : ?><a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="badge badge--accent"><?php echo esc_html($cat->name); ?></a><?php endif; ?>
                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('j F Y')); ?></time>
                    <span class="dot"></span>
                    <span><?php echo esc_html(solequest_reading_time()); ?> min read</span>
                </div>
                <h1 class="single-post__title" data-reveal style="--d:.05s"><?php the_title(); ?></h1>
                <?php if (has_excerpt()) : ?><p class="single-post__excerpt" data-reveal style="--d:.1s"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
                <div class="single-post__byline" data-reveal style="--d:.15s">
                    <span class="avatar-mark" aria-hidden="true">SQ</span>
                    <span><b>SoleQuest Team</b>Tested on Indian roads · Updated <?php echo esc_html(get_the_modified_date('M Y')); ?></span>
                </div>
            </header>
        </div>
    </div>

    <div class="container container--narrow">
        <?php if (has_post_thumbnail()) : ?><figure class="single-post__hero"><?php the_post_thumbnail('shoe-hero'); ?></figure><?php endif; ?>
        <nav class="toc" data-toc hidden aria-label="On this page"><div class="toc__title">On this page</div></nav>
        <div class="single-post__content prose"><?php the_content(); ?></div>

        <footer class="single-post__footer">
            <?php $tags = get_the_tags(); if ($tags) : ?>
            <div class="single-post__tags">
                <?php foreach ($tags as $tag) : ?><a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="badge">#<?php echo esc_html($tag->name); ?></a><?php endforeach; ?>
            </div>
            <?php endif; ?>
            <div class="single-post__share">
                <span class="single-post__share-label">Share</span>
                <a href="https://wa.me/?text=<?php echo rawurlencode(get_the_title() . ' ' . get_permalink()); ?>" target="_blank" rel="noopener noreferrer" class="single-post__share-link">WhatsApp</a>
                <a href="https://twitter.com/intent/tweet?url=<?php echo rawurlencode(get_permalink()); ?>&amp;text=<?php echo rawurlencode(get_the_title()); ?>" target="_blank" rel="noopener noreferrer" class="single-post__share-link">X</a>
            </div>
        </footer>
        <?php if (comments_open() || get_comments_number()) comments_template(); ?>
    </div>

    <div class="container">
        <div class="finder-cta finder-cta--inline" data-reveal="scale">
            <div>
                <h2 class="finder-cta__title">Find your match</h2>
                <p class="finder-cta__text">Turn this advice into a shortlist: the Shoe Finder scores every shoe in our database against your answers.</p>
                <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>" class="btn btn--accent btn--lg">Start the quiz <span class="arrow">→</span></a>
            </div>
        </div>

        <?php
        $related = new WP_Query(array(
            'post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => array(get_the_ID()),
            'category__in' => wp_get_post_categories(get_the_ID()), 'no_found_rows' => true,
        ));
        if ($related->have_posts()) : ?>
        <section class="related-posts">
            <h2 class="related-posts__title" data-reveal>Keep reading</h2>
            <div class="post-grid" data-stagger=".08">
                <?php $i = 0; while ($related->have_posts()) : $related->the_post(); $i++; get_template_part('template-parts/post-card', null, array('index' => $i)); endwhile; wp_reset_postdata(); ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</article>
<?php endwhile; get_footer(); ?>

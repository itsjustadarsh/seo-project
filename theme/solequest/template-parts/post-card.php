<?php
/**
 * Template Part: Post Card (typographic cover, no image required)
 * $args: 'index' => int, 'feature' => bool
 *
 * @package SoleQuest
 */

$cats = get_the_category();
$cat = $cats ? $cats[0] : null;
$i = isset($args['index']) ? (int) $args['index'] : 0;
$feature = !empty($args['feature']);
?>
<article <?php post_class('post-card' . ($feature ? ' post-card--feature' : '')); ?> data-cat="<?php echo esc_attr($cat ? $cat->slug : ''); ?>">
    <div class="post-card__cover">
        <?php if (has_post_thumbnail()) the_post_thumbnail('shoe-card', array('loading' => 'lazy')); ?>
        <?php if ($cat) : ?><span class="post-card__category"><?php echo esc_html($cat->name); ?></span><?php endif; ?>
        <span class="post-card__num" aria-hidden="true"><?php echo esc_html(str_pad((string) ($i ?: get_the_ID() % 100), 2, '0', STR_PAD_LEFT)); ?></span>
    </div>
    <div class="post-card__body">
        <div class="post-card__meta">
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('j M Y')); ?></time>
            <span><?php echo esc_html(solequest_reading_time()); ?> min read</span>
        </div>
        <h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p class="post-card__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), $feature ? 32 : 20)); ?></p>
        <span class="post-card__more">Read article <span class="arrow">→</span></span>
    </div>
</article>

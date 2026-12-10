<?php
/**
 * Brand archive.
 *
 * @package SoleQuest
 */
get_header();
$term = get_queried_object();
get_template_part('template-parts/shoe-shop', null, array(
    'eyebrow'  => $term->count . ' shoes reviewed',
    'title'    => esc_html($term->name) . ' <span>shoes</span>',
    'subtitle' => $term->description ?: 'All ' . $term->name . ' shoes in the SoleQuest database, compared on the numbers.',
    'locked'   => 'brand:' . $term->slug,
));

// SEO: add crawlable, keyword-rich bottom-of-page content for brand archives.
// GSC shows /brand/brooks/ at 2,904 impressions with 0.14% CTR — more on-page
// text with relevant keywords helps Google understand the page's topical depth.
$dataset = function_exists('solequest_shoes_dataset') ? solequest_shoes_dataset() : array();
$brand_shoes = array_filter($dataset, function ($s) use ($term) {
    return isset($s['brand']) && strtolower($s['brand']) === strtolower($term->name);
});
if ($brand_shoes) :
    $prices = array_filter(wp_list_pluck($brand_shoes, 'price'));
    $ratings = array_filter(wp_list_pluck($brand_shoes, 'rating'));
    $avg_rating = $ratings ? round(array_sum($ratings) / count($ratings), 1) : 0;
    $min_price = $prices ? min($prices) : 0;
    $max_price = $prices ? max($prices) : 0;
?>
<section class="brand-seo-block container container--narrow">
    <h2><?php echo esc_html($term->name); ?> Shoes in India — Overview</h2>
    <p>
        SoleQuest has reviewed <strong><?php echo count($brand_shoes); ?> <?php echo esc_html($term->name); ?> shoes</strong>
        across running, gym, walking, and trail categories.
        <?php if ($min_price && $max_price) : ?>
            Prices range from <strong><?php echo solequest_format_price($min_price); ?></strong> to <strong><?php echo solequest_format_price($max_price); ?></strong> in India.
        <?php endif; ?>
        <?php if ($avg_rating) : ?>
            The average SoleQuest rating is <strong><?php echo $avg_rating; ?>/10</strong>.
        <?php endif; ?>
        Use the filters above to narrow by price, weight, heel drop, or cushioning level, or take our
        <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>">shoe-finder quiz</a> for a personalised recommendation.
    </p>
</section>
<?php endif;

get_footer();

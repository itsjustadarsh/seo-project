<?php
/**
 * Activity archive — shop pre-filtered to one activity.
 *
 * @package SoleQuest
 */
get_header();
$term = get_queried_object();
get_template_part('template-parts/shoe-shop', null, array(
    'eyebrow'  => $term->count . ' shoes reviewed',
    'title'    => 'Best <span>' . esc_html($term->name) . '</span> shoes',
    'subtitle' => $term->description ?: 'Every ' . strtolower($term->name) . ' shoe we have reviewed, with real specs and Indian prices. Narrow it down with the filters.',
    'locked'   => 'activity:' . $term->slug,
));

// SEO: crawlable summary for activity archives.
// GSC shows /shoe-type/running-shoes/ at 1,004 impressions / 0 clicks — unique
// descriptive content helps Google match the page to long-tail queries.
$dataset = function_exists('solequest_shoes_dataset') ? solequest_shoes_dataset() : array();
$activity_shoes = array_filter($dataset, function ($s) use ($term) {
    return isset($s['activities']) && array_key_exists($term->slug, (array) $s['activities']);
});
if ($activity_shoes) :
    $prices = array_filter(wp_list_pluck($activity_shoes, 'price'));
    $ratings = array_filter(wp_list_pluck($activity_shoes, 'rating'));
    $avg_rating = $ratings ? round(array_sum($ratings) / count($ratings), 1) : 0;
    $min_price = $prices ? min($prices) : 0;
    $max_price = $prices ? max($prices) : 0;
    $brands = array_unique(array_filter(wp_list_pluck($activity_shoes, 'brand')));
    sort($brands);
?>
<section class="activity-seo-block container container--narrow">
    <h2>Best <?php echo esc_html($term->name); ?> Shoes in India (<?php echo date('Y'); ?>)</h2>
    <p>
        We've tested <strong><?php echo count($activity_shoes); ?> <?php echo esc_html(strtolower($term->name)); ?> shoes</strong>
        from <?php echo esc_html(implode(', ', array_slice($brands, 0, 6))); echo count($brands) > 6 ? ' and more' : ''; ?>.
        <?php if ($min_price && $max_price) : ?>
            Prices in India start at <strong><?php echo solequest_format_price($min_price); ?></strong> and go up to <strong><?php echo solequest_format_price($max_price); ?></strong>.
        <?php endif; ?>
        <?php if ($avg_rating) : ?>
            Average rating: <strong><?php echo $avg_rating; ?>/10</strong>.
        <?php endif; ?>
        Not sure which is right for you? Our
        <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>">shoe-finder quiz</a>
        scores every shoe in the database against your preferences.
    </p>
</section>
<?php endif;

get_footer();

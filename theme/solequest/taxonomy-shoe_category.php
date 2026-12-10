<?php
/**
 * Shoe type archive.
 *
 * @package SoleQuest
 */
get_header();
$term = get_queried_object();
get_template_part('template-parts/shoe-shop', null, array(
    'eyebrow'  => $term->count . ' shoes reviewed',
    'title'    => '<span>' . esc_html($term->name) . '</span>',
    'subtitle' => $term->description ?: 'Expert reviews and Indian prices for every ' . strtolower($term->name) . ' in the SoleQuest database.',
    'locked'   => 'type:' . $term->slug,
));

// SEO: bottom content for shoe-type archives (/shoe-type/running-shoes/, etc.)
$dataset = function_exists('solequest_shoes_dataset') ? solequest_shoes_dataset() : array();
$type_shoes = array_filter($dataset, function ($s) use ($term) {
    return isset($s['type']) && strtolower($s['type']) === strtolower($term->name);
});
if ($type_shoes) :
    $prices = array_filter(wp_list_pluck($type_shoes, 'price'));
    $min_price = $prices ? min($prices) : 0;
    $max_price = $prices ? max($prices) : 0;
?>
<section class="type-seo-block container container--narrow">
    <h2><?php echo esc_html($term->name); ?> — Buyer's Guide</h2>
    <p>
        Browse <strong><?php echo count($type_shoes); ?> <?php echo esc_html(strtolower($term->name)); ?></strong> reviewed by SoleQuest.
        <?php if ($min_price && $max_price) : ?>
            Indian prices range from <strong><?php echo solequest_format_price($min_price); ?></strong> to <strong><?php echo solequest_format_price($max_price); ?></strong>.
        <?php endif; ?>
        Every review includes comfort scores, weight, heel drop, and where to buy.
        Can't decide? Try the <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>">shoe-finder quiz</a>.
    </p>
</section>
<?php endif;

get_footer();

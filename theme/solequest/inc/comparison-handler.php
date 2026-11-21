<?php
/**
 * Shoe Comparison Handler
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

/**
 * Get comparison data for given shoe slugs
 *
 * @param array $slugs Array of shoe post slugs
 * @return array Array of shoe data for comparison
 */
function solequest_get_comparison_data($slugs) {
    if (empty($slugs)) return array();

    // Limit to 3 shoes
    $slugs = array_slice(array_filter(array_map('sanitize_title', $slugs)), 0, 3);

    $shoes = new WP_Query(array(
        'post_type'      => 'shoe',
        'post_status'    => 'publish',
        'post_name__in'  => $slugs,
        'posts_per_page' => 3,
        'orderby'        => 'post_name__in',
    ));

    $data = array();

    if ($shoes->have_posts()) {
        while ($shoes->have_posts()) {
            $shoes->the_post();
            $id = get_the_ID();

            $data[] = array(
                'id'            => $id,
                'title'         => get_the_title(),
                'slug'          => get_post_field('post_name'),
                'url'           => get_permalink(),
                'image'         => get_the_post_thumbnail_url($id, 'shoe-card'),
                'brand'         => solequest_get_field('shoe_brand_name', $id),
                'price'         => solequest_get_price_range($id),
                'price_min'     => solequest_get_field('shoe_price_min', $id),
                'price_max'     => solequest_get_field('shoe_price_max', $id),
                'rating'        => solequest_get_field('shoe_rating', $id),
                'weight'        => solequest_get_field('shoe_weight', $id),
                'heel_drop'     => solequest_get_field('shoe_heel_drop', $id),
                'stack_height'  => solequest_get_field('shoe_stack_height', $id),
                'cushioning'    => solequest_get_field('shoe_cushioning', $id),
                'support'       => solequest_get_field('shoe_support', $id),
                'surface'       => solequest_get_field('shoe_surface', $id),
                'width'         => solequest_get_field('shoe_width', $id),
                'upper'         => solequest_get_field('shoe_upper_material', $id),
                'midsole'       => solequest_get_field('shoe_midsole', $id),
                'outsole'       => solequest_get_field('shoe_outsole', $id),
                'durability'    => solequest_get_field('shoe_durability', $id),
                'breathability' => solequest_get_field('shoe_breathability', $id),
                'best_for'      => solequest_get_field('shoe_best_for', $id),
                'experience'    => solequest_get_field('shoe_experience', $id),
                'comfort'       => solequest_get_field('shoe_comfort_rating', $id),
                'performance'   => solequest_get_field('shoe_performance_rating', $id),
                'value'         => solequest_get_field('shoe_value_rating', $id),
                'pros'          => solequest_get_pros($id),
                'cons'          => solequest_get_cons($id),
                'verdict'       => solequest_get_field('shoe_verdict', $id),
                'affiliate_links' => solequest_get_affiliate_links($id),
                'activities'    => wp_get_post_terms($id, 'activity', array('fields' => 'names')),
            );
        }
        wp_reset_postdata();
    }

    return $data;
}

/**
 * Get comparison spec rows configuration
 */
function solequest_comparison_specs() {
    return array(
        'price'         => array('label' => 'Price Range', 'format' => 'price'),
        'rating'        => array('label' => 'Overall Rating', 'format' => 'rating'),
        'weight'        => array('label' => 'Weight', 'format' => 'grams'),
        'heel_drop'     => array('label' => 'Heel Drop', 'format' => 'mm'),
        'stack_height'  => array('label' => 'Stack Height', 'format' => 'mm'),
        'cushioning'    => array('label' => 'Cushioning', 'format' => 'text'),
        'support'       => array('label' => 'Support', 'format' => 'text'),
        'surface'       => array('label' => 'Surface', 'format' => 'array'),
        'width'         => array('label' => 'Width', 'format' => 'text'),
        'upper'         => array('label' => 'Upper', 'format' => 'text'),
        'midsole'       => array('label' => 'Midsole', 'format' => 'text'),
        'outsole'       => array('label' => 'Outsole', 'format' => 'text'),
        'durability'    => array('label' => 'Durability', 'format' => 'bar5'),
        'breathability' => array('label' => 'Breathability', 'format' => 'text'),
        'comfort'       => array('label' => 'Comfort', 'format' => 'bar5'),
        'performance'   => array('label' => 'Performance', 'format' => 'bar5'),
        'value'         => array('label' => 'Value', 'format' => 'bar5'),
        'best_for'      => array('label' => 'Best For', 'format' => 'text'),
    );
}

/**
 * Format a comparison cell value
 */
function solequest_format_comparison_value($value, $format) {
    switch ($format) {
        case 'price':
            return esc_html($value);
        case 'rating':
            return $value ? '<strong style="font-family:var(--font-display);font-size:26px">' . esc_html(number_format((float) $value, 1)) . '</strong><span style="color:var(--muted)">/10</span>' : '—';
        case 'grams':
            return $value ? esc_html($value) . 'g' : '—';
        case 'mm':
            return $value ? esc_html($value) . 'mm' : '—';
        case 'array':
            if (is_array($value)) return esc_html(implode(', ', $value));
            return $value ? esc_html($value) : '—';
        case 'bar5':
            if (!$value) return '—';
            $pct = ($value / 5) * 100;
            return '<div class="compare-bar-cell"><div class="bar-rating"><div class="bar-rating__fill" style="width:' . esc_attr($pct) . '%"></div></div><span>' . esc_html($value) . '/5</span></div>';
        default:
            return $value ? esc_html($value) : '—';
    }
}

<?php
/**
 * Helper Functions
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

/**
 * Get a shoe custom field value (works with native meta or ACF)
 */
function solequest_get_field($key, $post_id = null) {
    if (!$post_id) $post_id = get_the_ID();

    // Use ACF if available
    if (function_exists('get_field')) {
        return get_field($key, $post_id);
    }

    return get_post_meta($post_id, $key, true);
}

/**
 * Format price in INR
 */
function solequest_format_price($amount) {
    if (!$amount) return '';
    return '₹' . number_format((float) $amount, 0, '.', ',');
}

/**
 * Get price range display
 */
function solequest_get_price_range($post_id = null) {
    $min = solequest_get_field('shoe_price_min', $post_id);
    $max = solequest_get_field('shoe_price_max', $post_id);

    if ($min && $max && $min !== $max) {
        return solequest_format_price($min) . ' – ' . solequest_format_price($max);
    } elseif ($min) {
        return solequest_format_price($min);
    } elseif ($max) {
        return solequest_format_price($max);
    }
    return '';
}

/**
 * Render star rating display
 */
function solequest_render_rating($rating, $max = 10) {
    if (!$rating) return '';

    $stars_out_of_5 = ($rating / $max) * 5;
    $full_stars = floor($stars_out_of_5);
    $half_star = ($stars_out_of_5 - $full_stars) >= 0.5;
    $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);

    $html = '<span class="rating" aria-label="' . esc_attr($rating . ' out of ' . $max) . '">';
    for ($i = 0; $i < $full_stars; $i++) {
        $html .= '<span class="rating__star rating__star--full">★</span>';
    }
    if ($half_star) {
        $html .= '<span class="rating__star rating__star--half">★</span>';
    }
    for ($i = 0; $i < $empty_stars; $i++) {
        $html .= '<span class="rating__star rating__star--empty">☆</span>';
    }
    $html .= ' <span class="rating__value">' . esc_html($rating) . '</span>';
    $html .= '</span>';

    return $html;
}

/**
 * Render small star rating (1-5 scale)
 */
function solequest_render_small_rating($rating) {
    if (!$rating) return '';
    return solequest_render_rating($rating, 5);
}

/**
 * Get pros as array
 */
function solequest_get_pros($post_id = null) {
    $pros = solequest_get_field('shoe_pros', $post_id);
    if (!$pros) return array();
    return array_filter(array_map('trim', explode("\n", $pros)));
}

/**
 * Get cons as array
 */
function solequest_get_cons($post_id = null) {
    $cons = solequest_get_field('shoe_cons', $post_id);
    if (!$cons) return array();
    return array_filter(array_map('trim', explode("\n", $cons)));
}

/**
 * Get shoe activity terms as links
 */
function solequest_get_activity_badges($post_id = null) {
    if (!$post_id) $post_id = get_the_ID();
    $terms = get_the_terms($post_id, 'activity');
    if (!$terms || is_wp_error($terms)) return '';

    $html = '';
    foreach ($terms as $term) {
        $html .= '<a href="' . esc_url(get_term_link($term)) . '" class="badge badge--activity">';
        $html .= esc_html($term->name);
        $html .= '</a> ';
    }
    return trim($html);
}

/**
 * Get shoe brand name (from taxonomy or custom field)
 */
function solequest_get_brand($post_id = null) {
    if (!$post_id) $post_id = get_the_ID();

    // Try custom field first
    $brand = solequest_get_field('shoe_brand_name', $post_id);
    if ($brand) return $brand;

    // Fall back to taxonomy
    $terms = get_the_terms($post_id, 'brand');
    if ($terms && !is_wp_error($terms)) {
        return $terms[0]->name;
    }
    return '';
}

/**
 * Get estimated reading time for a post
 */
function solequest_reading_time($post_id = null) {
    if (!$post_id) $post_id = get_the_ID();
    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    $minutes = max(1, ceil($word_count / 250));
    return $minutes;
}

/**
 * Get affiliate links for a shoe
 */
function solequest_get_affiliate_links($post_id = null) {
    $links = array();

    $amazon = solequest_get_field('shoe_affiliate_amazon', $post_id);
    if ($amazon) {
        $links[] = array('label' => 'Amazon.in', 'url' => $amazon, 'class' => 'amazon');
    }

    $flipkart = solequest_get_field('shoe_affiliate_flipkart', $post_id);
    if ($flipkart) {
        $links[] = array('label' => 'Flipkart', 'url' => $flipkart, 'class' => 'flipkart');
    }

    $other = solequest_get_field('shoe_affiliate_other', $post_id);
    if ($other) {
        $links[] = array('label' => 'Buy Online', 'url' => $other, 'class' => 'other');
    }

    return $links;
}

/**
 * SVG icon helper
 */
function solequest_icon($name, $size = 20) {
    $path = SOLEQUEST_DIR . '/assets/images/icons/' . $name . '.svg';
    if (file_exists($path)) {
        $svg = file_get_contents($path);
        return '<span class="icon icon--' . esc_attr($size) . '" aria-hidden="true">' . $svg . '</span>';
    }
    return '';
}

/**
 * Truncate text
 */
function solequest_truncate($text, $length = 120) {
    if (strlen($text) <= $length) return $text;
    return rtrim(substr($text, 0, $length)) . '&hellip;';
}

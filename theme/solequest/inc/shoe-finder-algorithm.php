<?php
/**
 * Smart Shoe Finder — Scoring Algorithm
 * PHP-based deterministic scoring. No paid AI APIs.
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

/**
 * Get shoe recommendations based on user answers
 *
 * @param array $answers User quiz answers
 * @return array Scored and sorted shoe recommendations
 */
function solequest_finder_get_recommendations($answers) {
    // Get configurable weights from WordPress options
    $weights = solequest_finder_get_weights();
    $max_results = (int) get_option('solequest_finder_max_results', 6);

    // Query all published shoes
    $shoes = new WP_Query(array(
        'post_type'      => 'shoe',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ));

    $scored = array();

    if ($shoes->have_posts()) {
        while ($shoes->have_posts()) {
            $shoes->the_post();
            $shoe_id = get_the_ID();

            $score = 0;
            $reasons = array();

            // 1. Activity Match
            $activity_score = solequest_finder_score_activity($shoe_id, $answers);
            $score += $activity_score * ($weights['activity'] / 100);
            if ($activity_score > 70) {
                $reasons[] = 'Great match for ' . esc_html($answers['activity'] ?? 'your activity');
            }

            // 2. Budget Match
            $budget_score = solequest_finder_score_budget($shoe_id, $answers);
            $score += $budget_score * ($weights['budget'] / 100);
            if ($budget_score > 70) {
                $reasons[] = 'Within your budget range';
            }

            // 3. Cushioning Match
            $cushion_score = solequest_finder_score_cushioning($shoe_id, $answers);
            $score += $cushion_score * ($weights['cushioning'] / 100);
            if ($cushion_score > 70) {
                $reasons[] = 'Cushioning matches your preference';
            }

            // 4. Experience Match
            $exp_score = solequest_finder_score_experience($shoe_id, $answers);
            $score += $exp_score * ($weights['experience'] / 100);

            // 5. Surface Match
            $surface_score = solequest_finder_score_surface($shoe_id, $answers);
            $score += $surface_score * ($weights['surface'] / 100);
            if ($surface_score > 70) {
                $reasons[] = 'Suitable for your training surface';
            }

            // 6. Width Match
            $width_score = solequest_finder_score_width($shoe_id, $answers);
            $score += $width_score * ($weights['width'] / 100);

            // 7. Support Match
            $support_score = solequest_finder_score_support($shoe_id, $answers);
            $score += $support_score * ($weights['support'] / 100);
            if ($support_score > 70 && isset($answers['support']) && $answers['support'] !== 'Neutral') {
                $reasons[] = 'Provides the support you need';
            }

            // Ensure at least one reason
            if (empty($reasons) && $score > 50) {
                $reasons[] = 'Good overall match for your profile';
            }

            $scored[] = array(
                'id'       => $shoe_id,
                'title'    => get_the_title(),
                'slug'     => get_post_field('post_name'),
                'url'      => get_permalink(),
                'image'    => get_the_post_thumbnail_url($shoe_id, 'shoe-card'),
                'art'      => function_exists('solequest_shoe_art') ? solequest_shoe_art($shoe_id) : '',
                'color'    => function_exists('solequest_brand_colors') ? solequest_brand_colors(solequest_get_field('shoe_brand_name', $shoe_id))[0] : '',
                'brand'    => solequest_get_field('shoe_brand_name', $shoe_id),
                'score'    => round($score),
                'reasons'  => $reasons,
                'price'    => solequest_get_price_range($shoe_id),
                'pros'     => array_slice(solequest_get_pros($shoe_id), 0, 3),
                'cons'     => array_slice(solequest_get_cons($shoe_id), 0, 2),
                'affiliate_links' => solequest_get_affiliate_links($shoe_id),
            );
        }
        wp_reset_postdata();
    }

    // Sort by score descending
    usort($scored, function ($a, $b) {
        return $b['score'] - $a['score'];
    });

    // Return top results
    return array_slice($scored, 0, $max_results);
}

/**
 * Score: Activity Match (0-100)
 */
function solequest_finder_score_activity($shoe_id, $answers) {
    if (empty($answers['activity'])) return 50;

    $shoe_activities = wp_get_post_terms($shoe_id, 'activity', array('fields' => 'names'));
    if (is_wp_error($shoe_activities) || empty($shoe_activities)) return 30;

    $user_activity = strtolower($answers['activity']);

    // Map user selections to taxonomy terms
    $activity_map = array(
        'gym'          => array('gym training', 'gym', 'cross-training', 'weight training'),
        'marathon'     => array('marathon running', 'marathon', 'long distance', 'road running'),
        'sprint'       => array('sprint/track', 'sprint', 'track', 'sprinting'),
        'daily'        => array('daily running', 'daily', 'casual running', 'jogging'),
        'training'     => array('cross-training', 'training', 'gym training', 'hiit'),
    );

    $match_terms = isset($activity_map[$user_activity]) ? $activity_map[$user_activity] : array($user_activity);

    foreach ($shoe_activities as $sa) {
        if (in_array(strtolower($sa), $match_terms, true)) {
            return 100;
        }
    }

    // Partial match for adjacent activities
    return 30;
}

/**
 * Score: Budget Match (0-100)
 */
function solequest_finder_score_budget($shoe_id, $answers) {
    if (empty($answers['budget'])) return 50;

    $price_min = (float) solequest_get_field('shoe_price_min', $shoe_id);
    $price_max = (float) solequest_get_field('shoe_price_max', $shoe_id);
    if (!$price_min && !$price_max) return 50;

    $shoe_avg = ($price_min + $price_max) / 2;

    $budget_ranges = array(
        'under-2000'   => array(0, 2000),
        '2000-4000'    => array(2000, 4000),
        '4000-7000'    => array(4000, 7000),
        '7000-10000'   => array(7000, 10000),
        '10000-15000'  => array(10000, 15000),
        'above-15000'  => array(15000, 999999),
    );

    $budget_key = $answers['budget'];
    if (!isset($budget_ranges[$budget_key])) return 50;

    list($bmin, $bmax) = $budget_ranges[$budget_key];

    if ($shoe_avg >= $bmin && $shoe_avg <= $bmax) return 100;
    if ($price_min >= $bmin && $price_min <= $bmax) return 80;

    // Within one tier above
    $diff = abs($shoe_avg - (($bmin + $bmax) / 2));
    $range = $bmax - $bmin;
    if ($diff < $range) return 50;

    return 10;
}

/**
 * Score: Cushioning Match (0-100)
 */
function solequest_finder_score_cushioning($shoe_id, $answers) {
    if (empty($answers['cushioning'])) return 50;

    $shoe_cushion = strtolower(solequest_get_field('shoe_cushioning', $shoe_id));
    $user_cushion = strtolower($answers['cushioning']);

    $levels = array('minimal' => 1, 'light' => 2, 'moderate' => 3, 'high' => 4, 'maximum' => 5);

    $shoe_level = isset($levels[$shoe_cushion]) ? $levels[$shoe_cushion] : 3;

    $user_map = array('minimal' => 1, 'moderate' => 3, 'maximum' => 5);
    $user_level = isset($user_map[$user_cushion]) ? $user_map[$user_cushion] : 3;

    $diff = abs($shoe_level - $user_level);

    if ($diff === 0) return 100;
    if ($diff === 1) return 70;
    if ($diff === 2) return 40;
    return 10;
}

/**
 * Score: Experience Match (0-100)
 */
function solequest_finder_score_experience($shoe_id, $answers) {
    if (empty($answers['experience'])) return 50;

    $shoe_exp = solequest_get_field('shoe_experience', $shoe_id);
    if (!is_array($shoe_exp)) $shoe_exp = array($shoe_exp);
    $shoe_exp = array_map('strtolower', $shoe_exp);

    $user_exp = strtolower($answers['experience']);

    if (in_array($user_exp, $shoe_exp, true)) return 100;

    // Adjacent levels
    $levels = array('beginner' => 1, 'intermediate' => 2, 'advanced' => 3);
    $user_level = isset($levels[$user_exp]) ? $levels[$user_exp] : 2;

    foreach ($shoe_exp as $se) {
        $shoe_level = isset($levels[$se]) ? $levels[$se] : 2;
        if (abs($user_level - $shoe_level) <= 1) return 60;
    }

    return 20;
}

/**
 * Score: Surface Match (0-100)
 */
function solequest_finder_score_surface($shoe_id, $answers) {
    if (empty($answers['surface'])) return 50;

    $shoe_surfaces = solequest_get_field('shoe_surface', $shoe_id);
    if (!is_array($shoe_surfaces)) $shoe_surfaces = array($shoe_surfaces);
    $shoe_surfaces = array_map('strtolower', array_filter($shoe_surfaces));

    $user_surfaces = is_array($answers['surface']) ? $answers['surface'] : array($answers['surface']);
    $user_surfaces = array_map('strtolower', $user_surfaces);

    if (empty($shoe_surfaces)) return 50;

    $overlap = count(array_intersect($shoe_surfaces, $user_surfaces));
    $total = count($user_surfaces);

    if ($total === 0) return 50;
    return min(100, round(($overlap / $total) * 100));
}

/**
 * Score: Width Match (0-100)
 */
function solequest_finder_score_width($shoe_id, $answers) {
    if (empty($answers['width']) || $answers['width'] === 'not-sure') return 80;

    $shoe_width = strtolower(solequest_get_field('shoe_width', $shoe_id));
    $user_width = strtolower($answers['width']);

    if (!$shoe_width) return 60;
    if ($shoe_width === $user_width) return 100;

    $widths = array('narrow' => 1, 'standard' => 2, 'wide' => 3, 'extra wide' => 4);
    $sw = isset($widths[$shoe_width]) ? $widths[$shoe_width] : 2;
    $uw = isset($widths[$user_width]) ? $widths[$user_width] : 2;

    $diff = abs($sw - $uw);
    if ($diff === 1) return 60;
    return 20;
}

/**
 * Score: Support Match (0-100)
 */
function solequest_finder_score_support($shoe_id, $answers) {
    if (empty($answers['support']) || $answers['support'] === 'not-sure') return 80;

    $shoe_support = strtolower(solequest_get_field('shoe_support', $shoe_id));
    $user_support = str_replace('-', ' ', strtolower($answers['support']));

    if (!$shoe_support) return 50;
    if ($shoe_support === $user_support) return 100;

    $levels = array('neutral' => 1, 'stability' => 2, 'motion control' => 3);
    $ss = isset($levels[$shoe_support]) ? $levels[$shoe_support] : 1;
    $us = isset($levels[$user_support]) ? $levels[$user_support] : 1;

    $diff = abs($ss - $us);
    if ($diff === 1) return 60;
    return 20;
}

/**
 * Get scoring weights from WordPress options (configurable via admin)
 */
function solequest_finder_get_weights() {
    $defaults = array(
        'activity'   => 30,
        'budget'     => 20,
        'cushioning' => 15,
        'experience' => 10,
        'surface'    => 10,
        'width'      => 8,
        'support'    => 7,
    );

    $saved = get_option('solequest_finder_weights', array());
    $weights = wp_parse_args($saved, $defaults);

    // Normalize to 100%
    $total = array_sum($weights);
    if ($total > 0 && $total !== 100) {
        foreach ($weights as $key => $val) {
            $weights[$key] = round(($val / $total) * 100);
        }
    }

    return $weights;
}

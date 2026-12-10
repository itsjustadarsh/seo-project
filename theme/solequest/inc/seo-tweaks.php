<?php
/**
 * SEO / performance tweaks
 *
 * Covers locale targeting, head cleanup, Open Graph refinements, and
 * Rank Math title/description overrides for taxonomy archives so that
 * high-impression pages (brand, activity, shoe_category) have keyword-rich
 * titles and descriptions even when no Rank Math per-term meta is set.
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

/** Target India: <html lang="en-IN"> and og:locale en_IN. */
add_filter('language_attributes', function ($output) {
    return str_replace(array('lang="en-US"', 'lang="en"'), 'lang="en-IN"', $output);
});
add_filter('rank_math/opengraph/facebook/og_locale', function () { return 'en_IN'; });

/** Lighter <head>: drop legacy / unused output. */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wp_shortlink_wp_head');
add_filter('emoji_svg_url', '__return_false');

/** No block-library CSS on templates that never render core blocks' styles we rely on. */
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('classic-theme-styles');
    wp_dequeue_style('global-styles');
}, 100);

/** Shoe pages: richer Open Graph type. */
add_filter('rank_math/opengraph/type', function ($type) {
    return is_singular('shoe') ? 'product' : $type;
});

/* ───────────────────────────────────────────────────────────
 * Taxonomy archive titles (Rank Math filter)
 *
 * GSC shows high impressions for queries like "brooks shoes",
 * "running shoes", "decathlon shoes" etc. — but the default
 * archive titles are generic. Override them so they include
 * the keywords searchers actually use + a price/India signal.
 * ─────────────────────────────────────────────────────────── */
add_filter('rank_math/frontend/title', function ($title) {
    if (is_tax('brand')) {
        $term = get_queried_object();
        if ($term && !get_term_meta($term->term_id, 'rank_math_title', true)) {
            return $term->name . ' Shoes India – Price, Reviews & Ratings | SoleQuest';
        }
    }
    if (is_tax('activity')) {
        $term = get_queried_object();
        if ($term && !get_term_meta($term->term_id, 'rank_math_title', true)) {
            $map = array(
                'running'  => 'Best Running Shoes in India 2026 – Reviews & Prices | SoleQuest',
                'gym'      => 'Best Gym & Training Shoes in India 2026 – Reviews | SoleQuest',
                'walking'  => 'Best Walking Shoes in India 2026 – Comfort Tested | SoleQuest',
                'marathon' => 'Best Marathon Racing Shoes in India 2026 | SoleQuest',
                'sprint'   => 'Best Sprint Spikes in India 2026 – Track Tested | SoleQuest',
                'trail'    => 'Best Trail Running Shoes in India 2026 | SoleQuest',
            );
            $slug = $term->slug;
            return isset($map[$slug]) ? $map[$slug] : ucfirst($term->name) . ' Shoes – Reviews & Prices | SoleQuest';
        }
    }
    if (is_tax('shoe_category')) {
        $term = get_queried_object();
        if ($term && !get_term_meta($term->term_id, 'rank_math_title', true)) {
            return $term->name . ' – Expert Reviews & Prices in India | SoleQuest';
        }
    }
    if (is_post_type_archive('shoe')) {
        return 'All Athletic Shoes – Reviews, Prices & Ratings in India | SoleQuest';
    }
    return $title;
});

/* ───────────────────────────────────────────────────────────
 * Taxonomy archive meta descriptions
 *
 * Auto-generate descriptions for taxonomy archives that
 * don't have a hand-written Rank Math description, so SERP
 * snippets are keyword-rich instead of blank/auto-excerpt.
 * ─────────────────────────────────────────────────────────── */
add_filter('rank_math/frontend/description', function ($desc) {
    if ($desc) return $desc; // Rank Math already has one

    if (is_tax('brand')) {
        $term = get_queried_object();
        if ($term) {
            $count = $term->count;
            return 'Compare ' . $count . ' ' . $term->name . ' shoes with expert reviews, specs, prices in INR, and ratings on SoleQuest. Find the best ' . $term->name . ' shoe for you.';
        }
    }
    if (is_tax('activity')) {
        $term = get_queried_object();
        if ($term) {
            $count = $term->count;
            return 'Browse ' . $count . ' top-rated ' . strtolower($term->name) . ' shoes available in India. Expert reviews, price comparisons, and our shoe-finder quiz on SoleQuest.';
        }
    }
    if (is_tax('shoe_category')) {
        $term = get_queried_object();
        if ($term) {
            return 'Explore ' . $term->name . ' options with detailed reviews, comfort ratings, and Indian prices on SoleQuest.';
        }
    }
    if (is_post_type_archive('shoe')) {
        return 'Browse every athletic shoe reviewed by SoleQuest – running, gym, walking, marathon & trail. Specs, prices in INR, ratings, and a smart shoe-finder quiz.';
    }
    return $desc;
});

<?php
/**
 * Structured Data (JSON-LD)
 * - Shoe pages: Product + editorial Review (pros/cons as positiveNotes/negativeNotes), specs, offers
 * - Shoe archives: ItemList of the shoes shown
 * Article / WebSite / Organization / BreadcrumbList come from Rank Math.
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_output_structured_data() {
    if (is_singular('shoe')) {
        solequest_print_jsonld(solequest_product_schema());
    } elseif (is_post_type_archive('shoe') || is_tax(array('activity', 'brand', 'shoe_category'))) {
        solequest_print_jsonld(solequest_itemlist_schema());
    }
}
add_action('wp_head', 'solequest_output_structured_data', 30);

function solequest_print_jsonld($schema) {
    if (!$schema) return;
    echo "\n<script type=\"application/ld+json\">" . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

/** Best image for a shoe: featured image, else generated share card. */
function solequest_shoe_image_url($post_id) {
    $img = get_the_post_thumbnail_url($post_id, 'shoe-hero');
    if (!$img) $img = get_post_meta($post_id, 'rank_math_facebook_image', true);
    return $img ?: '';
}

function solequest_list_schema($items) {
    $out = array('@type' => 'ItemList', 'itemListElement' => array());
    foreach (array_values($items) as $i => $txt) {
        $out['itemListElement'][] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $txt);
    }
    return $out;
}

function solequest_product_schema() {
    $post_id = get_the_ID();
    $s = function_exists('solequest_shoe') ? solequest_shoe($post_id) : null;
    if (!$s) return null;

    $url = get_permalink($post_id);
    $schema = array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        '@id'         => $url . '#product',
        'name'        => $s['title'],
        'description' => wp_strip_all_tags(get_the_excerpt($post_id)),
        'url'         => $url,
        'category'    => $s['type'] ?: 'Athletic Shoes',
    );
    if ($s['brand']) $schema['brand'] = array('@type' => 'Brand', 'name' => $s['brand']);
    if ($s['model']) $schema['model'] = $s['model'];
    $img = solequest_shoe_image_url($post_id);
    if ($img) $schema['image'] = $img;

    $props = array(
        'Weight'       => $s['weight'] ? array($s['weight'], 'GRM') : null,
        'Heel drop'    => $s['drop'] !== '' ? array($s['drop'], 'MMT') : null,
        'Stack height' => $s['stack'] ? array($s['stack'], 'MMT') : null,
        'Cushioning'   => $s['cushioning'] ?: null,
        'Support'      => $s['support'] ?: null,
        'Width'        => $s['width'] ?: null,
        'Midsole'      => $s['midsole'] ?: null,
    );
    foreach ($props as $name => $v) {
        if ($v === null) continue;
        $p = array('@type' => 'PropertyValue', 'name' => $name);
        if (is_array($v)) { $p['value'] = $v[0]; $p['unitCode'] = $v[1]; } else { $p['value'] = $v; }
        $schema['additionalProperty'][] = $p;
    }

    if ($s['rating']) {
        $review = array(
            '@type'         => 'Review',
            'name'          => $s['title'] . ' review',
            'reviewRating'  => array('@type' => 'Rating', 'ratingValue' => $s['rating'], 'bestRating' => 10, 'worstRating' => 0),
            'author'        => array('@type' => 'Organization', 'name' => 'SoleQuest', 'url' => home_url('/')),
            'publisher'     => array('@type' => 'Organization', 'name' => 'SoleQuest'),
            'datePublished' => get_the_date('c', $post_id),
            'dateModified'  => get_the_modified_date('c', $post_id),
        );
        $verdict = solequest_get_field('shoe_verdict', $post_id);
        if ($verdict) $review['reviewBody'] = $verdict;
        $pros = solequest_get_pros($post_id);
        $cons = solequest_get_cons($post_id);
        if ($pros) $review['positiveNotes'] = solequest_list_schema($pros);
        if ($cons) $review['negativeNotes'] = solequest_list_schema($cons);
        $schema['review'] = $review;
    }

    if ($s['price_min'] || $s['price_max']) {
        $links = solequest_get_affiliate_links($post_id);
        $schema['offers'] = array(
            '@type'         => 'AggregateOffer',
            'priceCurrency' => 'INR',
            'lowPrice'      => $s['price_min'] ?: $s['price_max'],
            'highPrice'     => $s['price_max'] ?: $s['price_min'],
            'offerCount'    => max(1, count($links)),
            'availability'  => 'https://schema.org/InStock',
            'url'           => $url,
        );
    }

    $similar = function_exists('solequest_similar_shoes') ? solequest_similar_shoes($post_id, 3) : array();
    foreach ($similar as $sim) {
        $schema['isSimilarTo'][] = array('@type' => 'Product', 'name' => $sim['shoe']['title'], 'url' => $sim['shoe']['url']);
    }
    return $schema;
}

function solequest_itemlist_schema() {
    global $wp_query;
    if (empty($wp_query->posts)) return null;
    $items = array();
    $i = 0;
    foreach ($wp_query->posts as $p) {
        $items[] = array('@type' => 'ListItem', 'position' => ++$i, 'url' => get_permalink($p), 'name' => get_the_title($p));
        if ($i >= 60) break;
    }
    return array(
        '@context'        => 'https://schema.org',
        '@type'           => 'ItemList',
        'name'            => wp_strip_all_tags(is_tax() ? single_term_title('', false) . ' shoes' : 'All shoes'),
        'numberOfItems'   => count($items),
        'itemListElement' => $items,
    );
}

/**
 * Legacy / guessed URLs → canonical homes (301). Keeps old links and typed URLs from 404ing.
 */
function solequest_legacy_redirects() {
    if (!is_404()) return;
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $cat_map = array('reviews' => 'reviews', 'guides' => 'guides', 'buying-guides' => 'guides', 'running-tips' => 'running-tips', 'tips' => 'running-tips', 'gym-training' => 'gym-training');
    if (isset($cat_map[$path])) {
        $t = get_term_by('slug', $cat_map[$path], 'category');
        if ($t) { wp_safe_redirect(get_term_link($t), 301); exit; }
    }
    if (in_array($path, array('shoe', 'all-shoes', 'catalog', 'catalogue'), true)) { wp_safe_redirect(get_post_type_archive_link('shoe'), 301); exit; }
    if (in_array($path, array('quiz', 'finder', 'find-my-shoe'), true)) { wp_safe_redirect(home_url('/shoe-finder/'), 301); exit; }
    if (preg_match('#^shoe/([a-z0-9-]+)$#', $path, $m)) {
        $p = get_page_by_path($m[1], OBJECT, 'shoe');
        if ($p) { wp_safe_redirect(get_permalink($p), 301); exit; }
    }
    if (preg_match('#^([a-z0-9-]+)$#', $path, $m)) {
        // a bare post slug typed without /blog/
        $p = get_page_by_path($m[1], OBJECT, 'post');
        if (!$p) $p = get_page_by_path($m[1], OBJECT, 'shoe');
        if ($p && $p->post_status === 'publish') { wp_safe_redirect(get_permalink($p), 301); exit; }
    }
}
add_action('template_redirect', 'solequest_legacy_redirects', 1);

/** Rank Math: use the shoe share card as og:image when there is no featured image. */
add_filter('rank_math/opengraph/facebook/image', function ($img) {
    if (!$img && is_singular('shoe')) {
        $alt = get_post_meta(get_the_ID(), 'rank_math_facebook_image', true);
        if ($alt) return $alt;
    }
    return $img;
});

/** Rank Math breadcrumbs: put "Shoes" archive before shoe singles/terms. */
add_filter('rank_math/frontend/breadcrumb/items', function ($crumbs) {
    if ((is_singular('shoe') || is_tax(array('activity', 'brand', 'shoe_category'))) && count($crumbs) >= 2) {
        $archive = array('Shoes', get_post_type_archive_link('shoe'));
        $has = false;
        foreach ($crumbs as $c) { if (isset($c[1]) && untrailingslashit($c[1]) === untrailingslashit($archive[1])) $has = true; }
        if (!$has) array_splice($crumbs, 1, 0, array($archive));
    }
    return $crumbs;
});

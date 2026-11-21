<?php
/**
 * SoleQuest SEO setup (idempotent).
 *   sudo -u www-data wp --path=/var/www/html eval-file /tmp/seo-setup.php
 *
 * - Rank Math: organisation knowledge graph, breadcrumbs, title/description templates,
 *   default OG image, noindex rules, author archive off, shoe rich snippet handed to theme
 * - Unique copy for every activity / brand / shoe type / category archive
 * - Author display name, sitemap cache flush
 */
if (!defined('ABSPATH')) exit('Run through WP-CLI.');

$og_image = getenv('SQ_OG_IMAGE') ?: '';
$og_image_id = (int) (getenv('SQ_OG_IMAGE_ID') ?: 0);
$logo = getenv('SQ_LOGO') ?: '';
$logo_id = (int) (getenv('SQ_LOGO_ID') ?: 0);

/* ---------- Rank Math: general ---------- */
$g = get_option('rank-math-options-general', array());
$g = array_merge($g, array(
    'breadcrumbs'               => 'on',
    'breadcrumbs_separator'     => '/',
    'breadcrumbs_home'          => 'on',
    'breadcrumbs_home_label'    => 'Home',
    'breadcrumbs_blog_page'     => 'on',
    'breadcrumbs_archive_format'=> '%s',
    'breadcrumbs_search_format' => 'Search: %s',
    'breadcrumbs_404_label'     => 'Page not found',
    'strip_category_base'       => 'off',
    'attachment_redirect_urls'  => 'on',
    'attachment_redirect_default' => home_url('/'),
    'nofollow_external_links'   => 'off',
    'new_window_external_links' => 'on',
));
update_option('rank-math-options-general', $g);

/* ---------- Rank Math: titles & meta ---------- */
$t = get_option('rank-math-options-titles', array());
$t = array_merge($t, array(
    'title_separator'            => '–',
    'knowledgegraph_type'        => 'company',
    'knowledgegraph_name'        => 'SoleQuest',
    'website_name'               => 'SoleQuest',
    'website_alternate_name'     => 'SoleQuest India',
    'organization_description'   => 'Independent, data-driven reviews and comparisons of running, gym and sprint shoes for Indian athletes.',
    'url'                        => home_url('/'),
    'social_url_facebook'        => '',
    'twitter_author_names'       => 'solequest_in',
    'homepage_title'             => 'SoleQuest – Best Running & Gym Shoes in India (%currentyear% Reviews)',
    'homepage_description'       => 'Compare 50+ running, gym and sprint shoes on real specs and Indian prices. Data-driven reviews, live rankings and a free 60-second shoe finder quiz.',
    'homepage_custom_robots'     => 'off',
    'disable_author_archives'    => 'on',
    'disable_date_archives'      => 'on',
    'noindex_search'             => 'on',
    'noindex_archive_subpages'   => 'on',
    'noindex_empty_taxonomies'   => 'on',
    'noindex_password_protected' => 'on',

    'pt_post_title'              => '%title% %sep% %sitename%',
    'pt_post_description'        => '%excerpt%',
    'pt_post_default_rich_snippet' => 'article',
    'pt_post_default_article_type' => 'BlogPosting',

    'pt_page_title'              => '%title% %sep% %sitename%',

    // Shoe schema is produced by the theme (Product + editorial Review with pros/cons)
    'pt_shoe_title'              => '%title% Review: Price in India, Specs & Verdict',
    'pt_shoe_description'        => '%excerpt%',
    'pt_shoe_default_rich_snippet' => 'off',
    'pt_shoe_archive_title'      => 'All Running, Gym & Sprint Shoes Compared (%currentyear%) %sep% %sitename%',
    'pt_shoe_archive_description'=> 'Browse and filter every shoe we have reviewed by price, weight, heel drop, cushioning and support. Real specs and Indian street prices.',

    'tax_activity_title'         => 'Best %term% Shoes in India (%currentyear%) %sep% %sitename%',
    'tax_activity_description'   => '%term_description%',
    'tax_brand_title'            => '%term% Shoes: Reviews & Prices in India (%currentyear%) %sep% %sitename%',
    'tax_brand_description'      => '%term_description%',
    'tax_shoe_category_title'    => 'Best %term% in India (%currentyear%) %sep% %sitename%',
    'tax_shoe_category_description' => '%term_description%',
    'tax_category_title'         => '%term% – Shoe Guides & Advice %sep% %sitename%',
    'tax_category_description'   => '%term_description%',
    'tax_post_tag_robots'        => array('noindex', 'follow'),
    'tax_post_tag_custom_robots' => 'on',
    'twitter_card_type'          => 'summary_large_image',
));
if ($og_image) { $t['open_graph_image'] = $og_image; $t['open_graph_image_id'] = $og_image_id; }
if ($logo)     { $t['knowledgegraph_logo'] = $logo; $t['knowledgegraph_logo_id'] = $logo_id; }
update_option('rank-math-options-titles', $t);

/* ---------- Rank Math: sitemap ---------- */
$s = get_option('rank-math-options-sitemap', array());
$s = array_merge($s, array(
    'items_per_page'        => 200,
    'include_images'        => 'on',
    'authors_sitemap'       => 'off',
    'pt_post_sitemap'       => 'on',
    'pt_page_sitemap'       => 'on',
    'pt_shoe_sitemap'       => 'on',
    'pt_product_sitemap'    => 'off',
    'pt_attachment_sitemap' => 'off',
    'tax_category_sitemap'  => 'on',
    'tax_post_tag_sitemap'  => 'off',
    'tax_activity_sitemap'  => 'on',
    'tax_brand_sitemap'     => 'on',
    'tax_shoe_category_sitemap' => 'on',
    'exclude_posts'         => '',
));
update_option('rank-math-options-sitemap', $s);
WP_CLI::log('Rank Math options updated.');

/* ---------- Unique archive copy ---------- */
$copy = array(
    'activity' => array(
        'gym'           => 'The best gym and weight-training shoes in India: flat, stable platforms that keep you planted for squats, deadlifts and HIIT. We compare heel drop, stack height, lateral stability and price so you lift on a base that does not squash under the bar.',
        'marathon'      => 'The best marathon and long-distance running shoes available in India, from cushioned training workhorses to carbon-plated race-day super shoes. Compare weight, stack height, energy return and durability to build the right shoe for 21K and 42K training blocks.',
        'sprint'        => 'The best sprint spikes and track shoes for 100m–400m in India. We compare plate stiffness, weight, pin configuration and price so school, club and competitive sprinters can pick the right spike for synthetic or cinder tracks.',
        'daily-running' => 'The best daily running shoes in India for everyday kilometres: comfortable, durable trainers for easy runs, jogging and half-marathon training. Filter by cushioning, heel drop, support and budget to find a shoe that suits Indian roads and weather.',
        'training'      => 'The best cross-training shoes in India for CrossFit, circuits and mixed workouts. These shoes balance stability for lifting with enough flexibility and cushioning for short runs, box jumps and agility work.',
    ),
    'shoe_category' => array(
        'running-shoes'  => 'Every road running shoe we have reviewed, from budget beginner trainers under ₹5,000 to elite carbon racers. Compare weight, stack, drop, cushioning and Indian prices side by side.',
        'training-shoes' => 'Gym and cross-training shoes built for lifting, HIIT and functional fitness. Low, stable platforms with tough uppers and grippy outsoles for gym floors.',
        'sprint-spikes'  => 'Track spikes for sprinters, from affordable entry-level pairs to carbon-plated championship spikes. Light, stiff and built for 60m to 400m.',
        'walking-shoes'  => 'Soft, supportive shoes for walking, standing all day and easy jogs. Maximum comfort, wide fits and good value.',
        'trail-shoes'    => 'Trail running shoes with aggressive lugs and protective uppers for Western Ghats trails, Himalayan treks and muddy monsoon runs.',
    ),
    'category' => array(
        'reviews'      => 'In-depth shoe reviews and head-to-head comparisons, tested against Indian roads, tracks and prices.',
        'guides'       => 'Budget-wise and activity-wise buying guides that tell you exactly which shoe to buy, with verified Indian prices.',
        'running-tips' => 'Practical running advice on gait, heel drop, injury prevention, shoe rotation and shoe care.',
        'gym-training' => 'Footwear and technique advice for lifting, CrossFit and HIIT — what to wear under the bar and why.',
    ),
);
$brand_copy = array(
    'nike'         => 'Nike running and training shoes reviewed for Indian runners — from the everyday Pegasus and Vomero to the Vaporfly and Alphafly super shoes and the Metcon gym range. Compare ZoomX, ReactX and Cushlon models on weight, stack and price.',
    'adidas'       => 'Adidas running, training and track shoes reviewed for India — Adizero racers, Boston and Adios Pro, Ultraboost and Supernova trainers, Dropset gym shoes and Prime SP spikes. Compare Lightstrike and Boost models on real specs.',
    'asics'        => 'ASICS running shoes reviewed for Indian runners — Novablast, Gel-Nimbus, Gel-Cumulus, Superblast, Gel-Kayano and GT-2000. Compare FF Blast foams, stability options and durability at Indian prices.',
    'puma'         => 'Puma running and sprint shoes reviewed for India — Velocity, Deviate and MagMax Nitro trainers, evoSPEED spikes and Softride everyday shoes. Some of the best value Nitro-foam shoes on the market.',
    'new-balance'  => 'New Balance running shoes reviewed for India — Fresh Foam X 1080 and 880, FuelCell Rebel and SC Elite. Strong options for wide feet and PEBA-foam speed.',
    'reebok'       => 'Reebok training and running shoes reviewed for India — the Nano CrossFit range and Floatride Energy trainers. Tough, stable and great value.',
    'skechers'     => 'Skechers performance running and walking shoes reviewed for India — GOrun Razor and Max Cushioning. Underrated, light and often excellent value.',
    'decathlon'    => 'Decathlon Kalenji and Kiprun running shoes reviewed for India — the best value entry point into running, with easy in-store trials and returns.',
    'brooks'       => 'Brooks running shoes reviewed for India — Ghost, Glycerin and Adrenaline GTS. Smooth, durable trainers with excellent wide and stability options.',
    'hoka'         => 'Hoka running shoes reviewed for India — Clifton, Bondi, Mach and Speedgoat. Max-cushion, rockered rides for road and trail.',
    'saucony'      => 'Saucony running shoes reviewed for India — Endorphin Speed and Ride. Fast PWRRUN PB trainers and dependable daily shoes.',
    'on'           => 'On running shoes reviewed for India — the Cloudmonster and CloudTec range. Distinctive rolling rides with a premium price.',
    'under-armour' => 'Under Armour training shoes reviewed for India — the TriBase Reign range for lifting and functional fitness.',
);
$copy['brand'] = $brand_copy;

foreach ($copy as $tax => $terms) {
    foreach ($terms as $slug => $desc) {
        $term = get_term_by('slug', $slug, $tax);
        if (!$term) { WP_CLI::warning("Missing $tax/$slug"); continue; }
        wp_update_term($term->term_id, $tax, array('description' => $desc));
        update_term_meta($term->term_id, 'rank_math_description', wp_trim_words($desc, 26, ''));
    }
}
WP_CLI::log('Archive descriptions written.');

/* ---------- Pages: meta for those missing ---------- */
$page_seo = array(
    'compare'     => array('Compare Running & Gym Shoes Side by Side – Specs & Prices', 'Compare up to three shoes on weight, heel drop, stack height, cushioning, price and our ratings. The best value in each row is highlighted.'),
    'shoe-finder' => array('Shoe Finder Quiz – Find Your Perfect Running or Gym Shoe in 60 Seconds', 'Answer 8 quick questions and our scoring engine ranks every shoe in our database for your activity, budget, foot width and support needs.'),
    'blog'        => array('Shoe Buying Guides, Reviews & Running Tips – SoleQuest Journal', 'Buying guides, head-to-head comparisons and training advice written for Indian runners and lifters.'),
    'about'       => array('About SoleQuest – Independent, Data-Driven Shoe Reviews for India', 'Who we are, how we test and rate athletic shoes, and why our recommendations stay independent.'),
    'contact'     => array('Contact SoleQuest', 'Get in touch with the SoleQuest team for review requests, corrections or partnerships.'),
);
foreach ($page_seo as $slug => $m) {
    $p = get_page_by_path($slug);
    if (!$p) continue;
    update_post_meta($p->ID, 'rank_math_title', $m[0]);
    update_post_meta($p->ID, 'rank_math_description', $m[1]);
}
// Utility pages shouldn't compete in search
foreach (array('compare') as $slug) {
    $p = get_page_by_path($slug);
    if ($p) update_post_meta($p->ID, 'rank_math_robots', array('index', 'follow'));
}

/* ---------- Author shown in Article schema ---------- */
$admin = get_user_by('id', 1);
if ($admin) {
    wp_update_user(array('ID' => 1, 'display_name' => 'SoleQuest Team', 'nickname' => 'SoleQuest Team', 'first_name' => 'SoleQuest', 'last_name' => 'Team',
        'description' => 'The SoleQuest team — Adarsh, Abhijeet and Parth — run, lift and review athletic shoes for Indian conditions.'));
}
foreach (get_posts(array('post_type' => array('post', 'page', 'shoe'), 'numberposts' => -1, 'post_status' => 'any', 'fields' => 'ids')) as $pid) {
    if ((int) get_post_field('post_author', $pid) === 0) wp_update_post(array('ID' => $pid, 'post_author' => 1));
}

/* ---------- Misc ---------- */
update_option('blog_public', 1);
update_option('default_ping_status', 'closed');
if ($logo_id) update_option('site_icon', $logo_id);

// Flush Rank Math sitemap cache
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_rank\\_math\\_sitemap%' OR option_name LIKE '\\_transient\\_timeout\\_rank\\_math\\_sitemap%'");
if (class_exists('\\RankMath\\Sitemap\\Cache')) { \RankMath\Sitemap\Cache::invalidate_storage(); }
$cache_dir = wp_upload_dir()['basedir'] . '/rank-math';
if (is_dir($cache_dir)) { foreach (glob($cache_dir . '/*.xml') ?: array() as $f) @unlink($f); }
flush_rewrite_rules(false);

WP_CLI::success('SEO setup complete.');

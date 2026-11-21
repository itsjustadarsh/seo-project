<?php
/**
 * SoleQuest demo content seeder. Run with:
 *   sudo -u www-data wp eval-file /tmp/seed-shoes.php --path=/var/www/html
 */

if (!defined('ABSPATH')) {
    exit('Run this through WP-CLI eval-file.');
}

$activities = array(
    'gym'           => 'Gym Training',
    'marathon'      => 'Marathon Running',
    'sprint'        => 'Sprint/Track',
    'daily-running' => 'Daily Running',
    'training'      => 'Cross-Training',
);
$brands = array('Nike', 'Adidas', 'ASICS', 'Puma', 'New Balance', 'Reebok', 'Skechers', 'Kalenji');
$types  = array('Running Shoes', 'Training Shoes', 'Sprint Spikes', 'Walking Shoes', 'Trail Shoes');

foreach ($activities as $slug => $name) {
    if (!term_exists($slug, 'activity')) {
        wp_insert_term($name, 'activity', array('slug' => $slug));
    }
}
foreach ($brands as $name) {
    if (!term_exists($name, 'brand')) {
        wp_insert_term($name, 'brand');
    }
}
foreach ($types as $name) {
    if (!term_exists($name, 'shoe_category')) {
        wp_insert_term($name, 'shoe_category');
    }
}
WP_CLI::log('Taxonomy terms ready.');

$shoes = array(
    array(
        'title' => 'Nike Pegasus 41',
        'slug'  => 'nike-pegasus-41',
        'excerpt' => 'Nike\'s do-everything daily trainer, now with ReactX foam and a roomier forefoot.',
        'activity' => array('daily-running', 'marathon'),
        'brand' => 'Nike', 'type' => 'Running Shoes',
        'meta' => array(
            'shoe_brand_name' => 'Nike', 'shoe_model_name' => 'Pegasus 41',
            'shoe_price_min' => 10995, 'shoe_price_max' => 12995,
            'shoe_weight' => 289, 'shoe_heel_drop' => 10, 'shoe_stack_height' => 37,
            'shoe_cushioning' => 'Moderate', 'shoe_upper_material' => 'Engineered mesh',
            'shoe_midsole' => 'ReactX foam', 'shoe_outsole' => 'Waffle rubber',
            'shoe_surface' => array('Road', 'Treadmill'), 'shoe_width' => 'Standard',
            'shoe_support' => 'Neutral', 'shoe_arch' => 'Medium',
            'shoe_durability' => 4, 'shoe_breathability' => 'High',
            'shoe_best_for' => 'Daily road mileage, tempo runs and half marathon training.',
            'shoe_experience' => array('Beginner', 'Intermediate', 'Advanced'),
            'shoe_pros' => "Genuinely versatile across paces\nReactX foam feels livelier than old React\nWide availability in India\nDurable waffle outsole",
            'shoe_cons' => "Heavier than rivals at this price\nUpper runs warm in peak summer\nNot a dedicated race shoe",
            'shoe_rating' => 8.6, 'shoe_comfort_rating' => 4, 'shoe_performance_rating' => 4, 'shoe_value_rating' => 4,
            'shoe_verdict' => 'If you want one shoe that handles everything from easy jogs to race-pace efforts, the Pegasus 41 remains the safest buy in its price band.',
            'shoe_primary_keyword' => 'nike pegasus 41 review india',
        ),
    ),
    array(
        'title' => 'ASICS Gel-Nimbus 26',
        'slug'  => 'asics-gel-nimbus-26',
        'excerpt' => 'Maximum-cushion neutral trainer built for long, slow miles.',
        'activity' => array('marathon', 'daily-running'),
        'brand' => 'ASICS', 'type' => 'Running Shoes',
        'meta' => array(
            'shoe_brand_name' => 'ASICS', 'shoe_model_name' => 'Gel-Nimbus 26',
            'shoe_price_min' => 14999, 'shoe_price_max' => 16999,
            'shoe_weight' => 300, 'shoe_heel_drop' => 8, 'shoe_stack_height' => 41,
            'shoe_cushioning' => 'Maximum', 'shoe_upper_material' => 'Engineered knit',
            'shoe_midsole' => 'FF BLAST PLUS ECO', 'shoe_outsole' => 'AHARPLUS rubber',
            'shoe_surface' => array('Road', 'Treadmill'), 'shoe_width' => 'Standard',
            'shoe_support' => 'Neutral', 'shoe_arch' => 'Medium',
            'shoe_durability' => 5, 'shoe_breathability' => 'Medium',
            'shoe_best_for' => 'Marathon training blocks, recovery runs, heavier runners.',
            'shoe_experience' => array('Beginner', 'Intermediate', 'Advanced'),
            'shoe_pros' => "Superb long-run comfort\nOutsole lasts 800+ km\nExcellent for heavier runners\nPlush knit upper",
            'shoe_cons' => "Expensive\nToo soft for fast work\nHeavy at 300g",
            'shoe_rating' => 8.9, 'shoe_comfort_rating' => 5, 'shoe_performance_rating' => 4, 'shoe_value_rating' => 3,
            'shoe_verdict' => 'The Nimbus 26 is the most comfortable long-run shoe you can buy in India right now, provided you can live with the weight and the price.',
            'shoe_primary_keyword' => 'asics gel nimbus 26 india price',
        ),
    ),
    array(
        'title' => 'Adidas Adizero Adios Pro 3',
        'slug'  => 'adidas-adizero-adios-pro-3',
        'excerpt' => 'Carbon-plated super shoe aimed squarely at marathon race day.',
        'activity' => array('marathon'),
        'brand' => 'Adidas', 'type' => 'Running Shoes',
        'meta' => array(
            'shoe_brand_name' => 'Adidas', 'shoe_model_name' => 'Adizero Adios Pro 3',
            'shoe_price_min' => 21999, 'shoe_price_max' => 24999,
            'shoe_weight' => 215, 'shoe_heel_drop' => 6, 'shoe_stack_height' => 39,
            'shoe_cushioning' => 'High', 'shoe_upper_material' => 'Lightweight Celermesh',
            'shoe_midsole' => 'Lightstrike Pro with EnergyRods', 'shoe_outsole' => 'Continental rubber',
            'shoe_surface' => array('Road'), 'shoe_width' => 'Narrow',
            'shoe_support' => 'Neutral', 'shoe_arch' => 'High',
            'shoe_durability' => 2, 'shoe_breathability' => 'High',
            'shoe_best_for' => 'Half and full marathon race day for sub-4 hour runners.',
            'shoe_experience' => array('Advanced'),
            'shoe_pros' => "Enormous energy return\nVery light for the stack height\nContinental outsole grips wet roads\nProven race record",
            'shoe_cons' => "Very expensive\nShort lifespan (~250 km)\nNarrow fit\nUnstable on easy runs",
            'shoe_rating' => 9.1, 'shoe_comfort_rating' => 4, 'shoe_performance_rating' => 5, 'shoe_value_rating' => 2,
            'shoe_verdict' => 'A pure race weapon. Buy it for a goal marathon, not for training mileage.',
            'shoe_primary_keyword' => 'adidas adios pro 3 india',
        ),
    ),
    array(
        'title' => 'Reebok Nano X4',
        'slug'  => 'reebok-nano-x4',
        'excerpt' => 'The classic CrossFit shoe: flat, stable and built for the rack.',
        'activity' => array('gym', 'training'),
        'brand' => 'Reebok', 'type' => 'Training Shoes',
        'meta' => array(
            'shoe_brand_name' => 'Reebok', 'shoe_model_name' => 'Nano X4',
            'shoe_price_min' => 9999, 'shoe_price_max' => 12999,
            'shoe_weight' => 320, 'shoe_heel_drop' => 7, 'shoe_stack_height' => 22,
            'shoe_cushioning' => 'Light', 'shoe_upper_material' => 'Flexweave knit',
            'shoe_midsole' => 'Floatride Energy Foam', 'shoe_outsole' => 'Rubber with rope guard',
            'shoe_surface' => array('Gym Floor'), 'shoe_width' => 'Standard',
            'shoe_support' => 'Stability', 'shoe_arch' => 'Medium',
            'shoe_durability' => 5, 'shoe_breathability' => 'Medium',
            'shoe_best_for' => 'Heavy lifting, CrossFit WODs, HIIT and short gym sprints.',
            'shoe_experience' => array('Intermediate', 'Advanced'),
            'shoe_pros' => "Rock-solid under heavy squats\nLift-and-run versatility\nRope guard survives climbs\nBuilt to last",
            'shoe_cons' => "Heavy for running over 2 km\nStiff out of the box\nPricey for a gym shoe",
            'shoe_rating' => 8.4, 'shoe_comfort_rating' => 4, 'shoe_performance_rating' => 5, 'shoe_value_rating' => 3,
            'shoe_verdict' => 'Still the benchmark all-round gym shoe. If you lift heavy and occasionally run, this is the one.',
            'shoe_primary_keyword' => 'best crossfit shoes india',
        ),
    ),
    array(
        'title' => 'Nike Metcon 9',
        'slug'  => 'nike-metcon-9',
        'excerpt' => 'Flat, wide and uncompromising — a dedicated lifting platform.',
        'activity' => array('gym'),
        'brand' => 'Nike', 'type' => 'Training Shoes',
        'meta' => array(
            'shoe_brand_name' => 'Nike', 'shoe_model_name' => 'Metcon 9',
            'shoe_price_min' => 11295, 'shoe_price_max' => 13995,
            'shoe_weight' => 370, 'shoe_heel_drop' => 4, 'shoe_stack_height' => 20,
            'shoe_cushioning' => 'Minimal', 'shoe_upper_material' => 'Textile with Hyperlift plate',
            'shoe_midsole' => 'Dual-density foam', 'shoe_outsole' => 'Sticky rubber',
            'shoe_surface' => array('Gym Floor'), 'shoe_width' => 'Wide',
            'shoe_support' => 'Stability', 'shoe_arch' => 'Low/Flat',
            'shoe_durability' => 5, 'shoe_breathability' => 'Low',
            'shoe_best_for' => 'Deadlifts, squats, Olympic lifts and static gym work.',
            'shoe_experience' => array('Intermediate', 'Advanced'),
            'shoe_pros' => "Exceptional lifting stability\nWide toe box splays naturally\nHyperlift plate helps squat depth\nVery durable",
            'shoe_cons' => "Almost unusable for running\nHot and poorly ventilated\nHeaviest shoe here",
            'shoe_rating' => 8.2, 'shoe_comfort_rating' => 3, 'shoe_performance_rating' => 5, 'shoe_value_rating' => 3,
            'shoe_verdict' => 'Buy the Metcon if lifting is the priority and cardio is an afterthought. For mixed sessions, the Nano is friendlier.',
            'shoe_primary_keyword' => 'flat sole shoes for deadlift india',
        ),
    ),
    array(
        'title' => 'Puma evoSPEED Sprint 12',
        'slug'  => 'puma-evospeed-sprint-12',
        'excerpt' => 'Entry-level sprint spike that won\'t wreck a student budget.',
        'activity' => array('sprint'),
        'brand' => 'Puma', 'type' => 'Sprint Spikes',
        'meta' => array(
            'shoe_brand_name' => 'Puma', 'shoe_model_name' => 'evoSPEED Sprint 12',
            'shoe_price_min' => 3499, 'shoe_price_max' => 4999,
            'shoe_weight' => 155, 'shoe_heel_drop' => 4, 'shoe_stack_height' => 12,
            'shoe_cushioning' => 'Minimal', 'shoe_upper_material' => 'Synthetic mesh',
            'shoe_midsole' => 'EVA', 'shoe_outsole' => 'Pebax spike plate',
            'shoe_surface' => array('Track'), 'shoe_width' => 'Narrow',
            'shoe_support' => 'Neutral', 'shoe_arch' => 'Medium',
            'shoe_durability' => 3, 'shoe_breathability' => 'High',
            'shoe_best_for' => '100m to 400m sprinting on synthetic tracks.',
            'shoe_experience' => array('Beginner', 'Intermediate'),
            'shoe_pros' => "Affordable entry into spikes\nVery light\nAggressive spike plate\nEasy to find in India",
            'shoe_cons' => "Thin upper wears quickly\nNo cushioning at all\nNarrow fit only",
            'shoe_rating' => 7.6, 'shoe_comfort_rating' => 3, 'shoe_performance_rating' => 4, 'shoe_value_rating' => 5,
            'shoe_verdict' => 'The sensible first spike for college athletes. Outgrow it, then spend more.',
            'shoe_primary_keyword' => 'best sprint spikes under 5000 india',
        ),
    ),
    array(
        'title' => 'Adidas Adizero Finesse',
        'slug'  => 'adidas-adizero-finesse',
        'excerpt' => 'Mid-distance track spike for 800m through 5000m.',
        'activity' => array('sprint'),
        'brand' => 'Adidas', 'type' => 'Sprint Spikes',
        'meta' => array(
            'shoe_brand_name' => 'Adidas', 'shoe_model_name' => 'Adizero Finesse',
            'shoe_price_min' => 6999, 'shoe_price_max' => 8999,
            'shoe_weight' => 145, 'shoe_heel_drop' => 5, 'shoe_stack_height' => 14,
            'shoe_cushioning' => 'Minimal', 'shoe_upper_material' => 'Lightweight mesh',
            'shoe_midsole' => 'Lightstrike', 'shoe_outsole' => 'Six-pin spike plate',
            'shoe_surface' => array('Track'), 'shoe_width' => 'Standard',
            'shoe_support' => 'Neutral', 'shoe_arch' => 'Medium',
            'shoe_durability' => 3, 'shoe_breathability' => 'High',
            'shoe_best_for' => '800m, 1500m and 5000m track racing.',
            'shoe_experience' => array('Intermediate', 'Advanced'),
            'shoe_pros' => "Well balanced for mid-distance\nSecure lockdown\nLighter than most rivals\nComfortable enough for heats and finals",
            'shoe_cons' => "Limited Indian stock\nNot for sprints under 400m\nPremium price for a spike",
            'shoe_rating' => 8.3, 'shoe_comfort_rating' => 4, 'shoe_performance_rating' => 5, 'shoe_value_rating' => 3,
            'shoe_verdict' => 'A genuine step up for serious middle-distance runners, if you can find a pair.',
            'shoe_primary_keyword' => 'middle distance track spikes india',
        ),
    ),
    array(
        'title' => 'New Balance Fresh Foam X 1080v13',
        'slug'  => 'new-balance-fresh-foam-x-1080v13',
        'excerpt' => 'Plush neutral cruiser with one of the best uppers in running.',
        'activity' => array('daily-running', 'marathon'),
        'brand' => 'New Balance', 'type' => 'Running Shoes',
        'meta' => array(
            'shoe_brand_name' => 'New Balance', 'shoe_model_name' => 'Fresh Foam X 1080v13',
            'shoe_price_min' => 13999, 'shoe_price_max' => 15999,
            'shoe_weight' => 269, 'shoe_heel_drop' => 6, 'shoe_stack_height' => 38,
            'shoe_cushioning' => 'High', 'shoe_upper_material' => 'Hypoknit',
            'shoe_midsole' => 'Fresh Foam X', 'shoe_outsole' => 'Blown rubber',
            'shoe_surface' => array('Road', 'Treadmill'), 'shoe_width' => 'Wide',
            'shoe_support' => 'Neutral', 'shoe_arch' => 'Medium',
            'shoe_durability' => 4, 'shoe_breathability' => 'High',
            'shoe_best_for' => 'Daily easy runs and long runs, especially for wide feet.',
            'shoe_experience' => array('Beginner', 'Intermediate', 'Advanced'),
            'shoe_pros' => "Outstanding knit upper\nAvailable in genuine wide fits\nSoft without feeling mushy\nGood value against Nimbus",
            'shoe_cons' => "Outsole rubber wears on rough Indian roads\nVague at faster paces\nLimited offline availability",
            'shoe_rating' => 8.7, 'shoe_comfort_rating' => 5, 'shoe_performance_rating' => 4, 'shoe_value_rating' => 4,
            'shoe_verdict' => 'The pick for wide-footed runners who want maximum comfort without paying Nimbus money.',
            'shoe_primary_keyword' => 'best running shoes for wide feet india',
        ),
    ),
    array(
        'title' => 'ASICS Gel-Kayano 31',
        'slug'  => 'asics-gel-kayano-31',
        'excerpt' => 'The default stability shoe for runners who overpronate.',
        'activity' => array('daily-running', 'marathon'),
        'brand' => 'ASICS', 'type' => 'Running Shoes',
        'meta' => array(
            'shoe_brand_name' => 'ASICS', 'shoe_model_name' => 'Gel-Kayano 31',
            'shoe_price_min' => 15999, 'shoe_price_max' => 17999,
            'shoe_weight' => 295, 'shoe_heel_drop' => 10, 'shoe_stack_height' => 40,
            'shoe_cushioning' => 'High', 'shoe_upper_material' => 'Engineered stretch knit',
            'shoe_midsole' => 'FF BLAST PLUS with 4D Guidance System', 'shoe_outsole' => 'AHARPLUS rubber',
            'shoe_surface' => array('Road', 'Treadmill'), 'shoe_width' => 'Standard',
            'shoe_support' => 'Stability', 'shoe_arch' => 'Low/Flat',
            'shoe_durability' => 5, 'shoe_breathability' => 'Medium',
            'shoe_best_for' => 'Overpronating runners logging high weekly mileage.',
            'shoe_experience' => array('Beginner', 'Intermediate', 'Advanced'),
            'shoe_pros' => "Stability without an intrusive medial post\nExcellent durability\nWorks for flat feet\nComfortable straight out of the box",
            'shoe_cons' => "Among the most expensive stability shoes here\nHeavy\nOverkill for neutral runners",
            'shoe_rating' => 8.8, 'shoe_comfort_rating' => 5, 'shoe_performance_rating' => 4, 'shoe_value_rating' => 3,
            'shoe_verdict' => 'If a gait analysis says you overpronate and you run five days a week, the Kayano 31 is the low-risk answer.',
            'shoe_primary_keyword' => 'shoes for overpronation running india',
        ),
    ),
    array(
        'title' => 'Puma Softride Enzo Evo',
        'slug'  => 'puma-softride-enzo-evo',
        'excerpt' => 'Budget everyday trainer that doubles as a walking shoe.',
        'activity' => array('daily-running', 'training'),
        'brand' => 'Puma', 'type' => 'Walking Shoes',
        'meta' => array(
            'shoe_brand_name' => 'Puma', 'shoe_model_name' => 'Softride Enzo Evo',
            'shoe_price_min' => 2799, 'shoe_price_max' => 4499,
            'shoe_weight' => 285, 'shoe_heel_drop' => 10, 'shoe_stack_height' => 28,
            'shoe_cushioning' => 'Moderate', 'shoe_upper_material' => 'Mesh with synthetic overlays',
            'shoe_midsole' => 'Softride foam', 'shoe_outsole' => 'Rubber',
            'shoe_surface' => array('Road', 'Treadmill', 'Gym Floor'), 'shoe_width' => 'Standard',
            'shoe_support' => 'Neutral', 'shoe_arch' => 'Medium',
            'shoe_durability' => 3, 'shoe_breathability' => 'Medium',
            'shoe_best_for' => 'Beginners, walking, gym cardio and runs under 8 km.',
            'shoe_experience' => array('Beginner'),
            'shoe_pros' => "Very affordable\nComfortable for walking and light jogging\nFrequently discounted\nLooks good casually",
            'shoe_cons' => "Foam packs out within a few months\nNot for serious mileage\nBasic outsole grip in rain",
            'shoe_rating' => 7.2, 'shoe_comfort_rating' => 4, 'shoe_performance_rating' => 3, 'shoe_value_rating' => 5,
            'shoe_verdict' => 'A sensible first pair under Rs 4,000. Upgrade once you are consistently running more than 20 km a week.',
            'shoe_primary_keyword' => 'best running shoes under 3000 india',
        ),
    ),
    array(
        'title' => 'Decathlon Kalenji Jogflow 500.1',
        'slug'  => 'kalenji-jogflow-500-1',
        'excerpt' => 'Decathlon\'s value pick for beginners starting a running habit.',
        'activity' => array('daily-running'),
        'brand' => 'Kalenji', 'type' => 'Running Shoes',
        'meta' => array(
            'shoe_brand_name' => 'Kalenji', 'shoe_model_name' => 'Jogflow 500.1',
            'shoe_price_min' => 1999, 'shoe_price_max' => 2999,
            'shoe_weight' => 300, 'shoe_heel_drop' => 8, 'shoe_stack_height' => 26,
            'shoe_cushioning' => 'Moderate', 'shoe_upper_material' => 'Breathable mesh',
            'shoe_midsole' => 'EVA foam', 'shoe_outsole' => 'Carbon rubber',
            'shoe_surface' => array('Road', 'Treadmill'), 'shoe_width' => 'Standard',
            'shoe_support' => 'Neutral', 'shoe_arch' => 'Medium',
            'shoe_durability' => 3, 'shoe_breathability' => 'High',
            'shoe_best_for' => 'Absolute beginners running up to 10 km a week.',
            'shoe_experience' => array('Beginner'),
            'shoe_pros' => "Cheapest credible running shoe in India\nTry before you buy in Decathlon stores\nSurprisingly breathable\nTwo-year warranty",
            'shoe_cons' => "Heavy\nMidsole flattens after ~300 km\nBasic ride with no energy return",
            'shoe_rating' => 7.0, 'shoe_comfort_rating' => 3, 'shoe_performance_rating' => 3, 'shoe_value_rating' => 5,
            'shoe_verdict' => 'Not exciting, but it does the job while you work out whether running sticks.',
            'shoe_primary_keyword' => 'cheap running shoes for beginners india',
        ),
    ),
    array(
        'title' => 'Adidas Terrex Agravic Flow 2',
        'slug'  => 'adidas-terrex-agravic-flow-2',
        'excerpt' => 'Trail runner with Continental grip for broken Indian terrain.',
        'activity' => array('training', 'daily-running'),
        'brand' => 'Adidas', 'type' => 'Trail Shoes',
        'meta' => array(
            'shoe_brand_name' => 'Adidas', 'shoe_model_name' => 'Terrex Agravic Flow 2',
            'shoe_price_min' => 11999, 'shoe_price_max' => 14999,
            'shoe_weight' => 310, 'shoe_heel_drop' => 8, 'shoe_stack_height' => 30,
            'shoe_cushioning' => 'Moderate', 'shoe_upper_material' => 'Ripstop mesh',
            'shoe_midsole' => 'Lightstrike', 'shoe_outsole' => 'Continental Rubber with 4mm lugs',
            'shoe_surface' => array('Trail', 'Road'), 'shoe_width' => 'Standard',
            'shoe_support' => 'Neutral', 'shoe_arch' => 'Medium',
            'shoe_durability' => 5, 'shoe_breathability' => 'Medium',
            'shoe_best_for' => 'Trail running, hill repeats and rough unpaved roads.',
            'shoe_experience' => array('Intermediate', 'Advanced'),
            'shoe_pros' => "Continental outsole grips wet rock\nTough ripstop upper\nStable on uneven ground\nHandles road sections fine",
            'shoe_cons' => "Lugs feel clunky on pure tarmac\nWarm in humid conditions\nNiche use case for most Indian runners",
            'shoe_rating' => 8.1, 'shoe_comfort_rating' => 4, 'shoe_performance_rating' => 4, 'shoe_value_rating' => 4,
            'shoe_verdict' => 'The right call if your weekend runs leave the road. Pointless if they do not.',
            'shoe_primary_keyword' => 'best trail running shoes india',
        ),
    ),
);

$created = 0;
$skipped = 0;

foreach ($shoes as $shoe) {
    $existing = get_page_by_path($shoe['slug'], OBJECT, 'shoe');
    if ($existing) {
        WP_CLI::log('Skipping (exists): ' . $shoe['title']);
        $skipped++;
        continue;
    }

    $body = "<!-- wp:paragraph -->\n<p>" . esc_html($shoe['excerpt']) . "</p>\n<!-- /wp:paragraph -->\n\n"
          . "<!-- wp:paragraph -->\n<p>" . esc_html($shoe['meta']['shoe_verdict']) . "</p>\n<!-- /wp:paragraph -->";

    $post_id = wp_insert_post(array(
        'post_type'    => 'shoe',
        'post_title'   => $shoe['title'],
        'post_name'    => $shoe['slug'],
        'post_excerpt' => $shoe['excerpt'],
        'post_content' => $body,
        'post_status'  => 'publish',
    ), true);

    if (is_wp_error($post_id)) {
        WP_CLI::warning('Failed: ' . $shoe['title'] . ' — ' . $post_id->get_error_message());
        continue;
    }

    foreach ($shoe['meta'] as $key => $value) {
        update_post_meta($post_id, $key, $value);
    }

    wp_set_object_terms($post_id, $shoe['activity'], 'activity');
    wp_set_object_terms($post_id, array($shoe['brand']), 'brand');
    wp_set_object_terms($post_id, array($shoe['type']), 'shoe_category');

    WP_CLI::log('Created: ' . $shoe['title'] . ' (ID ' . $post_id . ')');
    $created++;
}

$cat_map = array(
    'Reviews'      => 'reviews',
    'Guides'       => 'guides',
    'Running Tips' => 'running-tips',
);
foreach ($cat_map as $name => $slug) {
    if (!term_exists($slug, 'category')) {
        wp_insert_term($name, 'category', array('slug' => $slug));
    }
}

$posts = array(
    array(
        'title' => 'Best Running Shoes in India Under Rs 5,000 (2026)',
        'slug'  => 'best-running-shoes-india-under-5000',
        'cat'   => 'guides',
        'excerpt' => 'Six shoes that actually hold up, tested against Indian road surfaces and Indian prices.',
        'body' => 'Most "budget running shoe" lists are rewritten from US content and quote prices that do not exist here. This guide only includes shoes you can buy in India today, at prices we have verified on Amazon.in, Flipkart and Decathlon.',
    ),
    array(
        'title' => 'Gym Shoes vs Running Shoes: What Actually Changes',
        'slug'  => 'gym-shoes-vs-running-shoes',
        'cat'   => 'guides',
        'excerpt' => 'Running shoes are built to compress. Lifting shoes are built not to. Here is why that matters under a loaded bar.',
        'body' => 'The single most common mistake new gym-goers make in India is training in running shoes. A running midsole is designed to deform under load, which is exactly what you do not want when you are trying to drive force into the floor during a squat or deadlift.',
    ),
    array(
        'title' => 'How to Choose Running Shoes for Overpronation',
        'slug'  => 'how-to-choose-shoes-for-overpronation',
        'cat'   => 'running-tips',
        'excerpt' => 'A plain-English explanation of pronation, and how to tell whether you actually need a stability shoe.',
        'body' => 'Pronation is just the natural inward roll of your foot as it lands. Overpronation means that roll goes further than it should, which can load the knee and shin. Most runners do not need a stability shoe. Some do.',
    ),
    array(
        'title' => 'Nike Pegasus 41 vs ASICS Gel-Nimbus 26',
        'slug'  => 'nike-pegasus-41-vs-asics-gel-nimbus-26',
        'cat'   => 'reviews',
        'excerpt' => 'One is a versatile daily trainer, the other is a long-run specialist. They are not really competitors.',
        'body' => 'These two shoes get cross-shopped constantly, usually by runners buying their first serious pair. They solve different problems: the Pegasus is the shoe you run everything in, the Nimbus is the shoe you save for long, slow miles.',
    ),
);

foreach ($posts as $p) {
    if (get_page_by_path($p['slug'], OBJECT, 'post')) {
        WP_CLI::log('Skipping post (exists): ' . $p['title']);
        continue;
    }
    $pid = wp_insert_post(array(
        'post_type'    => 'post',
        'post_title'   => $p['title'],
        'post_name'    => $p['slug'],
        'post_excerpt' => $p['excerpt'],
        'post_content' => "<!-- wp:paragraph -->\n<p>" . esc_html($p['body']) . "</p>\n<!-- /wp:paragraph -->",
        'post_status'  => 'publish',
    ), true);
    if (is_wp_error($pid)) {
        WP_CLI::warning('Failed post: ' . $p['title']);
        continue;
    }
    $term = get_term_by('slug', $p['cat'], 'category');
    if ($term) {
        wp_set_object_terms($pid, array((int) $term->term_id), 'category');
    }
    WP_CLI::log('Created post: ' . $p['title']);
}

flush_rewrite_rules();
WP_CLI::success(sprintf('Done. %d shoes created, %d skipped.', $created, $skipped));

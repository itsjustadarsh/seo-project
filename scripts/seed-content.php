<?php
/**
 * SoleQuest full content seeder (pages, blog posts, shoe review bodies, menus, settings).
 * Run AFTER seed-shoes.php:
 *   sudo wp eval-file /tmp/seed-content.php --path=<WP_PATH> --allow-root
 * Safe to re-run: existing pages/posts are updated, not duplicated.
 */

if (!defined('ABSPATH')) {
    exit('Run this through WP-CLI eval-file.');
}

/* ---------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------- */
function sq_blocks($html) {
    // Wrap simple HTML (p, h2, h3, ul, ol, table, blockquote) in Gutenberg block comments.
    $out = '';
    preg_match_all('#<(p|h2|h3|ul|ol|table|blockquote)\b[^>]*>.*?</\1>#s', $html, $m);
    foreach ($m[0] as $i => $chunk) {
        $tag = $m[1][$i];
        switch ($tag) {
            case 'h2': $out .= "<!-- wp:heading -->\n" . str_replace('<h2>', '<h2 class="wp-block-heading">', $chunk) . "\n<!-- /wp:heading -->\n\n"; break;
            case 'h3': $out .= "<!-- wp:heading {\"level\":3} -->\n" . str_replace('<h3>', '<h3 class="wp-block-heading">', $chunk) . "\n<!-- /wp:heading -->\n\n"; break;
            case 'ul': $out .= "<!-- wp:list -->\n" . $chunk . "\n<!-- /wp:list -->\n\n"; break;
            case 'ol': $out .= "<!-- wp:list {\"ordered\":true} -->\n" . $chunk . "\n<!-- /wp:list -->\n\n"; break;
            case 'table': $out .= "<!-- wp:table -->\n<figure class=\"wp-block-table\">" . $chunk . "</figure>\n<!-- /wp:table -->\n\n"; break;
            case 'blockquote': $out .= "<!-- wp:quote -->\n" . str_replace('<blockquote>', '<blockquote class="wp-block-quote">', $chunk) . "\n<!-- /wp:quote -->\n\n"; break;
            default: $out .= "<!-- wp:paragraph -->\n" . $chunk . "\n<!-- /wp:paragraph -->\n\n";
        }
    }
    return trim($out);
}

function sq_upsert($type, $slug, $args, $seo = array()) {
    $existing = get_page_by_path($slug, OBJECT, $type);
    $data = array_merge(array(
        'post_type'   => $type,
        'post_name'   => $slug,
        'post_status' => 'publish',
        'post_author' => 1,
    ), $args);
    if ($existing) {
        $data['ID'] = $existing->ID;
        $id = wp_update_post($data, true);
        $verb = 'Updated';
    } else {
        $id = wp_insert_post($data, true);
        $verb = 'Created';
    }
    if (is_wp_error($id)) {
        WP_CLI::warning("Failed $type '$slug': " . $id->get_error_message());
        return 0;
    }
    if (!empty($seo['title']))   update_post_meta($id, 'rank_math_title', $seo['title']);
    if (!empty($seo['desc']))    update_post_meta($id, 'rank_math_description', $seo['desc']);
    if (!empty($seo['keyword'])) update_post_meta($id, 'rank_math_focus_keyword', $seo['keyword']);
    WP_CLI::log("$verb $type: $slug (ID $id)");
    return $id;
}

function sq_shoe_link($slug, $text) {
    return '<a href="' . esc_url(home_url('/shoes/' . $slug . '/')) . '">' . $text . '</a>';
}

/* ---------------------------------------------------------------
 * 1. Site settings
 * ------------------------------------------------------------- */
update_option('blogname', 'SoleQuest');
update_option('blogdescription', 'Honest athletic shoe reviews and buying guides for Indian runners and lifters');
update_option('timezone_string', 'Asia/Kolkata');
update_option('date_format', 'j F Y');
update_option('posts_per_page', 9);
update_option('default_comment_status', 'open');
update_option('comment_moderation', 1);
update_option('blog_public', 1);

set_theme_mod('solequest_footer_text', '&copy; ' . date('Y') . ' SoleQuest. Independent shoe reviews made in India.');
set_theme_mod('solequest_affiliate_disclosure_short', 'Some links on SoleQuest are affiliate links. We may earn a small commission at no extra cost to you. It never influences our ratings.');
set_theme_mod('solequest_social_instagram', 'https://instagram.com/solequest.in');
set_theme_mod('solequest_social_youtube', 'https://youtube.com/@solequest');
set_theme_mod('solequest_social_twitter', 'https://x.com/solequest_in');
WP_CLI::log('Site settings updated.');

/* ---------------------------------------------------------------
 * 2. Categories & tags
 * ------------------------------------------------------------- */
$categories = array(
    'reviews'      => array('Reviews', 'In-depth reviews and head-to-head comparisons of running, gym and sprint shoes sold in India.'),
    'guides'       => array('Buying Guides', 'Budget-wise and activity-wise buying guides with verified Indian prices.'),
    'running-tips' => array('Running Tips', 'Practical advice on gait, injury prevention, shoe care and training.'),
    'gym-training' => array('Gym & Training', 'Footwear and technique advice for lifting, CrossFit and HIIT.'),
);
foreach ($categories as $slug => $c) {
    $t = term_exists($slug, 'category');
    if ($t) {
        wp_update_term((int) $t['term_id'], 'category', array('name' => $c[0], 'description' => $c[1]));
    } else {
        wp_insert_term($c[0], 'category', array('slug' => $slug, 'description' => $c[1]));
    }
}
// Rename "Uncategorized"
$unc = get_term_by('slug', 'uncategorized', 'category');
if ($unc) {
    wp_update_term($unc->term_id, 'category', array('name' => 'General', 'slug' => 'general'));
}
WP_CLI::log('Categories ready.');

/* ---------------------------------------------------------------
 * 3. Pages
 * ------------------------------------------------------------- */
$pages = array(
    'home' => array(
        'title' => 'Home',
        'body'  => '<p>SoleQuest helps Indian runners, lifters and sprinters pick the right athletic shoe, with honest reviews, verified Indian prices and a quiz that matches your feet to your sport.</p>',
        'seo'   => array('title' => 'SoleQuest – Best Running & Gym Shoes in India (Reviews & Guides)', 'desc' => 'Find the right running, gym or sprint shoe for your feet and budget. Honest reviews, verified Indian prices and a free shoe-finder quiz.', 'keyword' => 'best running shoes india'),
    ),
    'blog' => array(
        'title' => 'Blog',
        'body'  => '',
        'seo'   => array('title' => 'Shoe Reviews, Buying Guides & Running Tips | SoleQuest Blog', 'desc' => 'Latest shoe reviews, comparisons, buying guides and running tips from the SoleQuest team.'),
    ),
    'about' => array(
        'title' => 'About Us',
        'body'  => <<<'HTML'
<h2>Why SoleQuest exists</h2>
<p>Most shoe advice online is written for American runners, quotes American prices and recommends shoes that are either unavailable in India or cost twice as much here. We started SoleQuest to fix that: every shoe we cover is sold in India, every price is checked on Amazon.in, Flipkart, Decathlon or the brand's own Indian store, and every recommendation accounts for Indian conditions — hot weather, broken roads, monsoon wet surfaces and budget gyms with slippery floors.</p>
<h2>Who we are</h2>
<p>SoleQuest is run by three engineering students — Adarsh, Abhijeet and Parth — who run, lift and spend far too much time reading midsole spec sheets. Between us we have logged several thousand kilometres on Delhi NCR roads and tracks, and trained in everything from cheap PU sneakers to carbon-plated race shoes.</p>
<h2>How we review shoes</h2>
<ul>
<li><strong>Specs first:</strong> weight, heel drop, stack height, midsole compound and outsole are recorded for every shoe.</li>
<li><strong>Real use:</strong> we judge comfort, stability and durability based on actual running and training, not unboxing impressions.</li>
<li><strong>Indian pricing:</strong> we list the realistic street price range, not the MRP nobody pays.</li>
<li><strong>Clear verdicts:</strong> every review says who should buy the shoe — and who should skip it.</li>
</ul>
<h2>Our independence</h2>
<p>We are not sponsored by any brand. Some outbound links are affiliate links, which means we may earn a small commission if you buy through them. That never changes a rating; we have given low scores to shoes with good affiliate payouts and high scores to shoes with none.</p>
<p>Questions, corrections or a shoe you want us to cover? <a href="/contact/">Get in touch</a>.</p>
HTML,
        'seo'   => array('title' => 'About SoleQuest – Independent Shoe Reviews for India', 'desc' => 'Meet the team behind SoleQuest and learn how we test and rate athletic shoes for Indian runners and lifters.'),
    ),
    'contact' => array(
        'title' => 'Contact',
        'body'  => <<<'HTML'
<p>We read every message. Use the form below for review requests, corrections, partnership enquiries or just to tell us which shoe you ended up buying.</p>
<p><strong>Email:</strong> hello@solequest.in<br><strong>Response time:</strong> usually within 48 hours.</p>
HTML,
        'seo'   => array('title' => 'Contact SoleQuest', 'desc' => 'Get in touch with the SoleQuest team for review requests, corrections or partnerships.'),
    ),
    'shoe-finder' => array(
        'title' => 'Shoe Finder',
        'body'  => '<p>Answer a few quick questions about your activity, foot type, experience and budget, and we will match you with the shoes that suit you best.</p>',
        'seo'   => array('title' => 'Shoe Finder Quiz – Find Your Perfect Running or Gym Shoe', 'desc' => 'Take our free 60-second quiz to find the best running, gym or sprint shoe for your feet, activity and budget in India.', 'keyword' => 'shoe finder quiz'),
    ),
    'compare' => array(
        'title' => 'Compare Shoes',
        'body'  => '<p>Pick up to three shoes and compare weight, drop, cushioning, price and our ratings side by side.</p>',
        'seo'   => array('title' => 'Compare Shoes Side by Side | SoleQuest', 'desc' => 'Compare specs, prices and ratings of up to three running or gym shoes side by side.'),
    ),
    'affiliate-disclosure' => array(
        'title' => 'Affiliate Disclosure',
        'body'  => <<<'HTML'
<p>SoleQuest participates in affiliate programmes including the Amazon Associates programme and Flipkart Affiliate. When you click a "Check price" link and make a purchase, we may receive a small commission. The price you pay does not change.</p>
<h2>How this affects our reviews</h2>
<p>It does not. Ratings are decided before links are added, and we link to the cheapest legitimate seller we can find, even when that seller pays us nothing. Shoes are bought with our own money or borrowed from friends; we do not accept free products in exchange for coverage.</p>
<p>If you have a question about a specific link, <a href="/contact/">contact us</a>.</p>
HTML,
        'seo'   => array('title' => 'Affiliate Disclosure | SoleQuest', 'desc' => 'How SoleQuest uses affiliate links and why they never influence our shoe ratings.'),
    ),
    'privacy-policy' => array(
        'title' => 'Privacy Policy',
        'body'  => <<<'HTML'
<p>Last updated: <?php echo date('j F Y'); ?></p>
<h2>What we collect</h2>
<p>When you use the contact form we collect your name, email address and message so we can reply. When you comment, WordPress stores your name, email, comment and IP address for spam prevention. Our Shoe Finder quiz runs in your browser; answers are not stored on our servers.</p>
<h2>Cookies and analytics</h2>
<p>We use Google Analytics and Google Search Console to understand which pages are useful. These tools may set cookies and collect anonymised usage data. Cloudflare, our CDN and security provider, may set a cookie to protect the site from abuse.</p>
<h2>Affiliate links</h2>
<p>Retailers such as Amazon.in and Flipkart may set cookies when you click an outbound link so they can attribute a purchase. Their own privacy policies apply on their sites.</p>
<h2>Your rights</h2>
<p>You can ask us to show, correct or delete any personal data we hold about you by emailing hello@solequest.in. We do not sell personal data to anyone.</p>
HTML,
        'seo'   => array('title' => 'Privacy Policy | SoleQuest', 'desc' => 'How SoleQuest collects, uses and protects your data.'),
    ),
    'terms' => array(
        'title' => 'Terms of Use',
        'body'  => <<<'HTML'
<p>The content on SoleQuest is for general information only. Shoe fit is personal; always try a shoe on or check the seller's return policy before buying. Prices change frequently and the price shown at the retailer at checkout is the one that applies.</p>
<p>Nothing on this site is medical advice. If you have persistent foot, knee or back pain, see a qualified physiotherapist or podiatrist.</p>
<p>All text and original graphics on SoleQuest are &copy; SoleQuest. Brand names and product names belong to their respective owners.</p>
HTML,
        'seo'   => array('title' => 'Terms of Use | SoleQuest', 'desc' => 'Terms of use for the SoleQuest website.'),
    ),
);

$page_ids = array();
$order = 0;
foreach ($pages as $slug => $p) {
    $body = str_replace("<?php echo date('j F Y'); ?>", date('j F Y'), $p['body']);
    $page_ids[$slug] = sq_upsert('page', $slug, array(
        'post_title'   => $p['title'],
        'post_content' => $body ? sq_blocks($body) : '',
        'menu_order'   => $order++,
        'comment_status' => 'closed',
    ), $p['seo']);
}

// Static front page + posts page
update_option('show_on_front', 'page');
update_option('page_on_front', $page_ids['home']);
update_option('page_for_posts', $page_ids['blog']);
update_option('wp_page_for_privacy_policy', $page_ids['privacy-policy']);

/* ---------------------------------------------------------------
 * 4. Blog posts (long-form)
 * ------------------------------------------------------------- */
$posts = array();

$posts[] = array(
    'slug' => 'best-running-shoes-india-under-5000',
    'title' => 'Best Running Shoes in India Under ₹5,000 (2026)',
    'cat' => array('guides'), 'tags' => array('budget shoes', 'running shoes', 'beginners'),
    'date' => '-120 days',
    'excerpt' => 'Six budget running shoes that actually hold up on Indian roads, with verified prices and who each one is for.',
    'seo' => array('title' => 'Best Running Shoes Under ₹5000 in India (2026) – Tested Picks', 'desc' => 'The best running shoes under ₹5,000 in India for 2026: Kalenji Jogflow, Puma Softride, ASICS Jolt and more, with real prices and honest verdicts.', 'keyword' => 'best running shoes under 5000'),
    'body' => <<<'HTML'
<p>Most "budget running shoe" lists are rewritten from US content and quote prices that simply do not exist here. This guide only includes shoes you can buy in India today, at prices we have checked on Amazon.in, Flipkart and Decathlon. If you are starting out, running 10–25 km a week, you do not need to spend ₹12,000. You need a shoe that is cushioned enough, fits well and will not fall apart in three months.</p>
<h2>What to expect at this price</h2>
<p>Under ₹5,000 you are buying EVA foam rather than the premium TPU or PEBA compounds found in ₹15,000 shoes. EVA is softer out of the box but packs down faster — realistically 400–600 km of life. Outsoles are thinner, and uppers are simpler meshes. None of that matters much for a beginner running easy kilometres three times a week.</p>
<h2>Our picks</h2>
<h3>1. Decathlon Kalenji Jogflow 500.1 — best overall value</h3>
<p>Around ₹3,000–3,500. Light, comfortable and genuinely designed for running rather than lifestyle wear. The 8 mm drop suits most heel strikers, and Decathlon's easy return policy makes it a low-risk first buy. Read our full ${shoe_kalenji} review.</p>
<h3>2. Puma Softride Enzo Evo — best for walking plus running</h3>
<p>Around ₹3,500–4,500 on sale. Very soft step-in comfort and a slip-on-friendly upper. It is better for easy jogs, walking and all-day wear than for faster running. See the ${shoe_puma} review.</p>
<h3>3. ASICS Jolt 4 — best durability</h3>
<p>Around ₹3,000–3,800. Firmer than the others but the rubber outsole lasts. A good pick for heavier runners or anyone running on rough roads and park tracks.</p>
<h3>4. Campus and Bacca Bucci entry runners — only if budget is under ₹2,000</h3>
<p>These are fine for brisk walking and occasional jogs. We would not recommend them for regular running above 10 km a week; the foam bottoms out quickly.</p>
<h2>Quick comparison</h2>
<table><thead><tr><th>Shoe</th><th>Approx. price</th><th>Best for</th></tr></thead><tbody>
<tr><td>Kalenji Jogflow 500.1</td><td>₹3,000–3,500</td><td>First running shoe</td></tr>
<tr><td>Puma Softride Enzo Evo</td><td>₹3,500–4,500</td><td>Walking + light jogging</td></tr>
<tr><td>ASICS Jolt 4</td><td>₹3,000–3,800</td><td>Durability, heavier runners</td></tr>
</tbody></table>
<h2>How to buy a budget running shoe</h2>
<ul>
<li>Shop in the evening when your feet are slightly swollen — that is your running size.</li>
<li>Leave a thumb's width between your longest toe and the front of the shoe.</li>
<li>Ignore "memory foam" marketing. It describes the insole, not the midsole.</li>
<li>Wait for sales: Amazon Great Indian Festival and Flipkart Big Billion Days routinely bring ₹6,000 shoes under ₹4,000.</li>
</ul>
<h2>Verdict</h2>
<p>If you want one recommendation: buy the Kalenji Jogflow 500.1. Not sure what suits your feet? Take the <a href="/shoe-finder/">Shoe Finder quiz</a>.</p>
HTML,
);

$posts[] = array(
    'slug' => 'gym-shoes-vs-running-shoes',
    'title' => 'Gym Shoes vs Running Shoes: What Actually Changes',
    'cat' => array('gym-training', 'guides'), 'tags' => array('gym shoes', 'running shoes', 'weightlifting'),
    'date' => '-100 days',
    'excerpt' => 'Running shoes are built to compress. Lifting shoes are built not to. Here is why that matters under a loaded bar.',
    'seo' => array('title' => 'Gym Shoes vs Running Shoes – Can You Lift in Running Shoes?', 'desc' => 'The real differences between gym and running shoes: midsole, drop, stability and outsole. Find out when running shoes are fine and when they hold you back.', 'keyword' => 'gym shoes vs running shoes'),
    'body' => <<<'HTML'
<p>The single most common mistake new gym-goers in India make is training in running shoes. It feels logical — they are "sports shoes", after all — but a running midsole is designed to deform under load, which is exactly what you do not want when you are trying to push force into the floor during a squat or deadlift.</p>
<h2>The four differences that matter</h2>
<h3>1. Midsole softness</h3>
<p>A running shoe has 30–40 mm of soft foam under the heel to absorb impact forces of 2–3× bodyweight on every stride. Under a 100 kg barbell that foam squashes unevenly, so your foot rocks and your knees and hips have to stabilise the difference.</p>
<h3>2. Heel drop</h3>
<p>Running shoes typically have an 8–12 mm drop. Training shoes such as the ${shoe_metcon} sit around 4 mm, giving you a flatter, more grounded base.</p>
<h3>3. Lateral stability</h3>
<p>Running is a straight-line activity. Gym work — lunges, lateral shuffles, box jumps — loads the side of the shoe. Training shoes have firmer sidewalls and wider bases so your foot does not roll off the platform.</p>
<h3>4. Outsole</h3>
<p>Training shoes often wrap rubber up the medial side for rope climbs and have flatter tread for grip on gym flooring.</p>
<h2>When running shoes are fine in the gym</h2>
<ul>
<li>Treadmill, cycling and elliptical cardio</li>
<li>Machine-based strength training</li>
<li>Light dumbbell work</li>
</ul>
<h2>When you need a training shoe</h2>
<ul>
<li>Squats, deadlifts and overhead presses with meaningful weight</li>
<li>CrossFit-style WODs, HIIT and plyometrics</li>
<li>Any class with lots of lateral movement</li>
</ul>
<h2>What to buy</h2>
<p>For mixed CrossFit-style training, the ${shoe_nano} and ${shoe_metcon} are the benchmarks. On a budget, a flat Converse-style canvas shoe is honestly better for lifting than a cushioned runner. Doing both? Keep two pairs — your running shoes will also last longer.</p>
HTML,
);

$posts[] = array(
    'slug' => 'how-to-choose-shoes-for-overpronation',
    'title' => 'How to Choose Running Shoes for Overpronation and Flat Feet',
    'cat' => array('running-tips'), 'tags' => array('overpronation', 'flat feet', 'stability shoes'),
    'date' => '-85 days',
    'excerpt' => 'A plain-English explanation of pronation, a simple test you can do at home, and how to tell whether you actually need a stability shoe.',
    'seo' => array('title' => 'Best Running Shoes for Flat Feet & Overpronation (India Guide)', 'desc' => 'Do you overpronate? Learn the wet-foot test, what stability shoes do, and which shoes suit flat feet in India.', 'keyword' => 'running shoes for flat feet india'),
    'body' => <<<'HTML'
<p>Pronation is simply the natural inward roll of your foot as it lands. It is how your body absorbs shock. Overpronation means that roll goes further than average, which can increase load on the shin and the inside of the knee. Here is the important part: most runners do not need a stability shoe. Some do.</p>
<h2>The wet foot test</h2>
<ol>
<li>Wet the sole of your foot.</li>
<li>Stand normally on a piece of brown paper or a dry floor tile.</li>
<li>Look at the print.</li>
</ol>
<ul>
<li><strong>Full footprint, little or no curve:</strong> low arch / flat foot — likely to overpronate.</li>
<li><strong>Clear curve, half the midfoot visible:</strong> medium arch — neutral.</li>
<li><strong>Thin band connecting heel and forefoot:</strong> high arch — may underpronate.</li>
</ul>
<p>The test is a starting point, not a diagnosis. A better clue is the wear pattern on old shoes: heavy wear on the inside edge of the forefoot suggests overpronation.</p>
<h2>What a stability shoe actually does</h2>
<p>Older stability shoes used a hard "medial post" of dense foam. Modern ones like the ${shoe_kayano} use guide rails or a wider base that gently limits excess roll without feeling like a brick.</p>
<h2>Should you buy one?</h2>
<p>Buy a stability shoe if you have flat feet <em>and</em> experience pain on the inside of the knee or shin during runs, or if a physiotherapist has recommended it. If you are pain-free in neutral shoes, stay in neutral shoes — there is no evidence that "correcting" a pain-free stride prevents injury.</p>
<h2>Our picks for flat feet</h2>
<ul>
<li>${shoe_kayano} — the premium choice for daily mileage.</li>
<li>Brooks Adrenaline GTS — similar idea, slightly firmer.</li>
<li>${shoe_nimbus} — neutral but with a wide, stable base; works for mild overpronators.</li>
</ul>
<p>Still unsure? Our <a href="/shoe-finder/">Shoe Finder</a> asks about arch type and recommends accordingly.</p>
HTML,
);

$posts[] = array(
    'slug' => 'nike-pegasus-41-vs-asics-gel-nimbus-26',
    'title' => 'Nike Pegasus 41 vs ASICS Gel-Nimbus 26: Which Should You Buy?',
    'cat' => array('reviews'), 'tags' => array('nike', 'asics', 'comparison', 'daily trainer'),
    'date' => '-70 days',
    'excerpt' => 'One is a versatile daily trainer, the other a long-run comfort specialist. They are not really competitors — here is how to choose.',
    'seo' => array('title' => 'Nike Pegasus 41 vs ASICS Nimbus 26 – Honest Comparison (India)', 'desc' => 'Pegasus 41 or Gel-Nimbus 26? We compare weight, cushioning, durability and Indian price to help you choose.', 'keyword' => 'pegasus 41 vs nimbus 26'),
    'body' => <<<'HTML'
<p>These two shoes get cross-shopped constantly, usually by runners buying their first serious pair. They solve different problems: the Pegasus is the shoe you can run everything in, the Nimbus is the shoe you save for long, slow kilometres.</p>
<h2>Specs side by side</h2>
<table><thead><tr><th></th><th>Pegasus 41</th><th>Gel-Nimbus 26</th></tr></thead><tbody>
<tr><td>Weight (UK 8)</td><td>289 g</td><td>300 g</td></tr>
<tr><td>Heel drop</td><td>10 mm</td><td>8 mm</td></tr>
<tr><td>Stack height</td><td>37 mm</td><td>41 mm</td></tr>
<tr><td>Midsole</td><td>ReactX</td><td>FF BLAST PLUS ECO</td></tr>
<tr><td>Price in India</td><td>₹10,995–12,995</td><td>₹14,999–16,999</td></tr>
</tbody></table>
<h2>Ride and comfort</h2>
<p>The Nimbus is noticeably softer. Over 20+ km it protects tired legs better than almost anything else on sale in India. The Pegasus is firmer and more responsive; it handles strides, tempo runs and intervals that would feel sluggish in the Nimbus.</p>
<h2>Durability</h2>
<p>Both are durable. The Nimbus's AHARPLUS outsole is the better of the two, and we expect 700–800 km. The Pegasus's waffle rubber is good for 600–700 km.</p>
<h2>Who should buy which</h2>
<ul>
<li><strong>Buy the Pegasus 41</strong> if you want one shoe for all your running, you like some ground feel, or your budget tops out around ₹11,000.</li>
<li><strong>Buy the Nimbus 26</strong> if you are training for a marathon, weigh over 80 kg, or prioritise comfort over speed.</li>
</ul>
<h2>Verdict</h2>
<p>For most runners, the ${shoe_pegasus} is the better single purchase. If you already own a daily trainer and want a dedicated long-run shoe, the ${shoe_nimbus} is the upgrade. <a href="/compare/">Compare them yourself</a>.</p>
HTML,
);

$posts[] = array(
    'slug' => 'marathon-training-shoe-rotation',
    'title' => 'Do You Need More Than One Pair? Building a Marathon Shoe Rotation',
    'cat' => array('running-tips', 'guides'), 'tags' => array('marathon', 'shoe rotation', 'training'),
    'date' => '-55 days',
    'excerpt' => 'Why rotating two or three shoes can reduce injury risk and save money, plus sample rotations for every budget.',
    'seo' => array('title' => 'Marathon Shoe Rotation Guide – How Many Running Shoes Do You Need?', 'desc' => 'How to build a running shoe rotation for marathon training in India, with budget, mid-range and premium examples.', 'keyword' => 'marathon shoe rotation'),
    'body' => <<<'HTML'
<p>If you run three days a week, one good pair of shoes is enough. Once you start marathon training — five or six runs a week, long runs over 25 km — a rotation of two or three shoes starts to make real sense.</p>
<h2>Why rotate?</h2>
<ul>
<li><strong>Foam recovery:</strong> midsole foam needs 24–48 hours to fully decompress. Alternating pairs means every run starts on fresh foam.</li>
<li><strong>Varied loading:</strong> different drops and stack heights load your muscles and tendons slightly differently, which a well-known Luxembourg study linked to lower injury risk.</li>
<li><strong>Right tool for the job:</strong> soft shoes for long runs, lighter shoes for workouts, a race shoe for race day.</li>
<li><strong>It does not cost more:</strong> two pairs last twice as long as one.</li>
</ul>
<h2>The three roles</h2>
<ol>
<li><strong>Daily trainer:</strong> versatile, durable — e.g. ${shoe_pegasus}.</li>
<li><strong>Long-run / recovery shoe:</strong> max cushion — e.g. ${shoe_nimbus} or ${shoe_1080}.</li>
<li><strong>Workout / race shoe:</strong> light, responsive, often plated — e.g. ${shoe_adios}.</li>
</ol>
<h2>Sample rotations</h2>
<table><thead><tr><th>Budget</th><th>Daily</th><th>Long run</th><th>Race</th></tr></thead><tbody>
<tr><td>Under ₹10,000</td><td>Kalenji Jogflow 500.1</td><td>Puma Softride Enzo Evo</td><td>Use your daily trainer</td></tr>
<tr><td>₹20,000–25,000</td><td>Nike Pegasus 41</td><td>ASICS Gel-Nimbus 26</td><td>Use the Pegasus</td></tr>
<tr><td>₹45,000+</td><td>Nike Pegasus 41</td><td>New Balance 1080v13</td><td>Adidas Adios Pro 3</td></tr>
</tbody></table>
<h2>When to retire a shoe</h2>
<p>Track kilometres in Strava or Garmin Connect. Most trainers are done between 600 and 800 km; race shoes much sooner. Deep creases in the midsole, new aches, or a worn-through outsole are clear signs.</p>
HTML,
);

$posts[] = array(
    'slug' => 'how-to-clean-running-shoes',
    'title' => 'How to Clean Running Shoes Without Ruining Them (Monsoon Edition)',
    'cat' => array('running-tips'), 'tags' => array('shoe care', 'monsoon'),
    'date' => '-40 days',
    'excerpt' => 'Washing machines and direct sunlight kill running shoes. Here is the safe way to clean and dry them, especially in the monsoon.',
    'seo' => array('title' => 'How to Clean & Dry Running Shoes Safely (Monsoon Tips)', 'desc' => 'Step-by-step guide to cleaning running shoes without damaging the foam or glue, plus how to dry them during the Indian monsoon.', 'keyword' => 'how to clean running shoes'),
    'body' => <<<'HTML'
<p>Indian roads are dusty for eight months and flooded for the other four. Your running shoes will get filthy. Cleaning them badly, though, can shorten their life more than the dirt does.</p>
<h2>Never do these</h2>
<ul>
<li><strong>Washing machine:</strong> the heat and tumbling weaken the glue between the upper and midsole.</li>
<li><strong>Direct sun or a heater:</strong> high heat hardens EVA foam and can warp the shoe.</li>
<li><strong>Bleach or harsh detergent:</strong> it breaks down mesh and discolours foam.</li>
</ul>
<h2>The safe method</h2>
<ol>
<li>Remove the laces and insoles.</li>
<li>Knock off dried mud and brush the outsole with an old toothbrush.</li>
<li>Mix lukewarm water with a few drops of mild liquid soap or baby shampoo.</li>
<li>Scrub the upper gently with a soft brush or microfibre cloth.</li>
<li>Wipe the midsole with a damp cloth; a magic eraser lifts scuffs from white foam.</li>
<li>Hand-wash laces and insoles separately.</li>
</ol>
<h2>Drying in the monsoon</h2>
<p>Stuff the shoes loosely with newspaper and replace it every couple of hours — it pulls moisture out of the foam. Keep them in a ventilated room under a fan. They should be dry in 12–24 hours. Rotating two pairs during the monsoon means you never have to run in wet shoes.</p>
<h2>Kill the smell</h2>
<p>Sprinkle baking soda inside overnight, or keep a sachet of silica gel in each shoe between runs.</p>
HTML,
);

$posts[] = array(
    'slug' => 'best-sprint-spikes-for-beginners',
    'title' => 'Best Sprint Spikes for Beginners in India',
    'cat' => array('guides'), 'tags' => array('sprint', 'track', 'spikes'),
    'date' => '-25 days',
    'excerpt' => 'Joining a track club or school athletics team? What spikes actually do, which pin length to use and the best entry-level options.',
    'seo' => array('title' => 'Best Sprint Spikes for Beginners in India (2026 Guide)', 'desc' => 'A beginner guide to sprint spikes in India: what to look for, pin sizes for synthetic and cinder tracks, and our top picks.', 'keyword' => 'sprint spikes india'),
    'body' => <<<'HTML'
<p>Sprint spikes look intimidating, but for anyone running 100–400 m on a track they are the single biggest equipment upgrade you can make. A rigid plate and metal pins let you push into the track instead of sliding on it.</p>
<h2>What makes a sprint spike</h2>
<ul>
<li><strong>Stiff forefoot plate:</strong> keeps you on your toes and returns energy.</li>
<li><strong>Little or no heel cushioning:</strong> sprinters should never land on the heel.</li>
<li><strong>Snug fit:</strong> spikes should fit tighter than trainers, with no heel slip.</li>
</ul>
<h2>Pin length guide</h2>
<table><thead><tr><th>Surface</th><th>Pin length</th></tr></thead><tbody>
<tr><td>Synthetic (polyurethane) track</td><td>5–7 mm pyramid</td></tr>
<tr><td>Cinder or mud track</td><td>9–12 mm</td></tr>
<tr><td>Indoor track</td><td>Check venue rules, often 4–5 mm</td></tr>
</tbody></table>
<p>Many Indian school and district tracks are still cinder, so check before you race.</p>
<h2>Our picks</h2>
<h3>${shoe_evospeed}</h3>
<p>The best value entry-level spike in India. Supportive enough for beginners, light enough to feel fast.</p>
<h3>${shoe_finesse}</h3>
<p>A step up with a more aggressive plate. Great for athletes moving into competitive 100 m and 200 m.</p>
<h2>Final tips</h2>
<p>Only wear spikes for sprints and drills, not warm-ups. Build up gradually — the aggressive plate puts new load on calves and Achilles tendons. Carry a spike key and spare pins in your bag.</p>
HTML,
);

$posts[] = array(
    'slug' => 'heel-drop-explained',
    'title' => 'Heel Drop Explained: 0 mm vs 4 mm vs 10 mm',
    'cat' => array('running-tips'), 'tags' => array('heel drop', 'biomechanics', 'running form'),
    'date' => '-10 days',
    'excerpt' => 'What heel-to-toe drop really is, how it changes the load on your calves and knees, and how to switch drops without getting hurt.',
    'seo' => array('title' => 'Heel Drop Explained – What Drop Running Shoe Should You Choose?', 'desc' => 'What heel drop means, how low and high drop shoes affect your calves, knees and Achilles, and how to transition safely.', 'keyword' => 'heel drop running shoes'),
    'body' => <<<'HTML'
<p>Heel drop (or heel-to-toe offset) is the difference between how high your heel sits and how high your forefoot sits inside a shoe. A shoe with 30 mm under the heel and 20 mm under the forefoot has a 10 mm drop. It is one of the most important — and most misunderstood — numbers on a spec sheet.</p>
<h2>The three broad groups</h2>
<ul>
<li><strong>High drop (8–12 mm):</strong> traditional running shoes like the ${shoe_pegasus}. Easier on the calves and Achilles, encourages a heel or midfoot landing.</li>
<li><strong>Low drop (4–6 mm):</strong> many modern trainers and training shoes such as the ${shoe_metcon}. Shifts more load to the calves and ankle.</li>
<li><strong>Zero drop (0 mm):</strong> barefoot-style and some trail shoes. Maximum calf and Achilles load.</li>
</ul>
<h2>Which is better?</h2>
<p>Neither. Research does not show that one drop reduces injuries for everyone. It moves load around: lower drop takes load off the knees but puts more on the calves and Achilles; higher drop does the opposite. Pick based on your history — if you have had Achilles problems, avoid very low drops; if you have had knee pain, a slightly lower drop may help.</p>
<h2>Switching drops safely</h2>
<ol>
<li>Drop no more than 4 mm at a time.</li>
<li>Use the new shoe for one short run a week, adding one run every fortnight.</li>
<li>Add calf raises and eccentric heel drops to your strength routine.</li>
<li>Back off immediately if you feel Achilles stiffness in the morning.</li>
</ol>
<p>Our <a href="/compare/">comparison tool</a> lists drop for every shoe we review, so you can match a new shoe to what you already run in.</p>
HTML,
);

// Replace shoe placeholders with links
$shoe_links = array(
    'shoe_kalenji'   => sq_shoe_link('decathlon-kalenji-jogflow-500-1', 'Kalenji Jogflow 500.1'),
    'shoe_puma'      => sq_shoe_link('puma-softride-enzo-evo', 'Puma Softride Enzo Evo'),
    'shoe_metcon'    => sq_shoe_link('nike-metcon-9', 'Nike Metcon 9'),
    'shoe_nano'      => sq_shoe_link('reebok-nano-x4', 'Reebok Nano X4'),
    'shoe_kayano'    => sq_shoe_link('asics-gel-kayano-31', 'ASICS Gel-Kayano 31'),
    'shoe_nimbus'    => sq_shoe_link('asics-gel-nimbus-26', 'ASICS Gel-Nimbus 26'),
    'shoe_pegasus'   => sq_shoe_link('nike-pegasus-41', 'Nike Pegasus 41'),
    'shoe_1080'      => sq_shoe_link('new-balance-fresh-foam-x-1080v13', 'New Balance 1080v13'),
    'shoe_adios'     => sq_shoe_link('adidas-adizero-adios-pro-3', 'Adidas Adios Pro 3'),
    'shoe_evospeed'  => sq_shoe_link('puma-evospeed-sprint-12', 'Puma evoSPEED Sprint 12'),
    'shoe_finesse'   => sq_shoe_link('adidas-adizero-finesse', 'Adidas Adizero Finesse'),
);

foreach ($posts as $p) {
    $body = $p['body'];
    foreach ($shoe_links as $k => $link) {
        $body = str_replace('${' . $k . '}', $link, $body);
    }
    $date = date('Y-m-d H:i:s', strtotime($p['date'] . ' 09:30'));
    $id = sq_upsert('post', $p['slug'], array(
        'post_title'    => $p['title'],
        'post_excerpt'  => $p['excerpt'],
        'post_content'  => sq_blocks($body),
        'post_date'     => $date,
        'post_date_gmt' => get_gmt_from_date($date),
        'comment_status'=> 'open',
    ), $p['seo']);
    if (!$id) continue;
    $cat_ids = array();
    foreach ($p['cat'] as $slug) {
        $t = get_term_by('slug', $slug, 'category');
        if ($t) $cat_ids[] = (int) $t->term_id;
    }
    wp_set_post_categories($id, $cat_ids);
    wp_set_post_tags($id, $p['tags']);
}

/* ---------------------------------------------------------------
 * 5. Full review bodies for every shoe (built from its meta)
 * ------------------------------------------------------------- */
$shoes = get_posts(array('post_type' => 'shoe', 'numberposts' => -1, 'post_status' => 'any'));
foreach ($shoes as $s) {
    $m = function ($k) use ($s) { return get_post_meta($s->ID, $k, true); };
    $brand = $m('shoe_brand_name'); $model = $m('shoe_model_name');
    $pmin = (int) $m('shoe_price_min'); $pmax = (int) $m('shoe_price_max');
    $surface = (array) $m('shoe_surface'); $exp = (array) $m('shoe_experience');
    $pros = array_filter(array_map('trim', explode("\n", (string) $m('shoe_pros'))));
    $cons = array_filter(array_map('trim', explode("\n", (string) $m('shoe_cons'))));

    $html  = '<p>' . esc_html($s->post_excerpt) . ' In this review we look at how the ' . esc_html("$brand $model") . ' performs, who it suits, and whether it is worth ₹' . number_format($pmin) . '–₹' . number_format($pmax) . ' in India.</p>';
    $html .= '<h2>Who is the ' . esc_html($model) . ' for?</h2>';
    $html .= '<p>' . esc_html($m('shoe_best_for')) . ' It is suitable for ' . esc_html(strtolower(implode(', ', $exp))) . ' athletes and works best on ' . esc_html(strtolower(implode(' and ', $surface))) . ' surfaces.</p>';
    $html .= '<h2>Fit and upper</h2>';
    $html .= '<p>The ' . esc_html(strtolower($m('shoe_upper_material'))) . ' upper offers ' . esc_html(strtolower($m('shoe_breathability'))) . ' breathability — important in Indian summers. The fit is ' . esc_html(strtolower($m('shoe_width'))) . ' width with ' . esc_html(strtolower($m('shoe_arch'))) . ' arch support, so ' . (stripos($m('shoe_width'), 'narrow') !== false ? 'runners with wide feet should try before buying or go half a size up.' : 'most foot shapes will be comfortable in their normal size.') . '</p>';
    $html .= '<h2>Cushioning and ride</h2>';
    $html .= '<p>With ' . esc_html($m('shoe_midsole')) . ', a ' . (int) $m('shoe_stack_height') . ' mm stack and a ' . (int) $m('shoe_heel_drop') . ' mm drop, the ride is ' . esc_html(strtolower($m('shoe_cushioning'))) . ' in cushioning and ' . esc_html(strtolower($m('shoe_support'))) . ' in support. At ' . (int) $m('shoe_weight') . ' g it is ' . ((int) $m('shoe_weight') < 250 ? 'light enough for fast sessions.' : ((int) $m('shoe_weight') > 300 ? 'on the heavier side, which you notice at faster paces.' : 'average for its category.')) . '</p>';
    $html .= '<h2>Durability</h2>';
    $html .= '<p>The ' . esc_html($m('shoe_outsole')) . ' outsole earns a durability score of ' . (int) $m('shoe_durability') . '/5 from us. ' . ((int) $m('shoe_durability') >= 4 ? 'Expect it to comfortably outlast most rivals at this price.' : 'Treat it as a shoe for specific sessions rather than everyday mileage.') . '</p>';
    if ($pros) $html .= '<h2>What we liked</h2><ul><li>' . implode('</li><li>', array_map('esc_html', $pros)) . '</li></ul>';
    if ($cons) $html .= '<h2>What could be better</h2><ul><li>' . implode('</li><li>', array_map('esc_html', $cons)) . '</li></ul>';
    $html .= '<h2>Verdict</h2><p>' . esc_html($m('shoe_verdict')) . ' Overall SoleQuest rating: <strong>' . esc_html($m('shoe_rating')) . '/10</strong>.</p>';

    wp_update_post(array('ID' => $s->ID, 'post_content' => sq_blocks($html)));
    if (!$m('shoe_seo_title')) update_post_meta($s->ID, 'shoe_seo_title', "$brand $model Review India – Price, Specs & Verdict");
    if (!$m('shoe_seo_description')) update_post_meta($s->ID, 'shoe_seo_description', wp_trim_words($m('shoe_verdict'), 24, '') . ' Price ₹' . number_format($pmin) . ' in India.');
    update_post_meta($s->ID, 'rank_math_title', "$brand $model Review India – Price, Specs & Verdict");
    update_post_meta($s->ID, 'rank_math_description', 'Our ' . "$brand $model" . ' review: ' . wp_trim_words($s->post_excerpt, 18, '') . ' Price from ₹' . number_format($pmin) . '.');
    if ($m('shoe_primary_keyword')) update_post_meta($s->ID, 'rank_math_focus_keyword', $m('shoe_primary_keyword'));
    if (!$m('shoe_affiliate_amazon')) update_post_meta($s->ID, 'shoe_affiliate_amazon', 'https://www.amazon.in/s?k=' . rawurlencode("$brand $model"));
    if (!$m('shoe_affiliate_flipkart')) update_post_meta($s->ID, 'shoe_affiliate_flipkart', 'https://www.flipkart.com/search?q=' . rawurlencode("$brand $model"));
    WP_CLI::log("Shoe review body written: {$s->post_title}");
}

/* ---------------------------------------------------------------
 * 6. Menus
 * ------------------------------------------------------------- */
function sq_menu($name, $location, $items) {
    $menu = wp_get_nav_menu_object($name);
    $menu_id = $menu ? $menu->term_id : wp_create_nav_menu($name);
    foreach (wp_get_nav_menu_items($menu_id) ?: array() as $old) {
        wp_delete_post($old->ID, true);
    }
    $pos = 1;
    foreach ($items as $it) {
        wp_update_nav_menu_item($menu_id, 0, array_merge(array('menu-item-status' => 'publish', 'menu-item-position' => $pos++), $it));
    }
    $locs = get_theme_mod('nav_menu_locations', array());
    $locs[$location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locs);
    WP_CLI::log("Menu '$name' assigned to '$location'.");
}
function sq_page_item($id, $title = '') {
    return array('menu-item-object-id' => $id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-title' => $title);
}
function sq_url_item($url, $title) {
    return array('menu-item-url' => home_url($url), 'menu-item-type' => 'custom', 'menu-item-title' => $title);
}

sq_menu('Primary', 'primary', array(
    sq_url_item('/', 'Home'),
    sq_url_item('/shoes/', 'All Shoes'),
    sq_url_item('/shoe-finder/', 'Shoe Finder'),
    sq_page_item($page_ids['blog'], 'Blog'),
    sq_page_item($page_ids['compare'], 'Compare'),
    sq_page_item($page_ids['about'], 'About'),
));
sq_menu('Footer', 'footer', array(
    sq_page_item($page_ids['about'], 'About Us'),
    sq_page_item($page_ids['contact'], 'Contact'),
    sq_page_item($page_ids['affiliate-disclosure'], 'Affiliate Disclosure'),
    sq_page_item($page_ids['privacy-policy'], 'Privacy Policy'),
    sq_page_item($page_ids['terms'], 'Terms of Use'),
));

flush_rewrite_rules();
WP_CLI::success('SoleQuest content seeded: ' . count($pages) . ' pages, ' . count($posts) . ' posts, ' . count($shoes) . ' shoe reviews, 2 menus.');

<?php
/**
 * SoleQuest — extended shoe catalogue (38 additional real models).
 * Specs are manufacturer/reviewer figures (UK 8 / US 9 men's weights) and typical
 * Indian street prices as of late 2026. Verify prices before publishing affiliate claims.
 *
 * Run AFTER seed-shoes.php and BEFORE seed-content.php (which writes review bodies):
 *   sudo -u www-data wp --path=/var/www/html eval-file /tmp/seed-more-shoes.php
 */

if (!defined('ABSPATH')) {
    exit('Run this through WP-CLI eval-file.');
}

// Unify Decathlon's sub-brands (Kalenji / Kiprun) under one "Decathlon" brand term.
$kal = get_term_by('slug', 'kalenji', 'brand');
if ($kal && !term_exists('decathlon', 'brand')) {
    wp_update_term($kal->term_id, 'brand', array('name' => 'Decathlon', 'slug' => 'decathlon'));
}
foreach (get_posts(array('post_type' => 'shoe', 'numberposts' => -1, 'meta_key' => 'shoe_brand_name', 'meta_value' => 'Kalenji')) as $p) {
    update_post_meta($p->ID, 'shoe_brand_name', 'Decathlon');
}

foreach (array('Brooks', 'Hoka', 'Saucony', 'On', 'Under Armour', 'Decathlon') as $b) {
    if (!term_exists($b, 'brand')) wp_insert_term($b, 'brand');
}

/*
 * Columns:
 * title, brand, type, activities, [price_min, price_max], [weight g, drop mm, stack mm],
 * cushioning, support, width, arch, surfaces, experience,
 * upper, midsole, outsole, durability(1-5), breathability,
 * [rating/10, comfort/5, performance/5, value/5],
 * excerpt, best_for, pros, cons, verdict, keyword
 */
$D = array();
$add = function () use (&$D) { $D[] = func_get_args(); };

$BEG = array('Beginner'); $INT = array('Intermediate'); $ADV = array('Advanced');
$ALL = array('Beginner', 'Intermediate', 'Advanced'); $BI = array('Beginner', 'Intermediate'); $IA = array('Intermediate', 'Advanced');
$RT = array('Road', 'Treadmill'); $R = array('Road'); $RTR = array('Road', 'Track'); $GYM = array('Gym Floor'); $GT = array('Gym Floor', 'Treadmill'); $TRACK = array('Track'); $TRAIL = array('Trail');

/* ---------------- NIKE ---------------- */
$add('Nike Vomero 17', 'Nike', 'Running Shoes', array('daily-running', 'marathon'), array(14995, 15995), array(286, 10, 39),
    'High', 'Neutral', 'Standard', 'Medium', $RT, $ALL, 'Engineered mesh', 'ZoomX core with Cushlon 3.0 carrier', 'Waffle rubber', 4, 'Medium',
    array(8.5, 5, 4, 3), 'Nike finally put ZoomX in its premium daily trainer, and it shows on long runs.',
    'Easy and long runs for runners who want plush cushioning with Nike fit.',
    "ZoomX core makes it the softest Vomero yet\nStable for such a soft shoe\nExcellent heel lockdown", "Pricier than the Pegasus\nNot built for speed work",
    'The best Vomero in years: a genuinely premium cushioned trainer that keeps Nike fans from needing to look elsewhere for long-run comfort.', 'nike vomero 17 review india');
$add('Nike Invincible 3', 'Nike', 'Running Shoes', array('daily-running', 'marathon'), array(16995, 18995), array(310, 9, 40),
    'Maximum', 'Neutral', 'Standard', 'Medium', $RT, $ALL, 'Flyknit', 'Full ZoomX foam', 'Rubber', 4, 'Medium',
    array(8.4, 5, 3, 3), 'A tower of full-length ZoomX built purely for comfort and recovery runs.',
    'Recovery runs and heavier runners who want maximum impact protection.',
    "Enormous, bouncy full ZoomX stack\nWide, stable base\nVery comfortable Flyknit upper", "Heavy at 310g\nExpensive\nToo soft for tempo work",
    'If maximum softness is the goal, nothing from Nike beats the Invincible 3 — just keep it for easy days.', 'nike invincible 3 india');
$add('Nike Vaporfly 3', 'Nike', 'Running Shoes', array('marathon'), array(22995, 24995), array(196, 8, 40),
    'High', 'Neutral', 'Narrow', 'Medium', $R, $ADV, 'Flyknit', 'ZoomX with full-length carbon FlyPlate', 'Rubber patches', 2, 'High',
    array(9.2, 4, 5, 2), 'The super shoe that started it all, now lighter and more stable.',
    'Half and full marathon racing for experienced runners.',
    "Elite energy return\nUnder 200g\nMore stable than Vaporfly 2", "Short lifespan (~300 km)\nVery expensive\nSnug fit",
    'Still one of the fastest marathon shoes you can buy; worth it if race-day performance is the priority.', 'nike vaporfly 3 price india');
$add('Nike Alphafly 3', 'Nike', 'Running Shoes', array('marathon'), array(26995, 29995), array(218, 8, 40),
    'High', 'Neutral', 'Standard', 'Medium', $R, $ADV, 'Atomknit 3.0', 'ZoomX with Air Zoom pods and carbon FlyPlate', 'Rubber', 2, 'High',
    array(9.3, 4, 5, 2), 'Nike\'s flagship marathon racer: ZoomX, Air Zoom pods and a carbon plate in one.',
    'Marathon race day for runners targeting personal bests.',
    "Best-in-class propulsion late in a marathon\nSmoother transition than Alphafly 2\nSecure Atomknit upper", "Most expensive shoe here\nDurability is race-only\nAwkward at slow paces",
    'The ultimate marathon weapon if your budget allows it. Pure race-day gear.', 'nike alphafly 3 india');
$add('Nike Structure 25', 'Nike', 'Running Shoes', array('daily-running'), array(11995, 12995), array(300, 10, 37),
    'Moderate', 'Stability', 'Standard', 'Low', $RT, $ALL, 'Engineered mesh', 'Cushlon 3.0 with medial support', 'Rubber', 5, 'Medium',
    array(8.0, 4, 3, 4), 'Nike\'s stability trainer, rebuilt with softer foam and a wider base.',
    'Daily mileage for runners with flat feet or mild overpronation.',
    "Supportive without feeling harsh\nVery durable\nComfortable padded collar", "Heavy\nNot exciting at faster paces",
    'A reliable, comfortable stability shoe — the easy pick for Nike fans who need support.', 'nike structure 25 review');
$add('Nike Revolution 7', 'Nike', 'Running Shoes', array('daily-running', 'training'), array(3495, 3995), array(260, 10, 30),
    'Moderate', 'Neutral', 'Standard', 'Medium', array('Road', 'Treadmill', 'Gym Floor'), $BEG, 'Mesh', 'EVA foam', 'Rubber', 3, 'High',
    array(7.0, 3, 2, 5), 'Nike\'s entry-level runner: simple, light and very affordable.',
    'First-time runners, walking and light gym use on a tight budget.',
    "Very affordable\nLight and breathable\nWorks for walking and gym", "Foam packs down quickly\nThin outsole",
    'A sensible first shoe for beginners running under 15 km a week.', 'nike revolution 7 price india');
$add('Nike Free Metcon 6', 'Nike', 'Training Shoes', array('gym', 'training'), array(8995, 9995), array(300, 8, 26),
    'Light', 'Neutral', 'Standard', 'Medium', $GT, $ALL, 'Mesh with TPU cage', 'Free sole foam with flex grooves', 'Rubber with rope wrap', 4, 'High',
    array(7.9, 4, 4, 4), 'A hybrid trainer: flexible enough for sprints and HIIT, stable enough for moderate lifts.',
    'HIIT classes, circuits and mixed gym sessions.',
    "Flexible forefoot for agility work\nComfortable for short runs\nGood rope-climb protection", "Not stable enough for heavy squats\nRuns slightly narrow",
    'Ideal for class-based training; serious lifters should look at the Metcon 9.', 'nike free metcon 6 india');
$add('Nike Zoom Rival Sprint', 'Nike', 'Sprint Spikes', array('sprint'), array(4995, 5995), array(160, 3, 15),
    'Minimal', 'Neutral', 'Narrow', 'Medium', $TRACK, $BI, 'Mesh', 'Phylon heel wedge', 'Pebax plate with 6 removable spikes', 3, 'High',
    array(8.0, 3, 4, 5), 'An affordable, versatile spike for 100m to 400m.',
    'School and club sprinters starting out on synthetic tracks.',
    "Great value\nVersatile for 100–400m\nComfortable for a spike", "Plate is not very aggressive\nRuns narrow",
    'The best budget spike for young sprinters — buy this before a premium plate.', 'nike zoom rival sprint india');
$add('Nike Maxfly 2', 'Nike', 'Sprint Spikes', array('sprint'), array(17995, 19995), array(170, 3, 25),
    'Light', 'Neutral', 'Narrow', 'High', $TRACK, $ADV, 'Atomknit', 'ZoomX with Air Zoom unit', 'Carbon spike plate', 2, 'High',
    array(9.0, 3, 5, 2), 'Nike\'s elite sprint spike with ZoomX foam and a full carbon plate.',
    'Competitive 100m–400m sprinters.',
    "Aggressive, propulsive plate\nFoam reduces fatigue in rounds\nLockdown upper", "Expensive\nDemanding on calves",
    'A championship-level spike; only worth it if you are racing seriously.', 'nike maxfly 2 india');

/* ---------------- ADIDAS ---------------- */
$add('Adidas Adizero Boston 12', 'Adidas', 'Running Shoes', array('marathon', 'daily-running'), array(13999, 15999), array(265, 6, 39),
    'High', 'Neutral', 'Standard', 'Medium', $R, $IA, 'Engineered mesh', 'Lightstrike Pro and Lightstrike 2.0 with glass-fibre EnergyRods', 'Continental rubber', 3, 'High',
    array(8.8, 4, 5, 4), 'A tempo and long-run trainer that feels like a race shoe built to last.',
    'Marathon training workouts, tempo runs and budget race day.',
    "Fast and stable\nContinental grip in wet weather\nCheaper than plated racers", "Firm at slow paces\nFits a touch long",
    'One of the best value fast trainers available in India.', 'adidas boston 12 review india');
$add('Adidas Ultraboost Light', 'Adidas', 'Running Shoes', array('daily-running'), array(15999, 18999), array(300, 10, 30),
    'High', 'Neutral', 'Standard', 'Medium', $RT, $BI, 'Primeknit+', 'Light BOOST', 'Continental rubber', 4, 'Medium',
    array(7.8, 5, 3, 2), 'The lightest Ultraboost yet — still more lifestyle icon than performance trainer.',
    'Easy runs, walking and all-day wear.',
    "Very comfortable step-in feel\nGrippy Continental outsole\nLooks great off the run", "Heavy for a runner\nExpensive for what it does",
    'Buy it if you want one shoe for easy jogs and daily wear; serious runners have better options.', 'adidas ultraboost light india');
$add('Adidas Supernova Rise', 'Adidas', 'Running Shoes', array('daily-running'), array(11999, 12999), array(305, 10, 35),
    'High', 'Neutral', 'Standard', 'Medium', $RT, $ALL, 'Engineered mesh', 'Dreamstrike+', 'Rubber', 4, 'Medium',
    array(8.1, 4, 3, 4), 'A comfortable, stable daily trainer built around Adidas\' new Dreamstrike+ foam.',
    'Everyday mileage for beginner and intermediate runners.',
    "Comfortable and stable\nDurable\nGood value at sale prices", "Heavy\nUnexciting ride",
    'A dependable daily trainer that does nothing wrong — and nothing spectacular.', 'adidas supernova rise review');
$add('Adidas Duramo SL', 'Adidas', 'Running Shoes', array('daily-running', 'training'), array(3999, 4999), array(250, 10, 30),
    'Moderate', 'Neutral', 'Standard', 'Medium', array('Road', 'Treadmill', 'Gym Floor'), $BEG, 'Mesh', 'Lightmotion EVA', 'Adiwear rubber', 3, 'High',
    array(7.3, 3, 3, 5), 'A light, budget-friendly runner that also works in the gym.',
    'Beginners, walkers and casual gym-goers.',
    "Light for the price\nDurable Adiwear outsole\nVersatile", "Basic cushioning\nNarrow toe box",
    'One of the best sub-₹5,000 options for beginners.', 'adidas duramo sl price india');
$add('Adidas Dropset 3', 'Adidas', 'Training Shoes', array('gym', 'training'), array(10999, 11999), array(360, 6, 25),
    'Light', 'Neutral', 'Wide', 'Medium', $GYM, $IA, 'Mesh with TPU heel', 'Dual-density foam, firm heel', 'Rubber', 5, 'Medium',
    array(8.2, 4, 4, 3), 'A stable, wide-based strength trainer with a firm heel for lifting.',
    'Strength training, squats and deadlifts with occasional HIIT.',
    "Very stable for lifting\nWide toe box\nTough upper", "Heavy\nToo stiff for running",
    'A great lifting-first trainer, especially for wider feet.', 'adidas dropset 3 india');
$add('Adidas Adizero Prime SP 3', 'Adidas', 'Sprint Spikes', array('sprint'), array(15999, 17999), array(155, 2, 22),
    'Light', 'Neutral', 'Narrow', 'High', $TRACK, $ADV, 'Mesh', 'Lightstrike Pro', 'Full-length carbon plate with spikes', 2, 'High',
    array(8.8, 3, 5, 2), 'Adidas\' elite sprint spike with a full carbon plate and Lightstrike Pro foam.',
    'Competitive 60m–200m sprinters.',
    "Very aggressive and propulsive\nExtremely light", "Unforgiving for beginners\nExpensive",
    'A top-tier spike for advanced sprinters.', 'adidas prime sp 3 india');

/* ---------------- ASICS ---------------- */
$add('ASICS Novablast 4', 'ASICS', 'Running Shoes', array('daily-running', 'marathon'), array(12999, 13999), array(255, 8, 41),
    'High', 'Neutral', 'Standard', 'Medium', $RT, $ALL, 'Engineered woven', 'FF BLAST+ ECO', 'AHAR rubber', 4, 'High',
    array(8.9, 5, 4, 4), 'Bouncy, fun and versatile: the Novablast is the daily trainer runners actually enjoy.',
    'Daily runs, long runs and the odd tempo session.',
    "Lively, bouncy ride\nLight for the stack\nGreat value", "Upper is warm in summer\nOutsole coverage is partial",
    'Our favourite all-round daily trainer under ₹14,000.', 'asics novablast 4 review india');
$add('ASICS Gel-Cumulus 26', 'ASICS', 'Running Shoes', array('daily-running'), array(11999, 12999), array(272, 8, 38),
    'Moderate', 'Neutral', 'Standard', 'Medium', $RT, $ALL, 'Engineered mesh', 'FF BLAST+ with PureGEL', 'AHAR rubber', 5, 'Medium',
    array(8.4, 4, 3, 4), 'A comfortable, durable everyday trainer that suits almost everyone.',
    'Beginners and daily mileage runners who want comfort and durability.',
    "Very durable\nComfortable for all paces up to tempo\nSafe, stable ride", "Not exciting\nSlightly heavy",
    'A safe, long-lasting daily trainer — a great first serious running shoe.', 'asics cumulus 26 india');
$add('ASICS Superblast 2', 'ASICS', 'Running Shoes', array('marathon', 'daily-running'), array(19999, 21999), array(239, 8, 45),
    'Maximum', 'Neutral', 'Standard', 'Medium', $R, $IA, 'Engineered woven', 'FF TURBO+ and FF BLAST+', 'ASICSGRIP', 4, 'High',
    array(9.2, 5, 5, 3), 'A plateless super trainer: enormous stack, very light and incredibly versatile.',
    'Long runs, tempo runs and even marathon racing without a plate.',
    "Light for a max-stack shoe\nVersatile from easy to fast\nDurable", "Expensive\nOften sold out in India",
    'If you can buy only one premium shoe, make it this one.', 'asics superblast 2 india');
$add('ASICS GT-2000 13', 'ASICS', 'Running Shoes', array('daily-running'), array(12999, 13999), array(278, 8, 37),
    'Moderate', 'Stability', 'Standard', 'Low', $RT, $ALL, 'Engineered mesh', 'FF BLAST+ with 3D Guidance System', 'AHAR rubber', 5, 'Medium',
    array(8.3, 4, 3, 4), 'A lighter, softer stability shoe for runners who need some guidance.',
    'Daily training for overpronators and flat-footed runners.',
    "Gentle, unobtrusive support\nDurable\nGood value vs Kayano", "Average breathability\nPlain ride",
    'A cheaper, lighter alternative to the Kayano for mild overpronators.', 'asics gt 2000 13 review');
$add('ASICS Jolt 4', 'ASICS', 'Running Shoes', array('daily-running'), array(2999, 3799), array(280, 10, 27),
    'Light', 'Neutral', 'Wide', 'Medium', $RT, $BEG, 'Mesh', 'Amplifoam', 'AHAR rubber', 4, 'Medium',
    array(7.2, 3, 2, 5), 'A tough, budget ASICS with a wide fit and long-lasting outsole.',
    'Beginners and walkers on a tight budget, especially with wide feet.',
    "Very cheap\nDurable outsole\nWide fit", "Firm cushioning\nHeavy for its size",
    'A sturdy budget pick that outlasts its rivals.', 'asics jolt 4 price india');

/* ---------------- PUMA ---------------- */
$add('Puma Velocity Nitro 3', 'Puma', 'Running Shoes', array('daily-running', 'marathon'), array(9999, 11999), array(259, 10, 36),
    'High', 'Neutral', 'Standard', 'Medium', $RT, $ALL, 'Engineered mesh', 'Nitro foam', 'PUMAGRIP', 4, 'High',
    array(8.7, 4, 4, 5), 'Puma\'s value-packed daily trainer with nitrogen-infused foam and superb grip.',
    'Daily runs and long runs on a mid-range budget.',
    "Excellent value, often on sale\nGrippy outsole\nLight and responsive", "Upper is basic\nSlightly narrow forefoot",
    'Arguably the best value daily trainer in India right now.', 'puma velocity nitro 3 india');
$add('Puma Deviate Nitro 3', 'Puma', 'Running Shoes', array('marathon'), array(13999, 15999), array(270, 8, 39),
    'High', 'Neutral', 'Standard', 'Medium', $R, $IA, 'Engineered mesh', 'Nitro Elite with carbon PWRPLATE', 'PUMAGRIP', 3, 'High',
    array(8.9, 4, 5, 4), 'A carbon-plated trainer that can race marathons at a fraction of super-shoe prices.',
    'Marathon training and budget race day.',
    "Carbon plate at mid-range price\nDurable for a plated shoe\nGreat grip", "Firm for easy runs\nHeavier than pure racers",
    'The smart buy for runners who want a plate without spending ₹25,000.', 'puma deviate nitro 3 review');
$add('Puma MagMax Nitro', 'Puma', 'Running Shoes', array('daily-running'), array(13999, 14999), array(300, 10, 45),
    'Maximum', 'Neutral', 'Standard', 'Medium', $R, $ALL, 'Engineered mesh', 'Nitro foam (max stack)', 'PUMAGRIP', 4, 'Medium',
    array(8.4, 5, 3, 3), 'Puma\'s maximum-cushion trainer for recovery days and long, slow runs.',
    'Recovery runs and heavier runners.',
    "Huge cushioned stack\nStable base\nGrippy", "Heavy\nToo soft for speed",
    'A comfortable max-stack option, best on easy days.', 'puma magmax nitro india');

/* ---------------- NEW BALANCE ---------------- */
$add('New Balance Fresh Foam X 880v14', 'New Balance', 'Running Shoes', array('daily-running'), array(13999, 14999), array(289, 10, 38),
    'Moderate', 'Neutral', 'Wide', 'Medium', $RT, $ALL, 'Engineered mesh', 'Fresh Foam X', 'Rubber', 5, 'Medium',
    array(8.3, 4, 3, 4), 'A durable, no-nonsense daily trainer available in wide fits.',
    'Daily mileage for runners who want comfort and wide sizing.',
    "Available in wide widths\nVery durable\nComfortable upper", "Heavy\nUninspiring at speed",
    'A workhorse trainer, especially good for wide feet.', 'new balance 880v14 india');
$add('New Balance FuelCell Rebel v4', 'New Balance', 'Running Shoes', array('daily-running', 'marathon'), array(13999, 14999), array(213, 6, 35),
    'Moderate', 'Neutral', 'Standard', 'Medium', $RTR, $IA, 'Engineered mesh', 'FuelCell (PEBA blend)', 'Rubber', 3, 'High',
    array(8.8, 4, 5, 4), 'Light, bouncy and fun — a tempo trainer that can do everything fast.',
    'Tempo runs, intervals and shorter races.',
    "Very light\nBouncy PEBA-blend foam\nFun at all paces", "Outsole wears quickly\nLess stable on corners",
    'One of the most enjoyable fast trainers you can buy.', 'new balance rebel v4 review');
$add('New Balance FuelCell SC Elite v4', 'New Balance', 'Running Shoes', array('marathon'), array(22999, 24999), array(210, 4, 40),
    'High', 'Neutral', 'Standard', 'Medium', $R, $ADV, 'Engineered mesh', 'FuelCell PEBA with Energy Arc carbon plate', 'Rubber', 2, 'High',
    array(9.0, 4, 5, 2), 'New Balance\'s marathon super shoe with a soft, rockered ride.',
    'Marathon racing.',
    "Soft, bouncy and propulsive\nLow drop suits midfoot strikers", "Expensive\nRace-only durability",
    'A top-tier marathon racer with a softer feel than most rivals.', 'new balance sc elite v4 india');

/* ---------------- BROOKS ---------------- */
$add('Brooks Ghost 16', 'Brooks', 'Running Shoes', array('daily-running'), array(11999, 13999), array(286, 12, 35),
    'Moderate', 'Neutral', 'Wide', 'Medium', $RT, $ALL, 'Engineered mesh', 'DNA Loft v3', 'RoadTack rubber', 5, 'Medium',
    array(8.6, 5, 3, 4), 'The definition of a dependable daily trainer: smooth, comfortable and long-lasting.',
    'Beginners and daily mileage runners.',
    "Smooth heel-to-toe transition\nVery durable\nWide sizes available", "Not fast\nHigh drop won't suit everyone",
    'A safe, comfortable choice that suits most runners.', 'brooks ghost 16 india');
$add('Brooks Glycerin 21', 'Brooks', 'Running Shoes', array('daily-running', 'marathon'), array(15999, 16999), array(289, 10, 38),
    'Maximum', 'Neutral', 'Standard', 'Medium', $R, $ALL, 'Engineered mesh', 'DNA Loft v3 (nitrogen-infused)', 'RoadTack rubber', 5, 'Medium',
    array(8.5, 5, 3, 3), 'Brooks\' premium cushioned trainer for long, comfortable kilometres.',
    'Long runs and recovery runs.',
    "Plush and smooth\nVery durable\nPremium upper", "Expensive\nHeavy",
    'Premium comfort for long runs if you prefer a smooth, non-bouncy ride.', 'brooks glycerin 21 review');
$add('Brooks Adrenaline GTS 24', 'Brooks', 'Running Shoes', array('daily-running'), array(13999, 14999), array(289, 12, 36),
    'Moderate', 'Stability', 'Wide', 'Low', $RT, $ALL, 'Engineered mesh', 'DNA Loft v3 with GuideRails', 'Rubber', 5, 'Medium',
    array(8.6, 4, 3, 4), 'The most popular stability shoe in the world, now softer.',
    'Daily mileage for overpronators and flat feet.',
    "GuideRails support feels natural\nVery durable\nWide sizes", "Heavy\nHigh drop",
    'The benchmark stability shoe — reliable, comfortable and supportive.', 'brooks adrenaline gts 24 india');

/* ---------------- HOKA ---------------- */
$add('Hoka Clifton 9', 'Hoka', 'Running Shoes', array('daily-running'), array(13999, 14999), array(248, 5, 32),
    'High', 'Neutral', 'Standard', 'Medium', $RT, $ALL, 'Engineered knit', 'CMEVA', 'Rubber', 3, 'Medium',
    array(8.7, 5, 3, 3), 'Light, soft and rockered — the Hoka most runners should start with.',
    'Daily runs and walking for runners who want lightweight cushioning.',
    "Light for the cushioning\nSmooth rocker\nComfortable for all-day wear", "Exposed foam wears fast\nPricey",
    'A light, cushioned daily trainer that converts runners to Hoka.', 'hoka clifton 9 india');
$add('Hoka Bondi 8', 'Hoka', 'Running Shoes', array('daily-running'), array(16999, 17999), array(307, 4, 33),
    'Maximum', 'Neutral', 'Wide', 'Medium', $RT, $ALL, 'Engineered mesh', 'CMEVA (max cushion)', 'Rubber', 4, 'Medium',
    array(8.3, 5, 2, 3), 'Hoka\'s most cushioned road shoe, loved by runners and walkers alike.',
    'Recovery runs, walking and runners with joint pain.',
    "Huge cushioning\nWide, stable base\nWide fit available", "Heavy\nExpensive",
    'The comfort king for recovery days and long walks.', 'hoka bondi 8 india');
$add('Hoka Mach 6', 'Hoka', 'Running Shoes', array('daily-running', 'marathon'), array(13999, 14999), array(230, 5, 37),
    'Moderate', 'Neutral', 'Standard', 'Medium', $RTR, $IA, 'Engineered mesh', 'Supercritical EVA', 'Rubber', 3, 'High',
    array(8.7, 4, 5, 4), 'A light, snappy plateless trainer for tempo days.',
    'Tempo runs, intervals and fast daily runs.',
    "Light and responsive\nBreathable\nVersatile", "Firmer than other Hokas\nOutsole wear",
    'A great fast-day trainer without the price of a plated shoe.', 'hoka mach 6 review');
$add('Hoka Speedgoat 6', 'Hoka', 'Trail Shoes', array('daily-running'), array(14999, 15999), array(278, 5, 40),
    'High', 'Neutral', 'Standard', 'Medium', $TRAIL, $ALL, 'Engineered mesh', 'CMEVA', 'Vibram Megagrip with 5mm lugs', 4, 'Medium',
    array(8.8, 5, 4, 3), 'Hoka\'s legendary trail shoe: cushioned, grippy and ready for the hills.',
    'Trail running in the Western Ghats, Himalayan treks and muddy monsoon trails.',
    "Outstanding Vibram grip\nCushioned for long trail days\nLighter than before", "Pricey\nNarrow for some",
    'The best all-round trail shoe for Indian mountain and monsoon trails.', 'hoka speedgoat 6 india');

/* ---------------- SAUCONY ---------------- */
$add('Saucony Endorphin Speed 4', 'Saucony', 'Running Shoes', array('marathon', 'daily-running'), array(14999, 16999), array(233, 8, 36),
    'High', 'Neutral', 'Standard', 'Medium', $RTR, $IA, 'Engineered mesh', 'PWRRUN PB with nylon plate', 'PWRTRAC rubber', 3, 'High',
    array(9.0, 4, 5, 4), 'The benchmark fast trainer: a PEBA midsole with a forgiving nylon plate.',
    'Tempo runs, long runs with pace work and marathon racing.',
    "Fast but forgiving\nVersatile from easy to race pace\nLight", "Narrow heel\nPrice",
    'Our pick for the best all-round fast trainer.', 'saucony endorphin speed 4 india');
$add('Saucony Ride 17', 'Saucony', 'Running Shoes', array('daily-running'), array(11999, 12999), array(266, 8, 35),
    'Moderate', 'Neutral', 'Standard', 'Medium', $RT, $ALL, 'Engineered mesh', 'PWRRUN+', 'Rubber', 4, 'Medium',
    array(8.3, 4, 3, 4), 'A balanced, comfortable daily trainer that does everything well.',
    'Everyday running for beginners and intermediates.',
    "Balanced ride\nComfortable upper\nGood durability", "Not exciting\nAverage grip on wet roads",
    'A dependable, well-rounded daily trainer.', 'saucony ride 17 review');

/* ---------------- ON ---------------- */
$add('On Cloudmonster 2', 'On', 'Running Shoes', array('daily-running'), array(17990, 18990), array(305, 6, 41),
    'Maximum', 'Neutral', 'Standard', 'Medium', $R, $BI, 'Engineered mesh', 'Helion HF with Speedboard', 'Rubber', 3, 'Medium',
    array(8.1, 4, 3, 2), 'On\'s maximum-cushion trainer with its signature CloudTec pods.',
    'Easy runs and walking for runners who like On\'s firmer, rolling feel.',
    "Distinctive rolling ride\nPremium build\nLooks great", "Expensive\nHeavy\nStones get stuck in the pods",
    'A premium, stylish cruiser — but you pay for the brand.', 'on cloudmonster 2 india');

/* ---------------- SKECHERS ---------------- */
$add('Skechers GOrun Razor 4', 'Skechers', 'Running Shoes', array('daily-running', 'marathon'), array(8999, 10999), array(200, 6, 28),
    'Light', 'Neutral', 'Standard', 'Medium', $RTR, $IA, 'Engineered mesh', 'Hyper Burst', 'Goodyear rubber', 3, 'High',
    array(8.4, 3, 4, 5), 'An underrated, featherweight tempo shoe at a bargain price.',
    'Tempo runs and 5K–half marathon racing on a budget.',
    "Under 200g\nGreat value\nGoodyear grip", "Low stack for long runs\nLimited availability",
    'A hidden gem for fast running on a budget.', 'skechers gorun razor 4 review');
$add('Skechers Max Cushioning Elite 2.0', 'Skechers', 'Walking Shoes', array('daily-running'), array(7999, 9999), array(260, 6, 40),
    'Maximum', 'Neutral', 'Wide', 'Medium', $RT, $BEG, 'Engineered mesh', 'Hyper Burst Pro', 'Goodyear rubber', 4, 'Medium',
    array(7.8, 5, 2, 4), 'A plush, high-stack shoe for walking and easy jogging.',
    'Walking, standing all day and easy jogs.',
    "Very soft\nWide fit\nGood price", "Unstable at speed\nPlain design",
    'A comfortable walking and easy-run shoe at a fair price.', 'skechers max cushioning elite 2 india');

/* ---------------- UNDER ARMOUR ---------------- */
$add('Under Armour TriBase Reign 6', 'Under Armour', 'Training Shoes', array('gym', 'training'), array(10999, 12999), array(340, 6, 21),
    'Minimal', 'Neutral', 'Standard', 'Medium', $GYM, $IA, 'Mesh with TPU overlays', 'Micro G foam', 'TriBase rubber', 5, 'Medium',
    array(8.1, 3, 4, 3), 'A low, stable trainer built for lifting and functional fitness.',
    'Strength training and CrossFit-style workouts.',
    "Very stable low platform\nGreat ground feel\nDurable", "Heavy\nNot for running",
    'A solid alternative to the Metcon and Nano for lifters.', 'under armour tribase reign 6 india');

/* ---------------- REEBOK ---------------- */
$add('Reebok Floatride Energy 5', 'Reebok', 'Running Shoes', array('daily-running'), array(7999, 9999), array(255, 9, 30),
    'Moderate', 'Neutral', 'Standard', 'Medium', $RT, $ALL, 'Mesh', 'Floatride Energy foam', 'Rubber', 4, 'High',
    array(8.0, 4, 3, 5), 'A light, versatile and affordable daily trainer.',
    'Daily runs on a mid-range budget.',
    "Light and versatile\nGreat value on sale\nBreathable", "Firm-ish ride\nPlain upper",
    'A great value trainer that punches above its price.', 'reebok floatride energy 5 india');

/* ---------------- DECATHLON ---------------- */
$add('Decathlon Kiprun KD900', 'Decathlon', 'Running Shoes', array('marathon', 'daily-running'), array(9999, 11999), array(250, 8, 38),
    'High', 'Neutral', 'Standard', 'Medium', $R, $IA, 'Engineered mesh', 'PEBA/EVA blend', 'Rubber', 3, 'High',
    array(8.2, 4, 4, 5), 'Decathlon\'s premium trainer delivers super-foam bounce at a mid-range price.',
    'Tempo runs and long runs for value-focused runners.',
    "PEBA-blend foam at a low price\nEasy returns at Decathlon\nLight", "Fit is a little long\nLimited colours",
    'One of the best value fast trainers in India, especially with Decathlon\'s return policy.', 'kiprun kd900 review');

/* ---------------------------------------------------------------- */
$created = 0; $updated = 0;
foreach ($D as $s) {
    list($title, $brand, $type, $acts, $price, $dims, $cush, $support, $width, $arch, $surf, $exp,
         $upper, $midsole, $outsole, $dur, $breath, $ratings, $excerpt, $best_for, $pros, $cons, $verdict, $kw) = $s;
    $slug = sanitize_title($title);
    $model = trim(preg_replace('/^' . preg_quote($brand, '/') . '\s*/', '', $title));

    $existing = get_page_by_path($slug, OBJECT, 'shoe');
    $data = array(
        'post_type' => 'shoe', 'post_title' => $title, 'post_name' => $slug,
        'post_excerpt' => $excerpt, 'post_status' => 'publish', 'post_author' => 1,
    );
    if ($existing) { $data['ID'] = $existing->ID; $id = wp_update_post($data, true); $updated++; }
    else { $data['post_content'] = '<!-- wp:paragraph --><p>' . esc_html($excerpt) . '</p><!-- /wp:paragraph -->'; $id = wp_insert_post($data, true); $created++; }
    if (is_wp_error($id)) { WP_CLI::warning("$title: " . $id->get_error_message()); continue; }

    $meta = array(
        'shoe_brand_name' => $brand, 'shoe_model_name' => $model,
        'shoe_price_min' => $price[0], 'shoe_price_max' => $price[1],
        'shoe_weight' => $dims[0], 'shoe_heel_drop' => $dims[1], 'shoe_stack_height' => $dims[2],
        'shoe_cushioning' => $cush, 'shoe_support' => $support, 'shoe_width' => $width, 'shoe_arch' => $arch,
        'shoe_surface' => $surf, 'shoe_experience' => $exp,
        'shoe_upper_material' => $upper, 'shoe_midsole' => $midsole, 'shoe_outsole' => $outsole,
        'shoe_durability' => $dur, 'shoe_breathability' => $breath,
        'shoe_rating' => $ratings[0], 'shoe_comfort_rating' => $ratings[1], 'shoe_performance_rating' => $ratings[2], 'shoe_value_rating' => $ratings[3],
        'shoe_best_for' => $best_for, 'shoe_pros' => $pros, 'shoe_cons' => $cons, 'shoe_verdict' => $verdict,
        'shoe_primary_keyword' => $kw,
    );
    foreach ($meta as $k => $v) update_post_meta($id, $k, $v);
    wp_set_object_terms($id, $acts, 'activity');
    wp_set_object_terms($id, array($brand), 'brand');
    wp_set_object_terms($id, array($type), 'shoe_category');
}
WP_CLI::success("Extended catalogue: $created created, $updated updated (" . count($D) . ' models).');

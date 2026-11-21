<?php
/**
 * Homepage (v2) — every number on this page is computed from the shoe database.
 *
 * @package SoleQuest
 */

get_header();

$stats  = solequest_shoe_stats();
$boards = solequest_leaderboards(5);
$acts   = solequest_activity_stats();
$hero   = !empty($boards['top-rated']['rows']) ? $boards['top-rated']['rows'][0] : null;
$brands = get_terms(array('taxonomy' => 'brand', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC'));
list($hero_color) = $hero ? solequest_brand_colors($hero['brand']) : array('#c8ff00');
?>

<section class="hero">
    <div class="hero__bg" aria-hidden="true">
        <div class="hero__grid-lines"></div>
        <div class="blob blob--lime"></div>
        <div class="blob blob--cyan"></div>
    </div>
    <div class="container hero__inner">
        <div class="hero__content">
            <span class="hero__kicker" data-reveal="fade"><b>New</b> <?php echo esc_html($stats['count']); ?> shoes · <?php echo esc_html($stats['brands']); ?> brands · Indian prices</span>
            <h1 class="hero__title">
                <span class="line"><span>Run</span></span>
                <span class="line"><span class="outline">faster.</span></span>
                <span class="line"><span class="accent">Choose smarter.</span></span>
            </h1>
            <p class="hero__subtitle" data-reveal style="--d:.3s">Data-backed reviews of running, gym and sprint shoes — real specs, verified Indian prices and a finder that matches the shoe to your feet.</p>
            <div class="hero__actions" data-reveal style="--d:.4s">
                <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>" class="btn btn--accent btn--lg">Find my shoe <span class="arrow">→</span></a>
                <a href="<?php echo esc_url(get_post_type_archive_link('shoe')); ?>" class="btn btn--outline btn--lg">Explore all <?php echo esc_html($stats['count']); ?> shoes</a>
            </div>
            <div class="hero__trust" data-reveal style="--d:.5s">
                <div><strong data-count="<?php echo esc_attr($stats['avg_rating']); ?>" data-decimals="1">0</strong>avg. rating</div>
                <div><strong data-count="<?php echo esc_attr($stats['lightest']); ?>">0</strong>grams, lightest</div>
                <div><strong data-count="<?php echo esc_attr($stats['min_price']); ?>" data-prefix="₹" data-grouping>0</strong>cheapest pick</div>
            </div>
        </div>

        <?php if ($hero) : ?>
        <div class="hero-stage" style="--brand:<?php echo esc_attr($hero_color); ?>;--d:.2s" data-reveal="scale">
            <div class="hero-stage__ring"></div>
            <div class="hero-stage__ring hero-stage__ring--2"></div>
            <div class="hero-stage__glow"></div>
            <div class="hero-stage__shoe"><?php echo solequest_shoe_art($hero); ?></div>
            <div class="hero-chip hero-chip--1">Rating<strong><?php echo esc_html(number_format($hero['rating'], 1)); ?><em>/10</em></strong></div>
            <div class="hero-chip hero-chip--2">Weight<strong><?php echo esc_html($hero['weight']); ?><em>g</em></strong></div>
            <div class="hero-chip hero-chip--3">Stack<strong><?php echo esc_html($hero['stack']); ?><em>mm</em></strong></div>
            <div class="hero-chip hero-chip--4">Drop<strong><?php echo esc_html($hero['drop']); ?><em>mm</em></strong></div>
            <p class="hero-stage__caption">#1 rated: <a href="<?php echo esc_url($hero['url']); ?>"><?php echo esc_html($hero['title']); ?></a></p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php if (!is_wp_error($brands) && $brands) : ?>
<div class="marquee" aria-label="Brands we review">
    <div class="marquee__track">
        <?php for ($k = 0; $k < 2; $k++) foreach ($brands as $b) : ?>
            <a class="marquee__item" href="<?php echo esc_url(get_term_link($b)); ?>"<?php echo $k ? ' aria-hidden="true" tabindex="-1"' : ''; ?>><?php echo esc_html($b->name); ?></a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="stats" data-reveal>
            <div class="stat"><div class="stat__value"><span data-count="<?php echo esc_attr($stats['count']); ?>">0</span></div><div class="stat__label">Shoes in the database</div></div>
            <div class="stat"><div class="stat__value"><span data-count="<?php echo esc_attr($stats['brands']); ?>">0</span></div><div class="stat__label">Brands compared</div></div>
            <div class="stat"><div class="stat__value"><span class="accent" data-count="<?php echo esc_attr($stats['avg_rating']); ?>" data-decimals="1">0</span><small>/10</small></div><div class="stat__label">Average SoleQuest rating</div></div>
            <div class="stat"><div class="stat__value"><span data-count="<?php echo esc_attr(count($acts)); ?>">0</span></div><div class="stat__label">Activities covered</div></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section__head">
            <div class="section__head-text" data-reveal>
                <span class="eyebrow">Shop by activity</span>
                <h2 class="section__title">How do you move?</h2>
            </div>
            <a class="link-arrow" href="<?php echo esc_url(get_post_type_archive_link('shoe')); ?>" data-reveal>All shoes <span class="arrow">→</span></a>
        </div>
        <div class="activity-grid" data-stagger=".07">
            <?php $n = 0; foreach ($acts as $slug => $a) : $n++; $term = get_term_by('slug', $slug, 'activity'); if (!$term) continue; ?>
            <a href="<?php echo esc_url(get_term_link($term)); ?>" class="activity-card">
                <span class="activity-card__num">0<?php echo $n; ?></span>
                <span class="activity-card__icon" aria-hidden="true"><?php echo solequest_activity_icon($slug); ?></span>
                <div>
                    <h3 class="activity-card__title"><?php echo esc_html($a['name']); ?></h3>
                    <div class="activity-card__meta">
                        <span><b><?php echo esc_html($a['count']); ?></b> shoes · from <b><?php echo esc_html(solequest_inr($a['min_price'])); ?></b></span>
                        <?php if ($a['top']) : ?><span>Top pick: <?php echo esc_html($a['top']['title']); ?></span><?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section__head">
            <div class="section__head-text" data-reveal>
                <span class="eyebrow">Leaderboards</span>
                <h2 class="section__title">Ranked by the data</h2>
                <p class="section__subtitle">Live rankings computed from every shoe in our database. Best Value weighs rating against Indian street price.</p>
            </div>
        </div>
        <div class="board" data-reveal>
            <div class="tabs" role="tablist" aria-label="Leaderboards">
                <?php $first = true; foreach ($boards as $key => $b) : ?>
                <button class="tab" role="tab" id="tab-<?php echo esc_attr($key); ?>" aria-controls="panel-<?php echo esc_attr($key); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>">
                    <span><?php echo esc_html($b['label']); ?></span><small><?php echo esc_html($b['metric'] === 'value_index' ? 'score' : $b['unit']); ?></small>
                </button>
                <?php $first = false; endforeach; ?>
            </div>
            <div class="board__panels">
                <?php foreach ($boards as $key => $b) :
                    $vals = wp_list_pluck($b['rows'], $b['metric']);
                    $max = $vals ? max($vals) : 1; $min = $vals ? min($vals) : 0;
                ?>
                <div class="board__panel" role="tabpanel" id="panel-<?php echo esc_attr($key); ?>" aria-labelledby="tab-<?php echo esc_attr($key); ?>" hidden>
                    <?php foreach ($b['rows'] as $i => $r) :
                        $v = $r[$b['metric']];
                        // lower-is-better boards (lightest) get inverted bars
                        $w = $b['metric'] === 'weight' ? ($min / max(1, $v)) * 100 : ($v / max(1, $max)) * 100;
                    ?>
                    <a class="lb-row" href="<?php echo esc_url($r['url']); ?>">
                        <span class="lb-row__rank"><?php echo $i + 1; ?></span>
                        <span class="lb-row__art"><?php echo solequest_shoe_art($r); ?></span>
                        <span class="lb-row__name">
                            <strong><?php echo esc_html($r['title']); ?></strong>
                            <small><?php echo esc_html($r['brand']); ?> · <?php echo esc_html(solequest_inr($r['price'])); ?></small>
                            <span class="lb-row__bar"><i style="--w:<?php echo esc_attr(round($w)); ?>%;width:<?php echo esc_attr(round($w)); ?>%"></i></span>
                        </span>
                        <span class="lb-row__metric"><?php echo esc_html($b['metric'] === 'rating' ? number_format($v, 1) : round($v)); ?><small><?php echo esc_html($b['unit']); ?></small></span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section__head">
            <div class="section__head-text" data-reveal>
                <span class="eyebrow">Fresh reviews</span>
                <h2 class="section__title">Latest on the bench</h2>
            </div>
            <a class="link-arrow" href="<?php echo esc_url(get_post_type_archive_link('shoe')); ?>" data-reveal>View all <span class="arrow">→</span></a>
        </div>
        <div class="shoe-grid" data-stagger=".06">
            <?php
            $latest = new WP_Query(array('post_type' => 'shoe', 'post_status' => 'publish', 'posts_per_page' => 8, 'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true));
            while ($latest->have_posts()) : $latest->the_post();
                get_template_part('template-parts/shoe-card');
            endwhile; wp_reset_postdata();
            ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="finder-cta" data-reveal="scale">
            <div>
                <h2 class="finder-cta__title">Not sure? Let the data pick.</h2>
                <p class="finder-cta__text">Eight quick questions. Our scoring engine weighs activity, budget, cushioning, foot shape and support against all <?php echo esc_html($stats['count']); ?> shoes.</p>
                <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>" class="btn btn--accent btn--lg">Take the 60-second quiz <span class="arrow">→</span></a>
            </div>
            <ol class="finder-cta__steps">
                <li><b>01</b> Tell us how you train</li>
                <li><b>02</b> Set your budget and feel</li>
                <li><b>03</b> Get ranked matches with reasons</li>
            </ol>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section__head">
            <div class="section__head-text" data-reveal>
                <span class="eyebrow">Guides &amp; articles</span>
                <h2 class="section__title">Learn before you buy</h2>
            </div>
            <a class="link-arrow" href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/blog/')); ?>" data-reveal>All articles <span class="arrow">→</span></a>
        </div>
        <div class="post-grid" data-stagger=".08">
            <?php
            $posts = new WP_Query(array('post_type' => 'post', 'posts_per_page' => 4, 'no_found_rows' => true));
            $i = 0;
            while ($posts->have_posts()) : $posts->the_post(); $i++;
                get_template_part('template-parts/post-card', null, array('index' => $i, 'feature' => $i === 1));
            endwhile; wp_reset_postdata();
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>

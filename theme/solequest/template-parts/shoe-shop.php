<?php
/**
 * Template Part: Shoe shop (live filters + grid)
 * $args: 'title', 'subtitle', 'eyebrow', 'locked' => 'activity:gym' | 'brand:nike' | 'type:running-shoes'
 *
 * @package SoleQuest
 */

$all = solequest_shoes_dataset();
$locked = isset($args['locked']) ? $args['locked'] : '';
$prices = array_filter(wp_list_pluck($all, 'price'));
$weights = array_filter(wp_list_pluck($all, 'weight'));
$drops = array_filter(wp_list_pluck($all, 'drop'), function ($v) { return $v !== '' && $v !== null; });
$pmax = $prices ? (int) (ceil(max($prices) / 1000) * 1000) : 30000;
$pmin = $prices ? (int) (floor(min($prices) / 1000) * 1000) : 0;
$wmax = $weights ? (int) (ceil(max($weights) / 10) * 10) : 400;
$wmin = $weights ? (int) (floor(min($weights) / 10) * 10) : 150;
$dmax = $drops ? (int) ceil(max($drops)) : 12;

$activity_terms = get_terms(array('taxonomy' => 'activity', 'hide_empty' => true));
$brand_terms = get_terms(array('taxonomy' => 'brand', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC'));
$type_terms = get_terms(array('taxonomy' => 'shoe_category', 'hide_empty' => true));
$cushions = array('1' => 'Minimal', '2' => 'Light', '3' => 'Moderate', '4' => 'High', '5' => 'Maximum');

global $wp_query;
$total = $wp_query->post_count;
?>
<div class="page-header">
    <div class="container">
        <?php solequest_breadcrumbs(); ?>
        <div class="page-header__row">
            <div>
                <?php if (!empty($args['eyebrow'])) : ?><span class="eyebrow"><?php echo esc_html($args['eyebrow']); ?></span><?php endif; ?>
                <h1 class="page-header__title"><?php echo wp_kses($args['title'], array('span' => array())); ?></h1>
                <?php if (!empty($args['subtitle'])) : ?><p class="page-header__subtitle"><?php echo esc_html($args['subtitle']); ?></p><?php endif; ?>
            </div>
            <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>" class="btn btn--outline">Not sure? Take the quiz <span class="arrow">→</span></a>
        </div>
    </div>
</div>

<div class="container">
    <div class="shop" id="shop" data-locked="<?php echo esc_attr($locked); ?>">
        <aside class="filters" id="filters" aria-label="Filter shoes">
            <div class="filters__head">
                <h2>Filters</h2>
                <button type="button" class="filters__reset" id="filters-reset">Reset all</button>
            </div>

            <div class="field-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <label class="screen-reader-text" for="f-q">Search shoes</label>
                <input type="search" id="f-q" class="field" placeholder="Search model…" autocomplete="off">
            </div>

            <?php if (!is_wp_error($activity_terms) && $activity_terms) : ?>
            <div class="filter-group">
                <span class="filter-group__label">Activity</span>
                <div class="filter-chips" data-filter-group="activity">
                    <?php foreach ($activity_terms as $t) : ?>
                        <button type="button" class="chip" aria-pressed="false" data-value="<?php echo esc_attr($t->slug); ?>" data-label="<?php echo esc_attr($t->name); ?>"><?php echo esc_html($t->name); ?> <span class="chip__count"></span></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="filter-group">
                <label class="filter-group__label" for="f-price">Max price <output>Any</output></label>
                <input type="range" id="f-price" name="price" min="<?php echo esc_attr($pmin); ?>" max="<?php echo esc_attr($pmax); ?>" step="500" value="<?php echo esc_attr($pmax); ?>" data-prefix="₹" data-label="Price">
            </div>

            <div class="filter-group">
                <label class="filter-group__label" for="f-weight">Max weight <output>Any</output></label>
                <input type="range" id="f-weight" name="weight" min="<?php echo esc_attr($wmin); ?>" max="<?php echo esc_attr($wmax); ?>" step="5" value="<?php echo esc_attr($wmax); ?>" data-unit="g" data-label="Weight">
            </div>

            <div class="filter-group">
                <label class="filter-group__label" for="f-drop">Max heel drop <output>Any</output></label>
                <input type="range" id="f-drop" name="drop" min="0" max="<?php echo esc_attr($dmax); ?>" step="1" value="<?php echo esc_attr($dmax); ?>" data-unit="mm" data-label="Drop">
            </div>

            <div class="filter-group">
                <span class="filter-group__label">Cushioning</span>
                <div class="filter-chips" data-filter-group="cushion">
                    <?php foreach ($cushions as $k => $l) : ?>
                        <button type="button" class="chip" aria-pressed="false" data-value="<?php echo esc_attr($k); ?>" data-label="<?php echo esc_attr($l); ?> cushioning"><?php echo esc_html($l); ?> <span class="chip__count"></span></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="filter-group">
                <span class="filter-group__label">Support</span>
                <div class="filter-chips" data-filter-group="support">
                    <button type="button" class="chip" aria-pressed="false" data-value="neutral" data-label="Neutral">Neutral <span class="chip__count"></span></button>
                    <button type="button" class="chip" aria-pressed="false" data-value="stability" data-label="Stability">Stability <span class="chip__count"></span></button>
                </div>
            </div>

            <?php if (!is_wp_error($type_terms) && $type_terms) : ?>
            <div class="filter-group">
                <span class="filter-group__label">Type</span>
                <div class="filter-chips" data-filter-group="type">
                    <?php foreach ($type_terms as $t) : ?>
                        <button type="button" class="chip" aria-pressed="false" data-value="<?php echo esc_attr($t->slug); ?>" data-label="<?php echo esc_attr($t->name); ?>"><?php echo esc_html($t->name); ?> <span class="chip__count"></span></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!is_wp_error($brand_terms) && $brand_terms) : ?>
            <div class="filter-group">
                <span class="filter-group__label">Brand</span>
                <div class="filter-chips" data-filter-group="brand">
                    <?php foreach ($brand_terms as $t) : ?>
                        <button type="button" class="chip" aria-pressed="false" data-value="<?php echo esc_attr($t->slug); ?>" data-label="<?php echo esc_attr($t->name); ?>"><?php echo esc_html($t->name); ?> <span class="chip__count"></span></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <button type="button" class="btn btn--accent filters-toggle" data-filters-toggle>Show results</button>
        </aside>

        <div class="shop__results">
            <div class="results-bar">
                <div class="results-bar__count"><span id="results-count"><?php echo esc_html($total); ?></span> shoes</div>
                <div class="results-bar__sort">
                    <button type="button" class="btn btn--outline btn--sm filters-toggle" data-filters-toggle>Filters</button>
                    <label for="f-sort" class="screen-reader-text">Sort by</label>
                    <select id="f-sort" class="field">
                        <option value="rating">Highest rated</option>
                        <option value="value">Best value</option>
                        <option value="price-low">Price: low to high</option>
                        <option value="price-high">Price: high to low</option>
                        <option value="lightest">Lightest first</option>
                        <option value="cushion">Most cushioned</option>
                        <option value="newest">Newest</option>
                        <option value="title">Name A–Z</option>
                    </select>
                </div>
            </div>
            <div class="active-filters" id="active-filters" aria-live="polite"></div>

            <div class="shoe-grid" id="shoe-grid">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        get_template_part('template-parts/shoe-card');
                    endwhile;
                endif;
                ?>
            </div>
            <div class="no-results" id="shop-empty" <?php echo have_posts() ? 'hidden' : ''; ?>>
                <h3>No shoes match</h3>
                <p>Loosen a filter or two — or let the finder do the work.</p>
                <div class="no-results__actions">
                    <button type="button" class="btn btn--outline" onclick="document.getElementById('filters-reset').click()">Reset filters</button>
                    <a href="<?php echo esc_url(home_url('/shoe-finder/')); ?>" class="btn btn--accent">Try the Shoe Finder</a>
                </div>
            </div>
        </div>
    </div>
</div>

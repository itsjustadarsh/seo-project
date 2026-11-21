<?php
/**
 * Single Shoe (v2) — review + data vs the field + nearest-neighbour similar shoes.
 *
 * @package SoleQuest
 */

get_header();

while (have_posts()) : the_post();

$s = solequest_shoe(get_the_ID());
if (!$s) { echo '<div class="container"><p>Shoe data unavailable.</p></div>'; get_footer(); return; }
list($c1) = solequest_brand_colors($s['brand']);
$pool = solequest_peer_pool($s);
$peer_label = count($pool) === count(solequest_shoes_dataset()) ? 'all shoes' : 'similar-use shoes';
$similar = solequest_similar_shoes($s['id'], 3);
$verdict = solequest_get_field('shoe_verdict');
$best_for = solequest_get_field('shoe_best_for');
$upper = solequest_get_field('shoe_upper_material');
$durability = $s['durability'];

$pct = function ($field) use ($s, $pool) { return solequest_percentile($field, $s[$field], $pool); };
$p_weight = $pct('weight'); $p_stack = $pct('stack'); $p_drop = $pct('drop'); $p_price = $pct('price'); $p_rating = $pct('rating');

$compare_slugs = array_merge(array($s['slug']), array_map(function ($x) { return $x['shoe']['slug']; }, array_slice($similar, 0, 2)));
?>

<article id="shoe-<?php the_ID(); ?>" <?php post_class('single-shoe'); ?> style="--brand:<?php echo esc_attr($c1); ?>" data-progress-target>
    <section class="shoe-hero">
        <div class="container">
            <?php solequest_breadcrumbs(); ?>
            <div class="shoe-hero__grid">
                <div class="shoe-stage" data-reveal="scale">
                    <span class="shoe-stage__ghost" aria-hidden="true"><?php echo esc_html($s['model'] ?: $s['title']); ?></span>
                    <?php if (has_post_thumbnail()) the_post_thumbnail('shoe-hero'); else echo solequest_shoe_art($s); ?>
                    <div class="shoe-stage__dims">
                        <span>Stack <b><?php echo esc_html($s['stack']); ?>mm</b></span>
                        <span>Drop <b><?php echo esc_html($s['drop']); ?>mm</b></span>
                        <span>Weight <b><?php echo esc_html($s['weight']); ?>g</b></span>
                    </div>
                </div>

                <div class="shoe-hero__info">
                    <span class="shoe-hero__brand" data-reveal><?php echo esc_html($s['brand']); ?> · <?php echo esc_html($s['type']); ?></span>
                    <h1 class="shoe-hero__title" data-reveal style="--d:.05s"><?php the_title(); ?></h1>

                    <div class="shoe-hero__scoreline" data-reveal style="--d:.1s">
                        <?php if ($s['rating']) : ?>
                        <div class="score-ring" style="--p:<?php echo esc_attr($s['rating'] / 10); ?>" aria-label="Rated <?php echo esc_attr($s['rating']); ?> out of 10">
                            <svg viewBox="0 0 96 96" aria-hidden="true"><circle class="track" cx="48" cy="48" r="42"/><circle class="val" cx="48" cy="48" r="42"/></svg>
                            <b><?php echo esc_html(number_format($s['rating'], 1)); ?></b>
                            <small>/10</small>
                        </div>
                        <?php endif; ?>
                        <div class="shoe-hero__verdict-mini">
                            <?php if ($p_rating !== null) : ?><b>Better rated than <?php echo esc_html($p_rating); ?>% of <?php echo esc_html($peer_label); ?></b><?php endif; ?>
                            <?php echo esc_html($best_for); ?>
                        </div>
                    </div>

                    <div class="shoe-hero__price" data-reveal style="--d:.15s"><small>Indian street price</small><?php echo esc_html(solequest_get_price_range()); ?></div>

                    <div class="shoe-hero__badges" data-reveal style="--d:.2s">
                        <?php echo solequest_get_activity_badges(); ?>
                        <?php if ($s['value_index'] >= 70) : ?><span class="badge badge--accent">Value score <?php echo esc_html($s['value_index']); ?></span><?php endif; ?>
                    </div>

                    <?php if (has_excerpt()) : ?><p class="shoe-hero__excerpt" data-reveal style="--d:.25s"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>

                    <div data-reveal style="--d:.3s"><?php get_template_part('template-parts/affiliate-cta'); ?></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section--tight">
        <div class="container">
            <div class="quick-specs" data-stagger=".05">
                <div class="quick-spec"><span class="quick-spec__label">Weight</span><span class="quick-spec__value"><?php echo esc_html($s['weight']); ?><small>g</small></span><?php if ($p_weight !== null) : ?><span class="quick-spec__hint">Lighter than <?php echo esc_html(100 - $p_weight); ?>%</span><?php endif; ?></div>
                <div class="quick-spec"><span class="quick-spec__label">Heel drop</span><span class="quick-spec__value"><?php echo esc_html($s['drop']); ?><small>mm</small></span><span class="quick-spec__hint"><?php echo $s['drop'] <= 5 ? 'Low drop' : ($s['drop'] >= 10 ? 'High drop' : 'Mid drop'); ?></span></div>
                <div class="quick-spec"><span class="quick-spec__label">Stack</span><span class="quick-spec__value"><?php echo esc_html($s['stack']); ?><small>mm</small></span><?php if ($p_stack !== null) : ?><span class="quick-spec__hint">Taller than <?php echo esc_html($p_stack); ?>%</span><?php endif; ?></div>
                <div class="quick-spec"><span class="quick-spec__label">Cushioning</span><span class="quick-spec__value"><?php echo esc_html($s['cushioning'] ?: '—'); ?></span><span class="quick-spec__hint"><?php echo esc_html(str_repeat('●', $s['cushion_lvl']) . str_repeat('○', 5 - $s['cushion_lvl'])); ?></span></div>
                <div class="quick-spec"><span class="quick-spec__label">Support</span><span class="quick-spec__value"><?php echo esc_html($s['support'] ?: '—'); ?></span><span class="quick-spec__hint"><?php echo esc_html($upper); ?></span></div>
                <div class="quick-spec"><span class="quick-spec__label">Width</span><span class="quick-spec__value"><?php echo esc_html($s['width'] ?: '—'); ?></span><span class="quick-spec__hint">Durability <?php echo esc_html($durability); ?>/5</span></div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="panel" data-reveal>
                <span class="eyebrow">Data vs the field</span>
                <h2 class="panel__title">How it stacks up</h2>
                <p class="panel__sub">Where the <?php the_title(); ?> sits among <?php echo esc_html(count($pool)); ?> <?php echo esc_html($peer_label); ?> in our database. The line marks the median.</p>
                <div class="field-compare">
                    <?php
                    $rows = array(
                        array('Weight', 'lighter is faster', $s['weight'] . 'g', $p_weight, $p_weight !== null ? 'Lighter than ' . (100 - $p_weight) . '%' : ''),
                        array('Stack height', 'more = more cushion', $s['stack'] . 'mm', $p_stack, $p_stack !== null ? 'Taller than ' . $p_stack . '%' : ''),
                        array('Heel drop', 'heel-to-toe offset', $s['drop'] . 'mm', $p_drop, $p_drop !== null ? 'Higher than ' . $p_drop . '%' : ''),
                        array('Price', 'Indian street price', solequest_inr($s['price']), $p_price, $p_price !== null ? 'Pricier than ' . $p_price . '%' : ''),
                        array('Rating', 'SoleQuest score', number_format($s['rating'], 1), $p_rating, $p_rating !== null ? 'Beats ' . $p_rating . '%' : ''),
                    );
                    foreach ($rows as $r) : if ($r[3] === null) continue; ?>
                    <div class="fc-row">
                        <div class="fc-row__label"><?php echo esc_html($r[0]); ?><small><?php echo esc_html($r[1]); ?></small></div>
                        <div class="fc-track" style="--p:<?php echo esc_attr(max(2, min(98, $r[3]))); ?>%">
                            <span class="fc-track__median"></span>
                            <span class="fc-track__fill"></span>
                            <span class="fc-track__dot"></span>
                        </div>
                        <div class="fc-row__value"><?php echo esc_html($r[2]); ?><small><?php echo esc_html($r[4]); ?></small></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="fc-legend" aria-hidden="true"><span>Lowest</span><span>Median</span><span>Highest</span></div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <?php get_template_part('template-parts/pros-cons'); ?>
        </div>
    </section>

    <section class="section">
        <div class="container container--narrow">
            <span class="eyebrow" data-reveal>The review</span>
            <div class="prose" data-reveal><?php the_content(); ?></div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="two-col">
                <?php if ($s['comfort'] || $s['performance'] || $s['value'] || $durability) : ?>
                <div class="panel" data-reveal>
                    <h2 class="panel__title">Scorecard</h2>
                    <p class="panel__sub">Sub-scores out of 5.</p>
                    <div class="sub-ratings">
                        <?php foreach (array('Comfort' => $s['comfort'], 'Performance' => $s['performance'], 'Value' => $s['value'], 'Durability' => $durability) as $label => $val) : if (!$val) continue; ?>
                        <div class="sub-rating">
                            <div class="sub-rating__header"><span class="sub-rating__label"><?php echo esc_html($label); ?></span><span class="sub-rating__score"><?php echo esc_html($val); ?>/5</span></div>
                            <div class="bar-rating"><div class="bar-rating__fill" style="width:<?php echo esc_attr(($val / 5) * 100); ?>%"></div></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                <div class="panel" data-reveal style="--d:.08s">
                    <h2 class="panel__title">Full specs</h2>
                    <?php get_template_part('template-parts/shoe-specs-table'); ?>
                </div>
            </div>
        </div>
    </section>

    <?php if ($verdict) : ?>
    <section class="section">
        <div class="container">
            <div class="verdict-box" data-reveal="scale">
                <div class="verdict-box__head">
                    <h2 class="verdict-box__title">Our verdict</h2>
                    <?php if ($s['rating']) : ?><span class="rating-badge"><?php echo esc_html(number_format($s['rating'], 1)); ?><small>/10</small></span><?php endif; ?>
                </div>
                <p class="verdict-box__text"><?php echo esc_html($verdict); ?></p>
                <?php get_template_part('template-parts/affiliate-cta'); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($similar) : ?>
    <section class="section">
        <div class="container">
            <div class="section__head">
                <div class="section__head-text" data-reveal>
                    <span class="eyebrow">Nearest neighbours</span>
                    <h2 class="section__title">Shoes like this</h2>
                    <p class="section__subtitle">Matched on weight, stack, drop, price, cushioning and support.</p>
                </div>
                <a class="btn btn--outline" href="<?php echo esc_url(add_query_arg('shoes', implode(',', $compare_slugs), home_url('/compare/'))); ?>" data-reveal>Compare these side by side <span class="arrow">→</span></a>
            </div>
            <div class="shoe-grid shoe-grid--3" data-stagger=".08">
                <?php
                global $post;
                foreach ($similar as $sim) :
                    $post = get_post($sim['shoe']['id']);
                    setup_postdata($post);
                    get_template_part('template-parts/shoe-card', null, array('match' => $sim['match']));
                endforeach;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</article>

<?php endwhile; get_footer(); ?>

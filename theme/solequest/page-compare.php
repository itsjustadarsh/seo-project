<?php
/**
 * Template Name: Compare Shoes
 *
 * @package SoleQuest
 */

get_header();

$shoe_slugs = isset($_GET['shoes']) ? explode(',', sanitize_text_field($_GET['shoes'])) : array();
$shoes = solequest_get_comparison_data($shoe_slugs);
$specs = solequest_comparison_specs();
$has_shoes = !empty($shoes);

// Which shoe wins each numeric row? (lower is better for price/weight)
$best = array();
if (count($shoes) >= 2) {
    $rules = array('price' => 'price_min', 'rating' => 'rating', 'weight' => 'weight', 'durability' => 'durability', 'comfort' => 'comfort', 'performance' => 'performance', 'value' => 'value');
    foreach ($rules as $row => $field) {
        $vals = array();
        foreach ($shoes as $i => $sh) { if (is_numeric($sh[$field]) && (float) $sh[$field] > 0) $vals[$i] = (float) $sh[$field]; }
        if (count($vals) < 2 || count(array_unique($vals)) < 2) continue;
        $target = in_array($row, array('price', 'weight'), true) ? min($vals) : max($vals);
        $best[$row] = array_keys($vals, $target);
    }
}
?>

<div class="page-header page-header--compare">
    <div class="container">
        <?php solequest_breadcrumbs(); ?>
        <span class="eyebrow">Up to 3 shoes</span>
        <h1 class="page-header__title">Head to <span>head</span></h1>
        <p class="page-header__subtitle">Side-by-side comparison to help you decide</p>
    </div>
</div>

<div class="container">
    <!-- Shoe Selector -->
    <div class="compare-selector" id="compare-selector" <?php echo $has_shoes ? '' : ''; ?>>
        <div class="compare-selector__slots">
            <?php for ($i = 0; $i < 3; $i++) : ?>
            <div class="compare-selector__slot <?php echo isset($shoes[$i]) ? 'compare-selector__slot--filled' : ''; ?>" data-slot="<?php echo $i; ?>">
                <?php if (isset($shoes[$i])) : ?>
                    <div class="compare-selector__shoe">
                        <?php echo solequest_shoe_art($shoes[$i]['id']); ?>
                        <span class="compare-selector__name"><?php echo esc_html($shoes[$i]['title']); ?></span>
                        <button type="button" class="compare-selector__remove" data-slug="<?php echo esc_attr($shoes[$i]['slug']); ?>" aria-label="Remove">×</button>
                    </div>
                <?php else : ?>
                    <div class="compare-selector__empty">
                        <input type="text" class="compare-selector__search" placeholder="Search for a shoe..." data-slot="<?php echo $i; ?>">
                        <div class="compare-selector__results" data-slot="<?php echo $i; ?>"></div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Comparison Table -->
    <?php if ($has_shoes && count($shoes) >= 2) : ?>
    <div class="compare-table-wrap">
        <table class="compare-table">
            <thead>
                <tr>
                    <th class="compare-table__label-col"></th>
                    <?php foreach ($shoes as $shoe) : ?>
                    <th class="compare-table__shoe-col" style="--brand:<?php echo esc_attr(solequest_brand_colors($shoe['brand'])[0]); ?>">
                        <a href="<?php echo esc_url($shoe['url']); ?>" aria-hidden="true" tabindex="-1"><?php echo solequest_shoe_art($shoe['id']); ?></a>
                        <?php if ($shoe['brand']) : ?>
                            <span class="compare-table__brand"><?php echo esc_html($shoe['brand']); ?></span>
                        <?php endif; ?>
                        <a href="<?php echo esc_url($shoe['url']); ?>" class="compare-table__name"><?php echo esc_html($shoe['title']); ?></a>
                    </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($specs as $key => $spec) : ?>
                <tr>
                    <td class="compare-table__label"><?php echo esc_html($spec['label']); ?></td>
                    <?php foreach ($shoes as $si => $shoe) :
                        $value = isset($shoe[$key]) ? $shoe[$key] : '';
                        $is_best = isset($best[$key]) && in_array($si, $best[$key], true);
                    ?>
                    <td class="compare-table__value<?php echo $is_best ? ' is-best' : ''; ?>"><?php echo solequest_format_comparison_value($value, $spec['format']); ?></td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>

                <!-- Activities -->
                <tr>
                    <td class="compare-table__label">Activities</td>
                    <?php foreach ($shoes as $shoe) : ?>
                    <td class="compare-table__value">
                        <?php
                        if (!empty($shoe['activities']) && !is_wp_error($shoe['activities'])) {
                            echo esc_html(implode(', ', $shoe['activities']));
                        } else {
                            echo '—';
                        }
                        ?>
                    </td>
                    <?php endforeach; ?>
                </tr>

                <!-- Pros -->
                <tr>
                    <td class="compare-table__label">Pros</td>
                    <?php foreach ($shoes as $shoe) : ?>
                    <td class="compare-table__value compare-table__value--pros">
                        <?php if (!empty($shoe['pros'])) : ?>
                            <ul class="compare-pros">
                                <?php foreach (array_slice($shoe['pros'], 0, 4) as $pro) : ?>
                                    <li><?php echo esc_html($pro); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : echo '—'; endif; ?>
                    </td>
                    <?php endforeach; ?>
                </tr>

                <!-- Cons -->
                <tr>
                    <td class="compare-table__label">Cons</td>
                    <?php foreach ($shoes as $shoe) : ?>
                    <td class="compare-table__value compare-table__value--cons">
                        <?php if (!empty($shoe['cons'])) : ?>
                            <ul class="compare-cons">
                                <?php foreach (array_slice($shoe['cons'], 0, 3) as $con) : ?>
                                    <li><?php echo esc_html($con); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : echo '—'; endif; ?>
                    </td>
                    <?php endforeach; ?>
                </tr>

                <!-- Verdict -->
                <tr>
                    <td class="compare-table__label">Verdict</td>
                    <?php foreach ($shoes as $shoe) : ?>
                    <td class="compare-table__value"><?php echo $shoe['verdict'] ? esc_html(solequest_truncate($shoe['verdict'], 200)) : '—'; ?></td>
                    <?php endforeach; ?>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <?php foreach ($shoes as $shoe) : ?>
                    <td class="compare-table__cta">
                        <a href="<?php echo esc_url($shoe['url']); ?>" class="btn btn--outline btn--sm">Full Review →</a>
                        <?php if (!empty($shoe['affiliate_links'])) :
                            $first_link = reset($shoe['affiliate_links']);
                        ?>
                            <a href="<?php echo esc_url($first_link['url']); ?>" class="btn btn--accent btn--sm" target="_blank" rel="noopener noreferrer sponsored">
                                Buy on <?php echo esc_html($first_link['label']); ?>
                            </a>
                        <?php endif; ?>
                    </td>
                    <?php endforeach; ?>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php elseif ($has_shoes && count($shoes) < 2) : ?>
        <div class="no-results">
            <p>Select at least 2 shoes to compare. Use the search boxes above to add more.</p>
        </div>
    <?php elseif (!$has_shoes) : ?>
        <div class="compare-empty">
            <h2>Select shoes to compare</h2>
            <p>Use the search boxes above to find and add shoes, or browse our catalog:</p>
            <a href="<?php echo esc_url(home_url('/shoes/')); ?>" class="btn btn--outline">Browse All Shoes →</a>
        </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>

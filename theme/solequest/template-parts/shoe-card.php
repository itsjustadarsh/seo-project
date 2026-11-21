<?php
/**
 * Template Part: Shoe Card (v2, data-driven)
 * Optional $args: 'match' => int (similarity %), 'eager' => bool
 *
 * @package SoleQuest
 */

$s = solequest_shoe(get_the_ID());
if (!$s) return;
list($c1) = solequest_brand_colors($s['brand']);
$match = isset($args['match']) ? (int) $args['match'] : 0;
$ghost = $s['model'] ?: $s['title'];
?>
<article class="shoe-card"
    style="--brand:<?php echo esc_attr($c1); ?>"
    data-shoe-slug="<?php echo esc_attr($s['slug']); ?>"
    data-title="<?php echo esc_attr($s['title']); ?>"
    data-brand="<?php echo esc_attr($s['brand_slug']); ?>"
    data-activities="<?php echo esc_attr(implode(' ', array_keys($s['activities']))); ?>"
    data-type="<?php echo esc_attr(sanitize_title($s['type'])); ?>"
    data-price="<?php echo esc_attr($s['price']); ?>"
    data-weight="<?php echo esc_attr($s['weight']); ?>"
    data-drop="<?php echo esc_attr($s['drop']); ?>"
    data-stack="<?php echo esc_attr($s['stack']); ?>"
    data-rating="<?php echo esc_attr($s['rating']); ?>"
    data-value="<?php echo esc_attr($s['value_index']); ?>"
    data-cushion="<?php echo esc_attr($s['cushion_lvl']); ?>"
    data-support="<?php echo esc_attr(strtolower($s['support'])); ?>"
    data-date="<?php echo esc_attr($s['date']); ?>">

    <div class="shoe-card__visual">
        <span class="shoe-card__ghost" aria-hidden="true"><?php echo esc_html($ghost); ?></span>
        <?php if (has_post_thumbnail()) : the_post_thumbnail('shoe-card', array('class' => 'shoe-card__img', 'loading' => 'lazy')); else : echo solequest_shoe_art($s); endif; ?>
        <?php if ($s['rating']) : ?>
        <div class="shoe-card__score" style="--p:<?php echo esc_attr($s['rating'] / 10); ?>" aria-label="<?php echo esc_attr($s['rating']); ?> out of 10">
            <svg viewBox="0 0 54 54" aria-hidden="true"><circle class="track" cx="27" cy="27" r="23"/><circle class="val" cx="27" cy="27" r="23"/></svg>
            <b><?php echo esc_html(number_format($s['rating'], 1)); ?></b>
        </div>
        <?php endif; ?>
        <?php if ($match) : ?>
            <span class="shoe-card__match match-badge"><?php echo esc_html($match); ?>% match</span>
        <?php elseif ($s['value_index'] >= 70) : ?>
            <span class="shoe-card__tag badge badge--accent">Great value</span>
        <?php endif; ?>
    </div>

    <div class="shoe-card__body">
        <span class="shoe-card__brand"><?php echo esc_html($s['brand']); ?> · <?php echo esc_html($s['type']); ?></span>
        <h3 class="shoe-card__title"><a href="<?php echo esc_url($s['url']); ?>"><?php echo esc_html($s['title']); ?></a></h3>
        <div class="shoe-card__specs">
            <div><small>Weight</small><b><?php echo $s['weight'] ? esc_html($s['weight']) . 'g' : '—'; ?></b></div>
            <div><small>Drop</small><b><?php echo $s['drop'] !== '' ? esc_html($s['drop']) . 'mm' : '—'; ?></b></div>
            <div><small>Stack</small><b><?php echo $s['stack'] ? esc_html($s['stack']) . 'mm' : '—'; ?></b></div>
        </div>
        <div class="shoe-card__meta">
            <span class="shoe-card__price"><small>from</small><?php echo esc_html(solequest_inr($s['price'])); ?></span>
            <span class="badge"><?php echo esc_html($s['cushioning'] ?: '—'); ?></span>
        </div>
    </div>

    <div class="shoe-card__actions">
        <a href="<?php echo esc_url($s['url']); ?>" class="link-arrow">Review <span class="arrow">→</span></a>
        <label class="shoe-card__compare">
            <input type="checkbox" class="compare-checkbox" value="<?php echo esc_attr($s['slug']); ?>">
            <span>Compare</span>
        </label>
    </div>
</article>

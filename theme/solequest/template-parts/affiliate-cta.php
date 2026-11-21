<?php
/**
 * Template Part: Affiliate CTA Buttons (v2)
 *
 * @package SoleQuest
 */

$links = solequest_get_affiliate_links(get_the_ID());
if (empty($links)) return;
?>
<div class="affiliate-cta">
    <?php foreach ($links as $i => $link) : ?>
        <a href="<?php echo esc_url($link['url']); ?>"
           class="btn <?php echo $i === 0 ? 'btn--accent' : 'btn--outline'; ?> affiliate-cta__btn"
           target="_blank" rel="noopener noreferrer sponsored"
           data-affiliate="<?php echo esc_attr(strtolower($link['label'])); ?>">
            Check price on <?php echo esc_html($link['label']); ?> <span class="arrow">↗</span>
        </a>
    <?php endforeach; ?>
    <p class="affiliate-cta__disclosure">Prices change often. We may earn a commission — it never affects our ratings.</p>
</div>

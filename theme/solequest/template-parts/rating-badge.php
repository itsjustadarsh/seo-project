<?php
/**
 * Template Part: Rating Badge
 *
 * @package SoleQuest
 */

$shoe_id = get_the_ID();
$rating = solequest_get_field('shoe_rating', $shoe_id);

if (!$rating) return;

$rating_class = 'rating-badge';
if ($rating >= 8) {
    $rating_class .= ' rating-badge--excellent';
} elseif ($rating >= 6) {
    $rating_class .= ' rating-badge--good';
} else {
    $rating_class .= ' rating-badge--average';
}
?>

<div class="<?php echo esc_attr($rating_class); ?>">
    <span class="rating-badge__score"><?php echo esc_html($rating); ?></span>
    <span class="rating-badge__max">/10</span>
</div>

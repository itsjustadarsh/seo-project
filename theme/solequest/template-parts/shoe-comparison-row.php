<?php
/**
 * Template Part: Shoe Comparison Row
 * Used by page-compare.php for individual spec rows
 *
 * @package SoleQuest
 */

if (!isset($args['label']) || !isset($args['shoes']) || !isset($args['key']) || !isset($args['format'])) return;

$label  = $args['label'];
$shoes  = $args['shoes'];
$key    = $args['key'];
$format = $args['format'];
?>

<tr>
    <td class="compare-table__label"><?php echo esc_html($label); ?></td>
    <?php foreach ($shoes as $shoe) :
        $value = isset($shoe[$key]) ? $shoe[$key] : '';
    ?>
    <td class="compare-table__value">
        <?php echo solequest_format_comparison_value($value, $format); ?>
    </td>
    <?php endforeach; ?>
</tr>

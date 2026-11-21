<?php
/**
 * Template Part: Shoe Specifications Table
 *
 * @package SoleQuest
 */

$shoe_id = get_the_ID();

$specs = array(
    array('label' => 'Brand',         'value' => solequest_get_field('shoe_brand_name', $shoe_id)),
    array('label' => 'Model',         'value' => solequest_get_field('shoe_model_name', $shoe_id)),
    array('label' => 'Price Range',   'value' => solequest_get_price_range($shoe_id)),
    array('label' => 'Weight',        'value' => solequest_get_field('shoe_weight', $shoe_id), 'suffix' => 'g'),
    array('label' => 'Heel Drop',     'value' => solequest_get_field('shoe_heel_drop', $shoe_id), 'suffix' => 'mm'),
    array('label' => 'Stack Height',  'value' => solequest_get_field('shoe_stack_height', $shoe_id), 'suffix' => 'mm'),
    array('label' => 'Cushioning',    'value' => solequest_get_field('shoe_cushioning', $shoe_id)),
    array('label' => 'Support',       'value' => solequest_get_field('shoe_support', $shoe_id)),
    array('label' => 'Width',         'value' => solequest_get_field('shoe_width', $shoe_id)),
    array('label' => 'Upper Material','value' => solequest_get_field('shoe_upper_material', $shoe_id)),
    array('label' => 'Midsole',       'value' => solequest_get_field('shoe_midsole', $shoe_id)),
    array('label' => 'Outsole',       'value' => solequest_get_field('shoe_outsole', $shoe_id)),
    array('label' => 'Breathability', 'value' => solequest_get_field('shoe_breathability', $shoe_id)),
    array('label' => 'Best For',      'value' => solequest_get_field('shoe_best_for', $shoe_id)),
);

$surface = solequest_get_field('shoe_surface', $shoe_id);
if (is_array($surface) && !empty($surface)) {
    $specs[] = array('label' => 'Surface', 'value' => implode(', ', $surface));
}

$experience = solequest_get_field('shoe_experience', $shoe_id);
if (is_array($experience) && !empty($experience)) {
    $specs[] = array('label' => 'Experience Level', 'value' => implode(', ', $experience));
}
?>

<table class="specs-table">
    <tbody>
        <?php foreach ($specs as $spec) :
            if (empty($spec['value'])) continue;
            $display = esc_html($spec['value']);
            if (!empty($spec['suffix'])) {
                $display .= esc_html($spec['suffix']);
            }
        ?>
        <tr class="specs-table__row">
            <th class="specs-table__label"><?php echo esc_html($spec['label']); ?></th>
            <td class="specs-table__value"><?php echo $display; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

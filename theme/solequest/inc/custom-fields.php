<?php
/**
 * Native Custom Meta Boxes for Shoes
 * Works without ACF — all fields managed via WordPress meta boxes.
 * If ACF Free is installed, these meta boxes can be replaced by ACF field groups.
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

/**
 * Register meta boxes
 */
function solequest_shoe_meta_boxes() {
    add_meta_box('shoe_specifications', __('Shoe Specifications', 'solequest'), 'solequest_render_specs_meta', 'shoe', 'normal', 'high');
    add_meta_box('shoe_review', __('Review Content', 'solequest'), 'solequest_render_review_meta', 'shoe', 'normal', 'high');
    add_meta_box('shoe_affiliate', __('Affiliate & SEO', 'solequest'), 'solequest_render_affiliate_meta', 'shoe', 'normal', 'default');
}
add_action('add_meta_boxes', 'solequest_shoe_meta_boxes');

/**
 * Render Specifications Meta Box
 */
function solequest_render_specs_meta($post) {
    wp_nonce_field('solequest_shoe_meta', 'solequest_shoe_nonce');

    $fields = array(
        'shoe_brand_name'    => array('label' => 'Brand Name', 'type' => 'text'),
        'shoe_model_name'    => array('label' => 'Model Name', 'type' => 'text'),
        'shoe_price_min'     => array('label' => 'Min Price (INR)', 'type' => 'number'),
        'shoe_price_max'     => array('label' => 'Max Price (INR)', 'type' => 'number'),
        'shoe_weight'        => array('label' => 'Weight (grams)', 'type' => 'number'),
        'shoe_heel_drop'     => array('label' => 'Heel Drop (mm)', 'type' => 'number'),
        'shoe_stack_height'  => array('label' => 'Stack Height (mm)', 'type' => 'number'),
        'shoe_cushioning'    => array('label' => 'Cushioning Level', 'type' => 'select', 'options' => array('Minimal', 'Light', 'Moderate', 'High', 'Maximum')),
        'shoe_upper_material'=> array('label' => 'Upper Material', 'type' => 'text'),
        'shoe_midsole'       => array('label' => 'Midsole Material', 'type' => 'text'),
        'shoe_outsole'       => array('label' => 'Outsole Material', 'type' => 'text'),
        'shoe_surface'       => array('label' => 'Surface Type', 'type' => 'checkboxes', 'options' => array('Road', 'Trail', 'Track', 'Gym Floor', 'Treadmill')),
        'shoe_width'         => array('label' => 'Foot Width', 'type' => 'select', 'options' => array('', 'Narrow', 'Standard', 'Wide', 'Extra Wide')),
        'shoe_support'       => array('label' => 'Support Type', 'type' => 'select', 'options' => array('Neutral', 'Stability', 'Motion Control')),
        'shoe_arch'          => array('label' => 'Arch Type', 'type' => 'select', 'options' => array('', 'Low/Flat', 'Medium', 'High')),
        'shoe_durability'    => array('label' => 'Durability (1-5)', 'type' => 'select', 'options' => array('', '1', '2', '3', '4', '5')),
        'shoe_breathability' => array('label' => 'Breathability', 'type' => 'select', 'options' => array('', 'Low', 'Medium', 'High')),
        'shoe_best_for'      => array('label' => 'Best For', 'type' => 'textarea'),
        'shoe_experience'    => array('label' => 'Experience Level', 'type' => 'checkboxes', 'options' => array('Beginner', 'Intermediate', 'Advanced')),
    );

    echo '<table class="form-table"><tbody>';
    foreach ($fields as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr><th><label for="' . esc_attr($key) . '">' . esc_html($field['label']) . '</label></th><td>';
        solequest_render_field($key, $field, $value);
        echo '</td></tr>';
    }
    echo '</tbody></table>';
}

/**
 * Render Review Meta Box
 */
function solequest_render_review_meta($post) {
    $fields = array(
        'shoe_pros'              => array('label' => 'Pros (one per line)', 'type' => 'textarea'),
        'shoe_cons'              => array('label' => 'Cons (one per line)', 'type' => 'textarea'),
        'shoe_rating'            => array('label' => 'Overall Rating (0-10)', 'type' => 'number', 'step' => '0.1', 'min' => '0', 'max' => '10'),
        'shoe_comfort_rating'    => array('label' => 'Comfort (1-5)', 'type' => 'number', 'min' => '1', 'max' => '5'),
        'shoe_performance_rating'=> array('label' => 'Performance (1-5)', 'type' => 'number', 'min' => '1', 'max' => '5'),
        'shoe_value_rating'      => array('label' => 'Value (1-5)', 'type' => 'number', 'min' => '1', 'max' => '5'),
        'shoe_verdict'           => array('label' => 'Verdict', 'type' => 'textarea'),
    );

    echo '<table class="form-table"><tbody>';
    foreach ($fields as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr><th><label for="' . esc_attr($key) . '">' . esc_html($field['label']) . '</label></th><td>';
        solequest_render_field($key, $field, $value);
        echo '</td></tr>';
    }
    echo '</tbody></table>';
}

/**
 * Render Affiliate & SEO Meta Box
 */
function solequest_render_affiliate_meta($post) {
    $fields = array(
        'shoe_affiliate_amazon'   => array('label' => 'Amazon.in Affiliate URL', 'type' => 'url'),
        'shoe_affiliate_flipkart' => array('label' => 'Flipkart Affiliate URL', 'type' => 'url'),
        'shoe_affiliate_other'    => array('label' => 'Other Affiliate URL', 'type' => 'url'),
        'shoe_seo_title'          => array('label' => 'SEO Title Override', 'type' => 'text'),
        'shoe_seo_description'    => array('label' => 'Meta Description Override', 'type' => 'textarea'),
        'shoe_primary_keyword'    => array('label' => 'Primary Keyword', 'type' => 'text'),
    );

    echo '<table class="form-table"><tbody>';
    foreach ($fields as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr><th><label for="' . esc_attr($key) . '">' . esc_html($field['label']) . '</label></th><td>';
        solequest_render_field($key, $field, $value);
        echo '</td></tr>';
    }
    echo '</tbody></table>';
}

/**
 * Render a single field
 */
function solequest_render_field($key, $field, $value) {
    switch ($field['type']) {
        case 'text':
        case 'url':
            printf(
                '<input type="%s" id="%s" name="%s" value="%s" class="regular-text">',
                esc_attr($field['type']),
                esc_attr($key),
                esc_attr($key),
                esc_attr($value)
            );
            break;

        case 'number':
            $attrs = '';
            if (isset($field['step'])) $attrs .= ' step="' . esc_attr($field['step']) . '"';
            if (isset($field['min']))  $attrs .= ' min="' . esc_attr($field['min']) . '"';
            if (isset($field['max']))  $attrs .= ' max="' . esc_attr($field['max']) . '"';
            printf(
                '<input type="number" id="%s" name="%s" value="%s" class="small-text"%s>',
                esc_attr($key),
                esc_attr($key),
                esc_attr($value),
                $attrs
            );
            break;

        case 'textarea':
            printf(
                '<textarea id="%s" name="%s" rows="4" class="large-text">%s</textarea>',
                esc_attr($key),
                esc_attr($key),
                esc_textarea($value)
            );
            break;

        case 'select':
            echo '<select id="' . esc_attr($key) . '" name="' . esc_attr($key) . '">';
            foreach ($field['options'] as $option) {
                printf(
                    '<option value="%s"%s>%s</option>',
                    esc_attr($option),
                    selected($value, $option, false),
                    esc_html($option ?: '— Select —')
                );
            }
            echo '</select>';
            break;

        case 'checkboxes':
            $saved = is_array($value) ? $value : (array) $value;
            foreach ($field['options'] as $option) {
                printf(
                    '<label style="margin-right:15px;"><input type="checkbox" name="%s[]" value="%s"%s> %s</label>',
                    esc_attr($key),
                    esc_attr($option),
                    checked(in_array($option, $saved, true), true, false),
                    esc_html($option)
                );
            }
            break;
    }
}

/**
 * Save meta box data
 */
function solequest_save_shoe_meta($post_id) {
    if (!isset($_POST['solequest_shoe_nonce'])) return;
    if (!wp_verify_nonce($_POST['solequest_shoe_nonce'], 'solequest_shoe_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $text_fields = array(
        'shoe_brand_name', 'shoe_model_name', 'shoe_upper_material',
        'shoe_midsole', 'shoe_outsole', 'shoe_best_for', 'shoe_verdict',
        'shoe_seo_title', 'shoe_seo_description', 'shoe_primary_keyword',
    );

    $number_fields = array(
        'shoe_price_min', 'shoe_price_max', 'shoe_weight', 'shoe_heel_drop',
        'shoe_stack_height', 'shoe_rating', 'shoe_comfort_rating',
        'shoe_performance_rating', 'shoe_value_rating', 'shoe_durability',
    );

    $select_fields = array(
        'shoe_cushioning', 'shoe_width', 'shoe_support', 'shoe_arch',
        'shoe_breathability',
    );

    $checkbox_fields = array(
        'shoe_surface', 'shoe_experience',
    );

    $url_fields = array(
        'shoe_affiliate_amazon', 'shoe_affiliate_flipkart', 'shoe_affiliate_other',
    );

    foreach ($text_fields as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field($_POST[$key]));
        }
    }

    foreach ($number_fields as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, floatval($_POST[$key]));
        }
    }

    foreach ($select_fields as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field($_POST[$key]));
        }
    }

    foreach ($checkbox_fields as $key) {
        if (isset($_POST[$key]) && is_array($_POST[$key])) {
            update_post_meta($post_id, $key, array_map('sanitize_text_field', $_POST[$key]));
        } else {
            update_post_meta($post_id, $key, array());
        }
    }

    foreach ($url_fields as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, esc_url_raw($_POST[$key]));
        }
    }

    // Pros/Cons are stored as text, one per line
    if (isset($_POST['shoe_pros'])) {
        update_post_meta($post_id, 'shoe_pros', sanitize_textarea_field($_POST['shoe_pros']));
    }
    if (isset($_POST['shoe_cons'])) {
        update_post_meta($post_id, 'shoe_cons', sanitize_textarea_field($_POST['shoe_cons']));
    }
}
add_action('save_post_shoe', 'solequest_save_shoe_meta');

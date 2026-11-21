<?php
/**
 * Shoe Finder Admin Options Page
 * Settings → Shoe Finder in WordPress Admin
 *
 * @package SoleQuest
 */

defined('ABSPATH') || exit;

function solequest_finder_admin_menu() {
    add_options_page(
        __('Shoe Finder Settings', 'solequest'),
        __('Shoe Finder', 'solequest'),
        'manage_options',
        'solequest-shoe-finder',
        'solequest_finder_options_page'
    );
}
add_action('admin_menu', 'solequest_finder_admin_menu');

function solequest_finder_register_settings() {
    register_setting('solequest_finder_options', 'solequest_finder_weights', array(
        'sanitize_callback' => 'solequest_finder_sanitize_weights',
    ));
    register_setting('solequest_finder_options', 'solequest_finder_max_results', array(
        'sanitize_callback' => 'absint',
        'default'           => 6,
    ));
    register_setting('solequest_finder_options', 'solequest_finder_intro', array(
        'sanitize_callback' => 'wp_kses_post',
        'default'           => 'Answer 8 quick questions and we\'ll recommend the best shoes for you.',
    ));
    register_setting('solequest_finder_options', 'solequest_finder_cta_text', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => 'Find My Shoes',
    ));
}
add_action('admin_init', 'solequest_finder_register_settings');

function solequest_finder_sanitize_weights($input) {
    $clean = array();
    $fields = array('activity', 'budget', 'cushioning', 'experience', 'surface', 'width', 'support');
    foreach ($fields as $field) {
        $clean[$field] = isset($input[$field]) ? absint($input[$field]) : 0;
    }
    return $clean;
}

function solequest_finder_options_page() {
    $weights = solequest_finder_get_weights();
    $max_results = get_option('solequest_finder_max_results', 6);
    $intro = get_option('solequest_finder_intro', 'Answer 8 quick questions and we\'ll recommend the best shoes for you.');
    $cta_text = get_option('solequest_finder_cta_text', 'Find My Shoes');
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Shoe Finder Settings', 'solequest'); ?></h1>
        <p>Configure the Smart Shoe Finder scoring weights and display settings.</p>

        <form method="post" action="options.php">
            <?php settings_fields('solequest_finder_options'); ?>

            <h2>Scoring Weights</h2>
            <p>Weights determine how much each factor influences shoe recommendations. They are automatically normalized to total 100%.</p>

            <table class="form-table">
                <?php
                $weight_labels = array(
                    'activity'   => 'Activity Match',
                    'budget'     => 'Budget Match',
                    'cushioning' => 'Cushioning Match',
                    'experience' => 'Experience Level',
                    'surface'    => 'Surface Match',
                    'width'      => 'Foot Width Match',
                    'support'    => 'Support Match',
                );
                foreach ($weight_labels as $key => $label) :
                ?>
                <tr>
                    <th><label for="weight_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th>
                    <td>
                        <input type="number" id="weight_<?php echo esc_attr($key); ?>"
                               name="solequest_finder_weights[<?php echo esc_attr($key); ?>]"
                               value="<?php echo esc_attr($weights[$key]); ?>"
                               min="0" max="100" class="small-text">
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>

            <h2>Display Settings</h2>
            <table class="form-table">
                <tr>
                    <th><label for="max_results">Max Results</label></th>
                    <td><input type="number" id="max_results" name="solequest_finder_max_results" value="<?php echo esc_attr($max_results); ?>" min="1" max="20" class="small-text"></td>
                </tr>
                <tr>
                    <th><label for="intro_text">Intro Text</label></th>
                    <td><textarea id="intro_text" name="solequest_finder_intro" rows="3" class="large-text"><?php echo esc_textarea($intro); ?></textarea></td>
                </tr>
                <tr>
                    <th><label for="cta_text">Submit Button Text</label></th>
                    <td><input type="text" id="cta_text" name="solequest_finder_cta_text" value="<?php echo esc_attr($cta_text); ?>" class="regular-text"></td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

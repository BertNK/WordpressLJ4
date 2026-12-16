<?php
/**
 * Plugin Name: Find Your Guitar
 * Description: Helps people find a guitar based on their preferences.
 * Author: bert
 */

if (!defined('ABSPATH')) {
    exit;
}

// Shortcode: [find_your_guitar]
add_shortcode('find_your_guitar', 'fyg_render_matcher_shortcode');
function fyg_render_matcher_shortcode($attributes = array()) {
    $attributes = shortcode_atts(
        array('text' => 'Find your guitar'),
        $attributes,
        'find_your_guitar'
    );

    return '<button type="button" class="fyg-shortcode-trigger" aria-controls="fyg-chat-panel">' . esc_html($attributes['text']) . '</button>';
}

// The prototype list stays in the plugin. The admin page only adds pictures to these choices.
function fyg_get_guitar_styles() {
    return array(
        array('key' => 'stratocaster', 'name' => 'Stratocaster style', 'group' => 'electric', 'shape' => 'stratocaster-style', 'plus' => 'Bright, clear and versatile.', 'tradeoff' => 'The tremolo bridge and controls can take time to learn.'),
        array('key' => 'telecaster', 'name' => 'Telecaster style', 'group' => 'electric', 'shape' => 'telecaster-style', 'plus' => 'Clear, punchy sound with simple controls.', 'tradeoff' => 'Its bright sound may feel sharp to some players.'),
        array('key' => 'jaguar', 'name' => 'Jaguar style', 'group' => 'electric', 'shape' => 'jaguar-style', 'plus' => 'Distinctive offset shape and lots of sound options.', 'tradeoff' => 'The extra switches can feel confusing at first.'),
        array('key' => 'mustang', 'name' => 'Mustang style', 'group' => 'electric', 'shape' => 'mustang-style', 'plus' => 'Compact body and shorter scale feel.', 'tradeoff' => 'It has a different feel from a standard full-scale guitar.'),
        array('key' => 'les-paul', 'name' => 'Les Paul style', 'group' => 'electric', 'shape' => 'les-paul-style', 'plus' => 'Full, warm sound and a familiar single-cut shape.', 'tradeoff' => 'Many models are heavier than other electric guitars.'),
        array('key' => 'sg', 'name' => 'SG style', 'group' => 'electric', 'shape' => 'sg-style', 'plus' => 'Lightweight double-cut shape with easy upper-fret access.', 'tradeoff' => 'The neck can feel unbalanced to some players.'),
        array('key' => 'semi-hollow', 'name' => 'Semi-hollow style', 'group' => 'electric', 'shape' => 'semi-hollow', 'plus' => 'Airy, resonant sound with a wide range of tones.', 'tradeoff' => 'It can feed back more at loud volumes.'),
        array('key' => 'explorer', 'name' => 'Explorer style', 'group' => 'electric', 'shape' => 'explorer-style', 'plus' => 'Bold angular shape and strong rock sound.', 'tradeoff' => 'The large shape may be awkward while sitting.'),
        array('key' => 'flying-v', 'name' => 'Flying V style', 'group' => 'electric', 'shape' => 'flying-v-style', 'plus' => 'Distinctive shape and easy access to high frets.', 'tradeoff' => 'The V shape can be tricky to play sitting down.'),
        array('key' => 'firebird', 'name' => 'Firebird style', 'group' => 'electric', 'shape' => 'firebird-style', 'plus' => 'Unusual look with a bright, cutting voice.', 'tradeoff' => 'Its long body shape may not suit everyone.'),
        array('key' => 'superstrat', 'name' => 'Superstrat style', 'group' => 'electric', 'shape' => 'superstrat-style', 'plus' => 'Modern, fast-playing design that suits many sounds.', 'tradeoff' => 'Some versions have bridges that need extra setup.'),
        array('key' => 'dreadnought-acoustic', 'name' => 'Dreadnought acoustic', 'group' => 'acoustic', 'shape' => 'dreadnought-acoustic', 'plus' => 'Big, full sound that works well for strumming.', 'tradeoff' => 'The body can feel large for some players.'),
        array('key' => 'concert-acoustic', 'name' => 'Concert acoustic', 'group' => 'acoustic', 'shape' => 'concert-acoustic', 'plus' => 'Balanced sound in a comfortable body size.', 'tradeoff' => 'It may not sound as loud or bass-heavy as a jumbo.'),
        array('key' => 'parlor-acoustic', 'name' => 'Parlor acoustic', 'group' => 'acoustic', 'shape' => 'parlor-acoustic', 'plus' => 'Small body that is easy to carry and hold.', 'tradeoff' => 'The sound is usually less powerful than larger acoustics.'),
        array('key' => 'jumbo-acoustic', 'name' => 'Jumbo acoustic', 'group' => 'acoustic', 'shape' => 'jumbo-acoustic', 'plus' => 'Large, loud sound with strong bass.', 'tradeoff' => 'The body is big to hold.'),
        array('key' => 'classical-acoustic', 'name' => 'Classical acoustic', 'group' => 'acoustic', 'shape' => 'classical-acoustic', 'plus' => 'Nylon strings feel gentle on the fingers.', 'tradeoff' => 'Nylon strings feel and sound different from steel strings.'),
        array('key' => 'dreadnought-acoustic-electric', 'name' => 'Dreadnought acoustic-electric', 'group' => 'acoustic-electric', 'shape' => 'dreadnought-acoustic-electric', 'plus' => 'Full acoustic sound and can plug into an amplifier.', 'tradeoff' => 'The larger body may feel bulky.'),
        array('key' => 'concert-acoustic-electric', 'name' => 'Concert acoustic-electric', 'group' => 'acoustic-electric', 'shape' => 'concert-acoustic-electric', 'plus' => 'Comfortable size and can plug into an amplifier.', 'tradeoff' => 'It may have less bass than a larger acoustic-electric.'),
        array('key' => 'parlor-acoustic-electric', 'name' => 'Parlor acoustic-electric', 'group' => 'acoustic-electric', 'shape' => 'parlor-acoustic-electric', 'plus' => 'Compact body and can plug into an amplifier.', 'tradeoff' => 'The smaller body usually sounds quieter unplugged.'),
    );
}

add_action('admin_menu', 'fyg_add_settings_page');
function fyg_add_settings_page() {
    add_options_page(
        'Find Your Guitar Settings',
        'Find Your Guitar',
        'upload_files',
        'find-your-guitar',
        'my_first_plugin_render_settings_page'
    );
}

// Let WordPress users who can upload media save this plugin page.
add_filter('option_page_capability_fyg_settings_group', function () {
    return 'upload_files';
});

add_action('admin_init', 'fyg_initialize_settings');
function fyg_initialize_settings() {
    register_setting('fyg_settings_group', 'fyg_settings', array(
        'sanitize_callback' => 'fyg_sanitize_settings',
    ));
    register_setting('fyg_settings_group', 'fyg_guitar_images', array(
        'sanitize_callback' => 'fyg_sanitize_guitar_images',
    ));
}

function fyg_sanitize_settings($input) {
    $input = is_array($input) ? $input : array();
    $theme = isset($input['theme']) ? $input['theme'] : 'light';
    return array('theme' => in_array($theme, array('light', 'dark'), true) ? $theme : 'light');
}

function fyg_sanitize_guitar_images($input) {
    $input = is_array($input) ? $input : array();
    $clean_images = array();
    foreach (fyg_get_guitar_styles() as $style) {
        $key = $style['key'];
        $clean_images[$key] = isset($input[$key]) ? absint($input[$key]) : 0;
    }
    return $clean_images;
}

add_action('admin_enqueue_scripts', 'fyg_enqueue_image_picker');
function fyg_enqueue_image_picker($hook) {
    if ('settings_page_find-your-guitar' !== $hook) {
        return;
    }
    wp_enqueue_media();
    wp_add_inline_script('jquery', "jQuery(function($) {
        let imageFrame;
        $('.fyg-upload-image').on('click', function(event) {
            event.preventDefault();
            const button = $(this);
            imageFrame = wp.media({ title: 'Choose guitar picture', button: { text: 'Use this picture' }, multiple: false });
            imageFrame.on('select', function() {
                const image = imageFrame.state().get('selection').first().toJSON();
                $('#' + button.data('input')).val(image.id);
                $('#' + button.data('preview')).attr('src', image.url).show();
            });
            imageFrame.open();
        });
        $('.fyg-remove-image').on('click', function(event) {
            event.preventDefault();
            const button = $(this);
            $('#' + button.data('input')).val('0');
            $('#' + button.data('preview')).attr('src', '').hide();
        });
    });");
}

function my_first_plugin_render_settings_page() {
    if (!current_user_can('upload_files')) {
        return;
    }
    $settings = get_option('fyg_settings', array('theme' => 'light'));
    $theme = is_array($settings) && isset($settings['theme']) ? $settings['theme'] : 'light';
    $images = get_option('fyg_guitar_images', array());
    ?>
    <div class="wrap">
        <h1>Find Your Guitar</h1>
        <form action="options.php" method="post">
            <?php settings_fields('fyg_settings_group'); ?>
            <h2>Appearance</h2>
            <p>This is the default. Visitors can switch between sun and moon modes in the bubble.</p>
            <select name="fyg_settings[theme]">
                <option value="light" <?php selected($theme, 'light'); ?>>Light</option>
                <option value="dark" <?php selected($theme, 'dark'); ?>>Dark</option>
            </select>

            <h2>Guitar pictures</h2>
            <p>Upload or choose one picture for each built-in guitar style.</p>
            <table class="widefat striped" style="max-width: 900px">
                <thead><tr><th>Guitar style</th><th>Picture</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach (fyg_get_guitar_styles() as $style) :
                    $image_id = isset($images[$style['key']]) ? absint($images[$style['key']]) : 0;
                    $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : '';
                    $input_id = 'fyg-image-' . $style['key'];
                    $preview_id = 'fyg-preview-' . $style['key'];
                    ?>
                    <tr>
                        <td><?php echo esc_html($style['name']); ?></td>
                        <td>
                            <input type="hidden" id="<?php echo esc_attr($input_id); ?>" name="fyg_guitar_images[<?php echo esc_attr($style['key']); ?>]" value="<?php echo esc_attr($image_id); ?>">
                            <img id="<?php echo esc_attr($preview_id); ?>" src="<?php echo esc_url($image_url); ?>" alt="" style="max-width: 110px; height: auto;<?php echo $image_url ? '' : ' display:none;'; ?>">
                        </td>
                        <td>
                            <button class="button fyg-upload-image" data-input="<?php echo esc_attr($input_id); ?>" data-preview="<?php echo esc_attr($preview_id); ?>">Upload / Choose</button>
                            <button class="button fyg-remove-image" data-input="<?php echo esc_attr($input_id); ?>" data-preview="<?php echo esc_attr($preview_id); ?>">Remove</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php submit_button('Save Changes'); ?>
        </form>
    </div>
    <?php
}

// Load the website bubble.
require_once __DIR__ . '/bubble.php';

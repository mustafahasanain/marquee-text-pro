<?php
/**
 * Admin Add/Edit View
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

$marquee_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$is_edit = $marquee_id > 0;
$marquee = null;
$marquee_text = '';
$settings = get_option('mtp_default_settings', array());

if ($is_edit) {
    $marquee = get_post($marquee_id);
    if ($marquee && $marquee->post_type === 'mtp_marquee') {
        $marquee_text = $marquee->post_content;
        $saved_settings = get_post_meta($marquee_id, '_mtp_settings', true);
        if ($saved_settings) {
            $settings = $saved_settings;
        }
    } else {
        $is_edit = false;
        $marquee_id = 0;
    }
}

// Default settings
$defaults = array(
    'speed' => 50,
    'direction' => 'left',
    'pause_on_hover' => true,
    'background_color' => '#ffffff',
    'text_color' => '#000000',
    'font_size' => 16,
    'padding' => 10,
);

$settings = wp_parse_args($settings, $defaults);
?>

<div class="wrap mtp-admin-wrap">
    <h1>
        <?php echo $is_edit ? __('Edit Marquee', 'marquee-text-pro') : __('Add New Marquee', 'marquee-text-pro'); ?>
    </h1>
    
    <hr class="wp-header-end">
    
    <div class="mtp-edit-container">
        <div class="mtp-main-panel">
            <div class="mtp-form-card">
                <h2><?php _e('Marquee Text', 'marquee-text-pro'); ?></h2>
                <p class="description"><?php _e('Enter the text you want to display in the marquee. Keep it concise for best results.', 'marquee-text-pro'); ?></p>
                
                <textarea id="mtp-marquee-text" rows="4" class="large-text" placeholder="<?php esc_attr_e('Enter your scrolling text here...', 'marquee-text-pro'); ?>"><?php echo esc_textarea($marquee_text); ?></textarea>
                
                <div class="mtp-char-counter">
                    <span id="mtp-char-count">0</span> <?php _e('characters', 'marquee-text-pro'); ?>
                </div>
            </div>
            
            <div class="mtp-form-card">
                <h2><?php _e('Animation Settings', 'marquee-text-pro'); ?></h2>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="mtp-speed"><?php _e('Speed (px/s)', 'marquee-text-pro'); ?></label>
                        </th>
                        <td>
                            <input type="range" id="mtp-speed" min="10" max="200" step="5" value="<?php echo esc_attr($settings['speed']); ?>" class="mtp-range-slider">
                            <span class="mtp-range-value" id="mtp-speed-value"><?php echo esc_html($settings['speed']); ?></span>
                            <p class="description"><?php _e('Control how fast the text scrolls (10 = slowest, 200 = fastest)', 'marquee-text-pro'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="mtp-direction"><?php _e('Direction', 'marquee-text-pro'); ?></label>
                        </th>
                        <td>
                            <select id="mtp-direction" class="regular-text">
                                <option value="left" <?php selected($settings['direction'], 'left'); ?>><?php _e('Left to Right →', 'marquee-text-pro'); ?></option>
                                <option value="right" <?php selected($settings['direction'], 'right'); ?>><?php _e('Right to Left ←', 'marquee-text-pro'); ?></option>
                            </select>
                            <p class="description"><?php _e('Choose the scrolling direction', 'marquee-text-pro'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="mtp-pause-hover"><?php _e('Pause on Hover', 'marquee-text-pro'); ?></label>
                        </th>
                        <td>
                            <label class="mtp-switch">
                                <input type="checkbox" id="mtp-pause-hover" <?php checked($settings['pause_on_hover'], true); ?>>
                                <span class="mtp-switch-slider"></span>
                            </label>
                            <p class="description"><?php _e('Pause the animation when users hover over it', 'marquee-text-pro'); ?></p>
                        </td>
                    </tr>
                </table>
            </div>
            
            <div class="mtp-form-card">
                <h2><?php _e('Style Settings', 'marquee-text-pro'); ?></h2>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="mtp-bg-color"><?php _e('Background Color', 'marquee-text-pro'); ?></label>
                        </th>
                        <td>
                            <input type="text" id="mtp-bg-color" value="<?php echo esc_attr($settings['background_color']); ?>" class="mtp-color-picker">
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="mtp-text-color"><?php _e('Text Color', 'marquee-text-pro'); ?></label>
                        </th>
                        <td>
                            <input type="text" id="mtp-text-color" value="<?php echo esc_attr($settings['text_color']); ?>" class="mtp-color-picker">
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="mtp-font-size"><?php _e('Font Size (px)', 'marquee-text-pro'); ?></label>
                        </th>
                        <td>
                            <input type="range" id="mtp-font-size" min="10" max="48" step="1" value="<?php echo esc_attr($settings['font_size']); ?>" class="mtp-range-slider">
                            <span class="mtp-range-value" id="mtp-font-size-value"><?php echo esc_html($settings['font_size']); ?></span>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="mtp-padding"><?php _e('Padding (px)', 'marquee-text-pro'); ?></label>
                        </th>
                        <td>
                            <input type="range" id="mtp-padding" min="0" max="50" step="1" value="<?php echo esc_attr($settings['padding']); ?>" class="mtp-range-slider">
                            <span class="mtp-range-value" id="mtp-padding-value"><?php echo esc_html($settings['padding']); ?></span>
                        </td>
                    </tr>
                </table>
            </div>
            
            <div class="mtp-form-actions">
                <button type="button" id="mtp-save-btn" class="button button-primary button-large">
                    <span class="dashicons dashicons-saved"></span>
                    <?php echo $is_edit ? __('Update Marquee', 'marquee-text-pro') : __('Create Marquee', 'marquee-text-pro'); ?>
                </button>
                
                <a href="<?php echo admin_url('admin.php?page=marquee-text-pro'); ?>" class="button button-large">
                    <?php _e('Cancel', 'marquee-text-pro'); ?>
                </a>
                
                <span class="spinner"></span>
            </div>
        </div>
        
        <div class="mtp-sidebar-panel">
            <div class="mtp-form-card">
                <h2><?php _e('Live Preview', 'marquee-text-pro'); ?></h2>
                <p class="description"><?php _e('See how your marquee will look in real-time', 'marquee-text-pro'); ?></p>
                
                <div id="mtp-live-preview" class="mtp-preview-box">
                    <div class="mtp-preview-marquee" id="mtp-preview-container">
                        <div class="mtp-marquee-content">
                            <span class="mtp-marquee-text" id="mtp-preview-text">
                                <?php echo $marquee_text ? esc_html($marquee_text) : __('Enter text to see preview...', 'marquee-text-pro'); ?>
                            </span>
                            <span class="mtp-marquee-text" aria-hidden="true" id="mtp-preview-text-clone">
                                <?php echo $marquee_text ? esc_html($marquee_text) : __('Enter text to see preview...', 'marquee-text-pro'); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if ($is_edit): ?>
            <div class="mtp-form-card">
                <h2><?php _e('Shortcode', 'marquee-text-pro'); ?></h2>
                <p class="description"><?php _e('Copy and paste this shortcode anywhere on your site', 'marquee-text-pro'); ?></p>
                
                <div class="mtp-shortcode-display">
                    <code>[marquee_text id="<?php echo esc_attr($marquee_id); ?>"]</code>
                    <button type="button" class="button mtp-copy-shortcode-btn">
                        <span class="dashicons dashicons-clipboard"></span>
                        <?php _e('Copy', 'marquee-text-pro'); ?>
                    </button>
                </div>
                
                <div class="mtp-usage-tips">
                    <h4><?php _e('Where to use:', 'marquee-text-pro'); ?></h4>
                    <ul>
                        <li><?php _e('✓ Elementor Shortcode Widget', 'marquee-text-pro'); ?></li>
                        <li><?php _e('✓ Elementor Text Editor', 'marquee-text-pro'); ?></li>
                        <li><?php _e('✓ WordPress Posts/Pages', 'marquee-text-pro'); ?></li>
                        <li><?php _e('✓ Widget Areas', 'marquee-text-pro'); ?></li>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="mtp-form-card mtp-help-card">
                <h2><?php _e('💡 Pro Tips', 'marquee-text-pro'); ?></h2>
                <ul>
                    <li><?php _e('Keep text concise for better readability', 'marquee-text-pro'); ?></li>
                    <li><?php _e('Test different speeds to find what works best', 'marquee-text-pro'); ?></li>
                    <li><?php _e('Use contrasting colors for better visibility', 'marquee-text-pro'); ?></li>
                    <li><?php _e('Enable "Pause on Hover" for better user experience', 'marquee-text-pro'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="mtp-marquee-id" value="<?php echo esc_attr($marquee_id); ?>">

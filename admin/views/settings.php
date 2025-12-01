<?php
/**
 * Admin Settings View
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Handle form submission
if (isset($_POST['mtp_save_settings']) && check_admin_referer('mtp_settings_nonce')) {
    $settings = array(
        'speed' => isset($_POST['mtp_default_speed']) ? intval($_POST['mtp_default_speed']) : 50,
        'direction' => isset($_POST['mtp_default_direction']) ? sanitize_text_field($_POST['mtp_default_direction']) : 'left',
        'pause_on_hover' => isset($_POST['mtp_default_pause_hover']),
        'background_color' => isset($_POST['mtp_default_bg_color']) ? sanitize_hex_color($_POST['mtp_default_bg_color']) : '#ffffff',
        'text_color' => isset($_POST['mtp_default_text_color']) ? sanitize_hex_color($_POST['mtp_default_text_color']) : '#000000',
        'font_size' => isset($_POST['mtp_default_font_size']) ? intval($_POST['mtp_default_font_size']) : 16,
        'padding' => isset($_POST['mtp_default_padding']) ? intval($_POST['mtp_default_padding']) : 10,
    );
    
    update_option('mtp_default_settings', $settings);
    $settings_saved = true;
}

$settings = get_option('mtp_default_settings', array(
    'speed' => 50,
    'direction' => 'left',
    'pause_on_hover' => true,
    'background_color' => '#ffffff',
    'text_color' => '#000000',
    'font_size' => 16,
    'padding' => 10,
));
?>

<div class="wrap mtp-admin-wrap">
    <h1><?php _e('Marquee Text Pro Settings', 'marquee-text-pro'); ?></h1>
    
    <hr class="wp-header-end">
    
    <?php if (isset($settings_saved) && $settings_saved): ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e('Settings saved successfully!', 'marquee-text-pro'); ?></p>
        </div>
    <?php endif; ?>
    
    <div class="mtp-settings-container">
        <div class="mtp-settings-main">
            <form method="post" action="">
                <?php wp_nonce_field('mtp_settings_nonce'); ?>
                
                <div class="mtp-form-card">
                    <h2><?php _e('Default Settings', 'marquee-text-pro'); ?></h2>
                    <p class="description"><?php _e('These settings will be used as defaults when creating new marquees. You can override them for each individual marquee.', 'marquee-text-pro'); ?></p>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="mtp-default-speed"><?php _e('Default Speed (px/s)', 'marquee-text-pro'); ?></label>
                            </th>
                            <td>
                                <input type="range" id="mtp-default-speed" name="mtp_default_speed" min="10" max="200" step="5" value="<?php echo esc_attr($settings['speed']); ?>" class="mtp-range-slider">
                                <span class="mtp-range-value" id="mtp-speed-value"><?php echo esc_html($settings['speed']); ?></span>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="mtp-default-direction"><?php _e('Default Direction', 'marquee-text-pro'); ?></label>
                            </th>
                            <td>
                                <select id="mtp-default-direction" name="mtp_default_direction" class="regular-text">
                                    <option value="left" <?php selected($settings['direction'], 'left'); ?>><?php _e('Left to Right →', 'marquee-text-pro'); ?></option>
                                    <option value="right" <?php selected($settings['direction'], 'right'); ?>><?php _e('Right to Left ←', 'marquee-text-pro'); ?></option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="mtp-default-pause-hover"><?php _e('Pause on Hover', 'marquee-text-pro'); ?></label>
                            </th>
                            <td>
                                <label class="mtp-switch">
                                    <input type="checkbox" id="mtp-default-pause-hover" name="mtp_default_pause_hover" <?php checked($settings['pause_on_hover'], true); ?>>
                                    <span class="mtp-switch-slider"></span>
                                </label>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="mtp-default-bg-color"><?php _e('Default Background Color', 'marquee-text-pro'); ?></label>
                            </th>
                            <td>
                                <input type="text" id="mtp-default-bg-color" name="mtp_default_bg_color" value="<?php echo esc_attr($settings['background_color']); ?>" class="mtp-color-picker">
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="mtp-default-text-color"><?php _e('Default Text Color', 'marquee-text-pro'); ?></label>
                            </th>
                            <td>
                                <input type="text" id="mtp-default-text-color" name="mtp_default_text_color" value="<?php echo esc_attr($settings['text_color']); ?>" class="mtp-color-picker">
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="mtp-default-font-size"><?php _e('Default Font Size (px)', 'marquee-text-pro'); ?></label>
                            </th>
                            <td>
                                <input type="range" id="mtp-default-font-size" name="mtp_default_font_size" min="10" max="48" step="1" value="<?php echo esc_attr($settings['font_size']); ?>" class="mtp-range-slider">
                                <span class="mtp-range-value" id="mtp-font-size-value"><?php echo esc_html($settings['font_size']); ?></span>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="mtp-default-padding"><?php _e('Default Padding (px)', 'marquee-text-pro'); ?></label>
                            </th>
                            <td>
                                <input type="range" id="mtp-default-padding" name="mtp_default_padding" min="0" max="50" step="1" value="<?php echo esc_attr($settings['padding']); ?>" class="mtp-range-slider">
                                <span class="mtp-range-value" id="mtp-padding-value"><?php echo esc_html($settings['padding']); ?></span>
                            </td>
                        </tr>
                    </table>
                    
                    <p class="submit">
                        <button type="submit" name="mtp_save_settings" class="button button-primary button-large">
                            <?php _e('Save Settings', 'marquee-text-pro'); ?>
                        </button>
                    </p>
                </div>
            </form>
        </div>
        
        <div class="mtp-settings-sidebar">
            <div class="mtp-form-card">
                <h2><?php _e('📚 Documentation', 'marquee-text-pro'); ?></h2>
                <p><?php _e('Need help getting started?', 'marquee-text-pro'); ?></p>
                <ul>
                    <li><a href="#" target="_blank"><?php _e('Quick Start Guide', 'marquee-text-pro'); ?></a></li>
                    <li><a href="#" target="_blank"><?php _e('Using with Elementor', 'marquee-text-pro'); ?></a></li>
                    <li><a href="#" target="_blank"><?php _e('Styling Tips', 'marquee-text-pro'); ?></a></li>
                </ul>
            </div>
            
            <div class="mtp-form-card">
                <h2><?php _e('ℹ️ Plugin Info', 'marquee-text-pro'); ?></h2>
                <table class="mtp-info-table">
                    <tr>
                        <td><strong><?php _e('Version:', 'marquee-text-pro'); ?></strong></td>
                        <td><?php echo esc_html(MARQUEE_TEXT_PRO_VERSION); ?></td>
                    </tr>
                    <tr>
                        <td><strong><?php _e('Developer:', 'marquee-text-pro'); ?></strong></td>
                        <td>Mustafa</td>
                    </tr>
                    <tr>
                        <td><strong><?php _e('Support:', 'marquee-text-pro'); ?></strong></td>
                        <td><a href="mailto:support@sharqaljazeera.com">support@sharqaljazeera.com</a></td>
                    </tr>
                </table>
            </div>
            
            <div class="mtp-form-card mtp-premium-card">
                <h2><?php _e('❤️ Enjoying the Plugin?', 'marquee-text-pro'); ?></h2>
                <p><?php _e('If this plugin has helped you, please consider:', 'marquee-text-pro'); ?></p>
                <ul>
                    <li><?php _e('⭐ Leaving a review', 'marquee-text-pro'); ?></li>
                    <li><?php _e('📢 Sharing with others', 'marquee-text-pro'); ?></li>
                    <li><?php _e('💡 Suggesting features', 'marquee-text-pro'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>

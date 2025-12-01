<?php
/**
 * Plugin Name: Marquee Text Pro
 * Plugin URI: https://github.com/mustafahasanain/marquee-text-pro
 * Description: Create smooth, customizable scrolling text marquees with an easy-to-use admin interface. Fully compatible with Elementor and all page builders.
 * Version: 3.0.0
 * Author: Mustafa Hasanain
 * Author URI: https://mustafahasanain.com
 * Text Domain: marquee-text-pro
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('MARQUEE_TEXT_PRO_VERSION', '1.0.0');
define('MARQUEE_TEXT_PRO_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MARQUEE_TEXT_PRO_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MARQUEE_TEXT_PRO_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Plugin Class
 */
class Marquee_Text_Pro {
    
    /**
     * Instance of this class
     */
    private static $instance = null;
    
    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Activation and deactivation hooks
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        // Admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Register settings
        add_action('admin_init', array($this, 'register_settings'));
        
        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        
        // Register shortcode
        add_shortcode('marquee_text', array($this, 'marquee_shortcode'));
        
        // AJAX handlers
        add_action('wp_ajax_mtp_save_marquee', array($this, 'ajax_save_marquee'));
        add_action('wp_ajax_mtp_delete_marquee', array($this, 'ajax_delete_marquee'));
        
        // Add shortcode column to marquees list
        add_filter('manage_edit-mtp_marquee_columns', array($this, 'add_shortcode_column'));
        add_action('manage_mtp_marquee_posts_custom_column', array($this, 'display_shortcode_column'), 10, 2);
    }
    
    /**
     * Activate plugin
     */
    public function activate() {
        // Create default options
        if (!get_option('mtp_default_settings')) {
            add_option('mtp_default_settings', array(
                'speed' => 50,
                'direction' => 'left',
                'pause_on_hover' => true,
                'background_color' => '#ffffff',
                'text_color' => '#000000',
                'font_size' => 16,
                'padding' => 10
            ));
        }
        
        // Register custom post type
        $this->register_post_type();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Deactivate plugin
     */
    public function deactivate() {
        flush_rewrite_rules();
    }
    
    /**
     * Register custom post type for marquees
     */
    public function register_post_type() {
        register_post_type('mtp_marquee', array(
            'labels' => array(
                'name' => __('Marquees', 'marquee-text-pro'),
                'singular_name' => __('Marquee', 'marquee-text-pro'),
                'add_new' => __('Add New Marquee', 'marquee-text-pro'),
                'add_new_item' => __('Add New Marquee', 'marquee-text-pro'),
                'edit_item' => __('Edit Marquee', 'marquee-text-pro'),
                'new_item' => __('New Marquee', 'marquee-text-pro'),
                'view_item' => __('View Marquee', 'marquee-text-pro'),
                'search_items' => __('Search Marquees', 'marquee-text-pro'),
                'not_found' => __('No marquees found', 'marquee-text-pro'),
            ),
            'public' => false,
            'show_ui' => false,
            'capability_type' => 'post',
            'supports' => array('title'),
        ));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Marquee Text Pro', 'marquee-text-pro'),
            __('Marquee Text', 'marquee-text-pro'),
            'manage_options',
            'marquee-text-pro',
            array($this, 'render_admin_page'),
            'dashicons-text',
            30
        );
        
        add_submenu_page(
            'marquee-text-pro',
            __('All Marquees', 'marquee-text-pro'),
            __('All Marquees', 'marquee-text-pro'),
            'manage_options',
            'marquee-text-pro',
            array($this, 'render_admin_page')
        );
        
        add_submenu_page(
            'marquee-text-pro',
            __('Add New', 'marquee-text-pro'),
            __('Add New', 'marquee-text-pro'),
            'manage_options',
            'marquee-text-pro-add',
            array($this, 'render_add_page')
        );
        
        add_submenu_page(
            'marquee-text-pro',
            __('Settings', 'marquee-text-pro'),
            __('Settings', 'marquee-text-pro'),
            'manage_options',
            'marquee-text-pro-settings',
            array($this, 'render_settings_page')
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting('mtp_settings_group', 'mtp_default_settings');
    }
    
    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'marquee-text-pro',
            MARQUEE_TEXT_PRO_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            MARQUEE_TEXT_PRO_VERSION
        );
        
        wp_enqueue_script(
            'marquee-text-pro',
            MARQUEE_TEXT_PRO_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            MARQUEE_TEXT_PRO_VERSION,
            true
        );
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'marquee-text-pro') === false) {
            return;
        }
        
        wp_enqueue_style('wp-color-picker');
        
        wp_enqueue_style(
            'marquee-text-pro-admin',
            MARQUEE_TEXT_PRO_PLUGIN_URL . 'assets/css/admin.css',
            array('wp-color-picker'),
            MARQUEE_TEXT_PRO_VERSION
        );
        
        wp_enqueue_script(
            'marquee-text-pro-admin',
            MARQUEE_TEXT_PRO_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery', 'wp-color-picker'),
            MARQUEE_TEXT_PRO_VERSION,
            true
        );
        
        wp_localize_script('marquee-text-pro-admin', 'mtpAdmin', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mtp_admin_nonce'),
            'confirm_delete' => __('Are you sure you want to delete this marquee?', 'marquee-text-pro'),
        ));
    }
    
    /**
     * Render admin page
     */
    public function render_admin_page() {
        include MARQUEE_TEXT_PRO_PLUGIN_DIR . 'admin/views/list.php';
    }
    
    /**
     * Render add/edit page
     */
    public function render_add_page() {
        include MARQUEE_TEXT_PRO_PLUGIN_DIR . 'admin/views/edit.php';
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        include MARQUEE_TEXT_PRO_PLUGIN_DIR . 'admin/views/settings.php';
    }
    
    /**
     * AJAX: Save marquee
     */
    public function ajax_save_marquee() {
        check_ajax_referer('mtp_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Insufficient permissions', 'marquee-text-pro')));
        }
        
        $marquee_id = isset($_POST['marquee_id']) ? intval($_POST['marquee_id']) : 0;
        $marquee_text = isset($_POST['marquee_text']) ? sanitize_textarea_field($_POST['marquee_text']) : '';
        $settings = isset($_POST['settings']) ? $_POST['settings'] : array();
        
        if (empty($marquee_text)) {
            wp_send_json_error(array('message' => __('Marquee text is required', 'marquee-text-pro')));
        }
        
        // Sanitize settings
        $sanitized_settings = array(
            'speed' => isset($settings['speed']) ? intval($settings['speed']) : 50,
            'direction' => isset($settings['direction']) ? sanitize_text_field($settings['direction']) : 'left',
            'pause_on_hover' => isset($settings['pause_on_hover']) ? (bool)$settings['pause_on_hover'] : true,
            'background_color' => isset($settings['background_color']) ? sanitize_hex_color($settings['background_color']) : '#ffffff',
            'text_color' => isset($settings['text_color']) ? sanitize_hex_color($settings['text_color']) : '#000000',
            'font_size' => isset($settings['font_size']) ? intval($settings['font_size']) : 16,
            'padding' => isset($settings['padding']) ? intval($settings['padding']) : 10,
        );
        
        if ($marquee_id > 0) {
            // Update existing
            wp_update_post(array(
                'ID' => $marquee_id,
                'post_content' => $marquee_text,
            ));
        } else {
            // Create new
            $marquee_id = wp_insert_post(array(
                'post_type' => 'mtp_marquee',
                'post_title' => 'Marquee ' . date('Y-m-d H:i:s'),
                'post_content' => $marquee_text,
                'post_status' => 'publish',
            ));
        }
        
        if (is_wp_error($marquee_id)) {
            wp_send_json_error(array('message' => __('Failed to save marquee', 'marquee-text-pro')));
        }
        
        update_post_meta($marquee_id, '_mtp_settings', $sanitized_settings);
        
        wp_send_json_success(array(
            'message' => __('Marquee saved successfully', 'marquee-text-pro'),
            'marquee_id' => $marquee_id,
            'shortcode' => '[marquee_text id="' . $marquee_id . '"]',
        ));
    }
    
    /**
     * AJAX: Delete marquee
     */
    public function ajax_delete_marquee() {
        check_ajax_referer('mtp_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Insufficient permissions', 'marquee-text-pro')));
        }
        
        $marquee_id = isset($_POST['marquee_id']) ? intval($_POST['marquee_id']) : 0;
        
        if ($marquee_id <= 0) {
            wp_send_json_error(array('message' => __('Invalid marquee ID', 'marquee-text-pro')));
        }
        
        $result = wp_delete_post($marquee_id, true);
        
        if ($result) {
            wp_send_json_success(array('message' => __('Marquee deleted successfully', 'marquee-text-pro')));
        } else {
            wp_send_json_error(array('message' => __('Failed to delete marquee', 'marquee-text-pro')));
        }
    }
    
    /**
     * Marquee shortcode
     */
    public function marquee_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => 0,
        ), $atts);
        
        $marquee_id = intval($atts['id']);
        
        if ($marquee_id <= 0) {
            return '<p>' . __('Invalid marquee ID', 'marquee-text-pro') . '</p>';
        }
        
        $marquee = get_post($marquee_id);
        
        if (!$marquee || $marquee->post_type !== 'mtp_marquee') {
            return '<p>' . __('Marquee not found', 'marquee-text-pro') . '</p>';
        }
        
        $text = $marquee->post_content;
        $settings = get_post_meta($marquee_id, '_mtp_settings', true);
        
        if (!$settings) {
            $settings = get_option('mtp_default_settings', array());
        }
        
        $speed = isset($settings['speed']) ? intval($settings['speed']) : 50;
        $direction = isset($settings['direction']) ? $settings['direction'] : 'left';
        $pause_on_hover = isset($settings['pause_on_hover']) ? $settings['pause_on_hover'] : true;
        $bg_color = isset($settings['background_color']) ? $settings['background_color'] : '#ffffff';
        $text_color = isset($settings['text_color']) ? $settings['text_color'] : '#000000';
        $font_size = isset($settings['font_size']) ? intval($settings['font_size']) : 16;
        $padding = isset($settings['padding']) ? intval($settings['padding']) : 10;
        
        $unique_id = 'mtp-marquee-' . $marquee_id . '-' . uniqid();
        
        // Detect if text contains Arabic characters
        $is_rtl = preg_match('/[\x{0600}-\x{06FF}]/u', $text);
        $text_direction = $is_rtl ? 'rtl' : 'ltr';
        
        $output = sprintf(
            '<div class="mtp-marquee-container" id="%s" data-speed="%d" data-direction="%s" data-pause-hover="%s" style="background-color: %s; color: %s; font-size: %dpx; padding: %dpx 0;">',
            esc_attr($unique_id),
            esc_attr($speed),
            esc_attr($direction),
            $pause_on_hover ? 'true' : 'false',
            esc_attr($bg_color),
            esc_attr($text_color),
            esc_attr($font_size),
            esc_attr($padding)
        );
        
        $output .= '<div class="mtp-marquee-content">';
        $output .= sprintf('<span class="mtp-marquee-text" dir="%s">%s</span>', esc_attr($text_direction), esc_html($text));
        $output .= sprintf('<span class="mtp-marquee-text" dir="%s" aria-hidden="true">%s</span>', esc_attr($text_direction), esc_html($text));
        $output .= '</div>';
        $output .= '</div>';
        
        return $output;
    }
    
    /**
     * Add shortcode column
     */
    public function add_shortcode_column($columns) {
        $columns['shortcode'] = __('Shortcode', 'marquee-text-pro');
        return $columns;
    }
    
    /**
     * Display shortcode column
     */
    public function display_shortcode_column($column, $post_id) {
        if ($column === 'shortcode') {
            echo '<code>[marquee_text id="' . esc_attr($post_id) . '"]</code>';
        }
    }
}

// Initialize the plugin
function marquee_text_pro_init() {
    return Marquee_Text_Pro::get_instance();
}

// Start the plugin
add_action('plugins_loaded', 'marquee_text_pro_init');

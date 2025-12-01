<?php
/**
 * Admin List View
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Get all marquees
$args = array(
    'post_type' => 'mtp_marquee',
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'DESC',
);

$marquees = get_posts($args);
?>

<div class="wrap mtp-admin-wrap">
    <h1 class="wp-heading-inline">
        <?php _e('Marquee Text Pro', 'marquee-text-pro'); ?>
    </h1>
    <a href="<?php echo admin_url('admin.php?page=marquee-text-pro-add'); ?>" class="page-title-action">
        <?php _e('Add New', 'marquee-text-pro'); ?>
    </a>
    
    <hr class="wp-header-end">
    
    <?php if (isset($_GET['message']) && $_GET['message'] === 'saved'): ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e('Marquee saved successfully!', 'marquee-text-pro'); ?></p>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['message']) && $_GET['message'] === 'deleted'): ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e('Marquee deleted successfully!', 'marquee-text-pro'); ?></p>
        </div>
    <?php endif; ?>
    
    <div class="mtp-intro-box">
        <h2><?php _e('Welcome to Marquee Text Pro!', 'marquee-text-pro'); ?></h2>
        <p><?php _e('Create beautiful, smooth scrolling text marquees for your WordPress site. Perfect for announcements, news tickers, and promotional messages.', 'marquee-text-pro'); ?></p>
        <p><strong><?php _e('How to use:', 'marquee-text-pro'); ?></strong></p>
        <ol>
            <li><?php _e('Click "Add New" to create a new marquee', 'marquee-text-pro'); ?></li>
            <li><?php _e('Enter your text and customize the settings', 'marquee-text-pro'); ?></li>
            <li><?php _e('Copy the generated shortcode', 'marquee-text-pro'); ?></li>
            <li><?php _e('Paste it anywhere on your site - works perfectly with Elementor!', 'marquee-text-pro'); ?></li>
        </ol>
    </div>
    
    <?php if (empty($marquees)): ?>
        <div class="mtp-empty-state">
            <div class="mtp-empty-icon">
                <span class="dashicons dashicons-text"></span>
            </div>
            <h2><?php _e('No marquees yet', 'marquee-text-pro'); ?></h2>
            <p><?php _e('Create your first marquee to get started!', 'marquee-text-pro'); ?></p>
            <a href="<?php echo admin_url('admin.php?page=marquee-text-pro-add'); ?>" class="button button-primary button-hero">
                <?php _e('Create Your First Marquee', 'marquee-text-pro'); ?>
            </a>
        </div>
    <?php else: ?>
        <div class="mtp-marquees-grid">
            <?php foreach ($marquees as $marquee): 
                $settings = get_post_meta($marquee->ID, '_mtp_settings', true);
                if (!$settings) {
                    $settings = get_option('mtp_default_settings', array());
                }
                $shortcode = '[marquee_text id="' . $marquee->ID . '"]';
            ?>
                <div class="mtp-marquee-card" data-marquee-id="<?php echo esc_attr($marquee->ID); ?>">
                    <div class="mtp-marquee-preview">
                        <div class="mtp-preview-label"><?php _e('Preview:', 'marquee-text-pro'); ?></div>
                        <div class="mtp-preview-container" style="background: <?php echo esc_attr($settings['background_color'] ?? '#ffffff'); ?>; color: <?php echo esc_attr($settings['text_color'] ?? '#000000'); ?>; font-size: <?php echo esc_attr($settings['font_size'] ?? 16); ?>px;">
                            <span><?php echo esc_html($marquee->post_content); ?></span>
                        </div>
                    </div>
                    
                    <div class="mtp-marquee-info">
                        <div class="mtp-marquee-text">
                            <strong><?php _e('Text:', 'marquee-text-pro'); ?></strong>
                            <span><?php echo esc_html(wp_trim_words($marquee->post_content, 10)); ?></span>
                        </div>
                        
                        <div class="mtp-marquee-meta">
                            <span class="mtp-meta-item">
                                <span class="dashicons dashicons-clock"></span>
                                <?php echo human_time_diff(get_the_time('U', $marquee), current_time('timestamp')) . ' ' . __('ago', 'marquee-text-pro'); ?>
                            </span>
                            <span class="mtp-meta-item">
                                <span class="dashicons dashicons-admin-settings"></span>
                                <?php echo esc_html($settings['direction'] ?? 'left'); ?> | 
                                <?php echo esc_html($settings['speed'] ?? 50); ?>px/s
                            </span>
                        </div>
                        
                        <div class="mtp-shortcode-box">
                            <label><?php _e('Shortcode:', 'marquee-text-pro'); ?></label>
                            <div class="mtp-shortcode-input-group">
                                <input type="text" value="<?php echo esc_attr($shortcode); ?>" readonly class="mtp-shortcode-input" onclick="this.select();">
                                <button class="button mtp-copy-btn" data-shortcode="<?php echo esc_attr($shortcode); ?>">
                                    <span class="dashicons dashicons-clipboard"></span>
                                    <?php _e('Copy', 'marquee-text-pro'); ?>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mtp-marquee-actions">
                            <a href="<?php echo admin_url('admin.php?page=marquee-text-pro-add&id=' . $marquee->ID); ?>" class="button">
                                <span class="dashicons dashicons-edit"></span>
                                <?php _e('Edit', 'marquee-text-pro'); ?>
                            </a>
                            <button class="button button-link-delete mtp-delete-btn" data-marquee-id="<?php echo esc_attr($marquee->ID); ?>">
                                <span class="dashicons dashicons-trash"></span>
                                <?php _e('Delete', 'marquee-text-pro'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

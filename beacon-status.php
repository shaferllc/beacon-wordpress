<?php
/**
 * Plugin Name: Beacon Status
 * Plugin URI: https://github.com/beacon-status/wordpress
 * Description: Display your Beacon status page on your WordPress site. Adds a floating widget, shortcode, and admin dashboard widget.
 * Version: 0.1.0
 * Author: Beacon
 * License: MIT
 * Text Domain: beacon-status
 */

defined('ABSPATH') || exit;

define('BEACON_STATUS_VERSION', '0.1.0');
define('BEACON_STATUS_PATH', plugin_dir_path(__FILE__));
define('BEACON_STATUS_URL', plugin_dir_url(__FILE__));

require_once BEACON_STATUS_PATH . 'includes/class-beacon-api.php';
require_once BEACON_STATUS_PATH . 'includes/class-beacon-admin.php';
require_once BEACON_STATUS_PATH . 'includes/class-beacon-shortcode.php';
require_once BEACON_STATUS_PATH . 'includes/class-beacon-widget.php';

// Initialize
add_action('init', function () {
    Beacon_Shortcode::register();
});

add_action('admin_menu', function () {
    Beacon_Admin::register_settings_page();
});

add_action('admin_init', function () {
    Beacon_Admin::register_settings();
});

add_action('wp_dashboard_setup', function () {
    Beacon_Admin::register_dashboard_widget();
});

add_action('wp_footer', function () {
    Beacon_Widget::render_embed_script();
});

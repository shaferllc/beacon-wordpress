<?php
/**
 * PHPUnit bootstrap for Beacon WordPress plugin tests.
 *
 * Stubs out WordPress functions so the plugin classes can be loaded
 * without a full WordPress environment.
 */

// Prevent "defined('ABSPATH') || exit" from killing the process.
if (! defined('ABSPATH')) {
    define('ABSPATH', '/tmp/fake-wp/');
}

if (! defined('BEACON_STATUS_VERSION')) {
    define('BEACON_STATUS_VERSION', '0.1.0');
}

if (! defined('BEACON_STATUS_PATH')) {
    define('BEACON_STATUS_PATH', dirname(__DIR__) . '/');
}

if (! defined('BEACON_STATUS_URL')) {
    define('BEACON_STATUS_URL', 'https://example.com/wp-content/plugins/beacon-status/');
}

// ---------------------------------------------------------------------------
// Global stores used by stubs
// ---------------------------------------------------------------------------

/** Simulated WP options table. */
global $wp_test_options;
$wp_test_options = [];

/** Simulated WP transients. */
global $wp_test_transients;
$wp_test_transients = [];

/** Tracks calls to add_shortcode. */
global $wp_test_shortcodes;
$wp_test_shortcodes = [];

/** Tracks calls to wp_enqueue_style. */
global $wp_test_enqueued_styles;
$wp_test_enqueued_styles = [];

/** Configurable return value for wp_remote_get. */
global $wp_test_remote_response;
$wp_test_remote_response = null;

// ---------------------------------------------------------------------------
// Options API stubs
// ---------------------------------------------------------------------------

function get_option(string $key, $default = false)
{
    global $wp_test_options;
    return array_key_exists($key, $wp_test_options) ? $wp_test_options[$key] : $default;
}

function update_option(string $key, $value): bool
{
    global $wp_test_options;
    $wp_test_options[$key] = $value;
    return true;
}

// ---------------------------------------------------------------------------
// Transients API stubs
// ---------------------------------------------------------------------------

function get_transient(string $key)
{
    global $wp_test_transients;
    return array_key_exists($key, $wp_test_transients) ? $wp_test_transients[$key] : false;
}

function set_transient(string $key, $value, int $expiration = 0): bool
{
    global $wp_test_transients;
    $wp_test_transients[$key] = $value;
    return true;
}

function delete_transient(string $key): bool
{
    global $wp_test_transients;
    unset($wp_test_transients[$key]);
    return true;
}

// ---------------------------------------------------------------------------
// HTTP API stubs
// ---------------------------------------------------------------------------

function wp_remote_get(string $url, array $args = [])
{
    global $wp_test_remote_response;
    if ($wp_test_remote_response !== null) {
        return $wp_test_remote_response;
    }
    // Default: simulate a WP_Error
    return new WP_Error('http_request_failed', 'Stubbed failure');
}

function wp_remote_retrieve_response_code($response): int
{
    if (is_wp_error($response)) {
        return 0;
    }
    return $response['response']['code'] ?? 0;
}

function wp_remote_retrieve_body($response): string
{
    if (is_wp_error($response)) {
        return '';
    }
    return $response['body'] ?? '';
}

function is_wp_error($thing): bool
{
    return $thing instanceof WP_Error;
}

// Minimal WP_Error class.
class WP_Error
{
    protected array $errors = [];
    protected array $error_data = [];

    public function __construct(string $code = '', string $message = '', $data = '')
    {
        if ($code) {
            $this->errors[$code][] = $message;
            if ($data) {
                $this->error_data[$code] = $data;
            }
        }
    }

    public function get_error_message(): string
    {
        $first = reset($this->errors);
        return $first ? $first[0] : '';
    }
}

// ---------------------------------------------------------------------------
// Escaping stubs (pass-through)
// ---------------------------------------------------------------------------

function esc_html(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function esc_attr(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function esc_url(string $url): string
{
    return filter_var($url, FILTER_SANITIZE_URL) ?: '';
}

function esc_html__(string $text, string $domain = 'default'): string
{
    return esc_html($text);
}

function esc_html_e(string $text, string $domain = 'default'): void
{
    echo esc_html($text);
}

// ---------------------------------------------------------------------------
// i18n stubs (pass-through)
// ---------------------------------------------------------------------------

function __(string $text, string $domain = 'default'): string
{
    return $text;
}

function _e(string $text, string $domain = 'default'): void
{
    echo $text;
}

// ---------------------------------------------------------------------------
// URL helpers
// ---------------------------------------------------------------------------

function untrailingslashit(string $value): string
{
    return rtrim($value, '/\\');
}

// ---------------------------------------------------------------------------
// Hook / shortcode registration stubs
// ---------------------------------------------------------------------------

function add_action(string $hook, callable $callback, int $priority = 10, int $accepted_args = 1): void
{
    // no-op
}

function add_filter(string $hook, callable $callback, int $priority = 10, int $accepted_args = 1): void
{
    // no-op
}

function register_widget(string $class): void
{
    // no-op
}

function add_shortcode(string $tag, callable $callback): void
{
    global $wp_test_shortcodes;
    $wp_test_shortcodes[$tag] = $callback;
}

function shortcode_atts(array $defaults, $atts, string $shortcode = ''): array
{
    $atts = (array) $atts;
    $out = [];
    foreach ($defaults as $name => $default) {
        $out[$name] = array_key_exists($name, $atts) ? $atts[$name] : $default;
    }
    return $out;
}

// ---------------------------------------------------------------------------
// Admin stubs
// ---------------------------------------------------------------------------

function add_options_page(
    string $page_title,
    string $menu_title,
    string $capability,
    string $menu_slug,
    callable $callback
): void {
    // no-op
}

function register_setting(string $option_group, string $option_name, array $args = []): void
{
    // no-op
}

function add_settings_section(string $id, string $title, callable $callback, string $page): void
{
    // no-op
}

function add_settings_field(
    string $id,
    string $title,
    callable $callback,
    string $page,
    string $section = 'default',
    array $args = []
): void {
    // no-op
}

function wp_add_dashboard_widget(string $widget_id, string $widget_name, callable $callback): void
{
    // no-op
}

function settings_fields(string $option_group): void
{
    // no-op
}

function do_settings_sections(string $page): void
{
    // no-op
}

function submit_button(string $text = 'Save Changes'): void
{
    echo '<input type="submit" value="' . esc_attr($text) . '" />';
}

function current_user_can(string $capability): bool
{
    return true;
}

function get_admin_page_title(): string
{
    return 'Admin Page';
}

function admin_url(string $path = ''): string
{
    return 'https://example.com/wp-admin/' . ltrim($path, '/');
}

function checked($helper, $current = true, bool $echo = true): string
{
    $result = ($helper == $current) ? ' checked="checked"' : '';
    if ($echo) {
        echo $result;
    }
    return $result;
}

function selected($helper, $current = true, bool $echo = true): string
{
    $result = ((string) $helper === (string) $current) ? ' selected="selected"' : '';
    if ($echo) {
        echo $result;
    }
    return $result;
}

function wp_enqueue_style(string $handle, string $src = '', array $deps = [], $ver = false, string $media = 'all'): void
{
    global $wp_test_enqueued_styles;
    $wp_test_enqueued_styles[$handle] = $src;
}

function sanitize_text_field(string $str): string
{
    return trim(strip_tags($str));
}

function esc_url_raw(string $url): string
{
    return filter_var($url, FILTER_SANITIZE_URL) ?: '';
}

function rest_sanitize_boolean($value): bool
{
    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
}

function plugin_dir_path(string $file): string
{
    return dirname($file) . '/';
}

function plugin_dir_url(string $file): string
{
    return 'https://example.com/wp-content/plugins/' . basename(dirname($file)) . '/';
}

// ---------------------------------------------------------------------------
// Helper to reset all global test state between tests
// ---------------------------------------------------------------------------

function beacon_tests_reset_state(): void
{
    global $wp_test_options, $wp_test_transients, $wp_test_shortcodes,
           $wp_test_enqueued_styles, $wp_test_remote_response;

    $wp_test_options = [];
    $wp_test_transients = [];
    $wp_test_shortcodes = [];
    $wp_test_enqueued_styles = [];
    $wp_test_remote_response = null;
}

// ---------------------------------------------------------------------------
// Load plugin classes
// ---------------------------------------------------------------------------

require_once BEACON_STATUS_PATH . 'includes/class-beacon-api.php';
require_once BEACON_STATUS_PATH . 'includes/class-beacon-admin.php';
require_once BEACON_STATUS_PATH . 'includes/class-beacon-shortcode.php';
require_once BEACON_STATUS_PATH . 'includes/class-beacon-widget.php';

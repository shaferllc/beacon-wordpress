<?php
/**
 * Beacon admin settings page and dashboard widget.
 *
 * @package Beacon_Status
 */

defined('ABSPATH') || exit;

class Beacon_Admin {

    /**
     * Register the settings page under Settings -> Beacon.
     *
     * @return void
     */
    public static function register_settings_page(): void {
        add_options_page(
            __('Beacon Status Settings', 'beacon-status'),
            __('Beacon', 'beacon-status'),
            'manage_options',
            'beacon-status',
            [self::class, 'render_settings_page']
        );
    }

    /**
     * Register all plugin settings with the WP Settings API.
     *
     * @return void
     */
    public static function register_settings(): void {
        // Register settings
        register_setting('beacon_status_settings', 'beacon_base_url', [
            'type'              => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default'           => 'https://app.beaconstatus.com',
        ]);

        register_setting('beacon_status_settings', 'beacon_workspace_slug', [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        ]);

        register_setting('beacon_status_settings', 'beacon_page_slug', [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        ]);

        register_setting('beacon_status_settings', 'beacon_widget_enabled', [
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default'           => true,
        ]);

        register_setting('beacon_status_settings', 'beacon_widget_position', [
            'type'              => 'string',
            'sanitize_callback' => [self::class, 'sanitize_position'],
            'default'           => 'bottom-right',
        ]);

        // Add settings section
        add_settings_section(
            'beacon_status_main',
            __('Status Page Configuration', 'beacon-status'),
            function () {
                echo '<p>' . esc_html__('Configure the connection to your Beacon status page.', 'beacon-status') . '</p>';
            },
            'beacon-status'
        );

        // Add fields
        add_settings_field(
            'beacon_base_url',
            __('Base URL', 'beacon-status'),
            [self::class, 'render_text_field'],
            'beacon-status',
            'beacon_status_main',
            [
                'name'        => 'beacon_base_url',
                'default'     => 'https://app.beaconstatus.com',
                'description' => __('The base URL of your Beacon instance.', 'beacon-status'),
            ]
        );

        add_settings_field(
            'beacon_workspace_slug',
            __('Workspace Slug', 'beacon-status'),
            [self::class, 'render_text_field'],
            'beacon-status',
            'beacon_status_main',
            [
                'name'        => 'beacon_workspace_slug',
                'default'     => '',
                'description' => __('Your Beacon workspace slug.', 'beacon-status'),
            ]
        );

        add_settings_field(
            'beacon_page_slug',
            __('Page Slug', 'beacon-status'),
            [self::class, 'render_text_field'],
            'beacon-status',
            'beacon_status_main',
            [
                'name'        => 'beacon_page_slug',
                'default'     => '',
                'description' => __('Your Beacon status page slug.', 'beacon-status'),
            ]
        );

        add_settings_field(
            'beacon_widget_enabled',
            __('Enable Widget', 'beacon-status'),
            [self::class, 'render_checkbox_field'],
            'beacon-status',
            'beacon_status_main',
            [
                'name'        => 'beacon_widget_enabled',
                'description' => __('Show the floating Beacon status widget on your site.', 'beacon-status'),
            ]
        );

        add_settings_field(
            'beacon_widget_position',
            __('Widget Position', 'beacon-status'),
            [self::class, 'render_select_field'],
            'beacon-status',
            'beacon_status_main',
            [
                'name'    => 'beacon_widget_position',
                'default' => 'bottom-right',
                'options' => [
                    'bottom-right' => __('Bottom Right', 'beacon-status'),
                    'bottom-left'  => __('Bottom Left', 'beacon-status'),
                    'top-right'    => __('Top Right', 'beacon-status'),
                    'top-left'     => __('Top Left', 'beacon-status'),
                ],
            ]
        );
    }

    /**
     * Render the settings page.
     *
     * @return void
     */
    public static function render_settings_page(): void {
        if (!current_user_can('manage_options')) {
            return;
        }

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('beacon_status_settings');
                do_settings_sections('beacon-status');
                submit_button(__('Save Settings', 'beacon-status'));
                ?>
            </form>

            <hr />

            <h2><?php esc_html_e('Shortcode Usage', 'beacon-status'); ?></h2>
            <p><?php esc_html_e('Use the following shortcode to display the status on any page or post:', 'beacon-status'); ?></p>
            <code>[beacon_status]</code>
            <p><?php esc_html_e('Available attributes:', 'beacon-status'); ?></p>
            <ul style="list-style: disc; padding-left: 2em;">
                <li><code>show_components="true"</code> &mdash; <?php esc_html_e('Show individual component statuses (default: true)', 'beacon-status'); ?></li>
                <li><code>show_incidents="true"</code> &mdash; <?php esc_html_e('Show active incidents (default: true)', 'beacon-status'); ?></li>
                <li><code>link="true"</code> &mdash; <?php esc_html_e('Link to the full status page (default: true)', 'beacon-status'); ?></li>
            </ul>
        </div>
        <?php
    }

    /**
     * Render a text input field.
     *
     * @param array $args Field arguments.
     * @return void
     */
    public static function render_text_field(array $args): void {
        $name  = $args['name'];
        $value = get_option($name, $args['default'] ?? '');

        printf(
            '<input type="text" id="%s" name="%s" value="%s" class="regular-text" />',
            esc_attr($name),
            esc_attr($name),
            esc_attr($value)
        );

        if (!empty($args['description'])) {
            printf('<p class="description">%s</p>', esc_html($args['description']));
        }
    }

    /**
     * Render a checkbox field.
     *
     * @param array $args Field arguments.
     * @return void
     */
    public static function render_checkbox_field(array $args): void {
        $name    = $args['name'];
        $checked = get_option($name, true);

        printf(
            '<input type="checkbox" id="%s" name="%s" value="1" %s />',
            esc_attr($name),
            esc_attr($name),
            checked($checked, true, false)
        );

        if (!empty($args['description'])) {
            printf('<label for="%s"> %s</label>', esc_attr($name), esc_html($args['description']));
        }
    }

    /**
     * Render a select field.
     *
     * @param array $args Field arguments.
     * @return void
     */
    public static function render_select_field(array $args): void {
        $name    = $args['name'];
        $value   = get_option($name, $args['default'] ?? '');
        $options = $args['options'] ?? [];

        printf('<select id="%s" name="%s">', esc_attr($name), esc_attr($name));

        foreach ($options as $key => $label) {
            printf(
                '<option value="%s" %s>%s</option>',
                esc_attr($key),
                selected($value, $key, false),
                esc_html($label)
            );
        }

        echo '</select>';
    }

    /**
     * Sanitize the widget position value.
     *
     * @param string $value The submitted value.
     * @return string
     */
    public static function sanitize_position(string $value): string {
        $allowed = ['bottom-right', 'bottom-left', 'top-right', 'top-left'];

        return in_array($value, $allowed, true) ? $value : 'bottom-right';
    }

    /**
     * Register the admin dashboard widget.
     *
     * @return void
     */
    public static function register_dashboard_widget(): void {
        wp_add_dashboard_widget(
            'beacon_status_dashboard',
            __('Beacon Status', 'beacon-status'),
            [self::class, 'render_dashboard_widget']
        );
    }

    /**
     * Render the admin dashboard widget.
     *
     * @return void
     */
    public static function render_dashboard_widget(): void {
        $status = Beacon_Api::get_status();

        if (null === $status) {
            echo '<p>' . esc_html__('Unable to fetch status. Please check your Beacon settings.', 'beacon-status') . '</p>';
            printf(
                '<p><a href="%s">%s</a></p>',
                esc_url(admin_url('options-general.php?page=beacon-status')),
                esc_html__('Configure Beacon', 'beacon-status')
            );
            return;
        }

        $overall = $status['status'] ?? 'unknown';
        $label   = self::status_label($overall);
        $color   = self::status_color($overall);

        printf(
            '<p><span style="display:inline-block;width:12px;height:12px;border-radius:50%%;background:%s;margin-right:6px;vertical-align:middle;"></span><strong>%s</strong></p>',
            esc_attr($color),
            esc_html($label)
        );

        if (!empty($status['components']) && is_array($status['components'])) {
            echo '<table class="widefat striped" style="margin-top:10px;"><tbody>';

            foreach ($status['components'] as $component) {
                $comp_name   = $component['name'] ?? __('Unknown', 'beacon-status');
                $comp_status = $component['status'] ?? 'unknown';
                $comp_color  = self::status_color($comp_status);
                $comp_label  = self::status_label($comp_status);

                printf(
                    '<tr><td>%s</td><td style="text-align:right;"><span style="display:inline-block;width:8px;height:8px;border-radius:50%%;background:%s;margin-right:4px;vertical-align:middle;"></span>%s</td></tr>',
                    esc_html($comp_name),
                    esc_attr($comp_color),
                    esc_html($comp_label)
                );
            }

            echo '</tbody></table>';
        }

        // Link to full status page
        $base_url  = get_option('beacon_base_url', 'https://app.beaconstatus.com');
        $workspace = get_option('beacon_workspace_slug', '');
        $page      = get_option('beacon_page_slug', '');

        if (!empty($workspace) && !empty($page)) {
            $page_url = sprintf('%s/%s/%s', untrailingslashit($base_url), rawurlencode($workspace), rawurlencode($page));
            printf(
                '<p style="margin-top:10px;"><a href="%s" target="_blank" rel="noopener noreferrer">%s</a></p>',
                esc_url($page_url),
                esc_html__('View full status page', 'beacon-status')
            );
        }
    }

    /**
     * Convert a status key to a human-readable label.
     *
     * @param string $status The status key.
     * @return string
     */
    public static function status_label(string $status): string {
        $labels = [
            'operational'        => __('All Systems Operational', 'beacon-status'),
            'degraded'           => __('Degraded Performance', 'beacon-status'),
            'partial_outage'     => __('Partial Outage', 'beacon-status'),
            'major_outage'       => __('Major Outage', 'beacon-status'),
            'outage'             => __('Outage', 'beacon-status'),
            'maintenance'        => __('Under Maintenance', 'beacon-status'),
            'unknown'            => __('Unknown', 'beacon-status'),
        ];

        return $labels[$status] ?? ucfirst(str_replace('_', ' ', $status));
    }

    /**
     * Get a CSS color for a given status.
     *
     * @param string $status The status key.
     * @return string
     */
    public static function status_color(string $status): string {
        $colors = [
            'operational'    => '#22c55e',
            'degraded'       => '#f59e0b',
            'partial_outage' => '#f59e0b',
            'major_outage'   => '#ef4444',
            'outage'         => '#ef4444',
            'maintenance'    => '#6b7280',
            'unknown'        => '#6b7280',
        ];

        return $colors[$status] ?? '#6b7280';
    }
}

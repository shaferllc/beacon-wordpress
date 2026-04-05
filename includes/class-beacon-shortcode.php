<?php
/**
 * Beacon shortcode handler.
 *
 * Provides the [beacon_status] shortcode for embedding status
 * information in pages and posts.
 *
 * @package Beacon_Status
 */

defined('ABSPATH') || exit;

class Beacon_Shortcode {

    /**
     * Register the shortcode.
     *
     * @return void
     */
    public static function register(): void {
        add_shortcode('beacon_status', [self::class, 'render']);
    }

    /**
     * Render the [beacon_status] shortcode.
     *
     * @param array|string $atts Shortcode attributes.
     * @return string
     */
    public static function render($atts = []): string {
        $atts = shortcode_atts([
            'show_components' => 'true',
            'show_incidents'  => 'true',
            'link'            => 'true',
        ], $atts, 'beacon_status');

        $show_components = filter_var($atts['show_components'], FILTER_VALIDATE_BOOLEAN);
        $show_incidents  = filter_var($atts['show_incidents'], FILTER_VALIDATE_BOOLEAN);
        $show_link       = filter_var($atts['link'], FILTER_VALIDATE_BOOLEAN);

        // Enqueue styles
        wp_enqueue_style(
            'beacon-shortcode',
            BEACON_STATUS_URL . 'assets/css/beacon-shortcode.css',
            [],
            BEACON_STATUS_VERSION
        );

        $status = Beacon_Api::get_status();

        if (null === $status) {
            return '<div class="beacon-status"><p>' . esc_html__('Unable to load status.', 'beacon-status') . '</p></div>';
        }

        $overall       = $status['status'] ?? 'unknown';
        $overall_label = Beacon_Admin::status_label($overall);

        ob_start();
        ?>
        <div class="beacon-status">
            <div class="beacon-status-header">
                <span class="beacon-status-dot beacon-status-<?php echo esc_attr($overall); ?>"></span>
                <span class="beacon-status-label"><?php echo esc_html($overall_label); ?></span>
            </div>

            <?php if ($show_components && !empty($status['components']) && is_array($status['components'])) : ?>
                <ul class="beacon-status-components">
                    <?php foreach ($status['components'] as $component) :
                        $comp_status = $component['status'] ?? 'unknown';
                        $comp_label  = Beacon_Admin::status_label($comp_status);
                    ?>
                        <li>
                            <span class="beacon-component-name"><?php echo esc_html($component['name'] ?? __('Unknown', 'beacon-status')); ?></span>
                            <span class="beacon-component-status beacon-status-<?php echo esc_attr($comp_status); ?>"><?php echo esc_html($comp_label); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($show_incidents && !empty($status['incidents']) && is_array($status['incidents'])) : ?>
                <div class="beacon-status-incidents">
                    <h4><?php esc_html_e('Active Incidents', 'beacon-status'); ?></h4>
                    <ul>
                        <?php foreach ($status['incidents'] as $incident) : ?>
                            <li>
                                <strong><?php echo esc_html($incident['name'] ?? ''); ?></strong>
                                <?php if (!empty($incident['message'])) : ?>
                                    <p><?php echo esc_html($incident['message']); ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($show_link) :
                $base_url  = get_option('beacon_base_url', 'https://app.beaconstatus.com');
                $workspace = get_option('beacon_workspace_slug', '');
                $page      = get_option('beacon_page_slug', '');

                if (!empty($workspace) && !empty($page)) :
                    $page_url = sprintf('%s/%s/%s', untrailingslashit($base_url), rawurlencode($workspace), rawurlencode($page));
                ?>
                    <div class="beacon-status-link">
                        <a href="<?php echo esc_url($page_url); ?>" target="_blank" rel="noopener noreferrer">
                            <?php esc_html_e('View full status page', 'beacon-status'); ?>
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php

        return ob_get_clean();
    }
}

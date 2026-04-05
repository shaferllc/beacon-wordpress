<?php
/**
 * Beacon floating widget embed.
 *
 * Injects the Beacon embeddable widget script tag into the site footer.
 *
 * @package Beacon_Status
 */

defined('ABSPATH') || exit;

class Beacon_Widget {

    /**
     * Render the embed script tag in wp_footer.
     *
     * Outputs nothing if the widget is disabled or if the workspace
     * and page slugs are not configured.
     *
     * @return void
     */
    public static function render_embed_script(): void {
        if (!get_option('beacon_widget_enabled', true)) {
            return;
        }

        $base_url  = get_option('beacon_base_url', 'https://app.beaconstatus.com');
        $workspace = get_option('beacon_workspace_slug', '');
        $page      = get_option('beacon_page_slug', '');
        $position  = get_option('beacon_widget_position', 'bottom-right');

        if (empty($workspace) || empty($page)) {
            return;
        }

        printf(
            '<script src="%s/widget/beacon-widget.js" data-beacon-widget data-workspace="%s" data-page="%s" data-position="%s" data-base-url="%s" defer></script>',
            esc_url(untrailingslashit($base_url)),
            esc_attr($workspace),
            esc_attr($page),
            esc_attr($position),
            esc_url(untrailingslashit($base_url))
        );
    }
}

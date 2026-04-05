<?php

use Yoast\PHPUnitPolyfills\TestCases\TestCase;

class BeaconShortcodeTest extends TestCase
{
    protected function set_up(): void
    {
        parent::set_up();
        beacon_tests_reset_state();
    }

    // ------------------------------------------------------------------
    // Registration
    // ------------------------------------------------------------------

    public function test_register_adds_shortcode(): void
    {
        global $wp_test_shortcodes;

        Beacon_Shortcode::register();

        $this->assertArrayHasKey('beacon_status', $wp_test_shortcodes);
        $this->assertSame([Beacon_Shortcode::class, 'render'], $wp_test_shortcodes['beacon_status']);
    }

    // ------------------------------------------------------------------
    // Render – error state
    // ------------------------------------------------------------------

    public function test_render_returns_error_message_when_api_returns_null(): void
    {
        // No options set, so Beacon_Api::get_status() will return null.
        $html = Beacon_Shortcode::render([]);

        $this->assertStringContainsString('beacon-status', $html);
        $this->assertStringContainsString('Unable to load status.', $html);
    }

    // ------------------------------------------------------------------
    // Render – success state
    // ------------------------------------------------------------------

    public function test_render_shows_overall_status(): void
    {
        $this->set_up_successful_api_response();

        $html = Beacon_Shortcode::render([]);

        $this->assertStringContainsString('beacon-status-header', $html);
        $this->assertStringContainsString('beacon-status-dot', $html);
        $this->assertStringContainsString('All Systems Operational', $html);
    }

    public function test_render_shows_components_by_default(): void
    {
        $this->set_up_successful_api_response();

        $html = Beacon_Shortcode::render([]);

        $this->assertStringContainsString('beacon-status-components', $html);
        $this->assertStringContainsString('API Server', $html);
        $this->assertStringContainsString('Web App', $html);
    }

    public function test_render_hides_components_when_disabled(): void
    {
        $this->set_up_successful_api_response();

        $html = Beacon_Shortcode::render(['show_components' => 'false']);

        $this->assertStringNotContainsString('beacon-status-components', $html);
    }

    public function test_render_shows_incidents_when_present(): void
    {
        $this->set_up_successful_api_response([
            'incidents' => [
                ['name' => 'Database outage', 'message' => 'Investigating the issue'],
            ],
        ]);

        $html = Beacon_Shortcode::render([]);

        $this->assertStringContainsString('beacon-status-incidents', $html);
        $this->assertStringContainsString('Active Incidents', $html);
        $this->assertStringContainsString('Database outage', $html);
        $this->assertStringContainsString('Investigating the issue', $html);
    }

    public function test_render_hides_incidents_when_disabled(): void
    {
        $this->set_up_successful_api_response([
            'incidents' => [
                ['name' => 'Database outage', 'message' => 'Investigating'],
            ],
        ]);

        $html = Beacon_Shortcode::render(['show_incidents' => 'false']);

        $this->assertStringNotContainsString('beacon-status-incidents', $html);
    }

    public function test_render_shows_link_by_default(): void
    {
        $this->set_up_successful_api_response();

        $html = Beacon_Shortcode::render([]);

        $this->assertStringContainsString('beacon-status-link', $html);
        $this->assertStringContainsString('View full status page', $html);
        $this->assertStringContainsString('target="_blank"', $html);
    }

    public function test_render_hides_link_when_disabled(): void
    {
        $this->set_up_successful_api_response();

        $html = Beacon_Shortcode::render(['link' => 'false']);

        $this->assertStringNotContainsString('beacon-status-link', $html);
    }

    public function test_render_link_contains_correct_url(): void
    {
        global $wp_test_options;

        $this->set_up_successful_api_response();
        $wp_test_options['beacon_base_url'] = 'https://status.example.com';
        $wp_test_options['beacon_workspace_slug'] = 'acme';
        $wp_test_options['beacon_page_slug'] = 'main';

        $html = Beacon_Shortcode::render([]);

        $this->assertStringContainsString('https://status.example.com/acme/main', $html);
    }

    public function test_render_does_not_show_link_when_slugs_are_missing(): void
    {
        global $wp_test_options, $wp_test_transients;

        // Put status data in transient so API call succeeds,
        // but don't set workspace/page slugs for the link section.
        $wp_test_transients[Beacon_Api::CACHE_KEY] = [
            'status' => 'operational',
            'components' => [],
        ];
        // Explicitly empty slugs for the link
        $wp_test_options['beacon_workspace_slug'] = '';
        $wp_test_options['beacon_page_slug'] = '';

        $html = Beacon_Shortcode::render([]);

        $this->assertStringNotContainsString('beacon-status-link', $html);
    }

    public function test_render_enqueues_stylesheet(): void
    {
        global $wp_test_enqueued_styles;

        $this->set_up_successful_api_response();
        Beacon_Shortcode::render([]);

        $this->assertArrayHasKey('beacon-shortcode', $wp_test_enqueued_styles);
    }

    // ------------------------------------------------------------------
    // Attribute parsing
    // ------------------------------------------------------------------

    public function test_render_accepts_string_atts_gracefully(): void
    {
        $this->set_up_successful_api_response();

        // WordPress passes an empty string when no attributes are given.
        $html = Beacon_Shortcode::render('');

        $this->assertStringContainsString('beacon-status-header', $html);
    }

    public function test_render_with_all_attributes_disabled(): void
    {
        $this->set_up_successful_api_response([
            'incidents' => [
                ['name' => 'Test', 'message' => 'msg'],
            ],
        ]);

        $html = Beacon_Shortcode::render([
            'show_components' => 'false',
            'show_incidents' => 'false',
            'link' => 'false',
        ]);

        // Should still have the header
        $this->assertStringContainsString('beacon-status-header', $html);
        // But not components, incidents, or link
        $this->assertStringNotContainsString('beacon-status-components', $html);
        $this->assertStringNotContainsString('beacon-status-incidents', $html);
        $this->assertStringNotContainsString('beacon-status-link', $html);
    }

    // ------------------------------------------------------------------
    // Component status display
    // ------------------------------------------------------------------

    public function test_component_shows_correct_status_class(): void
    {
        $this->set_up_successful_api_response();

        $html = Beacon_Shortcode::render([]);

        $this->assertStringContainsString('beacon-status-operational', $html);
        $this->assertStringContainsString('beacon-status-degraded', $html);
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    /**
     * Set up options + transient so Beacon_Api::get_status() returns data.
     */
    private function set_up_successful_api_response(array $extra = []): void
    {
        global $wp_test_options, $wp_test_transients;

        $wp_test_options['beacon_workspace_slug'] = 'acme';
        $wp_test_options['beacon_page_slug'] = 'main';
        $wp_test_options['beacon_base_url'] = 'https://app.beaconstatus.com';

        $data = array_merge([
            'status' => 'operational',
            'components' => [
                ['name' => 'API Server', 'status' => 'operational'],
                ['name' => 'Web App', 'status' => 'degraded'],
            ],
        ], $extra);

        // Put directly in transient so no HTTP call is needed.
        $wp_test_transients[Beacon_Api::CACHE_KEY] = $data;
    }
}

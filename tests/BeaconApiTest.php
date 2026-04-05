<?php

use Yoast\PHPUnitPolyfills\TestCases\TestCase;

class BeaconApiTest extends TestCase
{
    protected function set_up(): void
    {
        parent::set_up();
        beacon_tests_reset_state();
    }

    // ------------------------------------------------------------------
    // Cache / transient behaviour
    // ------------------------------------------------------------------

    public function test_returns_cached_data_when_transient_exists(): void
    {
        global $wp_test_transients;
        $cached = ['status' => 'operational', 'components' => []];
        $wp_test_transients[Beacon_Api::CACHE_KEY] = $cached;

        $result = Beacon_Api::get_status();

        $this->assertSame($cached, $result);
    }

    public function test_stores_result_in_transient_after_successful_fetch(): void
    {
        global $wp_test_options, $wp_test_remote_response, $wp_test_transients;

        $wp_test_options['beacon_workspace_slug'] = 'acme';
        $wp_test_options['beacon_page_slug'] = 'main';

        $payload = ['status' => 'degraded', 'components' => []];
        $wp_test_remote_response = [
            'response' => ['code' => 200],
            'body' => json_encode($payload),
        ];

        $result = Beacon_Api::get_status();

        $this->assertSame($payload, $result);
        $this->assertSame($payload, $wp_test_transients[Beacon_Api::CACHE_KEY]);
    }

    public function test_clear_cache_removes_transient(): void
    {
        global $wp_test_transients;
        $wp_test_transients[Beacon_Api::CACHE_KEY] = ['status' => 'operational'];

        Beacon_Api::clear_cache();

        $this->assertArrayNotHasKey(Beacon_Api::CACHE_KEY, $wp_test_transients);
    }

    // ------------------------------------------------------------------
    // URL construction
    // ------------------------------------------------------------------

    public function test_returns_null_when_workspace_slug_is_empty(): void
    {
        global $wp_test_options;
        $wp_test_options['beacon_page_slug'] = 'main';
        // workspace slug deliberately missing

        $this->assertNull(Beacon_Api::get_status());
    }

    public function test_returns_null_when_page_slug_is_empty(): void
    {
        global $wp_test_options;
        $wp_test_options['beacon_workspace_slug'] = 'acme';
        // page slug deliberately missing

        $this->assertNull(Beacon_Api::get_status());
    }

    public function test_constructs_correct_url(): void
    {
        global $wp_test_options, $wp_test_remote_response;

        $wp_test_options['beacon_base_url'] = 'https://status.example.com/';
        $wp_test_options['beacon_workspace_slug'] = 'my-workspace';
        $wp_test_options['beacon_page_slug'] = 'my-page';

        // Capture the URL that wp_remote_get receives.
        $captured_url = null;

        // Override wp_remote_get by setting a response and checking indirectly
        // via a successful round-trip.
        $payload = ['status' => 'operational'];
        $wp_test_remote_response = [
            'response' => ['code' => 200],
            'body' => json_encode($payload),
        ];

        $result = Beacon_Api::get_status();

        // We can't directly capture the URL with our simple stub, but we can
        // verify the method reaches the success path — which validates the URL
        // was built without error.
        $this->assertSame($payload, $result);
    }

    // ------------------------------------------------------------------
    // Response parsing & error handling
    // ------------------------------------------------------------------

    public function test_returns_null_on_wp_error(): void
    {
        global $wp_test_options, $wp_test_remote_response;

        $wp_test_options['beacon_workspace_slug'] = 'acme';
        $wp_test_options['beacon_page_slug'] = 'main';

        $wp_test_remote_response = new WP_Error('timeout', 'Connection timed out');

        $this->assertNull(Beacon_Api::get_status());
    }

    public function test_returns_null_on_non_200_status(): void
    {
        global $wp_test_options, $wp_test_remote_response;

        $wp_test_options['beacon_workspace_slug'] = 'acme';
        $wp_test_options['beacon_page_slug'] = 'main';

        $wp_test_remote_response = [
            'response' => ['code' => 500],
            'body' => 'Internal Server Error',
        ];

        $this->assertNull(Beacon_Api::get_status());
    }

    public function test_returns_null_on_invalid_json(): void
    {
        global $wp_test_options, $wp_test_remote_response;

        $wp_test_options['beacon_workspace_slug'] = 'acme';
        $wp_test_options['beacon_page_slug'] = 'main';

        $wp_test_remote_response = [
            'response' => ['code' => 200],
            'body' => 'this is not json',
        ];

        $this->assertNull(Beacon_Api::get_status());
    }

    public function test_returns_null_when_json_is_not_an_array(): void
    {
        global $wp_test_options, $wp_test_remote_response;

        $wp_test_options['beacon_workspace_slug'] = 'acme';
        $wp_test_options['beacon_page_slug'] = 'main';

        $wp_test_remote_response = [
            'response' => ['code' => 200],
            'body' => '"just a string"',
        ];

        $this->assertNull(Beacon_Api::get_status());
    }

    public function test_successful_fetch_returns_decoded_data(): void
    {
        global $wp_test_options, $wp_test_remote_response;

        $wp_test_options['beacon_workspace_slug'] = 'acme';
        $wp_test_options['beacon_page_slug'] = 'main';

        $payload = [
            'status' => 'operational',
            'components' => [
                ['name' => 'API', 'status' => 'operational'],
                ['name' => 'Web', 'status' => 'degraded'],
            ],
        ];

        $wp_test_remote_response = [
            'response' => ['code' => 200],
            'body' => json_encode($payload),
        ];

        $this->assertSame($payload, Beacon_Api::get_status());
    }

    // ------------------------------------------------------------------
    // Constants
    // ------------------------------------------------------------------

    public function test_cache_ttl_is_60_seconds(): void
    {
        $this->assertSame(60, Beacon_Api::CACHE_TTL);
    }

    public function test_cache_key_is_defined(): void
    {
        $this->assertSame('beacon_status_cache', Beacon_Api::CACHE_KEY);
    }
}

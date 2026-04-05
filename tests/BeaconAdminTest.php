<?php

use Yoast\PHPUnitPolyfills\TestCases\TestCase;

class BeaconAdminTest extends TestCase
{
    protected function set_up(): void
    {
        parent::set_up();
        beacon_tests_reset_state();
    }

    // ------------------------------------------------------------------
    // status_label()
    // ------------------------------------------------------------------

    public function test_status_label_operational(): void
    {
        $this->assertSame('All Systems Operational', Beacon_Admin::status_label('operational'));
    }

    public function test_status_label_degraded(): void
    {
        $this->assertSame('Degraded Performance', Beacon_Admin::status_label('degraded'));
    }

    public function test_status_label_partial_outage(): void
    {
        $this->assertSame('Partial Outage', Beacon_Admin::status_label('partial_outage'));
    }

    public function test_status_label_major_outage(): void
    {
        $this->assertSame('Major Outage', Beacon_Admin::status_label('major_outage'));
    }

    public function test_status_label_outage(): void
    {
        $this->assertSame('Outage', Beacon_Admin::status_label('outage'));
    }

    public function test_status_label_maintenance(): void
    {
        $this->assertSame('Under Maintenance', Beacon_Admin::status_label('maintenance'));
    }

    public function test_status_label_unknown(): void
    {
        $this->assertSame('Unknown', Beacon_Admin::status_label('unknown'));
    }

    public function test_status_label_falls_back_to_ucfirst_for_unrecognised_keys(): void
    {
        $this->assertSame('Something else', Beacon_Admin::status_label('something_else'));
    }

    // ------------------------------------------------------------------
    // status_color()
    // ------------------------------------------------------------------

    public function test_status_color_operational(): void
    {
        $this->assertSame('#22c55e', Beacon_Admin::status_color('operational'));
    }

    public function test_status_color_degraded(): void
    {
        $this->assertSame('#f59e0b', Beacon_Admin::status_color('degraded'));
    }

    public function test_status_color_partial_outage(): void
    {
        $this->assertSame('#f59e0b', Beacon_Admin::status_color('partial_outage'));
    }

    public function test_status_color_major_outage(): void
    {
        $this->assertSame('#ef4444', Beacon_Admin::status_color('major_outage'));
    }

    public function test_status_color_outage(): void
    {
        $this->assertSame('#ef4444', Beacon_Admin::status_color('outage'));
    }

    public function test_status_color_maintenance(): void
    {
        $this->assertSame('#6b7280', Beacon_Admin::status_color('maintenance'));
    }

    public function test_status_color_unknown(): void
    {
        $this->assertSame('#6b7280', Beacon_Admin::status_color('unknown'));
    }

    public function test_status_color_defaults_to_grey_for_unrecognised_keys(): void
    {
        $this->assertSame('#6b7280', Beacon_Admin::status_color('nonexistent'));
    }

    // ------------------------------------------------------------------
    // sanitize_position()
    // ------------------------------------------------------------------

    public function test_sanitize_position_allows_valid_values(): void
    {
        $this->assertSame('bottom-right', Beacon_Admin::sanitize_position('bottom-right'));
        $this->assertSame('bottom-left', Beacon_Admin::sanitize_position('bottom-left'));
        $this->assertSame('top-right', Beacon_Admin::sanitize_position('top-right'));
        $this->assertSame('top-left', Beacon_Admin::sanitize_position('top-left'));
    }

    public function test_sanitize_position_returns_default_for_invalid_value(): void
    {
        $this->assertSame('bottom-right', Beacon_Admin::sanitize_position('center'));
        $this->assertSame('bottom-right', Beacon_Admin::sanitize_position(''));
        $this->assertSame('bottom-right', Beacon_Admin::sanitize_position('BOTTOM-RIGHT'));
    }
}

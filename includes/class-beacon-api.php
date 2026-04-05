<?php
/**
 * Beacon API client with transient caching.
 *
 * @package Beacon_Status
 */

defined('ABSPATH') || exit;

class Beacon_Api {

    /**
     * Transient key for cached status response.
     */
    const CACHE_KEY = 'beacon_status_cache';

    /**
     * Cache duration in seconds.
     */
    const CACHE_TTL = 60;

    /**
     * Fetch the current status from the Beacon widget API.
     *
     * Returns the decoded JSON response as an associative array,
     * or null on failure.
     *
     * @return array|null
     */
    public static function get_status(): ?array {
        $cached = get_transient(self::CACHE_KEY);

        if (false !== $cached) {
            return $cached;
        }

        $base_url  = get_option('beacon_base_url', 'https://app.beaconstatus.com');
        $workspace = get_option('beacon_workspace_slug', '');
        $page      = get_option('beacon_page_slug', '');

        if (empty($workspace) || empty($page)) {
            return null;
        }

        $url = sprintf(
            '%s/widget/%s/%s/status.json',
            untrailingslashit($base_url),
            rawurlencode($workspace),
            rawurlencode($page)
        );

        $response = wp_remote_get($url, [
            'timeout' => 10,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);

        if (is_wp_error($response)) {
            return null;
        }

        $code = wp_remote_retrieve_response_code($response);

        if (200 !== $code) {
            return null;
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (!is_array($data)) {
            return null;
        }

        set_transient(self::CACHE_KEY, $data, self::CACHE_TTL);

        return $data;
    }

    /**
     * Clear the cached status response.
     *
     * @return void
     */
    public static function clear_cache(): void {
        delete_transient(self::CACHE_KEY);
    }
}

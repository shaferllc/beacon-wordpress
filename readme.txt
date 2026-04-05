=== Beacon Status ===
Contributors: beacon
Tags: status page, uptime, monitoring, status, beacon
Requires at least: 5.6
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 0.1.0
License: MIT

Display your Beacon status page on your WordPress site with a floating widget, shortcode, and admin dashboard widget.

== Description ==

Beacon Status integrates your [Beacon](https://beaconstatus.com) status page directly into your WordPress site.

Features:

* **Floating widget** -- Adds the Beacon embeddable widget to your site footer, showing real-time status to visitors.
* **Shortcode** -- Use `[beacon_status]` to embed an inline status summary on any page or post.
* **Dashboard widget** -- View current system status at a glance from the WordPress admin dashboard.
* **Caching** -- API responses are cached for 60 seconds to minimize external requests.

== Installation ==

1. Upload the `beacon-wordpress` folder to `/wp-content/plugins/`.
2. Activate the plugin through the Plugins menu in WordPress.
3. Go to Settings > Beacon and enter your workspace slug and page slug.
4. The floating widget will appear on your site automatically. Use the `[beacon_status]` shortcode to embed status inline.

== Frequently Asked Questions ==

= Where do I find my workspace and page slugs? =

Log in to your Beacon account. Your workspace slug is in the URL after logging in, and the page slug is found in your status page settings.

= Can I disable the floating widget? =

Yes. Go to Settings > Beacon and uncheck "Enable Widget". You can still use the shortcode independently.

= How often does the status update? =

The plugin caches the API response for 60 seconds. After that, the next page load will fetch fresh data.

= What shortcode attributes are available? =

* `show_components` -- Show component list (default: "true")
* `show_incidents` -- Show active incidents (default: "true")
* `link` -- Link to the full status page (default: "true")

Example: `[beacon_status show_components="true" show_incidents="false" link="true"]`

== Changelog ==

= 0.1.0 =
* Initial release.
* Settings page for API configuration.
* Floating widget embed.
* `[beacon_status]` shortcode.
* Admin dashboard widget.
* Transient-based API response caching.

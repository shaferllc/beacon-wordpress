# Beacon Status for WordPress

A WordPress plugin that integrates your [Beacon](https://beaconstatus.com) status page into your WordPress site.

## Features

- **Floating widget** in the site footer showing real-time status
- **`[beacon_status]` shortcode** for inline status display on any page or post
- **Admin dashboard widget** for at-a-glance system status
- **Transient caching** (60s) to minimize external API calls

## Installation

1. Copy the `beacon-wordpress` directory to `wp-content/plugins/`.
2. Activate **Beacon Status** in the WordPress Plugins admin screen.
3. Navigate to **Settings > Beacon** and enter your workspace slug and page slug.

## Configuration

| Setting | Description | Default |
|---------|-------------|---------|
| Base URL | Your Beacon instance URL | `https://app.beaconstatus.com` |
| Workspace Slug | Your Beacon workspace identifier | -- |
| Page Slug | Your status page identifier | -- |
| Enable Widget | Show the floating status widget | On |
| Widget Position | Corner placement of the widget | Bottom Right |

## Shortcode

```
[beacon_status show_components="true" show_incidents="true" link="true"]
```

All attributes are optional and default to `"true"`.

## License

MIT

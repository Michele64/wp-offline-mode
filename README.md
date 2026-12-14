# Offline Mode (wp-offline-mode)

**Version:** 1.1.0

A simple "offline" / maintenance mode plugin for WordPress.

- Notice in the admin bar while offline mode is active (with quick links to the settings and a one-click "turn off")
- Selectable background image (media library)
- Free text with an obfuscated email link, inserted via a button in the editor toolbar
- Visitors get an HTTP 503 page with `noindex`; administrators keep seeing the normal site
- Automatic updates via GitHub releases (Plugin Update Checker)
- Translations: English (source), German, Danish, Italian, French

## Installation

1. Upload the `wp-offline-mode` folder to `wp-content/plugins/` (or install the ZIP).
2. Activate the plugin.
3. Configure it under **Settings → Offline Mode** and tick "Enable offline mode".

## Obfuscated email link

Use these tags in the free text:

```
[email]name@example.com[/email]
[email=name@example.com]Write us[/email]
```

Or use the email button in the editor toolbar (address and optional link text). The address is rendered as HTML entities (`antispambot()`), so simple scrapers do not find it.

## Development

See [wp-offline-mode.md](wp-offline-mode.md) for details, the file structure, filters and the release workflow.

## License

GPL-2.0-or-later

# Offline Mode (wp-offline-mode)

**Version:** 1.3.0

A simple "offline" / maintenance mode plugin for WordPress.

- Notice in the admin bar while offline mode is active (with quick links to the settings and a one-click "turn off")
- Selectable background image (media library)
- Free text with an obfuscated email link, inserted via a button in the editor toolbar
- Honeypot: hidden decoy email link (default `spam-trap@your-domain`, configurable) that only spam bots read
- Bypass link: a code word in the settings creates a link that lets a client see the site without logging in (HttpOnly cookie, validity in days, 0 = until the browser is closed)
- Text box on the offline page: width and height in pixels (default: at least 620 px wide, wider when the heading needs more room for one line, as tall as the text)
- Visitors get an HTTP 503 page with `noindex`; administrators keep seeing the normal site
- Automatic updates via GitHub releases (Plugin Update Checker)
- Translations: English (source), German, Danish, Italian, French, Spanish, Portuguese (Brazil), Dutch, Polish, Japanese, Chinese (Simplified)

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

## Automatic updates

Updates are delivered through GitHub releases using the Plugin Update Checker 6.0 (bundled in `lib/`). The check only runs in the admin and on cron. For a private repository or on 403 errors (API rate limit), define a fine-grained personal access token (*Contents: read-only*, this repository only) in `wp-config.php`:

```php
define( 'OFFLINE_MODE_GITHUB_TOKEN', 'github_pat_...' );
```

The "View details" popup uses `readme-<locale>.txt` when available (`readme.txt` is the English default).

## Development

See [wp-offline-mode.md](wp-offline-mode.md) for details, the file structure, filters and the release workflow.

## License

GPL-2.0-or-later

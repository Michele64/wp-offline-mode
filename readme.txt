=== Offline Mode ===
Contributors: michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Takes the website offline: notice in the admin bar, selectable background image and free text with an obfuscated email link.

== Description ==

Simple offline mode: visitors see an offline page (HTTP 503), administrators see the website as usual. A red notice appears in the admin bar while the mode is active.

* Background image from the media library
* Free text with an obfuscated email link: [email]name@example.com[/email] or [email=name@example.com]Link text[/email]
* Automatic updates via GitHub

== Installation ==

1. Upload the `wp-offline-mode` folder to `wp-content/plugins/`.
2. Activate the plugin.
3. Configure it under Settings → Offline Mode.

== Changelog ==

= 1.1.0 =
* New: toolbar button in the text editor to insert an obfuscated email link (address and optional link text).

= 1.0.2 =
* Renamed the plugin slug to wp-offline-mode (folder, main file, text domain, GitHub repository).

= 1.0.1 =
* Source language is now English; German is provided as a translation.

= 1.0.0 =
* Initial release.

=== Offline Mode ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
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

= 1.3.0 =
* New: bypass link — a code word in the settings gives a link that lets a client see the site without logging in. The visit sets an HttpOnly cookie and the code word does not stay in the address bar. Validity in days, 0 = until the browser is closed.
* The cookie only contains a hash of the code word, never the code itself; a changed code word invalidates existing links.

= 1.2.5 =
* The text box now grows with the heading: at least 620 px wide, wider only when the heading needs more room for one line. The free text keeps a readable measure (60ch).
* A tall box no longer gets cut off: the page scrolls when the box is higher than the window.

= 1.2.4 =
* New: the text box on the offline page can be sized (width and height in pixels under "Text box"; empty = automatic: 620 px wide, as tall as the text).
* Settings page: the text field is back in the normal label column (reverts the 1.2.3 layout change).

= 1.2.3 =
* Settings page: the text field now spans the full width (as wide as the page heading), and its height can be dragged and is remembered.

= 1.2.2 =
* Plugin header: added `Update URI` (same as the plugin URI), so updates come from the GitHub repository.

= 1.2.1 =
* Settings page: labels are now aligned with their fields.

= 1.2.0 =
* New: honeypot. The offline page contains a hidden decoy email link that only spam bots read (on by default; optional custom decoy address, default spam-trap@your-domain).

= 1.1.5 =
* The editor's email button now shows an envelope icon instead of an "@".

= 1.1.4 =
* The editor's email button no longer depends on WordPress loading an external TinyMCE plugin file (which did not happen on some setups); it is now added directly by the settings page script, in both the Visual and the Text tab.

= 1.1.3 =
* The email button in the editor is now always visible (a text "@" instead of an icon that depended on the icon font) and there is an additional "@ email" button in the editor's Text tab.

= 1.1.2 =
* Added translations for Spanish, Portuguese (Brazil), Dutch, Polish, Japanese and Chinese (Simplified); “Tested up to” raised to WordPress 7.2.

= 1.1.1 =
* Fix: "Tested up to" raised to 7.1 (removes the compatibility warning in the plugin details). The details popup now shows the localized readme-<locale>.txt. The update check runs only in the admin and on cron (Plugin Update Checker 6.0); optional constant OFFLINE_MODE_GITHUB_TOKEN.

= 1.1.0 =
* New: toolbar button in the text editor to insert an obfuscated email link (address and optional link text).

= 1.0.2 =
* Renamed the plugin slug to wp-offline-mode (folder, main file, text domain, GitHub repository).

= 1.0.1 =
* Source language is now English; German is provided as a translation.

= 1.0.0 =
* Initial release.

# wp-offline-mode

**Version:** 1.1.0

Projektdokumentation zum WordPress-Plugin „Offline Mode“ (deutscher Name: „Offline-Modus“).

## Verhalten

- Option `offline_mode_settings` (Array): `enabled`, `headline`, `text`, `image_id`.
- Bei `template_redirect` (Priorität 0) erhalten Besucher ohne Bypass-Recht die Offline-Seite mit HTTP 503, `Retry-After: 3600` und `X-Robots-Tag: noindex`.
- `wp-login.php`, `wp-admin`, REST-API, Cron und AJAX sind nicht betroffen.
- Admin-Leisten-Eintrag `offline-mode` (rot) für Nutzer mit `manage_options`, solange der Modus aktiv ist. Untermenü: Einstellungen, Ausschalten (per Nonce gesicherter Aufruf `admin-post.php?action=offline_mode_disable`).
- Vorschau: `/?offline-mode-preview=1` (nur für Nutzer mit Bypass-Recht).
- Editor-Leiste: Der TinyMCE-Button `offline_mode_email` (Plugin `assets/tinymce-email.js`, Icon in `assets/admin.css`) öffnet einen Dialog mit Adresse und optionalem Linktext und fügt den `[email]`-Tag ein. Er wird über `mce_external_plugins` und `teeny_mce_buttons` nur für den Editor `offline_mode_text` registriert.
- Der Text läuft durch `wp_kses_post()` und `wpautop()`; `[email]…[/email]`-Tags werden durch einen mit `antispambot()` verschleierten `mailto:`-Link ersetzt.

## Sprachen

Ausgangssprache der UI-Texte ist Englisch (Textdomain `wp-offline-mode`). Übersetzungen liegen in `languages/`: `de_DE`, `da_DK`, `it_IT`, `fr_FR` (`.po` und `.mo`). `readme.txt` ist englisch, dazu `readme-<locale>.txt` für dieselben Sprachen.

## Filter

| Filter | Standard | Zweck |
| --- | --- | --- |
| `offline_mode_user_can_bypass` | `current_user_can( 'manage_options' )` | Wer bei aktivem Modus die normale Website sieht |

## Dateistruktur

```
wp-offline-mode/
├── wp-offline-mode.php        Hauptdatei, Versions-Header + Konstante
├── uninstall.php           löscht die Option
├── assets/admin.js         Medienauswahl
├── assets/admin.css        Icon des Editor-Buttons
├── assets/tinymce-email.js TinyMCE-Plugin (E-Mail-Button)
├── languages/              .pot, .po, .mo (de_DE, da_DK, it_IT, fr_FR)
├── lib/plugin-update-checker/
├── readme.txt              englisch, dazu readme-<locale>.txt
├── release.sh              Tag, Push, GitHub-Release
├── README.md
└── wp-offline-mode.md
```

## Versionierung

Schema `major.minor.patch` (x.0.0 / 0.x.0 / 0.0.x). Die aktuelle Version steht in:

- `wp-offline-mode.php` (Header `Version` und Konstante `OFFLINE_MODE_VERSION`)
- `readme.txt` und `readme-<locale>.txt` (`Stable tag`)
- `README.md` und `wp-offline-mode.md` (Zeile `**Version:**` direkt unter dem Titel)

`release.sh` liest die Version nur, prüft, dass alle Stellen übereinstimmen, und macht dann Commit, Tag, Push und GitHub-Release mit ZIP-Asset (`offline-mode-<version>.zip`, Ordner im ZIP: `wp-offline-mode`). Es ändert selbst keine Dateien.

## Changelog

### 1.1.0
- Neu: Button „Verschleierten E-Mail-Link einfügen“ in der Editor-Leiste (Dialog mit Adresse und optionalem Linktext).

### 1.0.2
- Slug auf `wp-offline-mode` umbenannt (Ordner, Hauptdatei, Textdomain, GitHub-Repository).

### 1.0.1
- Ausgangssprache der UI auf Englisch umgestellt, Deutsch als Übersetzung (`de_DE`).

### 1.0.0
- Erste Version.

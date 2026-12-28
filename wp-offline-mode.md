# wp-offline-mode

**Version:** 1.3.0

Projektdokumentation zum WordPress-Plugin „Offline Mode“ (deutscher Name: „Offline-Modus“).

## Verhalten

- Option `offline_mode_settings` (Array): `enabled`, `headline`, `text`, `image_id`, `honeypot`, `honeypot_email`, `box_width`, `box_height`.
- Textbereich der Offline-Seite: `box_width` und `box_height` (px, `0` = automatisch) landen als Inline-Style `max-width` bzw. `min-height` am `.om-card`. Ohne Werte gilt `width:fit-content` mit `min-width:min(620px,100%)`: mindestens 620 px breit, breiter nur, wenn die Überschrift für eine Zeile mehr Platz braucht. Der Freitext liegt in `.om-text` (max. 60ch), damit er den Kasten nicht verbreitert. Die Karte ist ein Flex-Column (`justify-content:center`), damit der Inhalt bei gesetzter Mindesthöhe vertikal zentriert steht; `body` nutzt `min-height:100%`, damit ein hoher Kasten scrollbar bleibt statt abgeschnitten zu werden.
- Bei `template_redirect` (Priorität 0) erhalten Besucher ohne Bypass-Recht die Offline-Seite mit HTTP 503, `Retry-After: 3600` und `X-Robots-Tag: noindex`.
- `wp-login.php`, `wp-admin`, REST-API, Cron und AJAX sind nicht betroffen.
- Admin-Leisten-Eintrag `offline-mode` (rot) für Nutzer mit `manage_options`, solange der Modus aktiv ist. Untermenü: Einstellungen, Ausschalten (per Nonce gesicherter Aufruf `admin-post.php?action=offline_mode_disable`).
- Vorschau: `/?offline-mode-preview=1` (nur für Nutzer mit Bypass-Recht).
- Direktzugang: `/?offline-mode-key=<Codewort>` setzt bei passendem Codewort (`hash_equals`, Option `bypass_code`, leer = aus) das `HttpOnly`-Cookie `offline_mode_bypass` mit `SameSite=Lax`, `secure` unter HTTPS und der Gültigkeit aus `bypass_days` (0 = Session), und leitet ohne den Parameter auf dieselbe URL um. Cookie-Wert ist `wp_hash()` des Codeworts, nicht das Codewort selbst. Der Filter `offline_mode_user_can_bypass` umfasst damit auch Cookie-Besucher. Der Link steht im Server-Log — Codewort lang wählen.
- Honeypot: Die Offline-Seite enthält einen versteckten Köder-Link (`mailto:`, per CSS außerhalb des Bildschirms, `aria-hidden`, `tabindex=-1`, `rel=nofollow`), den nur E-Mail-Sammler lesen. Standardmäßig an; Option `honeypot` und optional `honeypot_email`, Standardadresse `spam-trap@<domain>`. Auf dieser Adresse eingehende Mails stammen von Bots.
- Editor-Leiste: `assets/editor-email.js` fügt dem Editor `offline_mode_text` per `tinymce.on('AddEditor')` den Button `offline_mode_email` hinzu (Brief-Symbol als eingebettetes SVG, damit er ohne Icon-Schrift sichtbar bleibt). Er öffnet einen Dialog mit Adresse und optionalem Linktext und fügt den `[email]`-Tag ein. Im Text-Tab gibt es zusätzlich den Quicktags-Button „@ email“. Kein PHP-Filter nötig.
- Der Text läuft durch `wp_kses_post()` und `wpautop()`; `[email]…[/email]`-Tags werden durch einen mit `antispambot()` verschleierten `mailto:`-Link ersetzt.

## Sprachen

Ausgangssprache der UI-Texte ist Englisch (Textdomain `wp-offline-mode`). Übersetzungen liegen in `languages/`: `de_DE`, `da_DK`, `it_IT`, `fr_FR`, `es_ES`, `pt_BR`, `nl_NL`, `pl_PL`, `ja`, `zh_CN` (`.po` und `.mo`). `readme.txt` ist englisch, dazu `readme-<locale>.txt` für dieselben Sprachen.

## Updater

- Wird bei `init` (Priorität 20) nur im Backend und bei Cron initialisiert (Plugin Update Checker 6.0, `lib/plugin-update-checker/`).
- Repository: `https://github.com/Michele64/wp-offline-mode/`, Branch `main`, Release-Assets aktiviert.
- Optionale Konstante `OFFLINE_MODE_GITHUB_TOKEN` (Fine-grained PAT, Contents: read-only).
- Ein Ergebnisfilter (`offline_mode_localize_plugin_info`) ersetzt die Abschnitte im Popup „Details ansehen“ durch `readme-<locale>.txt`, sonst durch eine Datei derselben Sprache.
- `Tested up to` in `readme.txt` und allen `readme-<locale>.txt` immer auf die aktuelle WordPress-Version setzen (derzeit 7.2), sonst zeigt WordPress eine Kompatibilitätswarnung.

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
├── assets/editor-email.js  E-Mail-Button (Visuell- und Text-Tab)
├── languages/              .pot, .po, .mo (de_DE, da_DK, it_IT, fr_FR, es_ES, pt_BR, nl_NL, pl_PL, ja, zh_CN)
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

`release.sh` liest die Version nur, prüft, dass alle Stellen übereinstimmen, und macht dann Commit, Tag, Push und GitHub-Release mit ZIP-Asset (`wp-offline-mode-<version>.zip`, Ordner im ZIP: `wp-offline-mode`, zusätzlich in den Projektordner kopiert). Es ändert selbst keine Dateien.

## Changelog

### 1.3.0

- Neu: Direktzugang für Kunden. Optionen `bypass_code` und `bypass_days`; `/?offline-mode-key=<Codewort>` setzt das `HttpOnly`-Cookie `offline_mode_bypass` (Wert = `wp_hash()` des Codeworts, `SameSite=Lax`, `secure` unter HTTPS) und leitet ohne Parameter weiter, damit das Codewort nicht in der Adresszeile bleibt. Vergleich per `hash_equals()`, Gültigkeit 0–365 Tage (0 = bis der Browser geschlossen wird). Ein geändertes Codewort macht bestehende Cookies ungültig.
- Einstellungsseite: Feld für das Codewort mit Button „Erzeugen“ (20 Zeichen ohne 0/O/1/l/I) und Anzeige des fertigen Links zum Weitergeben.
- 7 neue Strings in `.pot` und allen 10 `.po`; `.mo` mit `msgfmt -c` neu gebaut.

### 1.2.5

- `.om-card` nutzt jetzt `width:fit-content` mit `min-width:min(620px,100%)`: mindestens 620 px, breiter nur, wenn die Überschrift für eine Zeile mehr Platz braucht. Vorher stand dort ein festes `max-width:620px`, wodurch die Überschrift umbrach.
- Der Freitext steckt in `.om-text` (max. 60ch), damit er den Kasten nicht verbreitert.
- `html,body{margin:0}` + `html{height:100%}` + `body{min-height:100%}`: ein hoher Kasten wird nicht mehr abgeschnitten, die Seite scrollt.
- Keine neuen Strings, `.po`/`.pot`/`.mo` unverändert.

### 1.2.4

- Neu: Der Textbereich der Offline-Seite ist in Breite und Höhe einstellbar (Felder „Breite“/„Höhe“ in px unter „Textbereich“, leer = automatisch). Ausgabe als Inline-`max-width`/`min-height` am `.om-card`, das jetzt per Flex-Column vertikal zentriert.
- Einstellungsseite: Layout-Änderung aus 1.2.3 zurückgenommen — die Textzeile steht wieder in der normalen Label-Spalte, TinyMCE-`resize` und der `localStorage`-Merker in `assets/admin.js` sind entfernt.
- 5 neue Strings (`Text box`, `Width (px)`, `Height (px)` und die beiden Beschreibungen) in `.pot` und allen 10 `.po`; `.mo` mit `msgfmt -c` neu gebaut.

### 1.2.3

- Einstellungsseite: Das Textfeld steht jetzt über die volle Formularbreite (`colspan="2"`, Label darüber) und ist damit so breit wie die Seitenüberschrift; die Höhe lässt sich per Ziehgriff ändern (TinyMCE `resize`, im Text-Tab CSS `resize:vertical`) und wird pro Browser in `localStorage` (`offlineModeTextHeight`) gemerkt. Keine neuen übersetzbaren Strings, daher unveränderte `.po`/`.pot`.

### 1.2.2

- Plugin-Header: `Update URI` ergänzt (gleich wie Plugin URI), damit WordPress das GitHub-Repository als Update-Quelle erkennt; `Contributors` in allen readme-Dateien auf `Michele64` korrigiert.
- `release.sh` baut das Release-ZIP jetzt per `git archive` aus dem Tag, dadurch greifen die `export-ignore`-Regeln der `.gitattributes` (Doku, Skripte und `.po`-Dateien bleiben draußen); das ZIP wird zusätzlich in den Projektordner kopiert.

### 1.2.1

- Einstellungsseite: Labels und Felder sauber ausgerichtet (kleines Inline-CSS mit Klasse `om-table`).

### 1.2.0

- Neu: Honeypot (versteckter Köder-E-Mail-Link auf der Offline-Seite, Einstellung und optionale eigene Köder-Adresse; 3 neue übersetzbare Strings in allen 10 Sprachen).

### 1.1.5

- E-Mail-Button zeigt ein Brief-Symbol (inline SVG) statt „@“.

### 1.1.4

- E-Mail-Button hängt nicht mehr von `mce_external_plugins` ab (wurde auf manchen Installationen nicht geladen): `assets/editor-email.js` fügt ihn per `tinymce.on('AddEditor')` zum Editor `offline_mode_text` hinzu, plus Quicktags-Button im Text-Tab. `assets/tinymce-email.js` entfällt, die PHP-Filter ebenfalls.

### 1.1.3

- E-Mail-Button im Editor ist immer sichtbar („@“ statt Icon-Schrift-Icon); zusätzlicher Button „@ email“ im Text-Tab. `assets/admin.css` entfällt.

### 1.1.2
- Neu: Übersetzungen für Spanisch, Portugiesisch (Brasilien), Niederländisch, Polnisch, Japanisch und Chinesisch samt lokalisierten `readme-<locale>.txt`; „Getestet bis“ auf WordPress 7.2.

### 1.1.1
- Fix: „Getestet bis“ auf 7.1 angehoben (Kompatibilitätswarnung entfernt). Das Details-Popup zeigt die lokalisierte `readme-<locale>.txt`. Update-Prüfung nur im Backend und per Cron (Plugin Update Checker 6.0), optionale Konstante `OFFLINE_MODE_GITHUB_TOKEN`.

### 1.1.0
- Neu: Button „Verschleierten E-Mail-Link einfügen“ in der Editor-Leiste (Dialog mit Adresse und optionalem Linktext).

### 1.0.2
- Slug auf `wp-offline-mode` umbenannt (Ordner, Hauptdatei, Textdomain, GitHub-Repository).

### 1.0.1
- Ausgangssprache der UI auf Englisch umgestellt, Deutsch als Übersetzung (`de_DE`).

### 1.0.0
- Erste Version.

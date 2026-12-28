=== Offline-Modus ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Schaltet die Website offline: Hinweis in der Admin-Leiste, frei wählbares Hintergrundbild und Freitext mit verschleiertem E-Mail-Link.

== Description ==

Einfacher Offline-Modus: Besucher sehen eine Offline-Seite (HTTP 503), Administratoren sehen die Website normal. In der Admin-Leiste erscheint ein roter Hinweis, solange der Modus aktiv ist.

* Hintergrundbild aus der Mediathek
* Freitext mit verschleiertem E-Mail-Link: [email]name@beispiel.de[/email] oder [email=name@beispiel.de]Linktext[/email]
* Automatische Updates über GitHub

== Installation ==

1. Ordner `wp-offline-mode` nach `wp-content/plugins/` hochladen.
2. Plugin aktivieren.
3. Unter Einstellungen → Offline-Modus konfigurieren.

== Changelog ==

= 1.3.0 =
* Neu: Direktzugang — ein Codewort in den Einstellungen ergibt einen Link, mit dem ein Kunde die Seite ohne Anmeldung sieht. Der Aufruf setzt ein HttpOnly-Cookie, das Codewort bleibt nicht in der Adresszeile. Gültigkeit in Tagen, 0 = bis der Browser geschlossen wird.
* Das Cookie enthält nur einen Hash des Codeworts, nie das Codewort selbst; ein geändertes Codewort macht bestehende Links ungültig.

= 1.2.5 =
* Der Textbereich wächst jetzt mit der Überschrift: mindestens 620 px breit, breiter nur, wenn sie für eine Zeile mehr Platz braucht. Der Freitext bleibt auf eine lesbare Zeilenlänge (60ch) begrenzt.
* Ein hoher Kasten wird nicht mehr abgeschnitten: Die Seite scrollt, wenn der Kasten höher ist als das Fenster.

= 1.2.4 =
* Neu: Der Textbereich der Offline-Seite lässt sich in Breite und Höhe einstellen (Felder „Breite“ und „Höhe“ in px; leer = automatisch: 620 px breit, so hoch wie der Text).
* Einstellungsseite: Das Textfeld steht wieder in der normalen Label-Spalte (macht die Layout-Änderung aus 1.2.3 rückgängig).

= 1.2.3 =
* Einstellungsseite: Das Textfeld geht jetzt über die volle Breite (so breit wie die Seitenüberschrift), die Höhe lässt sich ziehen und wird gemerkt.

= 1.2.2 =
* Plugin-Header: `Update URI` ergänzt (gleich wie die Plugin-URI), damit Updates aus dem GitHub-Repository kommen.

= 1.2.1 =
* Einstellungsseite: Die Beschriftungen sind jetzt an ihren Feldern ausgerichtet.

= 1.2.0 =
* Neu: Honeypot. Die Offline-Seite enthält einen versteckten Köder-E-Mail-Link, den nur Spam-Bots lesen (standardmäßig aktiv; optionale eigene Köder-Adresse, Standard spam-trap@ihre-domain).

= 1.1.5 =
* Der E-Mail-Button im Editor zeigt jetzt ein Brief-Symbol statt eines „@“.

= 1.1.4 =
* Der E-Mail-Button im Editor hängt nicht mehr davon ab, dass WordPress eine externe TinyMCE-Plugin-Datei lädt (was auf manchen Installationen nicht geschah); er wird jetzt direkt vom Skript der Einstellungsseite hinzugefügt, im Visuell- wie im Text-Tab.

= 1.1.3 =
* Der E-Mail-Button im Editor ist jetzt immer sichtbar (ein „@“ als Text statt eines Icons, das von der Icon-Schrift abhing); im Text-Tab des Editors gibt es zusätzlich einen Button „@ email“.

= 1.1.2 =
* Übersetzungen ergänzt: Spanisch, Portugiesisch (Brasilien), Niederländisch, Polnisch, Japanisch und Chinesisch (vereinfacht); „Getestet bis“ auf WordPress 7.2 angehoben.

= 1.1.1 =
* Fix: „Getestet bis“ auf 7.1 angehoben (entfernt die Kompatibilitätswarnung in den Plugin-Details). Das Details-Popup zeigt jetzt die lokalisierte readme-<locale>.txt. Die Update-Prüfung läuft nur im Backend und per Cron (Plugin Update Checker 6.0); optionale Konstante OFFLINE_MODE_GITHUB_TOKEN.

= 1.1.0 =
* Neu: Button in der Editor-Leiste zum Einfügen eines verschleierten E-Mail-Links (Adresse und optionaler Linktext).

= 1.0.2 =
* Plugin-Slug auf wp-offline-mode umbenannt (Ordner, Hauptdatei, Textdomain, GitHub-Repository).

= 1.0.1 =
* Ausgangssprache ist jetzt Englisch; Deutsch ist als Übersetzung enthalten.

= 1.0.0 =
* Erste Version.

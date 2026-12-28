=== Offlinemodus ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Zet de website offline: melding in de beheerbalk, selecteerbare achtergrondafbeelding en vrije tekst met een versluierde e-maillink.

== Description ==

Eenvoudige offlinemodus: bezoekers zien een offlinepagina (HTTP 503), beheerders zien de website zoals gewoonlijk. Zolang de modus actief is, verschijnt een rode melding in de beheerbalk.

* Achtergrondafbeelding uit de mediabibliotheek
* Vrije tekst met een versluierde e-maillink: [email]naam@example.com[/email] of [email=naam@example.com]Linktekst[/email]
* Automatische updates via GitHub

== Installation ==

1. Upload de map `wp-offline-mode` naar `wp-content/plugins/`.
2. Activeer de plugin.
3. Stel hem in onder Instellingen → Offlinemodus.

== Changelog ==

= 1.3.0 =
* Nieuw: directe link — een codewoord in de instellingen levert een link waarmee een klant de site ziet zonder in te loggen. Het bezoek zet een HttpOnly-cookie en het codewoord blijft niet in de adresbalk. Geldigheid in dagen, 0 = tot de browser wordt gesloten.
* De cookie bevat alleen een hash van het codewoord, nooit het codewoord zelf; een gewijzigd codewoord maakt bestaande links ongeldig.

= 1.2.5 =
* Het tekstvak groeit nu mee met de kop: minstens 620 px breed, breder alleen als de kop meer ruimte nodig heeft voor één regel. De vrije tekst houdt een leesbare regelbreedte (60ch).
* Een hoog vak wordt niet meer afgesneden: de pagina scrolt als het vak hoger is dan het venster.

= 1.2.4 =
* Nieuw: het tekstvak op de offline-pagina is in breedte en hoogte in te stellen (velden "Breedte" en "Hoogte" in px; leeg = automatisch: 620 px breed, zo hoog als de tekst).
* Instellingenpagina: het tekstveld staat weer in de normale labelkolom (draait de wijziging uit 1.2.3 terug).

= 1.2.3 =
* Instellingenpagina: het tekstveld beslaat nu de volle breedte (even breed als de paginakop) en de hoogte is sleepbaar en wordt onthouden.

= 1.2.2 =
* Plugin-header: `Update URI` toegevoegd (gelijk aan de plugin-URI), zodat updates uit de GitHub-repository komen.

= 1.2.1 =
* Instellingenpagina: de labels zijn nu uitgelijnd met hun velden.

= 1.2.0 =
* Nieuw: honeypot. De offlinepagina bevat een verborgen lok-e-mailkoppeling die alleen spambots lezen (standaard ingeschakeld; optioneel eigen lokadres, standaard spam-trap@uw-domein).

= 1.1.5 =
* De e-mailknop van de editor toont nu een enveloppictogram in plaats van een “@”.

= 1.1.4 =
* De e-mailknop van de editor hangt niet meer af van het laden van een extern TinyMCE-pluginbestand door WordPress (wat bij sommige installaties niet gebeurde); hij wordt nu rechtstreeks toegevoegd door het script van de instellingenpagina, op zowel het tabblad Visueel als Tekst.

= 1.1.3 =
* De e-mailknop in de editor is nu altijd zichtbaar (een tekst-“@” in plaats van een pictogram dat van het pictogramlettertype afhing) en er is extra een knop “@ email” op het tabblad Tekst van de editor.

= 1.1.2 =
* Vertalingen toegevoegd voor Spaans, Portugees (Brazilië), Nederlands, Pools, Japans en Chinees (vereenvoudigd); “Getest tot” bijgewerkt naar WordPress 7.2.

= 1.1.1 =
* Fix: “Getest tot” verhoogd naar 7.1 (verwijdert de compatibiliteitswaarschuwing in de plugindetails). De detailpopup toont nu de gelokaliseerde readme-<locale>.txt. De updatecontrole draait alleen in de admin en bij cron (Plugin Update Checker 6.0); optionele constante OFFLINE_MODE_GITHUB_TOKEN.

= 1.1.0 =
* Nieuw: werkbalkknop in de teksteditor om een versluierde e-maillink in te voegen (adres en optionele linktekst).

= 1.0.2 =
* Pluginslug hernoemd naar wp-offline-mode (map, hoofdbestand, tekstdomein, GitHub-repository).

= 1.0.1 =
* De brontaal is nu Engels; Duits wordt als vertaling geleverd.

= 1.0.0 =
* Eerste release.

=== Offlinetilstand ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Sætter hjemmesiden offline: besked i værktøjslinjen, valgfrit baggrundsbillede og fri tekst med sløret e-mail-link.

== Description ==

Simpel offlinetilstand: besøgende ser en offlineside (HTTP 503), administratorer ser hjemmesiden som normalt. En rød besked vises i værktøjslinjen, mens tilstanden er aktiv.

* Baggrundsbillede fra mediebiblioteket
* Fri tekst med sløret e-mail-link: [email]navn@eksempel.dk[/email] eller [email=navn@eksempel.dk]Linktekst[/email]
* Automatiske opdateringer via GitHub

== Installation ==

1. Upload mappen `wp-offline-mode` til `wp-content/plugins/`.
2. Aktivér plugin'et.
3. Konfigurer under Indstillinger → Offlinetilstand.

== Changelog ==

= 1.3.0 =
* Nyt: Direktelink — et kodeord i indstillingerne giver et link, hvormed en kunde kan se siden uden at logge ind. Besøget sætter en HttpOnly-cookie, og kodeordet bliver ikke i adresselinjen. Gyldighed i dage, 0 = indtil browseren lukkes.
* Cookien indeholder kun et hash af kodeordet, aldrig selve kodeordet; et ændret kodeord gør eksisterende links ugyldige.

= 1.2.5 =
* Tekstboksen vokser nu med overskriften: mindst 620 px bred, bredere kun når overskriften har brug for mere plads til én linje. Friteksten holdes på en læsbar linjelængde (60ch).
* En høj boks bliver ikke længere skåret af: Siden kan rulles, når boksen er højere end vinduet.

= 1.2.4 =
* Nyt: Tekstboksen på offline-siden kan indstilles i bredde og højde (felterne "Bredde" og "Højde" i px; tom = automatisk: 620 px bred, så høj som teksten).
* Indstillingsside: Tekstfeltet står igen i den normale label-kolonne (ruller layoutændringen fra 1.2.3 tilbage).

= 1.2.3 =
* Indstillingsside: Tekstfeltet fylder nu hele bredden (lige så bredt som sidens overskrift), og højden kan trækkes og huskes.

= 1.2.2 =
* Plugin-header: `Update URI` tilføjet (samme som plugin-URI), så opdateringer kommer fra GitHub-repositoriet.

= 1.2.1 =
* Indstillingsside: Etiketterne er nu justeret efter deres felter.

= 1.2.0 =
* Nyt: honeypot. Offlinesiden indeholder et skjult lokke-e-mail-link, som kun spambots læser (aktiveret som standard; valgfri egen lokkeadresse, standard spam-trap@dit-domæne).

= 1.1.5 =
* E-mail-knappen i editoren viser nu et brevikon i stedet for et „@“.

= 1.1.4 =
* Editorens e-mail-knap afhænger ikke længere af, at WordPress indlæser en ekstern TinyMCE-plugin-fil (hvilket ikke skete på nogle opsætninger); den tilføjes nu direkte af indstillingssidens script, både i fanen Visuel og Tekst.

= 1.1.3 =
* E-mail-knappen i editoren er nu altid synlig (et „@“ som tekst i stedet for et ikon, der afhang af ikonskrifttypen), og der er desuden en knap „@ email“ i editorens fane Tekst.

= 1.1.2 =
* Tilføjet oversættelser: spansk, portugisisk (Brasilien), hollandsk, polsk, japansk og kinesisk (forenklet); „Tested up to“ hævet til WordPress 7.2.

= 1.1.1 =
* Rettelse: «Testet op til» hævet til 7.1 (fjerner kompatibilitetsadvarslen i plugin-detaljerne). Detaljevinduet viser nu den lokaliserede readme-<locale>.txt. Opdateringstjekket kører kun i backend og via cron (Plugin Update Checker 6.0); valgfri konstant OFFLINE_MODE_GITHUB_TOKEN.

= 1.1.0 =
* Nyt: knap i editorens værktøjslinje til at indsætte et sløret e-mail-link (adresse og valgfri linktekst).

= 1.0.2 =
* Plugin-slug omdøbt til wp-offline-mode (mappe, hovedfil, tekstdomæne, GitHub-repository).

= 1.0.1 =
* Kildesproget er nu engelsk; dansk følger med som oversættelse.

= 1.0.0 =
* Første udgave.

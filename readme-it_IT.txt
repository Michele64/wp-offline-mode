=== Modalità offline ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Mette il sito offline: avviso nella barra di amministrazione, immagine di sfondo selezionabile e testo libero con link e-mail offuscato.

== Description ==

Semplice modalità offline: i visitatori vedono una pagina offline (HTTP 503), gli amministratori vedono il sito normalmente. Finché la modalità è attiva, nella barra di amministrazione compare un avviso rosso.

* Immagine di sfondo dalla libreria multimediale
* Testo libero con link e-mail offuscato: [email]nome@esempio.it[/email] oppure [email=nome@esempio.it]Testo del link[/email]
* Aggiornamenti automatici tramite GitHub

== Installation ==

1. Carica la cartella `wp-offline-mode` in `wp-content/plugins/`.
2. Attiva il plugin.
3. Configuralo in Impostazioni → Modalità offline.

== Changelog ==

= 1.3.0 =
* Nuovo: link diretto — un codice nelle impostazioni genera un link con cui un cliente vede il sito senza effettuare l’accesso. La visita imposta un cookie HttpOnly e il codice non resta nella barra degli indirizzi. Validità in giorni, 0 = fino alla chiusura del browser.
* Il cookie contiene solo un hash del codice, mai il codice stesso; cambiando il codice i link esistenti non valgono più.

= 1.2.5 =
* Il riquadro di testo ora cresce con il titolo: almeno 620 px di larghezza, più largo solo se il titolo ha bisogno di più spazio su una riga. Il testo libero mantiene una lunghezza leggibile (60ch).
* Un riquadro alto non viene più tagliato: la pagina scorre se il riquadro è più alto della finestra.

= 1.2.4 =
* Nuovo: il riquadro di testo della pagina offline si può impostare in larghezza e altezza (campi «Larghezza» e «Altezza» in px; vuoto = automatico: 620 px di larghezza, alto quanto il testo).
* Pagina delle impostazioni: il campo di testo torna nella normale colonna delle etichette (annulla la modifica della 1.2.3).

= 1.2.3 =
* Pagina delle impostazioni: il campo di testo ora occupa tutta la larghezza (come il titolo della pagina) e l’altezza si può trascinare e viene memorizzata.

= 1.2.2 =
* Intestazione del plugin: aggiunto `Update URI` (come l’URI del plugin), così gli aggiornamenti arrivano dal repository GitHub.

= 1.2.1 =
* Pagina delle impostazioni: le etichette sono ora allineate ai rispettivi campi.

= 1.2.0 =
* Novità: honeypot. La pagina offline contiene un link e-mail esca nascosto che leggono solo i bot di spam (attivo per impostazione predefinita; indirizzo esca personalizzabile, predefinito spam-trap@tuo-dominio).

= 1.1.5 =
* Il pulsante e-mail dell'editor mostra ora un'icona a forma di busta invece di una «@».

= 1.1.4 =
* Il pulsante e-mail dell'editor non dipende più dal caricamento di un file plugin TinyMCE esterno da parte di WordPress (cosa che in alcune installazioni non avveniva); ora viene aggiunto direttamente dallo script della pagina delle impostazioni, sia nella scheda Visuale sia in quella Testo.

= 1.1.3 =
* Il pulsante e-mail nell'editor è ora sempre visibile (una «@» testuale al posto di un'icona che dipendeva dal font delle icone) ed è presente anche un pulsante «@ email» nella scheda Testo dell'editor.

= 1.1.2 =
* Aggiunte traduzioni: spagnolo, portoghese (Brasile), olandese, polacco, giapponese e cinese (semplificato); «Tested up to» portato a WordPress 7.2.

= 1.1.1 =
* Correzione: «Testato fino a» portato a 7.1 (elimina l'avviso di compatibilità nei dettagli del plugin). Il popup dei dettagli mostra ora il file readme-<locale>.txt localizzato. Il controllo degli aggiornamenti viene eseguito solo nel backend e via cron (Plugin Update Checker 6.0); costante opzionale OFFLINE_MODE_GITHUB_TOKEN.

= 1.1.0 =
* Novità: pulsante nella barra dell'editor per inserire un link e-mail offuscato (indirizzo e testo del link facoltativo).

= 1.0.2 =
* Slug del plugin rinominato in wp-offline-mode (cartella, file principale, text domain, repository GitHub).

= 1.0.1 =
* La lingua di origine è ora l'inglese; l'italiano è incluso come traduzione.

= 1.0.0 =
* Prima versione.

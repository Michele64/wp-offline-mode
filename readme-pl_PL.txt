=== Tryb offline ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Wyłącza witrynę z dostępu: komunikat na pasku administracyjnym, wybierany obraz tła i dowolny tekst z zaciemnionym linkiem e-mail.

== Description ==

Prosty tryb offline: odwiedzający widzą stronę offline (HTTP 503), a administratorzy widzą witrynę jak zwykle. Gdy tryb jest aktywny, na pasku administracyjnym pojawia się czerwony komunikat.

* Obraz tła z biblioteki mediów
* Dowolny tekst z zaciemnionym linkiem e-mail: [email]imie@example.com[/email] lub [email=imie@example.com]Tekst linku[/email]
* Automatyczne aktualizacje przez GitHub

== Installation ==

1. Prześlij folder `wp-offline-mode` do `wp-content/plugins/`.
2. Aktywuj wtyczkę.
3. Skonfiguruj ją w Ustawienia → Tryb offline.

== Changelog ==

= 1.3.0 =
* Nowość: link bezpośredni — kod dostępu w ustawieniach daje link, dzięki któremu klient widzi stronę bez logowania. Wizyta ustawia ciasteczko HttpOnly, a kod nie pozostaje w pasku adresu. Ważność w dniach, 0 = do zamknięcia przeglądarki.
* Ciasteczko zawiera tylko hash kodu, nigdy sam kod; zmiana kodu unieważnia istniejące linki.

= 1.2.5 =
* Pole tekstowe rośnie teraz razem z nagłówkiem: co najmniej 620 px szerokości, szerzej tylko wtedy, gdy nagłówek potrzebuje więcej miejsca w jednej linii. Tekst zachowuje czytelną długość wiersza (60ch).
* Wysokie pole nie jest już ucinane: strona przewija się, gdy pole jest wyższe niż okno.

= 1.2.4 =
* Nowość: pole tekstowe na stronie offline można ustawić w szerokości i wysokości (pola „Szerokość” i „Wysokość” w px; puste = automatycznie: 620 px szerokości, wysokość tekstu).
* Strona ustawień: pole tekstowe wraca do normalnej kolumny etykiet (cofa zmianę układu z 1.2.3).

= 1.2.3 =
* Strona ustawień: pole tekstowe zajmuje teraz całą szerokość (tak jak nagłówek strony), a wysokość można przeciągać i jest zapamiętywana.

= 1.2.2 =
* Nagłówek wtyczki: dodano `Update URI` (tak samo jak URI wtyczki), dzięki czemu aktualizacje pochodzą z repozytorium GitHub.

= 1.2.1 =
* Strona ustawień: etykiety są teraz wyrównane do swoich pól.

= 1.2.0 =
* Nowość: honeypot. Strona offline zawiera ukryty wabikowy link e-mail, który czytają tylko boty spamujące (domyślnie włączony; opcjonalny własny adres-wabik, domyślnie spam-trap@twoja-domena).

= 1.1.5 =
* Przycisk e-mail w edytorze pokazuje teraz ikonę koperty zamiast znaku „@”.

= 1.1.4 =
* Przycisk e-mail w edytorze nie zależy już od tego, czy WordPress wczyta zewnętrzny plik wtyczki TinyMCE (co w niektórych instalacjach nie następowało); jest teraz dodawany bezpośrednio przez skrypt strony ustawień, zarówno na karcie Wizualny, jak i Tekst.

= 1.1.3 =
* Przycisk e-mail w edytorze jest teraz zawsze widoczny (tekstowy znak „@” zamiast ikony zależnej od czcionki ikon), a na karcie Tekst edytora dodano przycisk „@ email”.

= 1.1.2 =
* Dodano tłumaczenia: hiszpański, portugalski (Brazylia), niderlandzki, polski, japoński i chiński (uproszczony); „Przetestowano do” zaktualizowano do WordPress 7.2.

= 1.1.1 =
* Poprawka: „Przetestowano do” podniesiono do 7.1 (usuwa ostrzeżenie o kompatybilności w szczegółach wtyczki). Okno szczegółów pokazuje teraz zlokalizowany readme-<locale>.txt. Sprawdzanie aktualizacji działa tylko w panelu i przy cronie (Plugin Update Checker 6.0); opcjonalna stała OFFLINE_MODE_GITHUB_TOKEN.

= 1.1.0 =
* Nowość: przycisk na pasku narzędzi edytora tekstu do wstawiania zaciemnionego linku e-mail (adres i opcjonalny tekst linku).

= 1.0.2 =
* Zmieniono slug wtyczki na wp-offline-mode (folder, plik główny, domena tekstowa, repozytorium GitHub).

= 1.0.1 =
* Językiem źródłowym jest teraz angielski; niemiecki jest dostępny jako tłumaczenie.

= 1.0.0 =
* Pierwsze wydanie.

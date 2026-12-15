=== Atlas Jednostek ===
Contributors: k44deusz
Tags: directory, map, scouting
Requires at least: 6.6
Requires PHP: 8.1
Stable tag: 1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Wykaz jednostek ZHP z kontaktami, metodykami i mapą miejsc działania.

== Description ==

Atlas Jednostek pozwala prowadzić wykaz jednostek, przypisywać obszary działania i publikować mapę przez shortcode [atlas_jednostek]. Nie wymaga ACF, Breakdance ani płatnych licencji.

Nowa instalacja jest pusta. Jednostki, kontakty i ustawienia należą do witryny. Samodzielna wtyczka nie zawiera danych organizacji.

Lokalny schemat nie łączy się z dostawcą mapy. Opcjonalne kafle OpenStreetMap pobierają się po aktywacji mapy drogowej przez odwiedzającego. W panelu opcjonalne wyszukiwanie Photon działa po kliknięciu Szukaj. Usługi te otrzymują adres IP i dane żądania, a Photon także wpisaną nazwę miejsca. Dostawców można zmienić lub wyłączyć. Wtyczka nie używa cookies, analityki ani geolokalizacji. Szczegóły konfiguracji i prywatności są w docs/obsluga.md.

== Installation ==

1. Pobierz atlas-jednostek-1.0.zip z https://github.com/K44DEUSZ/atlas-jednostek/releases/tag/v1.0.
2. Wgraj ZIP przez Wtyczki, Dodaj wtyczkę, Wyślij wtyczkę na serwer i włącz pakiet.
3. Dodaj obszary oraz jednostki w menu Atlas Jednostek.
4. Wstaw [atlas_jednostek] do bloku Krótki kod lub elementu Shortcode na stronie.

Pełna instrukcja instalacji jest w README.md, a obsługi w docs/obsluga.md. Przed aktualizacją wykonaj pełną kopię WordPressa.

== Changelog ==

= 1.0 =
Pierwsze wydanie: wykaz, siedem typów jednostek, metodyki z ikonami, kontakty i obszary. Mapa z trzema trybami widoku, filtry i wybór miejsca w panelu.

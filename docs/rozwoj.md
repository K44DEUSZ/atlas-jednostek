# Praca nad kodem

[Informacje o wtyczce](../README.md)

## Rozwój i przygotowanie paczki

Repozytorium jest źródłem samodzielnej wtyczki. Skopiuj jego pliki do `wp-content/plugins/atlas-jednostek` w lokalnej instalacji WordPressa lub zainstaluj wygenerowany ZIP. Konfigurację, jednostki i media zapisuje WordPress; nie dodawaj bazy danych ani `wp-config.php` do repozytorium. Wtyczka nie wymaga kompilacji, Composera ani npm.

Z katalogu repozytorium wykonaj:

```text
php tools/check.php
php tools/test-age.php
php tools/test-organization.php
node --check assets/admin.js
node --check assets/directory.js
node --check assets/filter-controls.js
node --check assets/method-icons-admin.js
node --check assets/location-picker.js
php tools/package.php
```

PHP 8.1+ jest wymagane do kontroli i pakowania. Pakowanie wymaga rozszerzenia PHP ZipArchive. Node.js jest potrzebny wyłącznie do sprawdzenia składni JavaScript. Narzędzie kontroli sprawdza składnię PHP i pliki wymagane przez pakiet. Gotowy ZIP trafi do `dist/`; można wskazać inny katalog jako argument `php tools/package.php /sciezka/do/katalogu`. Paczka korzysta z jawnej listy plików i pomija konfigurację Git, automatyzację oraz narzędzia rozwojowe.

Jeśli lokalne PHP ma zainstalowane, ale wyłączone rozszerzenie ZIP, możesz włączyć je dla jednej komendy: `php -d extension=zip tools/package.php`.

Przed wydaniem sprawdź na testowym WordPressie pustą instalację, zapis jednostki i obszaru, filtrowanie, mapę, klawiaturę, telefon oraz ponowną aktywację z zachowaniem danych. Kontrola składni nie zastępuje tych prób. Nie ma automatycznych testów integracyjnych WordPressa w repozytorium.

Gałąź rozwojowa to `test`. Bieżąca wersja to `1.0`. Zasoby korzystają z identyfikatora treści. Zmiany kolejnych wydań opisuj w `CHANGELOG.md`. Przed aktualizacją zachowaj poprzedni ZIP i pełną kopię WordPressa. Problemy zgłaszaj opiekunowi przez [kaadeusz.pl](https://kaadeusz.pl/), podając wersje WordPressa, PHP i wtyczki oraz kroki odtworzenia bez danych osobowych.

## Struktura

Model jednostek i walidacja są w `includes/organization.php` i `includes/model.php`. Pozostałe moduły obsługują panel, ustawienia, renderowanie i mapę. Identyfikatory WordPressa mają prefiks `botud_`. Jedyny shortcode to `[atlas_jednostek]`.

PHP korzysta z PSR-12 oraz konwencji WordPressa. JS i CSS są formatowane Prettierem (singleQuote: true, trailingComma: es5). Kod i komentarze są po angielsku, komunikaty i dokumentacja po polsku.

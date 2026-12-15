# Atlas Jednostek

Wtyczka WordPress do prezentowania jednostek ZHP: gromad, drużyn, klubów, kręgów, szczepów, związków drużyn i hufców. Pokazuje ich miejsca działania na mapie, metodyki, opisy i kontakty. Jednostkami zarządzasz w panelu WordPressa, bez edycji kodu.

**[Pobierz Atlas Jednostek 1.0, instalacyjny ZIP](https://github.com/K44DEUSZ/atlas-jednostek/releases/download/v1.0/atlas-jednostek-1.0.zip)**

Autor: [kaadeusz.pl](https://kaadeusz.pl/). Licencja: GPL-2.0-or-later.

## Wymagania

WordPress 6.6 lub nowszy i PHP 8.1 lub nowszy. Wtyczka działa z motywami i builderami obsługującymi shortcode. Nie wymaga ACF, Breakdance, płatnej licencji ani kompilacji.

## Instalacja

1. Pobierz plik `atlas-jednostek-1.0.zip` z linku powyżej. Pozostaw go spakowanego.
2. W panelu WordPressa otwórz **Wtyczki > Dodaj wtyczkę > Wyślij wtyczkę na serwer**.
3. Wybierz pobrany ZIP, kliknij **Zainstaluj teraz**, a następnie **Włącz wtyczkę**.

W menu panelu pojawi się **Atlas Jednostek**. Instalacja zawiera gotowe oznaczenia typów i metodyk. Jednostki, miejscowości i kontakty dodajesz samodzielnie.

## Pierwszy wykaz na stronie

1. W **Atlas Jednostek > Obszary i miejscowości** dodaj miejscowość lub obszar działania. Przycisk **Wybierz miejsce na mapie** pozwala wskazać punkt. Możesz też wpisać współrzędne.
2. W **Atlas Jednostek > Dodaj jednostkę** wpisz pełną nazwę i wybierz typ. Dla drużyny zaznacz metodyki, dla klubu lub kręgu wybierz jego rodzaj. Dodaj opis, kontakty i obszar działania, a następnie opublikuj jednostkę. Numer i zdjęcie są opcjonalne.
3. Otwórz stronę, na której chcesz pokazać wykaz. Dodaj blok **Krótki kod** lub element **Shortcode** w swoim builderze i wklej:

   ```text
   [atlas_jednostek]
   ```

4. Zapisz stronę i otwórz ją poza edytorem. Opublikowane jednostki pojawią się w wykazie. Szkice pozostają w panelu.

Wykaz działa także bez punktów na mapie. Jednostce możesz przypisać kilka obszarów albo wskazać jej własne miejsce działania.

## Wygląd i mapa

W **Atlas Jednostek > Ustawienia** zmienisz opisy, kolory, ikony metodyk, układ i wysokość mapy. Czcionka jest dziedziczona z motywu. Dostępne są trzy widoki: lokalny schemat, mapa drogowa oraz oba widoki z przełącznikiem. Możesz też wyświetlać samą listę.

Domyślnie działa lokalny schemat. Zewnętrzny podkład drogowy pobiera się dopiero po włączeniu go przez odwiedzającego. Wybór miejsca w panelu korzysta z mapy po jej otwarciu, a wyszukiwanie Photon wysyła zapytanie po kliknięciu **Szukaj**. Dostawcy otrzymują IP i dane żądania, a Photon również wpisaną nazwę miejsca. Usługi można skonfigurować lub wyłączyć w ustawieniach. Uwzględnij używane usługi w informacji o prywatności swojej strony.

**[Pełna instrukcja obsługi](docs/obsluga.md)** opisuje formularze jednostek, filtry, mapę, ustawienia i usługi zewnętrzne.

## Pytania i pomoc

- **Nie widać jednostki?** Sprawdź, czy jest opublikowana, i wyczyść filtry wykazu.
- **Nie ma pinezki?** Ustaw punkt przypisanego obszaru albo własne współrzędne jednostki.
- **Widać sam tekst shortcode?** Użyj bloku Krótki kod lub elementu Shortcode i sprawdź, czy wtyczka jest włączona.
- **Gdzie są dane?** W bazie Twojego WordPressa. ZIP nie zawiera danych żadnej organizacji. Wyłączenie lub usunięcie plików wtyczki zachowuje wpisy i ustawienia. Przed aktualizacją wykonaj pełną kopię WordPressa.

Problemy zgłaszaj w [Issues](https://github.com/K44DEUSZ/atlas-jednostek/issues) lub przez [kaadeusz.pl](https://kaadeusz.pl/). Podaj wersje WordPressa, PHP i wtyczki oraz kroki odtworzenia. Nie zamieszczaj haseł ani danych osobowych.

Informacje o pracy nad kodem i przygotowaniu paczki są w [dokumentacji rozwojowej](https://github.com/K44DEUSZ/atlas-jednostek/blob/test/docs/rozwoj.md).

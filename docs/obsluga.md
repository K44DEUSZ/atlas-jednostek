# Obsługa Atlasu Jednostek

[Instalacja i pierwsze uruchomienie](../README.md)

## Typ jednostki i metodyki

Obsługiwane typy: Gromada Zuchowa, Drużyna, Klub, Krąg, Szczep, Związek Drużyn i Hufiec. Numer lub identyfikator jest osobnym, opcjonalnym polem tekstowym. Pełna nazwa jednostki pozostaje tytułem.

Gromada ma automatycznie metodykę zuchową. Dla drużyny wybierasz jedną lub więcej metodyk: zuchową, harcerską, starszoharcerską i wędrowniczą. Co najmniej dwie dają oznaczenie Drużyny Wielopoziomowej. Sama metodyka zuchowa zapisuje Gromadę Zuchową. Drużyna nadal pojawia się w filtrach każdej z wybranych metodyk.

Orientacyjny wiek drużyn i gromad wynika automatycznie z metodyk: zuchowa 6-10 lat, harcerska 10-13, starszoharcerska 13-16, wędrownicza 15-21. Drużyna wielopoziomowa pokazuje zakres od najmłodszego do najstarszego wieku wybranych metodyk. Dla pozostałych typów opcjonalny wiek można podać ręcznie. Podane zakresy mają charakter orientacyjny.

Klub ma wybór HKS albo HGR. Dla HKS wybierasz specjalność. HGR otrzymuje specjalność ratowniczą. Lista obejmuje standardowe specjalności harcerskie i możliwość opisania innej zatwierdzonej specjalności.

Krąg może być akademicki, klerycki, instruktorski, starszyzny, seniorów lub łączyć wskazane grupy instruktorów, starszyzny i seniorów. Szczep, Związek Drużyn i Hufiec mają prosty formularz bez metodyk drużyny.

Pola niedotyczące wybranego typu są ukrywane. Weryfikacja wyborów działa również na serwerze.

## Osoba prowadząca i kontakty

Wpisujesz stopień oraz imię i nazwisko osoby. Funkcja i tekst przycisku mailowego powstają z typu jednostki i wybranej formy żeńskiej, męskiej lub neutralnej.

Gromada i drużyna mają drużynową lub drużynowego, szczep i związek drużyn odpowiedniego komendanta lub komendantkę, a hufiec komendanta lub komendantkę hufca. Dla kręgu wybierasz wariant komendanta lub przewodniczącego. W klubie domyślny jest przewodniczący, z gotowymi wariantami szefa, prezesa i komandora stosownie do tradycji środowiska. Nazw funkcji nie wpisuje się ręcznie.

Mail, telefon, Facebook, Instagram i strona internetowa są opcjonalne. Pusty kontakt nie tworzy przycisku. Przycisk maila otwiera program pocztowy; wtyczka nie wysyła wiadomości.

Zdjęcie lub znak jednostki wybierasz w natywnym bocznym panelu biblioteki mediów. Przygotuj WebP z opisową nazwą i poprawnym tekstem alternatywnym. Publiczna karta używa wariantu medium, wymiarów, srcset, altu i opóźnionego ładowania. Obraz zachowuje proporcje.

## Miejsce działania i współrzędne

Jednostce możesz przypisać kilka obszarów lub miejscowości. Każdy obszar ma własne pola szerokości i długości geograficznej. Opcjonalny import przyjmuje pełny link OpenStreetMap ze współrzędnymi, gdy pola liczbowe są puste.

Jednostka może dodatkowo otrzymać nazwę miejsca i własną parę współrzędnych. Tworzy wtedy osobną pinezkę, którą wybierzesz jednostkę w wykazie. Bez własnych współrzędnych korzysta z punktów obszarów. Jednostki wskazane dokładnie w tym samym punkcie są zgrupowane pod jedną pinezką. Liczniki nie powielają jednostki przypisanej do kilku obszarów.

Przycisk Wybierz miejsce na mapie jest dostępny w formularzu jednostki i obszaru. Otwórz mapę, wpisz adres lub miejscowość, kliknij Szukaj i wybierz wynik. Możesz też kliknąć na mapie albo przeciągnąć pinezkę. Współrzędne uzupełniają się automatycznie. Klawiaturą przesuniesz mapę strzałkami, a przyciskiem Ustaw punkt w środku mapy wybierzesz położenie. Usuń punkt czyści oba pola. Zmiany zapisuje dopiero zwykły przycisk WordPressa. Ręczna edycja współrzędnych pozostaje opcjonalna.

Podkład pobiera się po otwarciu edytora mapy. Wyszukiwanie wysyła do dostawcy tylko wpisany adres lub nazwę miejsca, po kliknięciu Szukaj lub naciśnięciu Enter. Nie ma automatycznego odpytywania podczas pisania ani odwrotnego wyszukiwania przy przesuwaniu pinezki. Wyniki są buforowane w pamięci karty, bez cookies i localStorage. Wyszukiwanie jest ograniczone do pięciu wyników i nie częściej niż co 1,2 sekundy. Błąd dostawcy nie usuwa punktu ani nie blokuje ręcznego wpisania współrzędnych.

Domyślna wyszukiwarka to publiczna instancja Photon prowadzona przez komoot. Jest usługą demonstracyjną z ograniczeniami rozsądnego użycia i bez gwarancji dostępności. W Ustawieniach, Zaawansowane możesz wyłączyć wyszukiwanie albo wskazać własny zgodny serwer Photon z obsługą CORS. Wtyczka nie korzysta z publicznego API Nominatim. Dostawca otrzymuje adres wpisany w wyszukiwaniu, IP i dane żądania przeglądarki. Używaj wyłącznie nazw miejsc przeznaczonych do publicznego pokazania. Wybór miejsca jest funkcją panelu, nie dodaje zewnętrznej wyszukiwarki odwiedzającym witrynę.

Współrzędne WGS84 podaje się w kolejności szerokość, długość. Obsługiwany zakres mapy: szerokość od -85 do 85, długość od -180 do 180. Wartość 0 jest poprawna. Puste muszą być oba pola. Błędny punkt nie zastępuje poprzednich danych. Redaktor wybiera miejsce przeznaczone do publicznego pokazania; wtyczka nie pobiera lokalizacji odwiedzającego.

Mapa obsługuje przybliżanie, oddalanie, dopasowanie do punktów, przeciąganie, dotyk, klawiaturę i przyciski kierunków. Kółko myszy zmienia skalę mapy. Przeciąganie działa od razu, bez włączania dodatkowego trybu. Na ekranie dotykowym można przesuwać mapę palcem i zmieniać skalę gestem dwóch palców. Przyciski plus/minus i Pokaż wszystkie punkty oraz opcjonalne Sterowanie przyciskami pozostają dostępne. Wybór punktu, typu jednostki i metodyki można łączyć. Powtórne kliknięcie pinezki lub przycisku metodyki odznacza ten wybór, zachowując pozostałe filtry.

## Szkice i publikowanie

Szkice, oczekujące, prywatne i zaplanowane jednostki pozostają w panelu. Do publicznego wykazu, mapy i liczników trafiają tylko opublikowane rekordy. Niekompletnego nowego rekordu nie można opublikować również przez szybką edycję. Przy błędach widoczny jest komunikat, a istniejące poprawne dane pozostają zachowane.

Filtry statusów są natywne. Nie ma filtra Moje. Na liście można filtrować typ jednostki. W Opcjach ekranu włączysz dodatkowe kolumny numeru i kontaktu; domyślnie są ukryte dla czytelności nazw.

## Ustawienia

Wykaz: nazwa menu, nagłówki, wstęp i objaśnienie mapy.

Wygląd: paleta wykazu, własne kolory, zaokrąglenia, odstępy, układ obok siebie, mapa nad listą lub sama lista. Czcionka jest dziedziczona z motywu.

Mapa: sam lokalny schemat, sama mapa drogowa albo oba widoki z przełącznikiem, gładkie tło lub siatka punktów, kolorystyka jasna, leśna, ciepła lub własna, wysokości na komputerze i telefonie oraz etykiety i liczniki.

Zaawansowane: dostawca kafli, jego oznaczenia i polityka prywatności, limit przybliżenia, opcjonalne granice i lokalne linie GeoJSON. Zapis jednej zakładki zachowuje ustawienia pozostałych.

Kolory oznaczeń: natywna lista kolorów i kolejności oznaczeń. Typ jednostki i metodyki wybiera się w jej formularzu.

## Podkład drogowy i prywatność

W Ustawieniach → Mapa wybierzesz sam schemat, samą mapę drogową albo oba widoki z przełącznikiem. Schemat działa lokalnie. W trybie przełączanym kliknięcie Mapa drogowa tworzy warstwę kafli od dostawcy. W trybie samej mapy drogowej podkład uruchamia przycisk Włącz mapę drogową, poprzedzony informacją o dostawcy. Powrót do schematu usuwa ją i zatrzymuje pobieranie nowych kafli. Zakończonych żądań nie można cofnąć. Po odświeżeniu ponownie widoczny jest schemat.

Wtyczka nie stosuje cookies, localStorage, analityki ani geolokalizacji. Nie przekazuje dostawcy nazw jednostek, kontaktów ani tekstu filtrów. Dostawca otrzymuje żądania kafli, w tym IP, dane przeglądarki, pochodzenie strony i obszar mapy. Przed publikacją dostosuj informację o prywatności do faktycznie używanej usługi.

Domyślny adres to https://tile.openstreetmap.org/{z}/{x}/{y}.png. Dopuszczalny jest inny adres HTTPS lub własna ścieżka rozpoczynająca się od /. Obsługiwane pola: {z}, {x}, {y}, opcjonalnie {s} i {r}. Adres jest publiczny, nie wpisuj tajnych kluczy. Oznaczenie autorów OpenStreetMap pozostaje widoczne.

Publiczny serwer OSM nie zapewnia SLA. Wtyczka korzysta z normalnego cache przeglądarki, bez pobierania obszarów na zapas i map offline. Dla większego ruchu wybierz odpowiedniego dostawcę.

## Filtry i ikony metodyk

Rozwijane filtry mają spójny wygląd z wykazem. Klawiaturą użyj strzałek, Home/End i wpisywania początku nazwy; Enter lub Tab zatwierdza, Escape zamyka bez zmiany. Wybór typu albo punktu rozwija pasujące wyniki. Publiczny filtr Typ jednostki łączy gromady z drużynami w jeden wybór „Drużyny i gromady”. Konkretne nazwy na kartach oraz metodyki pozostają zachowane. Filtr pokazuje wyłącznie typy mające opublikowane jednostki; liczba przy opcji opisuje ich łączną liczbę. Szkic nie dodaje typu do filtra. Pełny katalog siedmiu typów jest dostępny podczas dodawania jednostki w panelu WordPressa.

W Ustawieniach → Wygląd wybierzesz ikony metodyk z natywnej biblioteki mediów. Bez własnych obrazów działają proste symbole pomocnicze. Dla drużyn wielopoziomowych domyślnie łączone są cztery ikony. Własna ikona może zastąpić tę kompozycję. Oficjalne materiały identyfikacji wizualnej można przypisać w konkretnej witrynie zgodnie z jej uprawnieniami; nie są dołączone do uniwersalnej paczki. Zmiana ikony wymaga zapisania ustawień.

Przyciski i filtr metodyk pojawiają się dopiero po wyborze typu „Drużyny i gromady”. Kręgi mają filtr „Rodzaj kręgu”, a kluby filtry „Rodzaj klubu” i „Specjalność”, korzystające z danych wprowadzonych w panelu. Wybór „Wszystkie typy”, szczepu, związku drużyn lub hufca ukrywa filtry metodyczne. Zmiana typu czyści poprzednią metodykę i kategorie zależne. Lista kategorii obejmuje wyłącznie wartości występujące w opublikowanych jednostkach.

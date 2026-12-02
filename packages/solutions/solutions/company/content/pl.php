<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// The engineering and construction company in Polish, written for Poland;
// content/en.php explains the placeholders.
return [
    'brand' => 'Nowakowska Wiśniewski Budownictwo sp. z o.o.',
    'company' => 'nowakowska-wisniewski-bud',

    'catalogue' => [
        'label' => 'Strona firmowa',
        'description' => 'Firma projektowo-budowlana: usługi, zrealizowane projekty ze zdjęciami, zespół, aktualności, biura na mapie, kalkulator kosztów i formularz zapytania.',
    ],

    'labels' => [
        'atrium-stores::stores.module' => 'Biura',
        'atrium-gallery::gallery.modules.albums' => 'Realizacje',
        'atrium-gallery::gallery.site.title' => 'Realizacje',
    ],

    'home' => [
        'name' => 'Strona główna',
        'hero' => '<h1>Projektujemy i budujemy w mieście :city</h1><p>:brand projektuje, buduje i remontuje domy, szkoły i miejsca pracy: jeden zespół od pierwszego szkicu do przekazania kluczy, stała cena i harmonogram, z którego można nas rozliczyć.</p>',
        'picture' => 'Rysunek wznoszonego budynku obok żółtego żurawia wieżowego',
        'estimate' => 'Zamów wycenę',
        'services' => 'Nasze usługi',
        'what' => '<h2>Czym się zajmujemy</h2><p>Większość klientów potrzebuje dwóch lub trzech z tych usług naraz. Wszystkie prowadzi jeden kierownik projektu.</p>',
        'more' => 'Czytaj więcej',
        'projects' => '<h2>Zrealizowane projekty</h2><p>Zdjęcia naszych prac, od fundamentów po dzień otwarcia.</p>',
        'calculator' => '<h2>Ile to będzie kosztować?</h2><p>Pierwsza kwota w minutę. Cena za metr kwadratowy obejmuje materiały i robociznę; dokładna wycena powstaje po bezpłatnej wizycie na miejscu.</p>',
        'area' => 'Powierzchnia, m²',
        'work' => 'Rodzaj prac',
        'works' => "Lekki remont = :rate_light\nKapitalny remont = :rate_full\nNowy budynek = :rate_new",
        'result' => 'Przybliżony koszt',
        'team' => '<h2>Ludzie, z którymi będą Państwo pracować</h2>',
        'news' => '<h2>Aktualności</h2>',
        'offices' => '<h2>Zapraszamy</h2><p>:address<br>:phone<br>:email</p>',
        'form' => '<h2>Prosimy opowiedzieć nam o swojej inwestycji</h2><p>Nasz inżynier oddzwoni w ciągu jednego dnia roboczego.</p>',
    ],

    'services' => ['Usługi', '<p>Pięć zespołów pod jednym dachem. Zaczynamy od tego, czego Państwo potrzebują, i od pierwszego dnia kierujemy do pracy właściwych ludzi.</p>'],

    'kinds' => [
        'design' => ['Projekty i pozwolenia', 'Inwentaryzacje, projekty architektoniczne i konstrukcyjne oraz pozwolenia na budowę, przygotowane przez naszych inżynierów.'],
        'construction' => ['Nowe budynki', 'Domy, szkoły i budynki usługowe do pięciu kondygnacji, w stałej cenie i terminie.'],
        'renovation' => ['Remonty i wykończenia', 'Biura, sklepy i mieszkania remontowane tak, by mogli Państwo dalej pracować lub mieszkać obok.'],
        'engineering' => ['Instalacje budowlane', 'Ogrzewanie, wentylacja, instalacje wodno-kanalizacyjne i elektryczne: projekt, montaż i serwis.'],
        'survey' => ['Ekspertyzy i przeglądy', 'Stan techniczny budynku przed zakupem, przebudową lub rozbudową, w pisemnym raporcie.'],
    ],

    'about' => ['O nas', '<p>:founder i :partner założyli :brand w :founded roku: inżynier konstruktor i budowlaniec, którzy mieli dość projektów niemożliwych do zbudowania i budynków niezgodnych z projektem.</p><p>Dziś czterdzieści osób projektuje i buduje pod jednym dachem. Każda inwestycja ma jednego kierownika, który odbiera telefon, cenę ustaloną przed rozpoczęciem prac i cotygodniowy raport ze zdjęciami.</p>'],

    'contacts' => ['Kontakt', '<p>:address<br>:phone<br>:email</p>'],

    'departments' => [
        'management' => 'Zarząd',
        'engineers' => 'Inżynierowie i kierownicy budów',
    ],

    'people' => [
        'founder' => ['Prezes zarządu, inżynier konstruktor', 'Dwadzieścia lat domów, szkół i mostów.', '<p>:founder_first założyła firmę i do dziś sprawdza każde obliczenie konstrukcyjne, zanim opuści biuro. Prowadzi zajęcia z konstrukcji drewnianych na politechnice.</p>'],
        'director' => ['Dyrektor ds. budowy', 'Przekazał inwestorom ponad sto budynków.', '<p>:partner_first prowadzi budowy. Zaczynał jako cieśla i zna od podszewki każdą branżę na budowie.</p>'],
        'architect' => ['Główna architektka', 'Światło, drewno i budynki, które dobrze się starzeją.'],
        'engineer' => ['Inżynier ds. instalacji', 'Pompy ciepła, wentylacja i niskie rachunki za energię.'],
        'site' => ['Kierownik budowy', 'Dba o to, by budowa była bezpieczna, uporządkowana i na czas.'],
        'estimator' => ['Kosztorysantka', 'Zamienia rysunki w ceny, na których można polegać.'],
    ],

    'projects' => [
        'library' => ['Rozbudowa biblioteki', 'Drewniana czytelnia dobudowana do biblioteki z lat 60., ze szklaną ścianą od strony parku.', ['Nowa czytelnia od strony parku', 'Wnętrze czytelni', 'Montaż drewnianej konstrukcji']],
        'house' => ['Drewniany dom rodzinny', 'Dwukondygnacyjny dom dla pięcioosobowej rodziny, zbudowany w siedem miesięcy.', ['Dom od strony ogrodu', 'Salon pod dachem', 'Konstrukcja w rusztowaniach']],
        'school' => ['Szkolna hala sportowa', 'Nowy dach, podłoga i wentylacja szkolnej hali sportowej, wykonane w jedne wakacje.', ['Wyremontowana hala od strony boiska', 'Nowa podłoga i okna', 'Dach w trakcie remontu']],
        'workshop' => ['Warsztat i biura', 'Warsztat doświetlony przez dach szedowy i trzykondygnacyjny budynek biurowy.', ['Warsztat i budynek biurowy', 'Wnętrze warsztatu', 'Budynek biurowy w budowie']],
    ],

    'news' => [
        'library' => ['Rozbudowana biblioteka otwarta', 'Nowa czytelnia przyjęła czytelników w terminie i w budżecie.', '<p>Po jedenastu miesiącach prac biblioteka ma nową czytelnię na czterdzieści miejsc ze szklaną ścianą od strony parku. Przez cały czas czytelnicy korzystali ze starego budynku.</p>'],
        'heat-pumps' => ['Pompa ciepła: co sprawdzić przed zmianą ogrzewania', 'Izolacja, grzejniki i przyłącze elektryczne decydują o tym, czy pompa ciepła się opłaci.', '<p>Pompa ciepła najlepiej działa w dobrze ocieplonym domu z dużymi grzejnikami lub ogrzewaniem podłogowym. Przed zakupem warto zlecić obliczenie strat ciepła: wykonujemy je w ramach ekspertyzy budynku.</p>'],
        'safety' => ['Rok bez wypadku przy pracy', 'Na naszych budowach minęło 365 dni bez wypadku, po którym ktokolwiek musiał przejść na zwolnienie.', '<p>Codzienne odprawy, porządek na budowie i prawo każdego, kto widzi zagrożenie, do wstrzymania prac: to cały sekret. Dziękujemy wszystkim brygadom.</p>'],
        'apprentices' => ['Praktyki dla cieśli i elektryków', 'Cztery miejsca na kolejny rok szkolny, płatne od pierwszego dnia.', '<p>Przyjmujemy czterech uczniów: dwóch cieśli i dwóch elektryków. Pracują na naszych budowach pod okiem opiekuna, a raz w tygodniu uczą się w szkole branżowej.</p>'],
    ],

    'office' => ':brand, :district',
    'hours' => 'Od poniedziałku do piątku, 8.00–17.00',

    'form' => [
        'name' => 'Zapytanie o wycenę',
        'button' => 'Zamów wycenę',
        'success' => 'Dziękujemy. Nasz inżynier oddzwoni w ciągu jednego dnia roboczego.',
        'fields' => [
            'name' => 'Imię i nazwisko',
            'phone' => 'Telefon',
            'email' => 'E-mail',
            'service' => 'Usługa',
            'area' => 'Powierzchnia, m²',
            'message' => 'W skrócie: co Państwo planują?',
            'consent' => 'Wyrażam zgodę na wykorzystanie moich danych w celu odpowiedzi na to zapytanie',
        ],
    ],

    'faq' => [
        'name' => 'Ceny i sposób pracy',
        'code' => 'jak-pracujemy',
        'questions' => [
            ['Czy wizyta na miejscu jest bezpłatna?', 'Tak. Inżynier przyjeżdża na miejsce, wykonuje pomiary i wysłuchuje Państwa potrzeb; pisemną wycenę otrzymają Państwo w ciągu tygodnia.'],
            ['Ile kosztuje projekt?', 'Projekt domu kosztuje od :fee_design. Ekspertyza budynku z pisemnym raportem kosztuje :fee_survey.'],
            ['Czy cena jest stała?', 'Tak. Cena w umowie zmienia się tylko wtedy, gdy zmieniają Państwo zakres prac, a każdą zmianę uzgadniamy na piśmie przed jej wykonaniem.'],
            ['Czy udzielają Państwo gwarancji?', 'Pięć lat na konstrukcję i dwa lata na wykończenie i instalacje, na piśmie.'],
        ],
    ],

    'reviews' => [
        [':name, dyrektorka biblioteki publicznej', 'Biblioteka przez cały czas była otwarta, a czytelnia była gotowa w obiecanym tygodniu.'],
        [':name, właściciel stolarni meblowej', 'Jeden kierownik od projektu, pozwoleń i budowy. Nigdy nie musieliśmy nikogo ponaglać.'],
        [':name z rodziną', 'Nasz dom był gotowy po siedmiu miesiącach, w cenie z umowy.'],
    ],

    'legal' => [
        'polityka-prywatnosci' => ['Polityka prywatności', '<p><strong>Przykładowy tekst na potrzeby strony demonstracyjnej, a nie porada prawna.</strong> Politykę prywatności dla własnej firmy warto przygotować z prawnikiem.</p><h2>Administrator danych</h2><p>Administratorem Państwa danych osobowych jest :brand, :address, tel. :phone. W sprawach dotyczących danych osobowych prosimy o kontakt pod adresem :email.</p><h2>Jakie dane i w jakim celu</h2><p>Wysyłając zapytanie o wycenę, przekazują nam Państwo imię i nazwisko, numer telefonu, adres e-mail oraz opis planowanej inwestycji. Przetwarzamy je wyłącznie po to, by odpowiedzieć na zapytanie i przygotować wycenę, czyli podjąć działania przed zawarciem umowy (art. 6 ust. 1 lit. b RODO). Przechowujemy je tak długo, jak jest to potrzebne, a następnie usuwamy, chyba że przepisy nakazują dłuższe przechowywanie.</p><h2>Państwa prawa</h2><p>Mają Państwo prawo dostępu do swoich danych, ich sprostowania, usunięcia, ograniczenia przetwarzania i przenoszenia, a także prawo wniesienia sprzeciwu. Przysługuje Państwu również prawo wniesienia skargi do Prezesa Urzędu Ochrony Danych Osobowych.</p><h2>Mapy</h2><p>Mapy na tej stronie są pobierane z serwisu OpenStreetMap, gdy przewiną Państwo stronę do miejsca, w którym się znajdują. Serwery OpenStreetMap otrzymują wtedy Państwa adres IP.</p><h2>Pliki cookies</h2><p>Ta strona używa wyłącznie plików cookies niezbędnych do jej działania.</p>'],
    ],
];

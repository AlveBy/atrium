<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => 'Formularze, które odwiedzający wypełniają w witrynie, i to, co wysyłają.',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'Formularze witryny: ich pola, adresy, na które wysyłane są zgłoszenia, i moduł, do którego mogą zapisywać.',
            'about' => 'Formularz tworzy się tutaj raz i umieszcza na dowolnej stronie po jego kodzie. To, co wysyłają przez niego odwiedzający, jest przechowywane w „Zgłoszenia” i wysyłane na adresy z pola „Wysyłaj zgłoszenia na”. Z opcją „Zapisuj także do modułu” każde zgłoszenie staje się też nieopublikowanym rekordem tego modułu.',
            'steps' => [
                'Naciśnij „Dodaj element” i nadaj formularzowi nazwę i kod, na przykład contact.',
                'Dodaj pola w „Pola”: wybierz typ, a potem ustaw etykietę i to, czy pole jest wymagane.',
                'Wypełnij „Wysyłaj zgłoszenia na” adresami, które mają dostawać każde zgłoszenie.',
                'Umieść formularz na stronie: przez „Wstaw formularz lub fragment” w edytorze tekstu albo fragmentem kodu z „Na stronie”.',
            ],
            'empty' => 'Tutaj pojawią się utworzone formularze. Formularz jest widoczny w witrynie, gdy zostanie umieszczony na stronie.',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => 'To, co odwiedzający wysłali przez formularze witryny, od najnowszych. Tylko do odczytu.',
            'about' => 'Zgłoszenie zachowuje pola z etykietami takimi, jakie były w chwili wysłania, stronę, z której przyszło, język, adres IP i przeglądarkę. Gdy formularz zapisuje do modułu, „Rekord” wskazuje utworzony rekord albo wyjaśnia, dlaczego go nie ma.',
            'steps' => [
                'Otwórz zgłoszenie, aby przeczytać wszystko, co zostało wysłane.',
                'Wyszukaj po nazwie formularza, aby zobaczyć zgłoszenia jednego formularza.',
                'Aby dostawać zgłoszenia e-mailem, wypełnij w formularzu „Wysyłaj zgłoszenia na”.',
            ],
            'empty' => 'Zgłoszenia pojawiają się tutaj, gdy odwiedzający wyślą formularz w witrynie.',
            'related' => ['forms'],
        ],
    ],
];

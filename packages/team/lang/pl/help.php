<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the team's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/team',

    'groups' => [
        'team' => 'Osoby z organizacji, pogrupowane w działy, każda ze stroną w witrynie.',
    ],

    'pages' => [
        'team_members' => [
            'summary' => 'Osoby z organizacji: zdjęcie, stanowisko, biografia i kontakty, każda ze stroną w witrynie.',
            'about' => 'Osoba należy do działu, a jej kod tworzy adres jej strony. Strona zespołu w witrynie wyświetla aktywne osoby pod ich działami, w kolejności „Sortowanie”. Imiona, stanowiska i teksty pisze się w każdym języku treści.',
            'steps' => [
                'Najpierw dodaj działy, jeśli osoby są pogrupowane.',
                'Naciśnij „Dodaj osobę” i wypełnij imię i nazwisko, stanowisko i dział.',
                'Prześlij zdjęcie, napisz krótki opis i biografię oraz dodaj e-mail lub telefon.',
                'Ustaw „Sortowanie”, aby uporządkować osoby w obrębie działu.',
            ],
            'empty' => 'Dodane osoby pojawiają się tutaj i na stronie zespołu w witrynie. Jeśli je grupujesz, zacznij od działów.',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'Działy, które grupują osoby z zespołu w witrynie, w ustalonej przez Ciebie kolejności.',
            'about' => 'Na stronie zespołu w witrynie osoby są wyświetlane pod nazwą swojego działu, a działy następują w kolejności „Sortowanie”. Osoby bez działu są na końcu.',
            'steps' => [
                'Naciśnij „Dodaj dział” i nadaj mu nazwę.',
                'Ustaw „Sortowanie”, aby umieścić go wśród innych: im mniejsza liczba, tym wyżej.',
                'Otwórz „Zespół” i wybierz dział każdej osoby.',
            ],
            'empty' => 'Tutaj pojawią się dodane działy. Bez nich zespół jest jedną listą.',
            'related' => ['team_members'],
        ],
    ],
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the notifications' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/notifications',

    'groups' => [
        'notifications' => 'Wiadomości do Telegrama, Slacka i WhatsAppa, gdy coś dzieje się na stronie.',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'Dokąd trafiają wiadomości: bot Telegrama, kanał Slacka lub numer WhatsApp, z tokenem i odbiorcami.',
            'about' => 'Kanał to jedno konto komunikatora tej strony oraz czaty, kanały lub numery, do których pisze. Token jest przechowywany zaszyfrowany i nie jest już pokazywany. Kanał sam niczego nie wysyła; to reguła decyduje, jakie zdarzenia do niego trafiają.',
            'steps' => [
                'Kliknij „Dodaj kanał”, wybierz komunikator i wklej otrzymany w nim token.',
                'Wpisz odbiorców, po jednym w wierszu, i zapisz.',
                'Otwórz kanał i kliknij „Wyślij wiadomość testową”, aby sprawdzić, czy dociera.',
            ],
            'empty' => 'Kanały pojawią się tutaj, gdy dodasz bota Telegrama, kanał Slacka lub numer WhatsApp.',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'Jakie zdarzenia wysyłać i do których kanałów: nowe zgłoszenia z formularzy, zamówienia, incydenty monitoringu, nieudane wymiany.',
            'about' => 'Reguła czeka na wybrane zdarzenia i wysyła każde do swoich kanałów z odnośnikiem do rekordu. Działa z uprawnieniami swojego autora, więc zdarzenie modułu, którego autor nie może zobaczyć, nie jest wysyłane. Każda wysyłka to wiersz w dzienniku integracji, gdzie widać też przyczynę błędu.',
            'steps' => [
                'Najpierw dodaj kanał, potem kliknij „Dodaj regułę”.',
                'Wybierz zdarzenia i kanały, a następnie zapisz.',
                'Zostaw tekst wiadomości pusty, aby wysyłać wszystkie wartości zdarzenia, albo napisz własny z wartościami takimi jak {fields.email}.',
            ],
            'empty' => 'Reguły pojawią się tutaj, gdy wybierzesz, które zdarzenia trafiają do których kanałów.',
            'related' => ['notification_channels', 'integration_logs'],
        ],
        'notifications' => [
            'summary' => 'Twoje konta Telegram i Slack, powiązane, aby można było odpowiadać na czat witryny z komunikatora.',
            'about' => 'Gdy wiadomość z czatu trafia do Telegrama lub Slacka, odpowiedź na nią w komunikatorze trafia do odwiedzającego w Twoim imieniu, jeśli Twoje konto jest tu powiązane. Czat nadal sprawdza, czy możesz odpowiadać na czaty tej witryny. Odłączenie konta zatrzymuje to od razu.',
            'steps' => [
                'Kliknij „Pobierz kod”.',
                'W ciągu kilku minut wyślij wiersz z kodem do bota witryny w Telegramie albo do jej aplikacji w Slacku.',
                'Odpowiedz w komunikatorze na następną wiadomość bota z czatu: odwiedzający zobaczy Twoją odpowiedź.',
            ],
            'empty' => 'Twoje konta pojawią się tutaj, gdy wyślesz kod do bota.',
            'related' => ['notification_channels', 'notification_rules'],
        ],
    ],
];

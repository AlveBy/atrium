<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the social sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/social-login',

    'pages' => [
        'social' => [
            'summary' => 'Logowanie przez Google, Yandex, Apple, Telegram i inne serwisy, do panelu i konta osobistego.',
            'about' => '„Dostawcy” wyświetla serwisy i pozwala skonfigurować każdy z nich oraz włączyć jego przycisk. „Połączone konta” pokazuje serwisy połączone z Twoim własnym kontem. W ten sposób nikt nie zostaje zarejestrowany w panelu: konto społecznościowe loguje tylko istniejącego, aktywnego administratora.',
            'steps' => [
                'W „Dostawcy” kliknij „Skonfiguruj” przy serwisie i skopiuj jego „Adresy przekierowania” do aplikacji, którą tam rejestrujesz.',
                'Wklej „Client ID” i „Client secret” otrzymane od serwisu.',
                'Zaznacz, gdzie ma się pojawić przycisk, w panelu administratora lub na koncie osobistym, i zapisz.',
                'Administratorzy łączą swoje konta w „Połączone konta”, co jest wymagane dla Microsoft, Entra ID, VK ID i Telegram.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];

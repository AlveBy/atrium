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
        'team' => 'Tashkilot xodimlari boʻlimlar boʻyicha, har birining saytda oʻz sahifasi bor.',
    ],

    'pages' => [
        'team_members' => [
            'summary' => 'Tashkilot xodimlari: foto, lavozim, tarjimai hol va kontaktlar, har birining saytda oʻz sahifasi bor.',
            'about' => 'Xodim boʻlimga tegishli, uning kodi esa sahifasining manziliga aylanadi. Saytdagi jamoa sahifasi faol xodimlarni boʻlimlari boʻyicha «Saralash» maydoni tartibida koʻrsatadi. Ismlar, lavozimlar va matnlar har bir kontent tilida yoziladi.',
            'steps' => [
                'Agar xodimlar boʻlimlarga boʻlingan boʻlsa, avval boʻlimlarni qoʻshing.',
                '«Xodim qoʻshish»ni bosing va ism, lavozim va boʻlimni toʻldiring.',
                'Foto yuklang, «Qisqacha» va «Tarjimai hol»ni yozing, pochta yoki telefon qoʻshing.',
                'Boʻlim ichida xodimlarni tartiblash uchun «Saralash»ni belgilang.',
            ],
            'empty' => 'Siz qoʻshgan xodimlar shu yerda va saytning jamoa sahifasida koʻrinadi. Ularni guruhlasangiz, boʻlimlardan boshlang.',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'Saytda jamoa xodimlarini guruhlaydigan boʻlimlar, siz belgilagan tartibda.',
            'about' => 'Saytning jamoa sahifasida xodimlar oʻz boʻlimi nomi ostida turadi, boʻlimlar esa «Saralash» maydoni tartibida keladi. Boʻlimi yoʻq xodimlar oxirida koʻrsatiladi.',
            'steps' => [
                '«Boʻlim qoʻshish»ni bosing va unga nom bering.',
                'Uni boshqalar orasiga joylash uchun «Saralash»ni belgilang: raqam qancha kichik boʻlsa, boʻlim shuncha yuqorida turadi.',
                '«Jamoa»ni oching va har bir xodimning boʻlimini tanlang.',
            ],
            'empty' => 'Siz qoʻshgan boʻlimlar shu yerda koʻrinadi. Ularsiz jamoa bitta roʻyxat boʻlib koʻrsatiladi.',
            'related' => ['team_members'],
        ],
    ],
];

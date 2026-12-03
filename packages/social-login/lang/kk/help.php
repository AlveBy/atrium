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
            'summary' => 'Google, Yandex, Apple, Telegram және басқа сервистер арқылы панельге және жеке кабинетке кіру.',
            'about' => '«Провайдерлер» сервистерді тізіп, әрқайсысын баптауға және оның батырмасын қосуға мүмкіндік береді. «Байланыстырылған аккаунттар» өз аккаунтыңызға байланыстырылған сервистерді көрсетеді. Панельде бұлай ешкім тіркелмейді: әлеуметтік аккаунт арқылы тек бар, белсенді әкімші ғана кіреді.',
            'steps' => [
                '«Провайдерлер» бөлімінде сервис жанындағы «Баптау» батырмасын басып, оның «Қайта бағыттау мекенжайлары» мәнін сол жерде тіркейтін қолданбаңызға көшіріңіз.',
                'Сервис берген Client ID мен Client secret мәндерін қойыңыз.',
                'Батырма қайда шығатынын — «Әкімші панелі» не «Жеке кабинет» — белгілеп, сақтаңыз.',
                'Әкімшілер өз аккаунттарын «Байланыстырылған аккаунттар» бөлімінде байланыстырады; бұл Microsoft, Entra ID, VK ID және Telegram үшін қажет.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];

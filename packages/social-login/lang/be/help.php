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
            'summary' => 'Уваход праз Google, Yandex, Apple, Telegram і іншыя сэрвісы — у панэль і ў асабісты кабінет.',
            'about' => '«Правайдары» пералічвае сэрвісы і дазваляе наладзіць кожны і ўключыць яго кнопку. «Прывязаныя акаўнты» паказвае сэрвісы, прывязаныя да вашага ўласнага акаўнта. Так у панэлі ніхто не рэгіструецца: праз сацыяльны акаўнт уваходзіць толькі ўжо існуючы актыўны адміністратар.',
            'steps' => [
                'У «Правайдарах» націсніце «Наладзіць» каля сэрвісу і перанясіце «Адрасы перанакіравання» ў праграму, якую вы там рэгіструеце.',
                'Устаўце Client ID і Client secret, якія выдаў сэрвіс.',
                'Адзначце, дзе паказваць кнопку — у «Панэль адміністратара» або ў «Асабісты кабінет», — і захавайце.',
                'Адміністратары прывязваюць свае акаўнты ў «Прывязаных акаўнтах»; гэта патрэбна для Microsoft, Entra ID, VK ID і Telegram.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];

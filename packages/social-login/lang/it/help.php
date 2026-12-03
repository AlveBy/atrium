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
            'summary' => 'Accesso con Google, Yandex, Apple, Telegram e altri servizi, al pannello e all’area personale.',
            'about' => '«Provider» elenca i servizi e permette di configurarli e di attivare il loro pulsante. «Account collegati» mostra i servizi collegati al tuo account. Nessuno viene registrato nel pannello in questo modo: un account social fa accedere solo un amministratore esistente e attivo.',
            'steps' => [
                'In «Provider», clicca «Configura» accanto a un servizio e copia i suoi «URL di reindirizzamento» nell’app che registri lì.',
                'Incolla il «Client ID» e il «Client secret» che ti ha dato il servizio.',
                'Spunta dove deve comparire il pulsante, nel pannello di amministrazione o nell’area personale, e salva.',
                'Gli amministratori collegano i loro account in «Account collegati», cosa necessaria per Microsoft, Entra ID, VK ID e Telegram.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];

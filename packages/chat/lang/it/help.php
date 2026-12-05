<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the chat's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/chat',

    'pages' => [
        'chat' => [
            'summary' => 'Conversazioni con i visitatori di questo sito, dal pulsante della chat sulle sue pagine.',
            'about' => 'Un visitatore scrive da una qualsiasi pagina del sito e la conversazione attende qui una persona. Finché questa schermata resta aperta in una scheda, il sito mostra che qualcuno è online. Le conversazioni sono conservate nel database del sito e vengono eliminate dopo il numero di giorni indicato nelle impostazioni del modulo.',
            'steps' => [
                'Attiva la chat per questo sito nelle impostazioni del modulo, in Moduli.',
                'Tieni aperta questa schermata e fai clic su “Attiva suono e notifiche” per sapere delle nuove conversazioni.',
                'Apri una conversazione in attesa, fai clic su “Prendi in carico” e rispondi.',
            ],
            'empty' => 'Le conversazioni compaiono qui non appena un visitatore scrive nella chat del sito.',
            'related' => ['modules', 'roles'],
        ],
    ],
];

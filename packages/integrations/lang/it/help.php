<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => 'Ogni scambio con 1C, Bitrix24 e altri sistemi: cosa è stato fatto, come è finito e perché è fallito.',
            'about' => 'Ogni tentativo di un connettore è una riga. Una chiamata fallita viene ripetuta, cinque tentativi in tutto, e quando anche l’ultimo fallisce gli amministratori ricevono un’e-mail. Le righe più vecchie dei giorni impostati nelle impostazioni del modulo vengono eliminate ogni notte.',
            'steps' => [
                'Filtra per «Integrazione» per vedere un solo connettore, o per «Esito» per trovare i fallimenti.',
                'Apri una riga per leggere l’intero messaggio e l’errore.',
                'Imposta le «E-mail di avviso» e per quanto tempo conservare il registro nelle impostazioni di «Integrazioni», in «Moduli».',
            ],
            'empty' => 'Le righe compaiono qui quando un connettore, come Bitrix24 o 1C, scambia dati con un altro sistema.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];

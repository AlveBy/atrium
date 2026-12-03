<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => 'Ogni scambio in cui 1C ha inviato il suo catalogo al sito: cosa è arrivato, cosa è stato aggiornato, cosa è fallito.',
            'about' => '1C invia sezioni, prodotti, prezzi e giacenze tramite lo scambio CommerceML, e questi finiscono nel catalogo. I prodotti vengono abbinati tramite il loro identificativo 1C, quindi lo scambio successivo li aggiorna invece di aggiungere copie. Eliminare un’esecuzione non cambia nient’altro sul sito.',
            'steps' => [
                'Apri «Moduli», premi «Impostazioni» accanto a 1C e imposta il «Login» e la «Password» dello scambio.',
                'In 1C, indica l’indirizzo di scambio mostrato lì con lo stesso login e la stessa password, e avvia l’esportazione del catalogo.',
                'Apri un’esecuzione per vedere tutti i suoi numeri e le prime righe degli errori.',
            ],
            'empty' => 'Le esecuzioni compaiono qui quando 1C invia il suo catalogo al sito. Configura prima lo scambio in 1C.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];

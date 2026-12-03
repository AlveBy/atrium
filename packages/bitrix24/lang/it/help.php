<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'Come ogni modulo arriva in Bitrix24: come lead o come trattativa, e quale campo va dove.',
            'about' => 'Una volta impostato il webhook nelle impostazioni del modulo Bitrix24, ogni modulo del sito arriva in Bitrix24 come lead, con i campi sistemati in base al tipo. Una riga qui cambia questo per un singolo modulo: inviarlo come trattativa con un contatto, sistemare i campi a mano o non inviarlo a Bitrix24. Ogni invio è una riga del registro degli scambi.',
            'steps' => [
                'Apri «Moduli», premi «Impostazioni» accanto a Bitrix24, incolla il «Webhook in entrata» e premi «Verifica la connessione».',
                'Premi «Aggiungi elemento» e scegli il «Modulo».',
                'Scegli «Invia come» e, se le impostazioni predefinite non vanno bene, scrivi in «Campi» righe come phone = PHONE.',
                'Invia il modulo sul sito e trova la sua riga nel «Registro degli scambi».',
            ],
            'empty' => 'Senza righe qui, ogni modulo arriva in Bitrix24 come lead una volta impostato il webhook. Aggiungi una riga per inviare un modulo in modo diverso.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];

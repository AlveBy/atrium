<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the theme's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/themes',

    'pages' => [
        'designs' => [
            'summary' => 'Temi che cambiano l’aspetto del sito, e template di sito che vi aggiungono contenuti pronti.',
            'about' => 'Un tema imposta l’aspetto del sito scelto nell’intestazione. Un template di sito aggiunge pagine, menu, moduli e record di altri moduli, insieme al tema con cui viene fornito. Niente di ciò che il sito ha già viene sovrascritto, e ogni installazione si può annullare. Solo i superadmin aprono questa schermata.',
            'steps' => [
                'Scegli il sito nell’intestazione: tutto qui riguarda quel sito.',
                'Premi «Anteprima e installazione» su un tema o un template per vedere cosa cambierebbe.',
                'Premi «Installa», poi guarda il sito.',
                'Per tornare indietro, premi «Annulla» accanto all’elemento in «Installati su questo sito».',
            ],
            'empty' => 'Ciò che installi da qui viene elencato in «Installati su questo sito», ognuno con «Annulla».',
            'related' => ['pages', 'menus'],
        ],
    ],
];

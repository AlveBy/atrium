<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the stores' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/stores',

    'pages' => [
        'stores' => [
            'summary' => 'I tuoi negozi e uffici: indirizzo, telefoni, e-mail e un punto sulla mappa.',
            'about' => 'Ogni negozio ha una pagina propria sul sito, con indirizzo, telefoni e mappa. Con il catalogo installato, un prodotto indica i negozi dove si può acquistare nel suo campo «Dove acquistare».',
            'steps' => [
                'Aggiungi un negozio: nome, indirizzo e telefoni.',
                'Segna il punto nel campo «Sulla mappa».',
                'Apri un prodotto nel catalogo e scegli questo negozio in «Dove acquistare».',
            ],
            'empty' => 'I negozi che aggiungi compaiono qui, ognuno con la sua pagina sul sito.',
            'related' => ['catalog_products'],
        ],
    ],
];

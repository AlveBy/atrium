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
            'summary' => 'Twoje sklepy i biura: adres, telefony, e-mail i punkt na mapie.',
            'about' => 'Każdy sklep ma w witrynie własną stronę z adresem, telefonami i mapą. Gdy zainstalowany jest katalog, produkt wskazuje w polu „Gdzie kupić” sklepy, w których można go kupić.',
            'steps' => [
                'Dodaj sklep: jego nazwę, adres i telefony.',
                'Zaznacz miejsce w polu „Na mapie”.',
                'Otwórz produkt w katalogu i wybierz ten sklep w „Gdzie kupić”.',
            ],
            'empty' => 'Tutaj pojawią się dodane sklepy, każdy z własną stroną w witrynie.',
            'related' => ['catalog_products'],
        ],
    ],
];

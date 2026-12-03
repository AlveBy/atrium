<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the stores' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/stores',

    'pages' => [
        'stores' => [
            'summary' => 'Your shops and offices: address, phones, e-mail and a point on the map.',
            'about' => 'Each store has a page of its own on the site, with its address, phones and map. With the catalog installed, a product names the stores where it can be bought in its Where to buy field.',
            'steps' => [
                'Add a store: its name, address and phones.',
                'Mark the place in the On the map field.',
                'Open a product in the catalog and choose this store in Where to buy.',
            ],
            'empty' => 'Stores you add appear here, each with its own page on the site.',
            'related' => ['catalog_products'],
        ],
    ],
];

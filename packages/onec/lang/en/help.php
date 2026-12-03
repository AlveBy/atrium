<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the 1C exchange's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/1c',

    'pages' => [
        'onec_runs' => [
            'summary' => 'Every exchange in which 1C sent its catalogue to the site: what came, what was updated, what failed.',
            'about' => '1C sends sections, products, prices and stock by the CommerceML exchange, and they go into the catalogue. Products are matched by their 1C identifier, so the next exchange updates them instead of adding copies. Deleting a run changes nothing else on the site.',
            'steps' => [
                'Open Modules, press Settings at 1C and set the Login and the Password of the exchange.',
                'In 1C, give the exchange address shown there with the same login and password, and run the catalogue export.',
                'Open a run to see all its numbers and the first lines of the errors.',
            ],
            'empty' => 'Runs appear here when 1C sends its catalogue to the site. Set up the exchange in 1C first.',
            'related' => ['catalog_products', 'catalog_sections', 'integration_logs', 'modules'],
        ],
    ],
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the theme's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/themes',

    'pages' => [
        'designs' => [
            'summary' => 'Themes that change how the site looks, and site templates that add ready content to it.',
            'about' => 'A theme sets the look of the site chosen in the header. A site template adds pages, menus, forms and records of other modules, with the theme it comes with. Nothing the site already has is overwritten, and every install can be undone. Only superadmins open this screen.',
            'steps' => [
                'Choose the site in the header: everything here is about that site.',
                'Press Preview and install on a theme or a template to see what it would change.',
                'Press Install, then look at the site.',
                'To take it back, press Undo next to it under Installed on this site.',
            ],
            'empty' => 'What you install from here is listed under Installed on this site, each with Undo.',
            'related' => ['pages', 'menus'],
        ],
    ],
];

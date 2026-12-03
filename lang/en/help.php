<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the application's own pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules',

    'pages' => [
        'articles' => [
            'summary' => 'Articles of the site, each with a name, an address, a preview text and a detail text.',
            'about' => 'An article has a name, a code that makes its address, a preview text and a detail text, in each content language. Articles is the example module of this application, made with one command: the guide shows how to make a module of your own like it.',
            'steps' => [
                'Press Add item and write the name; the code is made from it.',
                'Write the preview text and the detail text, then save.',
                'Switch the language above the form to write the article in another language.',
            ],
            'empty' => 'Articles you add appear here.',
        ],
    ],
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the shared snippets' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/blocks',

    'pages' => [
        'blocks' => [
            'summary' => 'One text written once, such as a phone, an address or a banner, and shown wherever it is inserted.',
            'about' => 'Edit a snippet here and it changes everywhere it is shown, at once. A template shows a snippet by its code; in a text, the editor\'s + button inserts it by name. These are not the blocks of the page editor, which are the parts a page is built from: a snippet is one text that many pages share. A snippet that is not active shows nothing, and each site has its own snippets.',
            'steps' => [
                'Add a snippet: a name, a short code in Latin letters, such as phone, and the text.',
                'In the visual editor of any text, press +, choose Shared snippet and pick it.',
                'Later, edit the snippet here: every place that shows it changes.',
            ],
            'empty' => 'Snippets you add appear here, ready to be inserted into texts and templates.',
            'related' => ['pages'],
        ],
    ],
];

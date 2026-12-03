<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the news' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/news',

    'pages' => [
        'news' => [
            'summary' => 'The news of this site, newest first, with a page for each item and an RSS feed.',
            'about' => 'Every site has its own news, written in its content languages. The Active from date is the date of the news item: the site lists news by it, and an item dated in the future waits for that date. The Calendar view shows the news by day.',
            'steps' => [
                'Add a news item: a name and the Active from date.',
                'Write a short preview text for the list and the detail text for its page.',
                'Switch the language over the form to write the item in another language.',
            ],
            'empty' => 'News items you add appear here, the newest at the top.',
        ],
    ],
];

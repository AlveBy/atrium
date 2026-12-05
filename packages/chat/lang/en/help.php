<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the chat's page (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/chat',

    'pages' => [
        'chat' => [
            'summary' => 'Conversations with visitors of this site, from the chat button on its pages.',
            'about' => 'A visitor writes from any page of the site, and the conversation waits here for a person. While this screen is open in a tab, the site shows that someone is online. The conversations are kept in the site’s own database and deleted after the number of days set in the module’s settings.',
            'steps' => [
                'Switch the chat on in the module’s settings under Modules, for this site.',
                'Keep this screen open, and click «Turn on sound and notifications» to hear about new conversations.',
                'Open a waiting conversation, click «Take» and answer.',
            ],
            'empty' => 'Conversations appear here as soon as a visitor writes in the chat on the site.',
            'related' => ['modules', 'roles'],
        ],
    ],
];

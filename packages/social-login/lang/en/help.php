<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the social sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/social-login',

    'pages' => [
        'social' => [
            'summary' => 'Sign-in with Google, Yandex, Apple, Telegram and other services, to the panel and the personal account.',
            'about' => 'Providers lists the services and lets you set each one up and switch its button on. Linked accounts shows the services linked to your own account. Nobody is registered in the panel this way: a social account signs in only an existing, active administrator.',
            'steps' => [
                'In Providers, click Set up next to a service and copy its Redirect URLs into the app you register there.',
                'Paste the Client ID and the Client secret the service gave you.',
                'Tick where the button should appear, the admin panel or the personal account, and save.',
                'Administrators link their accounts in Linked accounts, which is needed for Microsoft, Entra ID, VK ID and Telegram.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];

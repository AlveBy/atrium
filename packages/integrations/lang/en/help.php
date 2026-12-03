<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => 'Every exchange with 1C, Bitrix24 and other systems: what was done, how it ended, and why it failed.',
            'about' => 'Each attempt of a connector is a line. A failed call is tried again, five attempts in all, and when the last attempt fails the administrators get a letter. Lines older than the days set in the module\'s settings are deleted every night.',
            'steps' => [
                'Filter by Integration to see one connector, or by Result to find the failures.',
                'Open a line to read the whole message and the error.',
                'Set the Alert e-mails and how long the log is kept in the settings of Integrations, under Modules.',
            ],
            'empty' => 'Lines appear here when a connector, such as Bitrix24 or 1C, exchanges data with another system.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];

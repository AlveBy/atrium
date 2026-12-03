<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Notifications
|--------------------------------------------------------------------------
|
| Defaults for alveby/atrium-notifications. Channels and rules are set up in
| the admin (Notifications → Channels, Rules); this file only says how the
| messages leave.
|
*/

return [
    // Empty: a message is sent right after the page has been answered, so a
    // visitor never waits for Telegram and no queue worker is needed (shared
    // hosting). A queue connection name (database, redis): messages go to
    // that queue and are tried again when a messenger is down.
    'queue' => env('ATRIUM_NOTIFICATIONS_QUEUE'),

    // A value is cut to this many characters, and a message keeps this many
    // lines: a long form does not become a wall of text.
    'value_length' => 500,
    'lines' => 30,

    // Seconds to wait for a messenger's answer.
    'timeout' => 10,
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Database;

use Atrium\Admin\Modules\DemoSeeder;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Support\Sites;

/**
 * The chat is off on a new site; the demo turns it on for the current site
 * (the default one when installing), so the demo shows the chat button.
 */
final class ChatDemoSeeder extends DemoSeeder
{
    public function __construct(
        private readonly Settings $settings,
        private readonly Sites $sites,
    ) {}

    public function run(): bool
    {
        $site = $this->sites->current();

        // Somebody saved the chat of this site already, on or off: theirs.
        if ($this->settings->stored('chat', (int) $site->id) !== []) {
            return false;
        }

        $this->settings->save('chat', ['enabled' => true], $site);

        return true;
    }
}

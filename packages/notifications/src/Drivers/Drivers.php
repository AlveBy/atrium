<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Drivers;

use Atrium\Admin\Hooks\Hooks;

/**
 * The messengers a channel can use: `atrium.notifications.drivers`, by key,
 * each a Driver class name or object.
 */
final class Drivers
{
    public const REGISTRY = 'atrium.notifications.drivers';

    public function __construct(private readonly Hooks $hooks) {}

    /**
     * @return array<string,Driver>
     */
    public function all(): array
    {
        $drivers = [];

        foreach ($this->hooks->registered(self::REGISTRY) as $key => $driver) {
            $driver = is_string($driver) ? app($driver) : $driver;

            if ($driver instanceof Driver) {
                $drivers[$key] = $driver;
            }
        }

        return $drivers;
    }

    public function find(?string $key): ?Driver
    {
        return $this->all()[$key ?? ''] ?? null;
    }
}

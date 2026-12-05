<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications;

use Atrium\Admin\Models\AdminUser;
use Atrium\Notifications\Models\Identity;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Str;

/**
 * Who is who in a messenger: an administrator takes a one-time code in the
 * panel and sends "/link CODE" to the bot.
 */
final class Links
{
    /** A code works once, for this long. */
    public const MINUTES = 10;

    public function __construct(private readonly Cache $cache) {}

    public function code(AdminUser $admin): string
    {
        $code = Str::upper(Str::random(8));
        $this->cache->put(self::key($code), $admin->id, now()->addMinutes(self::MINUTES));

        return $code;
    }

    /**
     * Links the messenger's user to the code's administrator; null when the
     * code is wrong, used or too old.
     */
    public function claim(string $code, string $driver, string $external): ?AdminUser
    {
        $admin = AdminUser::query()->find($this->cache->pull(self::key(Str::upper($code))));

        if (! $admin instanceof AdminUser) {
            return null;
        }

        Identity::query()->updateOrCreate(['driver' => $driver, 'external_id' => $external], ['admin_user_id' => $admin->id]);

        return $admin;
    }

    /**
     * The administrator behind a messenger's user, while they may still
     * sign in to the panel.
     */
    public function adminFor(string $driver, string $external): ?AdminUser
    {
        $admin = AdminUser::query()->find(Identity::query()->where('driver', $driver)->where('external_id', $external)->value('admin_user_id'));

        return $admin instanceof AdminUser && $admin->is_active ? $admin : null;
    }

    private static function key(string $code): string
    {
        return 'atrium-notifications:link:'.$code;
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha;

use Atrium\Admin\Modules\Modules;

/**
 * The "Captcha" entry of the sidebar, under "Maps": the other screen of the
 * site's outside services. Only once the module is installed.
 */
final class Menu
{
    public const ROUTE = 'admin.captcha-settings.index';

    /**
     * @param  array<int,array<string,mixed>>  $menu
     * @return array<int,array<string,mixed>>
     */
    public static function add(array $menu): array
    {
        // A menu of the config that lists the screen keeps it where it put it.
        if (! app(Modules::class)->isInstalled(CaptchaServiceProvider::PACKAGE) || self::lists($menu)) {
            return $menu;
        }

        $maps = array_search('admin.map-settings.index', array_map(static fn (array $item): mixed => $item['route'] ?? null, $menu), true);
        array_splice($menu, $maps === false ? count($menu) : $maps + 1, 0, [['label' => 'atrium-captcha::captcha.title', 'route' => self::ROUTE, 'icon' => 'shield']]);

        return $menu;
    }

    /**
     * @param  array<int,array<string,mixed>>  $items
     */
    private static function lists(array $items): bool
    {
        foreach ($items as $item) {
            if (($item['route'] ?? null) === self::ROUTE || (is_array($item['children'] ?? null) && self::lists($item['children']))) {
                return true;
            }
        }

        return false;
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Admin;

/**
 * "Chat" in the sidebar: one entry, the operator's screen, before
 * "Modules", which stays last.
 */
final class Menu
{
    public const ROUTE = 'admin.chat.index';

    /**
     * @param  array<int,array<string,mixed>>  $menu
     * @return array<int,array<string,mixed>>
     */
    public static function add(array $menu): array
    {
        $entry = ['label' => 'atrium-chat::chat.menu', 'route' => self::ROUTE, 'icon' => 'chat'];
        $modules = array_search('admin.modules.index', array_map(static fn (array $item): mixed => $item['route'] ?? null, $menu), true);

        if ($modules === false) {
            $menu[] = $entry;
        } else {
            array_splice($menu, $modules, 0, [$entry]);
        }

        return $menu;
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Feature;

use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Support\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Every entry of the sidebar is told apart by its own picture: a column of
 * folders, or of gears, made the eye read every word.
 */
final class MenuIconsTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_icon_of_the_menu_is_one_the_sidebar_draws(): void
    {
        $drawn = $this->drawn();

        foreach ($this->entries() as $entry) {
            $this->assertContains($entry['icon'], $drawn, "{$entry['label']} names an icon the sidebar does not draw.");
        }
    }

    public function test_every_module_package_in_a_group_names_its_icon(): void
    {
        $drawn = $this->drawn();
        $checked = 0;

        foreach (app(Modules::class)->all() as $module) {
            if ($module->resources === [] || ! $module->menuGroup) {
                continue;
            }

            $this->assertNotNull($module->menuIcon, "{$module->name} has no menu.icon in its manifest.");
            $this->assertContains($module->menuIcon, $drawn, "{$module->name} names an icon the sidebar does not draw.");
            $checked++;
        }

        $this->assertGreaterThan(10, $checked);
    }

    public function test_no_two_entries_of_the_menu_share_a_picture(): void
    {
        $icons = [];

        foreach ($this->top() as $item) {
            // The folder is what an entry gets when it names nothing.
            if ($item['icon'] !== 'folder') {
                $icons[$item['label']] = $item['icon'];
            }
        }

        $this->assertGreaterThan(20, count($icons));
        $this->assertSame([], array_keys(array_filter(array_count_values($icons), static fn (int $n): bool => $n > 1)));
    }

    public function test_the_sidebar_draws_each_picture_once(): void
    {
        preg_match_all('/^    \'?([a-zA-Z-]+)\'?: `([^`]*)`,?$/m', $this->source(), $found);
        $paths = array_combine($found[1], $found[2]);
        unset($paths['default'], $paths['chevronDown']);

        // "document" and "file-text" are one picture under two names, kept
        // for the modules that already name either.
        unset($paths['document']);

        $this->assertSame([], array_keys(array_filter(array_count_values($paths), static fn (int $n): bool => $n > 1)));
    }

    /**
     * The names of the pictures in the sidebar's own set.
     *
     * @return list<string>
     */
    private function drawn(): array
    {
        preg_match_all('/^    \'?([a-zA-Z-]+)\'?: `/m', $this->source(), $found);
        $names = array_values(array_diff($found[1], ['chevronDown', 'default']));
        $this->assertContains('folder', $names);

        return $names;
    }

    private function source(): string
    {
        return (string) file_get_contents(base_path('packages/admin/resources/js/Components/Admin/Layout/AdminMenuItem.vue'));
    }

    /**
     * The first level of the menu a superadmin sees.
     *
     * @return list<array<string,mixed>>
     */
    private function top(): array
    {
        $admin = AdminUser::query()->create(['name' => 'Ada', 'email' => 'ada@example.com', 'password' => 'correct-horse', 'is_active' => true]);
        $admin->forceFill(['is_superadmin' => true])->save();

        return array_values(app(Menu::class)->items($admin));
    }

    /**
     * Every entry and group of that menu, the entries inside groups too.
     *
     * @return list<array<string,mixed>>
     */
    private function entries(): array
    {
        $all = [];
        foreach ($this->top() as $item) {
            $all[] = $item;
            foreach ($item['children'] ?? [] as $child) {
                $all[] = $child;
            }
        }

        $this->assertGreaterThan(30, count($all));

        return $all;
    }
}

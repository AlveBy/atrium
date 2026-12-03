<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Feature;

use Atrium\Admin\Support\Help;
use Atrium\Admin\Support\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * The built-in help of every page of the panel, in every language: each page
 * of the menu has it, the sections it links to exist, and each translation of
 * a help file says the same things as the English one.
 */
final class ModuleHelpTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Data providers run before Laravel boots, so the list is read from the
     * package config file directly.
     *
     * @return array<string,array{string}>
     */
    public static function locales(): array
    {
        $config = require __DIR__.'/../../packages/admin/config/atrium.php';
        $codes = array_keys($config['locales']);

        return array_combine($codes, array_map(static fn (string $code): array => [$code], $codes));
    }

    /**
     * @return array<string,array{string}>
     */
    public static function files(): array
    {
        $files = [__DIR__.'/../../lang/en/help.php', ...(glob(__DIR__.'/../../packages/*/lang/en/help.php') ?: [])];
        $cases = [];

        foreach ($files as $file) {
            $cases[str_replace(realpath(__DIR__.'/../..').'/', '', (string) realpath($file))] = [(string) realpath($file)];
        }

        return $cases;
    }

    #[DataProvider('locales')]
    public function test_every_page_of_the_menu_has_help(string $locale): void
    {
        app()->setLocale($locale);

        foreach ($this->routes() as $route) {
            $help = app(Help::class)->forRoute($route);

            $this->assertNotNull($help, "{$locale}: {$route} has no help");
            $this->assertNotSame('', $help['about'], "{$locale}: {$route} says nothing about itself");
            $this->assertNotSame([], $help['steps'], "{$locale}: {$route} has no first steps");
            $this->assertStringStartsWith('https://atrium.alve-soft.com/', $help['guide'], "{$locale}: {$route} has no guide");
        }
    }

    #[DataProvider('locales')]
    public function test_every_group_of_the_menu_says_what_it_is_for(string $locale): void
    {
        app()->setLocale($locale);

        foreach ($this->menuGroups() as $key) {
            $this->assertNotSame('', app(Help::class)->group($key), "{$locale}: the group {$key} has no line");
        }
    }

    #[DataProvider('files')]
    public function test_a_help_file_writes_lines_only_for_groups_of_the_menu(string $english): void
    {
        $this->assertSame([], array_diff(array_keys((require $english)['groups'] ?? []), $this->menuGroups()));
    }

    public function test_the_linked_sections_are_pages_of_the_panel(): void
    {
        $keys = array_map(static fn (string $route): string => explode('.', $route)[1], $this->routes());

        foreach ($this->routes() as $route) {
            foreach (app(Help::class)->forRoute($route)['related'] ?? [] as $related) {
                $this->assertContains($related, $keys, "{$route} links to {$related}, which is not in the menu");
                $this->assertNotSame($route, "admin.{$related}.index", "{$route} links to itself");
            }
        }
    }

    #[DataProvider('files')]
    public function test_every_language_says_the_same_as_english(string $english): void
    {
        $source = require $english;

        foreach (array_keys(self::locales()) as $locale) {
            $file = str_replace('/en/help.php', "/{$locale}/help.php", $english);
            $this->assertFileExists($file);
            $translated = require $file;

            $this->assertSame(array_keys(Arr::dot($source)), array_keys(Arr::dot($translated)), "{$locale}: the lines of {$file} differ from English");

            foreach ($source['pages'] as $key => $page) {
                $this->assertSame($page['related'] ?? [], $translated['pages'][$key]['related'] ?? [], "{$locale}: {$key} links to other sections");
            }

            foreach (Arr::dot($translated) as $key => $line) {
                $this->assertIsString($line);
                $this->assertNotSame('', trim($line), "{$locale}: {$key} is empty");
                // Laravel would read these as a plural rule or a placeholder.
                $this->assertStringNotContainsString('|', $line, "{$locale}: {$key}");
                $this->assertDoesNotMatchRegularExpression('/(?<!https):[a-z]/i', $line, "{$locale}: {$key}");
            }
        }
    }

    /**
     * The keys of the menu's groups.
     *
     * @return list<string>
     */
    private function menuGroups(): array
    {
        $keys = array_column(array_filter(app(Menu::class)->items(), static fn (array $item): bool => isset($item['children'])), 'key');
        $this->assertContains('site-health', $keys);

        return $keys;
    }

    /**
     * The pages of the panel's menu, groups unfolded.
     *
     * @return list<string>
     */
    private function routes(): array
    {
        $routes = [];
        $walk = function (array $items) use (&$walk, &$routes): void {
            foreach ($items as $item) {
                if (isset($item['route']) && Route::has($item['route'])) {
                    $routes[] = $item['route'];
                }

                $walk($item['children'] ?? []);
            }
        };
        $walk(app(Menu::class)->items());

        $this->assertNotEmpty($routes);

        return array_values(array_unique($routes));
    }
}

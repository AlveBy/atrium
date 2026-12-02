<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Company;

use Atrium\Solutions\Tests\CompanyTestCase;
use Atrium\Theme\Skins\Skins;
use Illuminate\Support\Facades\View;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The company's skin: the theme knows it, it is named in the panel's
 * languages, has its picture and its views, and its colours are readable
 * (WCAG 2.2: 4.5:1 for text, 3:1 for outlines and the focus ring), light
 * and dark.
 */
final class CompanySkinTest extends CompanyTestCase
{
    private const CSS = __DIR__.'/../../resources/skins/company.css';

    /** Text on background pairs, 4.5:1. */
    private const PAIRS = [
        ['text', 'bg'], ['muted', 'bg'], ['accent', 'bg'], ['error', 'bg'],
        ['text', 'surface'], ['muted', 'surface'], ['accent', 'surface'], ['error', 'surface'],
        ['text', 'field'], ['muted', 'field'], ['error', 'field'],
        ['on-brand', 'brand'], ['soft-ink', 'soft'], ['text', 'soft'], ['on-footer', 'footer'],
    ];

    /** Outlines of controls and the focus ring, 3:1. */
    private const OUTLINES = [
        ['control', 'bg'], ['control', 'surface'], ['control', 'field'], ['control', 'soft'],
        ['focus', 'bg'], ['focus', 'surface'], ['focus', 'field'], ['on-footer', 'footer'],
    ];

    public function test_the_theme_knows_the_skin(): void
    {
        $skin = $this->app->make(Skins::class)->find('company');

        $this->assertNotNull($skin);
        $this->assertSame('atrium-solutions', $skin->views);
        $this->assertSame(['manrope', 'inter'], $skin->fonts);
        $this->assertFileExists(dirname(self::CSS).'/company/preview.svg');

        foreach (['home', 'brand', 'actions', 'footer'] as $view) {
            $this->assertTrue(View::exists($skin->view($view)), "The skin has its {$view} view.");
        }
    }

    public function test_the_skin_is_named_in_the_panel_s_languages(): void
    {
        $skin = $this->app->make(Skins::class)->find('company');
        $this->assertNotNull($skin);

        $this->assertSame('Construction company', $skin->label());
        $this->app->setLocale('ru');
        $this->assertNotSame('Construction company', $skin->label());
        $this->assertNotSame('', $skin->description());
    }

    /**
     * @return array<string,array{string}>
     */
    public static function palettes(): array
    {
        return ['light' => ['light'], 'dark' => ['dark']];
    }

    #[DataProvider('palettes')]
    public function test_text_and_controls_are_readable(string $name): void
    {
        $colours = self::palette($name);

        foreach (self::PAIRS as [$front, $back]) {
            $this->assertReadable($colours, $front, $back, 4.5, $name);
        }

        foreach (self::OUTLINES as [$front, $back]) {
            $this->assertReadable($colours, $front, $back, 3.0, $name);
        }
    }

    public function test_the_system_dark_mode_uses_the_same_colours_as_the_switch(): void
    {
        $this->assertNotSame([], self::palette('dark'));
        $this->assertSame(self::palette('dark'), self::palette('system-dark'));
    }

    /**
     * @param  array<string,string>  $colours
     */
    private function assertReadable(array $colours, string $front, string $back, float $minimum, string $where): void
    {
        $this->assertArrayHasKey($front, $colours, "{$where}: --{$front} is set");
        $this->assertArrayHasKey($back, $colours, "{$where}: --{$back} is set");

        $ratio = self::ratio($colours[$front], $colours[$back]);
        $this->assertGreaterThanOrEqual($minimum, $ratio, "{$where}: {$front} on {$back} is {$ratio}:1");
    }

    /**
     * @return array<string,string>
     */
    private static function palette(string $name): array
    {
        $selector = match ($name) {
            'light' => '/(?<![\w\]"])\:root\s*\{([^}]*)\}/',
            'dark' => '/\:root\[data-theme="dark"\]\s*\{([^}]*)\}/',
            'system-dark' => '/\:root\:not\(\[data-theme="light"\]\)\s*\{([^}]*)\}/',
        };

        preg_match($selector, (string) file_get_contents(self::CSS), $block);
        preg_match_all('/--([\w-]+):\s*(#[0-9a-f]{6})\s*;/i', $block[1] ?? '', $vars, PREG_SET_ORDER);

        $colours = [];

        foreach ($vars as [, $var, $hex]) {
            $colours[$var] = strtolower($hex);
        }

        return $colours;
    }

    private static function ratio(string $a, string $b): float
    {
        [$light, $dark] = [max(self::luminance($a), self::luminance($b)), min(self::luminance($a), self::luminance($b))];

        return round(($light + 0.05) / ($dark + 0.05), 2);
    }

    private static function luminance(string $hex): float
    {
        $channels = array_map(static function (string $pair): float {
            $c = hexdec($pair) / 255;

            return $c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        }, str_split(ltrim($hex, '#'), 2));

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }
}

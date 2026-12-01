<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Unit;

use Atrium\Theme\ThemeServiceProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * The colours of the gallery can be read (WCAG 2.1): 4.5:1 for text, 3:1 for
 * the outline of a control and the focus ring. The viewer has dark colours of
 * its own; the grid takes the theme's, in light and in dark.
 */
final class ContrastTest extends TestCase
{
    /**
     * @return array<string,array{string,string,float}>
     */
    public static function ownPairs(): array
    {
        return [
            'text' => ['#f2f3f5', '#0b0c0e', 4.5],
            'counter and caption' => ['#c3c8d0', '#0b0c0e', 4.5],
            'button text' => ['#f2f3f5', '#23262d', 4.5],
            'button text under the pointer' => ['#f2f3f5', '#31353e', 4.5],
            'button border' => ['#9aa1ac', '#0b0c0e', 3.0],
            'button border on the button' => ['#9aa1ac', '#23262d', 3.0],
            'focus ring' => ['#8db4ff', '#0b0c0e', 3.0],
            'the word on a video' => ['#ffffff', '#0b0c0e', 4.5],
        ];
    }

    #[DataProvider('ownPairs')]
    public function test_the_viewer_and_the_badge_can_be_read(string $foreground, string $background, float $needed): void
    {
        $css = self::css();
        $this->assertStringContainsString($foreground, $css);
        $this->assertStringContainsString($background, $css);
        $this->assertGreaterThanOrEqual($needed, self::ratio($foreground, $background));
    }

    public function test_every_colour_of_the_style_sheet_is_checked(): void
    {
        preg_match_all('/#[0-9a-f]{6}\b/i', self::css(), $found);
        $checked = [];

        foreach (self::ownPairs() as [$foreground, $background]) {
            array_push($checked, $foreground, $background);
        }

        // Black is behind the player of a video, with nothing written on it.
        $this->assertSame([], array_values(array_diff(array_unique($found[0]), $checked, ['#000000'])));
    }

    /**
     * @return array<string,array{string,string,float}>
     */
    public static function themePairs(): array
    {
        return [
            'the title of an album' => ['accent', 'bg', 4.5],
            'the number of photos' => ['muted', 'bg', 4.5],
            'the words in place of a picture' => ['muted', 'surface', 4.5],
            'the border of that place' => ['control', 'bg', 3.0],
            'the focus ring' => ['focus', 'bg', 3.0],
        ];
    }

    #[DataProvider('themePairs')]
    public function test_the_grid_can_be_read_in_the_light_and_the_dark_theme(string $foreground, string $background, float $needed): void
    {
        $theme = (string) file_get_contents(dirname((string) (new ReflectionClass(ThemeServiceProvider::class))->getFileName(), 2).'/resources/css/theme.css');
        preg_match_all("/--{$foreground}: (#[0-9a-f]{6});/i", $theme, $front);
        preg_match_all("/--{$background}: (#[0-9a-f]{6});/i", $theme, $back);

        // The light one first, then the dark ones.
        $this->assertGreaterThanOrEqual(2, count($front[1]));
        $this->assertCount(count($front[1]), $back[1]);

        foreach ($front[1] as $at => $colour) {
            $this->assertGreaterThanOrEqual($needed, self::ratio($colour, $back[1][$at]), "{$colour} on {$back[1][$at]}");
        }
    }

    private static function css(): string
    {
        return (string) file_get_contents(__DIR__.'/../../resources/css/gallery.css');
    }

    private static function ratio(string $a, string $b): float
    {
        $values = [self::luminance($a), self::luminance($b)];

        return (max($values) + 0.05) / (min($values) + 0.05);
    }

    private static function luminance(string $hex): float
    {
        $channels = array_map(static function (string $pair): float {
            $value = hexdec($pair) / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(ltrim($hex, '#'), 2));

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }
}

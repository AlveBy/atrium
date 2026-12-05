<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Tests;

use Atrium\Chat\Http\Widget;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * Every text of the widget reads at 4.5:1 or more on what is under it
 * (WCAG AA), the colours read straight from the script.
 */
final class ContrastTest extends BaseTestCase
{
    /** @return array<string,array{0:string,1:string}> */
    public static function pairs(): array
    {
        return [
            'button and header text' => ['on-accent', 'accent'],
            'unread count on the button' => ['accent', 'bg'],
            'messages' => ['text', 'bg'],
            'operator message' => ['text', 'bubble'],
            'operator name over the message' => ['muted', 'bubble'],
            'state line, labels and notes' => ['muted', 'bg'],
            'errors and Forget me' => ['error', 'bg'],
        ];
    }

    #[DataProvider('pairs')]
    public function test_the_text_reads(string $text, string $background): void
    {
        $colours = self::colours();

        $this->assertGreaterThanOrEqual(4.5, self::ratio($colours[$text], $colours[$background]), "{$text} on {$background}");
    }

    public function test_all_seven_colours_are_read(): void
    {
        $this->assertSame(['accent', 'on-accent', 'bg', 'text', 'muted', 'bubble', 'error'], array_keys(self::colours()));
    }

    /**
     * @return array<string,string>
     */
    private static function colours(): array
    {
        preg_match('/var COLORS = \{(.*?)\}/s', (string) file_get_contents(Widget::SCRIPT), $block);
        preg_match_all("/'?([a-z-]+)'?: '(#[0-9a-f]{6})'/", $block[1] ?? '', $found);

        return array_combine($found[1], $found[2]);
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

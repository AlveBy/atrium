<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Theme\Builder\ScreenRules;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The settings per screen width become classes of the grid and places among
 * the neighbours.
 */
final class ScreenRulesTest extends TestCase
{
    /**
     * @return array<string,array{mixed,string}>
     */
    public static function visibility(): array
    {
        $hidden = ['visibility' => 'hidden'];
        $shown = ['visibility' => 'shown'];

        return [
            'nothing' => [[], ''],
            'hidden from the desktop down' => [['desktop' => $hidden], ' b-desktop-hidden b-tablet-hidden b-phone-hidden'],
            'hidden on a desktop only' => [['desktop' => $hidden, 'tablet' => $shown], ' b-desktop-hidden'],
            'hidden from a tablet down' => [['tablet' => $hidden], ' b-tablet-hidden b-phone-hidden'],
            'hidden on a tablet only' => [['tablet' => $hidden, 'phone' => $shown], ' b-tablet-hidden'],
            'hidden on a phone only' => [['phone' => $hidden], ' b-phone-hidden'],
            'shown on a phone again' => [['desktop' => $hidden, 'phone' => $shown], ' b-desktop-hidden b-tablet-hidden'],
            'a word there is none of counts as not set' => [['tablet' => $hidden, 'phone' => ['visibility' => 'faded']], ' b-tablet-hidden b-phone-hidden'],
            'true is not a word' => [['phone' => ['visibility' => true]], ''],
            'screens that are not a map' => ['hidden', ''],
            'a screen that is not a map' => [['phone' => 'hidden'], ''],
            'a screen there is none of' => [['watch' => $hidden], ''],
        ];
    }

    #[DataProvider('visibility')]
    public function test_a_node_is_hidden_from_the_screen_that_says_so_down_to_the_one_that_shows_it(mixed $screens, string $classes): void
    {
        $this->assertSame([['classes' => $classes, 'style' => '']], ScreenRules::of([['screens' => $screens]]));
    }

    /**
     * @return array<string,array{array<array-key,mixed>,string}>
     */
    public static function settings(): array
    {
        $on = static fn (array $settings): array => ['desktop' => $settings, 'tablet' => $settings, 'phone' => $settings];

        return [
            'space above and below' => [$on(['padding' => 'none']), ' b-pad-none b-tablet-pad-none b-phone-pad-none'],
            'space between' => [$on(['gap' => 'large']), ' b-gap-large b-tablet-gap-large b-phone-gap-large'],
            // The desktop width of a column is its own setting, so the screen has none.
            'width' => [$on(['span' => 6]), ' b-tablet-span-6 b-phone-span-6'],
            'the narrowest width' => [['phone' => ['span' => 1]], ' b-phone-span-1'],
            'the widest width' => [['phone' => ['span' => 12]], ' b-phone-span-12'],
            'a width written as text' => [['tablet' => ['span' => '4']], ' b-tablet-span-4'],
            'a fraction loses its tail' => [['tablet' => ['span' => 4.9]], ' b-tablet-span-4'],
            'screens in their order, whatever is stored' => [
                ['phone' => ['gap' => 'small', 'visibility' => 'hidden', 'padding' => 'large'], 'desktop' => ['padding' => 'small']],
                ' b-pad-small b-phone-hidden b-phone-pad-large b-phone-gap-small',
            ],
            'a width too wide' => [['phone' => ['span' => 13]], ''],
            'no width' => [['phone' => ['span' => 0]], ''],
            'less than one' => [['phone' => ['span' => 0.5]], ''],
            'a width that is a word' => [['phone' => ['span' => 'half']], ''],
            'a space there is none of' => [['phone' => ['gap' => 'huge', 'padding' => '1rem']], ''],
        ];
    }

    /**
     * @param  array<array-key,mixed>  $screens
     */
    #[DataProvider('settings')]
    public function test_the_settings_a_node_may_have_become_classes(array $screens, string $classes): void
    {
        $this->assertSame([['classes' => $classes, 'style' => '']], ScreenRules::of([['screens' => $screens]], ['padding', 'gap', 'span']));
    }

    public function test_a_node_gets_no_class_of_a_setting_it_may_not_have(): void
    {
        $node = ['screens' => ['phone' => ['span' => 6, 'gap' => 'small', 'padding' => 'small']]];

        $this->assertSame('', ScreenRules::of([$node])[0]['classes']);
        $this->assertSame(' b-phone-gap-small', ScreenRules::of([$node], ['gap'])[0]['classes']);
    }

    /**
     * The places asked for on one screen, in the order of the tree, and where
     * each node ends up.
     *
     * @return array<string,array{array<int,mixed>,array<int,int>}>
     */
    public static function places(): array
    {
        return [
            'the last one moved up' => [[null, null, 2], [1, 3, 2]],
            'the second one first' => [[null, 1, null], [2, 1, 3]],
            'the first one last' => [[3, null, null], [3, 1, 2]],
            'two asking for one place go in the order of the tree' => [[3, null, 3], [2, 1, 3]],
            'two asking in the other order' => [[3, 1, null], [3, 1, 2]],
            'two taking turns' => [[2, 1], [2, 1]],
            'all asking past the first place' => [[9, 5], [2, 1]],
            'a place after the last one' => [[50, null, null], [3, 1, 2]],
            'the same place for all' => [[1, 1, 1], [1, 2, 3]],
            'a place written as text' => [[null, '1'], [2, 1]],
        ];
    }

    /**
     * @param  array<int,mixed>  $wanted
     * @param  array<int,int>  $places
     */
    #[DataProvider('places')]
    public function test_a_node_takes_the_place_it_asks_for_and_the_others_fill_the_rest(array $wanted, array $places): void
    {
        $nodes = array_map(static fn (mixed $order): array => ['screens' => ['phone' => ['order' => $order]]], $wanted);
        $asTree = array_map(static fn (int $place): string => "--b-order:{$place};--b-order-tablet:{$place};--b-order-phone:", range(1, count($wanted)));

        $this->assertSame(
            array_map(static fn (string $wide, int $place): string => $wide.$place, $asTree, $places),
            array_column(ScreenRules::of($nodes), 'style'),
        );
    }

    public function test_a_place_holds_on_the_narrower_screens_until_one_says_otherwise(): void
    {
        $rules = ScreenRules::of([
            5 => [],
            7 => ['screens' => ['desktop' => ['order' => 1]]],
            9 => ['screens' => ['phone' => ['order' => 1]]],
        ]);

        $this->assertSame([
            5 => ['classes' => '', 'style' => '--b-order:2;--b-order-tablet:2;--b-order-phone:3'],
            // Both ask for the first place of a phone: the earlier one in the tree gets it.
            7 => ['classes' => '', 'style' => '--b-order:1;--b-order-tablet:1;--b-order-phone:1'],
            9 => ['classes' => '', 'style' => '--b-order:3;--b-order-tablet:3;--b-order-phone:2'],
        ], $rules);
    }

    public function test_a_narrower_screen_may_take_another_place(): void
    {
        $rules = ScreenRules::of([
            ['screens' => ['desktop' => ['order' => 2], 'tablet' => ['order' => 1]]],
            [],
        ]);

        $this->assertSame(['--b-order:2;--b-order-tablet:1;--b-order-phone:1', '--b-order:1;--b-order-tablet:2;--b-order-phone:2'], array_column($rules, 'style'));
    }

    public function test_nodes_nobody_moved_have_no_style(): void
    {
        $junk = [['screens' => ['phone' => ['order' => 0]]], ['screens' => ['tablet' => ['order' => 'first']]], ['screens' => ['desktop' => ['order' => -2]]]];

        $this->assertSame(['', '', ''], array_column(ScreenRules::of($junk), 'style'));
        $this->assertSame([], ScreenRules::of([]));
    }
}

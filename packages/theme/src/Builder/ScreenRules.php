<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder;

use Atrium\Admin\Builder\Layout;

/**
 * What the settings per screen width (`screens` of a node) mean on the site:
 * classes the grid of the theme knows (builder/layout.css), and for reordered
 * nodes their place on each screen as custom properties. A stored value that
 * is none of the choices counts as not set.
 */
final class ScreenRules
{
    /** What each screen's custom property of the place is called. */
    private const PLACE = ['desktop' => '--b-order', 'tablet' => '--b-order-tablet', 'phone' => '--b-order-phone'];

    /**
     * @param  array<int,array<array-key,mixed>>  $nodes  the nodes of one list, in the order of the tree
     * @param  array<int,'span'|'padding'|'gap'>  $settings  what these nodes may set besides visibility and order
     * @return array<int,array{classes:string,style:string}> under the keys of the nodes
     */
    public static function of(array $nodes, array $settings = []): array
    {
        $classes = $wanted = [];
        $reordered = false;

        foreach ($nodes as $key => $node) {
            $classes[$key] = '';
            $visibility = $order = null;

            foreach (Layout::SCREENS as $screen) {
                $own = self::screen($node, $screen);

                // Visibility and the place are carried down to the narrower screens here.
                $visibility = self::choice($own['visibility'] ?? null, Layout::VISIBILITY) ?? $visibility;
                $order = self::whole($own['order'] ?? null) ?? $order;
                $wanted[$screen][$key] = $order;
                $reordered = $reordered || $order !== null;

                if ($visibility === 'hidden') {
                    $classes[$key] .= " b-{$screen}-hidden";
                }

                // The rest is carried down by the cascade of the stylesheet.
                foreach ($settings as $setting) {
                    $classes[$key] .= self::setting($setting, $screen, $own[$setting] ?? null);
                }
            }
        }

        $styles = array_fill_keys(array_keys($classes), []);

        if ($reordered) {
            foreach ($wanted as $screen => $orders) {
                foreach (self::places($orders) as $key => $place) {
                    $styles[$key][] = self::PLACE[$screen].':'.$place;
                }
            }
        }

        $rules = [];

        foreach ($classes as $key => $list) {
            $rules[$key] = ['classes' => $list, 'style' => implode(';', $styles[$key])];
        }

        return $rules;
    }

    /**
     * The class of one setting on one screen, with a space before it; nothing
     * for a value that is not set or not one there is.
     */
    private static function setting(string $setting, string $screen, mixed $value): string
    {
        // A desktop class needs no screen in its name: it holds everywhere.
        $prefix = $screen === 'desktop' ? 'b-' : "b-{$screen}-";

        if ($setting === 'span') {
            // On a desktop the width of a column is the span of its settings.
            $span = $screen === 'desktop' ? null : self::whole($value);

            return $span !== null && $span <= Layout::MAX_COLUMNS ? " {$prefix}span-{$span}" : '';
        }

        $space = self::choice($value, Layout::SPACES);
        $name = $setting === 'padding' ? 'pad' : 'gap';

        return $space === null ? '' : " {$prefix}{$name}-{$space}";
    }

    /**
     * The place of each node among its neighbours on one screen, from 1: a
     * node that asks for a place gets it, or the next one when another asked
     * for it first; the others keep their order in the places left.
     *
     * @param  array<int,int|null>  $wanted
     * @return array<int,int>
     */
    private static function places(array $wanted): array
    {
        $asking = $others = [];

        foreach ($wanted as $key => $place) {
            if ($place === null) {
                $others[] = $key;
            } else {
                $asking[$key] = $place;
            }
        }

        asort($asking);
        $asking = array_keys($asking);
        $places = [];

        for ($place = 1; $place <= count($wanted); $place++) {
            $due = $asking !== [] && ($others === [] || $wanted[$asking[0]] <= $place);
            $places[$due ? array_shift($asking) : array_shift($others)] = $place;
        }

        return $places;
    }

    /**
     * @param  array<array-key,mixed>  $node
     * @return array<array-key,mixed>
     */
    private static function screen(array $node, string $screen): array
    {
        $screens = is_array($node['screens'] ?? null) ? $node['screens'] : [];

        return is_array($screens[$screen] ?? null) ? $screens[$screen] : [];
    }

    /**
     * @param  array<int,string>  $choices
     */
    private static function choice(mixed $value, array $choices): ?string
    {
        return in_array($value, $choices, true) ? $value : null;
    }

    /** A whole number from 1, or null. */
    private static function whole(mixed $value): ?int
    {
        $number = is_numeric($value) ? (int) $value : 0;

        return $number >= 1 ? $number : null;
    }
}

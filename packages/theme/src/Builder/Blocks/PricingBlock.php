<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder\Blocks;

use Atrium\Admin\Fields\LinkField;
use Atrium\Admin\Fields\TextareaField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Theme\Builder\BlockLinks;
use Atrium\Theme\Builder\Groups;

/**
 * Plans side by side: a name, a price, what is included and a button. A plan
 * with a mark ("Chosen most often") stands out by the mark's words and a
 * thicker frame, not by a colour alone.
 */
final class PricingBlock extends ThemeBlock
{
    public const KEY = 'pricing';

    /** How many plans a block may have. */
    public const PLANS = 4;

    private const TEXTS = ['name', 'price', 'period', 'features', 'badge', 'button'];

    public function __construct(
        private readonly ContentLanguages $languages,
        private readonly BlockLinks $links,
    ) {}

    public function label(): string
    {
        return __('atrium-theme::builder.types.pricing');
    }

    public function fields(): array
    {
        $label = static fn (string $name): string => __("atrium-theme::builder.pricing.{$name}");

        return Groups::fields('plan', self::PLANS, static fn (string $prefix): array => [
            TextField::make("{$prefix}name")->label($label('name'))->maxLength(255)->required($prefix === 'plan1_'),
            TextField::make("{$prefix}price")->label($label('price'))->hint($label('price_hint'))->maxLength(64),
            TextField::make("{$prefix}period")->label($label('period'))->maxLength(64),
            TextareaField::make("{$prefix}features")->label($label('features'))->hint($label('features_hint'))->rows(5)->maxLength(4000),
            TextField::make("{$prefix}badge")->label($label('badge'))->hint($label('badge_hint'))->maxLength(64),
            TextField::make("{$prefix}button")->label($label('button'))->maxLength(255),
            LinkField::make("{$prefix}link")->label($label('link')),
        ], static fn (int $number): string => __('atrium-theme::builder.pricing.group', ['number' => $number]));
    }

    public function translatable(): array
    {
        return Groups::names('plan', self::PLANS, self::TEXTS);
    }

    public function settingsProblem(array $settings): ?string
    {
        $language = $this->languages->default();
        $unnamed = Groups::missing($settings, 'plan', self::PLANS, 'name', ['price', 'period', 'features', 'badge', 'button'], $language);

        if ($unnamed !== null) {
            return __('atrium-theme::builder.pricing.unnamed', ['number' => $unnamed]);
        }

        foreach (range(1, self::PLANS) as $number) {
            $link = $settings["plan{$number}_link"] ?? null;

            if (Groups::written($settings["plan{$number}_button"] ?? null, $language) !== (is_array($link) && $link !== [])) {
                return __('atrium-theme::builder.pricing.half_button', ['number' => $number]);
            }
        }

        return null;
    }

    public function view(): string
    {
        return 'atrium-theme::builder.blocks.pricing';
    }

    public function data(array $settings): ?array
    {
        $plans = [];

        foreach (Groups::of($settings, 'plan', self::PLANS, self::TEXTS) as $number => $plan) {
            $features = array_map(trim(...), explode("\n", $plan['features']));
            $plans[] = [
                ...$plan,
                'features' => array_values(array_filter($features, static fn (string $feature): bool => $feature !== '')),
                // A button is drawn with both its words and a link that works.
                'href' => $plan['button'] === '' ? null : $this->links->url($settings["plan{$number}_link"] ?? null),
            ];
        }

        return $plans === [] ? null : ['plans' => $plans];
    }

    public function styles(): array
    {
        return [$this->css('button'), $this->css('pricing')];
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder\Blocks;

use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TextareaField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Theme\Builder\Groups;

/**
 * Numbered steps: how an order goes, a plan of work. In a row, or one under
 * another joined by a line, as a timeline. A step is there when it has a
 * title.
 */
final class StepsBlock extends ThemeBlock
{
    public const KEY = 'steps';

    /** How many steps a block may have. */
    public const STEPS = 6;

    private const LAYOUTS = ['row', 'column'];

    public function __construct(private readonly ContentLanguages $languages) {}

    public function label(): string
    {
        return __('atrium-theme::builder.types.steps');
    }

    public function fields(): array
    {
        $layouts = [];

        foreach (self::LAYOUTS as $layout) {
            $layouts[$layout] = __("atrium-theme::builder.steps.layouts.{$layout}");
        }

        return [
            SelectField::make('layout')->label(__('atrium-theme::builder.steps.layout'))->options($layouts)->default(self::LAYOUTS[0]),
            ...Groups::fields('step', self::STEPS, static fn (string $prefix): array => [
                // The first step is the one a block cannot do without.
                TextField::make("{$prefix}title")->label(__('atrium-theme::builder.steps.title'))->maxLength(255)->required($prefix === 'step1_'),
                TextareaField::make("{$prefix}text")->label(__('atrium-theme::builder.steps.text'))->rows(3)->maxLength(2000),
            ], static fn (int $number): string => __('atrium-theme::builder.steps.group', ['number' => $number])),
        ];
    }

    public function translatable(): array
    {
        return Groups::names('step', self::STEPS, ['title', 'text']);
    }

    public function settingsProblem(array $settings): ?string
    {
        $number = Groups::missing($settings, 'step', self::STEPS, 'title', ['text'], $this->languages->default());

        return $number === null ? null : __('atrium-theme::builder.steps.untitled', ['number' => $number]);
    }

    public function view(): string
    {
        return 'atrium-theme::builder.blocks.steps';
    }

    public function data(array $settings): ?array
    {
        $steps = Groups::of($settings, 'step', self::STEPS, ['title', 'text']);
        $layout = $this->text($settings, 'layout');

        return $steps === [] ? null : [
            'steps' => $steps,
            'layout' => in_array($layout, self::LAYOUTS, true) ? $layout : self::LAYOUTS[0],
        ];
    }

    public function styles(): array
    {
        return [$this->css('steps')];
    }
}

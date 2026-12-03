<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder\Blocks;

use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\TextareaField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Theme\Builder\Groups;

/**
 * Questions and answers that open one by one. They are plain HTML
 * (details and summary): they open without a script and are found by the
 * browser's search, the closed ones too.
 */
final class FaqBlock extends ThemeBlock
{
    public const KEY = 'faq';

    /** How many questions a block may have. */
    public const ITEMS = 10;

    public function __construct(private readonly ContentLanguages $languages) {}

    public function label(): string
    {
        return __('atrium-theme::builder.types.faq');
    }

    public function fields(): array
    {
        return [
            CheckboxField::make('open')->label(__('atrium-theme::builder.faq.open'))->default(false),
            ...Groups::fields('item', self::ITEMS, static fn (string $prefix): array => [
                TextField::make("{$prefix}question")->label(__('atrium-theme::builder.faq.question'))->maxLength(255)->required($prefix === 'item1_'),
                TextareaField::make("{$prefix}answer")->label(__('atrium-theme::builder.faq.answer'))->rows(4)->maxLength(4000)->required($prefix === 'item1_'),
            ], static fn (int $number): string => __('atrium-theme::builder.faq.group', ['number' => $number])),
        ];
    }

    public function translatable(): array
    {
        return Groups::names('item', self::ITEMS, ['question', 'answer']);
    }

    public function settingsProblem(array $settings): ?string
    {
        $language = $this->languages->default();
        $unasked = Groups::missing($settings, 'item', self::ITEMS, 'question', ['answer'], $language);

        if ($unasked !== null) {
            return __('atrium-theme::builder.faq.unasked', ['number' => $unasked]);
        }

        $unanswered = Groups::missing($settings, 'item', self::ITEMS, 'answer', ['question'], $language);

        return $unanswered === null ? null : __('atrium-theme::builder.faq.unanswered', ['number' => $unanswered]);
    }

    public function view(): string
    {
        return 'atrium-theme::builder.blocks.faq';
    }

    public function data(array $settings): ?array
    {
        $items = array_values(array_filter(
            Groups::of($settings, 'item', self::ITEMS, ['question', 'answer']),
            static fn (array $item): bool => $item['answer'] !== '',
        ));

        return $items === [] ? null : ['items' => $items, 'open' => ($settings['open'] ?? false) === true];
    }

    public function styles(): array
    {
        return [$this->css('faq')];
    }
}

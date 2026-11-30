<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder\Blocks;

use Atrium\Admin\Builder\BlockContext;
use Atrium\Admin\Builder\SearchesRecords;
use Atrium\Theme\Data\Source;

/**
 * One chosen record as a card. One a visitor may no longer see (switched off,
 * deleted) leaves its place empty.
 */
final class CardBlock extends DataBlock implements SearchesRecords
{
    public const KEY = 'card';

    /** The widest a card on its own is drawn, in rem (data.css). */
    private const MAX_WIDTH = 28;

    public function label(): string
    {
        return __('atrium-theme::builder.types.card');
    }

    public function view(): string
    {
        return 'atrium-theme::builder.data.card';
    }

    public function dataFor(array $settings, BlockContext $context): ?array
    {
        $found = $this->source($settings);
        $record = $settings['record'] ?? null;
        $id = is_scalar($record) ? (string) $record : '';

        if ($found === null || $id === '') {
            return null;
        }

        $item = $found[1]->item($id, $this->show($settings));

        return $item === null ? null : [
            'item' => $item,
            'picture' => $this->picture(min(self::MAX_WIDTH, $this->columnWidth($context->span))),
        ];
    }

    public function searchRecords(string $source, string $text, int $page): ?array
    {
        $found = $this->sources->get($source);

        return $found?->allowed() ? $found->search($text, $page) : null;
    }

    protected function settingsFor(string $key, Source $source): array
    {
        $search = route('admin.site-builder.records', ['type' => self::KEY, 'source' => $key]);

        return [
            $source->picker('record', $search)->label(__('atrium-theme::builder.data.record'))->required(),
            $this->showField($source),
        ];
    }
}

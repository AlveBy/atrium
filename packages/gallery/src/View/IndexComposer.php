<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\View;

use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Site\Gallery;
use Atrium\Theme\RecordView;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

/**
 * The theme gives the list of albums its records; here each gets its cover and
 * the number of its photos and videos.
 */
final class IndexComposer
{
    public function __construct(private readonly Gallery $gallery) {}

    public function compose(View $view): void
    {
        $records = $view->getData()['records'] ?? null;
        $found = [];

        foreach ($records instanceof Paginator ? $records->items() : [] as $item) {
            if ($item instanceof RecordView && $item->record instanceof Album) {
                $found[] = [$item, $item->record];
            }
        }

        // The first picture of each album, for those without a cover of their
        // own, in one query for all of them.
        (new Collection(array_column($found, 1)))
            ->loadCount('items')
            ->load(['items' => static fn ($items) => $items->whereNotNull('image')->limit(1)]);

        $cards = array_map(fn (array $album): array => [
            'title' => $album[0]->title(),
            'url' => $album[0]->url(),
            'cover' => $this->gallery->cover($album[1]),
            'count' => $album[1]->items_count,
        ], $found);

        $view->with('albums', $cards)->with('schema', $cards === [] ? null : Schema::script([
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'itemListElement' => array_map(static fn (array $card, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $card['title'],
                'url' => $card['url'],
            ], $cards, array_keys($cards)),
        ]));
    }
}

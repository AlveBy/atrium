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
use Illuminate\View\View;

/**
 * The theme gives an album's page its record; here its photos and videos are
 * made into tiles, and described for search engines.
 *
 * @phpstan-import-type Tile from Gallery
 */
final class AlbumComposer
{
    public function __construct(private readonly Gallery $gallery) {}

    public function compose(View $view): void
    {
        $page = $view->getData()['page'] ?? null;

        if (! $page instanceof RecordView || ! $page->record instanceof Album) {
            return;
        }

        $tiles = $this->gallery->tiles($page->record);

        $view->with('tiles', $tiles)->with('schema', Schema::script(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'ImageGallery',
            'name' => $page->title(),
            'description' => $page->seoDescription(),
            'url' => $page->url(),
            'associatedMedia' => array_map(self::media(...), $tiles),
        ])));
    }

    /**
     * @param  Tile  $tile
     * @return array<string,mixed>
     */
    private static function media(array $tile): array
    {
        $picture = $tile['picture'];

        if ($tile['kind'] === 'photo') {
            return array_filter([
                '@type' => 'ImageObject',
                'name' => $tile['alt'],
                'contentUrl' => $tile['href'],
                'thumbnailUrl' => $picture['src'] ?? null,
                'caption' => $tile['caption'],
            ]);
        }

        return array_filter([
            '@type' => 'VideoObject',
            'name' => $tile['alt'],
            'thumbnailUrl' => $picture['src'] ?? null,
            'uploadDate' => $tile['added'],
            'contentUrl' => $tile['video'],
            'embedUrl' => $tile['embed'],
        ]);
    }
}

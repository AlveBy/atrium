<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Images;

use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Gallery\Video\VideoLink;
use Atrium\Gallery\Video\VideoPreview;

/**
 * What a saved picture still needs, done after the response (and so outside
 * the save's transaction): a linked video gets its preview, a picture its
 * lighter copies.
 */
final class Processor
{
    public function __construct(
        private readonly VideoPreview $previews,
        private readonly Copies $copies,
    ) {}

    public function item(int $id): void
    {
        $item = Item::query()->find($id);

        if ($item === null) {
            return;
        }

        $link = $item->image === null && $item->video_url !== null ? VideoLink::parse($item->video_url) : null;
        $image = $link === null ? $item->image : $this->previews->fetch($link);

        if ($image === null) {
            return;
        }

        $item->image = $image;
        $item->image_meta = $this->copies->make($image);
        $item->save();
    }

    public function album(int $id): void
    {
        $album = Album::query()->withoutGlobalScopes()->find($id);

        if ($album === null || $album->picture === null) {
            return;
        }

        $album->picture_meta = $this->copies->make($album->picture);
        $album->save();
    }
}

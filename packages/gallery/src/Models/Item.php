<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Models;

use Atrium\Admin\Traits\Translatable;
use Atrium\Gallery\Images\Processor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A photo or a video of an album. A photo is its `image`; a video is a link
 * to a video service (`video_url`) or a file of the site (`video_file`), and
 * its `image` is the preview. The caption is written per content language.
 *
 * Items are edited on their album's form (Atrium\Gallery\Fields\AlbumItemsField).
 *
 * @property int $id
 * @property int $album_id
 * @property string|null $image
 * @property array<string,mixed>|null $image_meta
 * @property string|null $video_url
 * @property string|null $video_file
 * @property string|null $caption
 * @property int $sort
 * @property Carbon|null $created_at
 */
class Item extends Model
{
    use Translatable;

    protected $table = 'gallery_items';

    /** @var array<int,string> */
    protected array $translatable = ['caption'];

    protected $fillable = ['album_id', 'image', 'video_url', 'video_file', 'caption', 'sort'];

    protected function casts(): array
    {
        return ['image_meta' => 'array', 'sort' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saved(static function (Item $item): void {
            if ($item->needsProcessing()) {
                $id = $item->id;
                defer(static fn () => app(Processor::class)->item($id));
            }
        });
    }

    /**
     * Whether a video waits for its preview, or a picture for its copies.
     */
    private function needsProcessing(): bool
    {
        if ($this->image === null) {
            return $this->video_url !== null;
        }

        return ($this->image_meta['path'] ?? null) !== $this->image;
    }
}

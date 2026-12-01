<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Fields;

use Atrium\Admin\Contracts\KeepsOwnValue;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\FieldContext;
use Atrium\Gallery\Models\Item;
use Atrium\Gallery\Video\VideoLink;
use Atrium\Gallery\Video\VideoPreview;
use Closure;
use Illuminate\Database\Eloquent\Model;

/**
 * An album's photos and videos, on the album's own form: added in bulk, put in
 * order by dragging, captioned in each language.
 *
 *     AlbumItemsField::make('album_items')->tab('items')
 *
 * The value is the whole list, in order. An item left out of it is deleted;
 * the files it showed stay on the disk, where other records may use them.
 */
final class AlbumItemsField extends Field implements KeepsOwnValue
{
    public const MAX_ITEMS = 1000;

    private const MAX_ADDRESS = 2048;

    private const MAX_CAPTION = 1000;

    public function getType(): string
    {
        return 'albumItems';
    }

    /**
     * @return array<int,mixed>
     */
    public function getValidationRules(?FieldContext $context = null): array
    {
        return [...$this->baseValidationRules($context), 'array', 'list', 'max:'.self::MAX_ITEMS, static function (string $attribute, mixed $value, Closure $fail): void {
            foreach (is_array($value) ? array_values($value) : [] as $index => $item) {
                $error = self::errorIn($item);

                if ($error !== null) {
                    $fail(__("atrium-gallery::gallery.errors.{$error}", ['number' => $index + 1]));

                    return;
                }
            }
        }];
    }

    public function readValue(Model $record): array
    {
        return Item::query()
            ->where('album_id', $record->getKey())
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->map(static function (Item $item): array {
                $caption = $item->getTranslations('caption');
                // jsonb keeps the languages in an order of its own.
                ksort($caption);

                return [
                    'id' => $item->id,
                    'image' => $item->image,
                    'video_url' => $item->video_url,
                    'video_file' => $item->video_file,
                    'caption' => $caption,
                ];
            })
            ->values()
            ->all();
    }

    public function writeValue(Model $record, mixed $value): void
    {
        if (! is_array($value)) {
            return;
        }

        $items = Item::query()->where('album_id', $record->getKey())->get()->keyBy('id');
        $sort = 0;

        foreach ($value as $sent) {
            if (! is_array($sent)) {
                continue;
            }

            // A new item, one an earlier place of the list has taken, or one
            // deleted since the version being restored was saved.
            $item = $items->pull((int) ($sent['id'] ?? null)) ?? new Item(['album_id' => $record->getKey()]);

            $this->fillItem($item, $sent);
            $item->sort = ++$sort;
            $item->save();
        }

        foreach ($items as $item) {
            $item->delete();
        }
    }

    public function valueSchema(): array
    {
        $address = ['type' => ['string', 'null'], 'maxLength' => self::MAX_ADDRESS];

        return [
            'schema' => ['type' => 'array', 'maxItems' => self::MAX_ITEMS, 'items' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => ['integer', 'null'], 'minimum' => 1],
                    'image' => $address,
                    'video_url' => $address,
                    'video_file' => $address,
                    'caption' => ['type' => 'object', 'additionalProperties' => ['type' => ['string', 'null'], 'maxLength' => self::MAX_CAPTION]],
                ],
            ]],
            'note' => 'The album\'s photos and videos in order: send the whole list, an item left out is deleted. "id" is the item (leave it out for a new one). A photo has "image" (a path returned by the upload). A video has "video_url" (YouTube, VK Video or Rutube) or "video_file" (an mp4 or webm file), and may have "image" as its preview; for YouTube and Rutube links the preview is fetched when "image" is empty. "caption" holds a text per language code.',
        ];
    }

    protected function getFieldProps(): array
    {
        return [
            'texts' => __('atrium-gallery::gallery.items'),
            'uploadUrl' => route('admin.upload', [], false),
            'videoUploadUrl' => route('admin.gallery.video', [], false),
            'maxItems' => self::MAX_ITEMS,
            'imageMaxSize' => (int) config('atrium.uploads.max_size', 10240),
            'videoMaxSize' => config()->integer('atrium-gallery.video_max_size'),
        ];
    }

    /**
     * @param  array<array-key,mixed>  $sent
     */
    private function fillItem(Item $item, array $sent): void
    {
        $link = self::text($sent['video_url'] ?? null);
        $image = self::text($sent['image'] ?? null);

        // A preview fetched for the previous link does not belong to the new
        // one; a picture the editor uploaded stays.
        if ($link !== $item->video_url && $image === $item->image && str_contains((string) $image, '/'.VideoPreview::DIRECTORY.'/')) {
            $image = null;
        }

        $caption = is_array($sent['caption'] ?? null) ? $sent['caption'] : [];

        $item->fill(['image' => $image, 'video_url' => $link, 'video_file' => self::text($sent['video_file'] ?? null)]);
        $item->replaceTranslations('caption', array_filter(array_map(self::text(...), $caption), static fn (?string $text): bool => $text !== null));
    }

    /**
     * What is wrong with an item of the sent list, as a key of
     * atrium-gallery::gallery.errors; null when nothing is.
     */
    private static function errorIn(mixed $item): ?string
    {
        if (! is_array($item)) {
            return 'item';
        }

        $id = $item['id'] ?? null;

        if ($id !== null && filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
            return 'item';
        }

        foreach (['image', 'video_url', 'video_file'] as $key) {
            $value = $item[$key] ?? null;

            if ($value !== null && (! is_string($value) || mb_strlen($value) > self::MAX_ADDRESS)) {
                return $key;
            }
        }

        $link = self::text($item['video_url'] ?? null);
        $file = self::text($item['video_file'] ?? null);

        if ($link !== null && VideoLink::parse($link) === null) {
            return 'video_url';
        }

        if ($file !== null && preg_match('#\.(mp4|webm)(\?\S*)?$#i', $file) !== 1) {
            return 'video_file';
        }

        if ($link !== null && $file !== null) {
            return 'two_videos';
        }

        if ($link === null && $file === null && self::text($item['image'] ?? null) === null) {
            return 'empty';
        }

        return self::isCaption($item['caption'] ?? null) ? null : 'caption';
    }

    /**
     * A text per language, or nothing: an empty one arrives as an empty list.
     */
    private static function isCaption(mixed $caption): bool
    {
        if ($caption === null || $caption === []) {
            return true;
        }

        if (! is_array($caption) || array_is_list($caption)) {
            return false;
        }

        foreach ($caption as $text) {
            if ($text !== null && (! is_string($text) || mb_strlen($text) > self::MAX_CAPTION)) {
                return false;
            }
        }

        return true;
    }

    /**
     * The text without the spaces around it; null when there is none.
     */
    private static function text(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : '';

        return $value === '' ? null : $value;
    }
}

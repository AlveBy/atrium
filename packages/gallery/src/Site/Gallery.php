<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Site;

use Atrium\Admin\Support\Cdn;
use Atrium\Admin\Support\MediaUrl;
use Atrium\Gallery\Images\Copies;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Atrium\Gallery\Video\VideoLink;

/**
 * An album as the site draws it: the addresses of each picture at the widths
 * it is shown, and what each tile opens.
 *
 * @phpstan-type Picture array{src:string,srcset:string|null,full:string,fullSrcset:string|null,width:int|null,height:int|null}
 * @phpstan-type Tile array{kind:'photo'|'embed'|'video',href:string,picture:Picture|null,caption:string|null,alt:string,embed:string|null,video:string|null,added:string|null}
 */
final class Gallery
{
    /** What a tile of the grid shows when the browser ignores the srcset. */
    private const TILE = 640;

    /** The widest picture a tile can ask for, on a dense screen. */
    private const TILE_MAX = 1280;

    /** The widest picture the viewer asks for. */
    private const FULL = 1920;

    public function __construct(private readonly Copies $copies) {}

    /**
     * A file of the package's resources, such as "css/gallery.css".
     */
    public static function resource(string $name): string
    {
        return dirname(__DIR__, 2)."/resources/{$name}";
    }

    /**
     * The addresses of a stored picture; null when there is none. A CDN that
     * resizes pictures makes the widths itself, otherwise the copies on the
     * disk are offered.
     *
     * @param  array<array-key,mixed>|null  $meta  what Copies::make() told of it
     * @return Picture|null
     */
    public function picture(?string $image, ?array $meta): ?array
    {
        $url = MediaUrl::to($image);

        if ($image === null || $url === null) {
            return null;
        }

        // What is known of another picture, replaced since, says nothing.
        $meta = ($meta['path'] ?? null) === $image ? $meta : [];
        $width = is_int($meta['width'] ?? null) ? $meta['width'] : null;
        $size = ['width' => $width, 'height' => is_int($meta['height'] ?? null) ? $meta['height'] : null];

        if (Cdn::srcset($url) !== null) {
            return [
                'src' => Cdn::image($url, self::TILE),
                'srcset' => Cdn::srcset($url, self::TILE_MAX),
                'full' => Cdn::image($url, self::FULL),
                'fullSrcset' => Cdn::srcset($url, self::FULL),
                ...$size,
            ];
        }

        $widths = [];

        foreach (is_array($meta['widths'] ?? null) ? $meta['widths'] : [] as $copy) {
            $at = (int) $copy;
            $widths[$at] = MediaUrl::to($this->copies->address($image, $at));
        }

        // A picture that is not on the uploads disk has no copies to offer.
        $widths = array_filter($widths);

        // The original, unless it is heavier than any screen needs.
        if ($width !== null && $width <= self::FULL) {
            $widths[$width] = $url;
        }

        return [
            'src' => $widths[self::TILE] ?? $url,
            'srcset' => self::srcset(array_filter($widths, static fn (int $width): bool => $width <= self::TILE_MAX, ARRAY_FILTER_USE_KEY)),
            'full' => $widths === [] ? $url : $widths[max(array_keys($widths))],
            'fullSrcset' => self::srcset($widths),
            ...$size,
        ];
    }

    /**
     * The photos and videos of an album, in its order, in the visitor's
     * language.
     *
     * @return array<int,Tile>
     */
    public function tiles(Album $album): array
    {
        $tiles = [];

        foreach ($album->items as $item) {
            $tile = $this->tile($item);

            if ($tile === null) {
                continue;
            }

            $caption = trim((string) $item->caption);
            $key = $tile['kind'] === 'photo' ? 'photo_alt' : 'video_alt';

            $tiles[] = [
                ...$tile,
                'caption' => $caption === '' ? null : $caption,
                'added' => $item->created_at?->toAtomString(),
                'alt' => $caption !== '' ? $caption : __("atrium-gallery::gallery.site.{$key}", ['album' => $album->name, 'number' => count($tiles) + 1]),
            ];
        }

        return $tiles;
    }

    /**
     * An album's cover: the one chosen, else its first picture.
     *
     * @return Picture|null
     */
    public function cover(Album $album): ?array
    {
        $chosen = $this->picture($album->picture, $album->picture_meta);

        if ($chosen !== null) {
            return $chosen;
        }

        $first = $album->items->first(static fn (Item $item): bool => $item->image !== null);

        return $first === null ? null : $this->picture($first->image, $first->image_meta);
    }

    /**
     * What a tile is and opens; null for an item with nothing to show.
     *
     * @return array{kind:'photo'|'embed'|'video',href:string,picture:Picture|null,embed:string|null,video:string|null}|null
     */
    private function tile(Item $item): ?array
    {
        $picture = $this->picture($item->image, $item->image_meta);
        $file = MediaUrl::to($item->video_file);

        if ($file !== null) {
            return ['kind' => 'video', 'href' => $file, 'picture' => $picture, 'embed' => null, 'video' => $file];
        }

        $link = $item->video_url === null ? null : VideoLink::parse($item->video_url);

        if ($link !== null) {
            return ['kind' => 'embed', 'href' => $link->watchUrl(), 'picture' => $picture, 'embed' => $link->embedUrl(), 'video' => null];
        }

        return $picture === null ? null : ['kind' => 'photo', 'href' => $picture['full'], 'picture' => $picture, 'embed' => null, 'video' => null];
    }

    /**
     * @param  array<int,string>  $widths  addresses by width
     */
    private static function srcset(array $widths): ?string
    {
        if (count($widths) < 2) {
            return null;
        }

        ksort($widths);

        // A space would end the address inside a srcset.
        return implode(', ', array_map(
            static fn (int $width, string $url): string => str_replace(' ', '%20', $url)." {$width}w",
            array_keys($widths),
            $widths,
        ));
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Builder;

use Atrium\Admin\Auth\Permissions;
use Atrium\Admin\Builder\BlockType;
use Atrium\Admin\Builder\SearchesRecords;
use Atrium\Admin\Fields\BelongsToField;
use Atrium\Admin\Fields\GalleryField;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Site\Gallery;
use Atrium\Theme\Builder\Blocks\GalleryBlock;

/**
 * The "Gallery" block of the page builder, with an album to show. It takes the
 * place of the theme's block under the same key: a block with pictures of its
 * own, saved before or after, is drawn as it always was.
 */
final class AlbumGalleryBlock extends BlockType implements SearchesRecords
{
    private const SOURCE = 'albums';

    public function label(): string
    {
        return __('atrium-theme::builder.types.gallery');
    }

    public function fields(): array
    {
        return [
            $this->album()
                ->label(__('atrium-gallery::gallery.block.album'))
                ->hint(__('atrium-gallery::gallery.block.hint')),
            GalleryField::make('images')->label(__('atrium-theme::builder.fields.images')),
        ];
    }

    public function view(): string
    {
        return 'atrium-gallery::builder.gallery';
    }

    public function data(array $settings): ?array
    {
        $id = $settings['album'] ?? null;

        if ($id === null || $id === '') {
            return (new GalleryBlock)->data($settings);
        }

        // An album deleted, switched off or belonging to another site since.
        $album = is_int($id) || (is_string($id) && ctype_digit($id)) ? Album::query()->where('active', true)->find((int) $id) : null;
        $tiles = $album === null ? [] : app(Gallery::class)->tiles($album);

        return $tiles === [] ? null : ['tiles' => $tiles];
    }

    public function styles(): array
    {
        return [Gallery::resource('css/gallery.css')];
    }

    public function scripts(): array
    {
        return [Gallery::resource('js/gallery.js')];
    }

    public function searchRecords(string $source, string $text, int $page): ?array
    {
        if ($source !== self::SOURCE || app(Permissions::class)->currentMay('gallery_albums', Permissions::VIEW) !== true) {
            return null;
        }

        return $this->album()->search($text, $page);
    }

    private function album(): BelongsToField
    {
        return BelongsToField::make('album')
            ->model(Album::class)
            ->searchRoute(route('admin.site-builder.records', ['type' => 'gallery', 'source' => self::SOURCE], false));
    }
}

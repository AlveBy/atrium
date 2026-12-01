<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Models;

use Atrium\Admin\Columns\BooleanColumn;
use Atrium\Admin\Columns\ImageColumn;
use Atrium\Admin\Columns\TextColumn;
use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Contracts\HasSeoFields;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\ContentField;
use Atrium\Admin\Fields\ImageField;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SlugField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Support\MediaUrl;
use Atrium\Admin\Traits\BelongsToSite;
use Atrium\Admin\Traits\HasAdminSeo;
use Atrium\Admin\Traits\HasAdminTabs;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Atrium\Admin\Traits\Translatable;
use Atrium\Gallery\Fields\AlbumItemsField;
use Atrium\Gallery\Images\Processor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An album of photos and videos. The name, the address and the description are
 * written per language; the cover (`picture`) and the items are the same in
 * all of them, with captions of their own.
 *
 * @property int $id
 * @property int|null $site_id
 * @property string $name
 * @property string $code
 * @property string|null $description
 * @property bool $active
 * @property int $sort
 * @property string|null $picture
 * @property array<string,mixed>|null $picture_meta
 * @property int|null $items_count
 */
class Album extends Model implements Administrable, HasSeoFields
{
    use BelongsToSite, HasAdminSeo, HasAdminTabs, InteractsWithAdmin, Translatable;

    protected $table = 'gallery_albums';

    /** @var array<int,string> */
    protected array $translatable = ['name', 'code', 'description'];

    protected $fillable = ['site_id', 'name', 'code', 'description', 'active', 'sort', 'picture'];

    protected function casts(): array
    {
        return ['active' => 'boolean', 'sort' => 'integer', 'picture_meta' => 'array'];
    }

    protected static function booted(): void
    {
        static::saved(static function (Album $album): void {
            if ($album->picture !== null && ($album->picture_meta['path'] ?? null) !== $album->picture) {
                $id = $album->id;
                defer(static fn () => app(Processor::class)->album($id));
            }
        });
    }

    /**
     * @return HasMany<Item,$this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class)->orderBy('sort')->orderBy('id');
    }

    /**
     * The picture shared in social networks: the one of the SEO tab, else the
     * cover, else the first picture of the album.
     */
    public function getOgImage(): ?string
    {
        return MediaUrl::to($this->seoMeta?->og_image ?: ($this->picture ?: $this->items()->whereNotNull('image')->first()?->image));
    }

    public static function getAdminLabel(): string
    {
        return __('atrium-gallery::gallery.modules.albums');
    }

    /**
     * What visitors see above the list of albums.
     */
    public static function getPublicLabel(): string
    {
        return __('atrium-gallery::gallery.site.title');
    }

    public static function getAdminCreateLabel(): string
    {
        return __('atrium-gallery::gallery.create');
    }

    public static function getAdminRoutePrefix(): string
    {
        return 'gallery_albums';
    }

    public static function getDefaultSortColumn(): string
    {
        return 'sort';
    }

    public static function getDefaultSortDirection(): string
    {
        return 'asc';
    }

    /**
     * The albums as covers, and an album as its photos and videos.
     */
    public static function themeView(string $page): ?string
    {
        return match ($page) {
            'index' => 'atrium-gallery::index',
            'page' => 'atrium-gallery::album',
            default => null,
        };
    }

    public static function getAdminTabs(): array
    {
        return [
            ['name' => 'params', 'label' => __('atrium::fields.tabs.main')],
            ['name' => 'items', 'label' => __('atrium-gallery::gallery.tabs.items')],
            ['name' => 'seo', 'label' => __('atrium::fields.tabs.seo')],
        ];
    }

    public static function getAdministrationFields(): array
    {
        return [
            CheckboxField::make('active')->label(__('atrium::fields.standard.active'))->default(true),
            TextField::make('name')->label(__('atrium-gallery::gallery.fields.name'))->required()->maxLength(255),
            SlugField::make('code')->label(__('atrium::fields.standard.code'))->from('name')->unique('gallery_albums', 'code'),
            NumberField::make('sort')->label(__('atrium::fields.standard.sort'))->default(500),
            ImageField::make('picture')->label(__('atrium-gallery::gallery.fields.cover'))->directory('gallery')
                ->hint(__('atrium-gallery::gallery.hints.cover')),
            ContentField::make('description')->label(__('atrium-gallery::gallery.fields.description')),
            AlbumItemsField::make('album_items')->label(__('atrium-gallery::gallery.fields.items'))->tab('items'),
        ];
    }

    public static function getAdministrationListColumns(): array
    {
        return [
            TextColumn::make('id')->label(__('atrium::fields.standard.id'))->sortable(),
            ImageColumn::make('picture')->label(__('atrium-gallery::gallery.fields.cover')),
            TextColumn::make('name')->label(__('atrium-gallery::gallery.fields.name'))->sortable()->searchable(),
            TextColumn::make('items_count')->label(__('atrium-gallery::gallery.fields.items_count')),
            TextColumn::make('sort')->label(__('atrium::fields.standard.sort'))->sortable(),
            BooleanColumn::make('active')->label(__('atrium::fields.standard.active')),
        ];
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function scopeAdminList(Builder $query): Builder
    {
        return $query->withCount('items');
    }
}

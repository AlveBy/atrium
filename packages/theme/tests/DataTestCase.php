<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Models\Language;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Support\Sites;
use Atrium\Theme\Builder\LayoutRenderer;
use Atrium\Theme\Data\Condition;
use Atrium\Theme\Data\Item;
use Atrium\Theme\Data\Selection;
use Atrium\Theme\Data\Source;
use Atrium\Theme\Data\Sources;
use Atrium\Theme\Tests\Fixtures\Brand;
use Atrium\Theme\Tests\Fixtures\CachedOffer;
use Atrium\Theme\Tests\Fixtures\LinkedStory;
use Atrium\Theme\Tests\Fixtures\Offer;
use Illuminate\Support\Facades\Route;

/**
 * Modules with pages on the site for the data blocks of the site builder:
 * offers (with a record cache and without) and translated stories.
 */
abstract class DataTestCase extends TestCase
{
    /** @var array<int,array<string,mixed>> the blocks of the page at /data-page */
    private array $blocks = [];

    private int $span = 12;

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.resources', [Offer::class, CachedOffer::class, LinkedStory::class]);
        $app['config']->set('atrium.public_urls', [
            ...$app['config']->get('atrium.public_urls'),
            Offer::class => ['prefix' => 'offers'],
            CachedOffer::class => ['prefix' => 'cached-offers'],
            LinkedStory::class => ['prefix' => 'stories'],
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->get('data-page', fn (): string => $this->app->make(LayoutRenderer::class)->render([[
            'id' => 's1',
            'columns' => [['id' => 'c1', 'settings' => ['span' => $this->span], 'blocks' => $this->blocks]],
        ]])->toHtml());
    }

    /**
     * A published offer, with its code from its name.
     *
     * @param  array<string,mixed>  $attributes
     */
    protected function offer(string $name, array $attributes = []): Offer
    {
        return Offer::query()->create(['name' => $name, 'code' => str($name)->slug()->value(), ...$attributes]);
    }

    protected function brand(string $name): Brand
    {
        return Brand::query()->create(['name' => $name, 'xml_id' => $name]);
    }

    protected function secondSite(): Site
    {
        $site = Site::query()->create(['code' => 'second', 'name' => 'Second', 'folder' => 'site2']);
        $this->app->make(Sites::class)->flush();

        return $site;
    }

    protected function language(string $code): void
    {
        Language::query()->create(['code' => $code, 'name' => $code, 'sort' => 200]);
        $this->app->make(ContentLanguages::class)->forgetActive();
    }

    protected function source(string $key = 'offers'): Source
    {
        $source = $this->app->make(Sources::class)->get($key);
        $this->assertNotNull($source);

        return $source;
    }

    /**
     * The titles of a source's records, as a selection finds them.
     *
     * @param  array<int,Condition>  $conditions
     * @return array<int,string>
     */
    protected function titles(array $conditions = [], string $sort = Selection::MODULE_ORDER, bool $descending = false, string $key = 'offers'): array
    {
        $found = $this->source($key)->items(new Selection($conditions, $sort, $descending, 100));

        return array_map(static fn (Item $item): string => $item->title, $found->items());
    }

    /**
     * @param  array<string,mixed>  $settings
     * @return array<string,mixed>
     */
    protected function block(string $type, array $settings = [], string $id = 'b1'): array
    {
        return ['id' => $id, 'type' => $type, 'settings' => $settings];
    }

    /**
     * The page with these blocks as a visitor gets it.
     *
     * @param  array<int,array<string,mixed>>  $blocks
     */
    protected function visit(array $blocks, string $query = '', int $span = 12, string $path = 'data-page'): string
    {
        $this->blocks = $blocks;
        $this->span = $span;

        return (string) $this->get('/'.$path.($query === '' ? '' : '?'.$query))->assertOk()->getContent();
    }

    /**
     * The titles on the cards of a page, in their order.
     *
     * @return array<int,string>
     */
    protected function cards(string $html): array
    {
        preg_match_all('~<h3><a href="[^"]*">([^<]*)</a></h3>~', $html, $found);

        return array_map(static fn (string $title): string => html_entity_decode($title, ENT_QUOTES), $found[1]);
    }
}

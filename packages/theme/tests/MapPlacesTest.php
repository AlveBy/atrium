<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Builder\BlockType;
use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Cache\RecordCache;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Maps\Pin;
use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Modules\Settings;
use Atrium\Theme\Data\HasPlaces;
use Atrium\Theme\Data\Source;
use Atrium\Theme\Data\Sources;
use Atrium\Theme\Tests\Fixtures\CachedOffice;
use Atrium\Theme\Tests\Fixtures\FixedPlaces;
use Atrium\Theme\Tests\Fixtures\Offer;
use Atrium\Theme\Tests\Fixtures\Office;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The map block with the places of a module's records, and on the providers
 * besides OpenStreetMap. The keys here are made up.
 */
final class MapPlacesTest extends DataTestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.resources', [Offer::class, Office::class, CachedOffice::class]);
        $app['config']->set('atrium.public_urls', [
            ...$app['config']->get('atrium.public_urls'),
            Office::class => ['prefix' => 'offices'],
            CachedOffice::class => ['prefix' => 'cached-offices'],
        ]);
    }

    /**
     * @param  array<string,mixed>  $attributes
     */
    private function office(string $name, array $attributes = []): void
    {
        Office::query()->create(['name' => $name, 'code' => str($name)->slug()->value(), ...$attributes]);
    }

    private function places(string $key): HasPlaces
    {
        $source = $this->source($key);
        $this->assertInstanceOf(HasPlaces::class, $source);

        return $source;
    }

    private function map(): BlockType
    {
        $type = $this->app->make(BlockTypes::class)->get('map');
        $this->assertNotNull($type);

        return $type;
    }

    /**
     * @param  array<string,mixed>  $settings
     * @return array<string,mixed>
     */
    private function field(array $settings, string $name): array
    {
        foreach ($this->map()->fieldsFor($settings) as $field) {
            if ($field->getName() === $name) {
                return $field->toArray();
            }
        }

        $this->fail("The map block has no setting \"{$name}\".");
    }

    private function accepts(string $name, mixed $value, string $source = ''): bool
    {
        $field = array_values(array_filter($this->map()->fieldsFor(['source' => $source]), static fn (Field $field): bool => $field->getName() === $name))[0];

        return Validator::make([$name => $value], [$name => $field->getValidationRules()])->passes();
    }

    /**
     * @return array<string,array{string}>
     */
    public static function offices(): array
    {
        return ['without a record cache' => ['offices'], 'from the record cache' => ['cached_offices']];
    }

    #[DataProvider('offices')]
    public function test_the_places_are_those_of_the_records_a_visitor_may_open(string $key): void
    {
        $path = str_replace('_', '-', $key);
        $this->office('Second', ['sort' => 20, 'location' => '3,4', 'entrance' => '9,9']);
        $this->office('First', ['sort' => 10, 'location' => ['lat' => 1, 'lng' => 2, 'address' => 'Pier 1'], 'entrance' => '9,9']);
        $this->office('No point', ['sort' => 1, 'entrance' => '9,9']);
        $this->office('Garbled', ['sort' => 5, 'location' => 'Minsk']);
        $this->office('Hidden', ['sort' => 1, 'active' => false, 'location' => '5,6']);
        $this->office('No page', ['sort' => 1, 'code' => null, 'location' => '5,6']);

        $pins = $this->places($key)->places(100);

        $this->assertSame(['First', 'Second'], array_map(static fn (Pin $pin): string => $pin->title, $pins));
        $this->assertSame([$this->root()."/{$path}/first", $this->root()."/{$path}/second"], array_map(static fn (Pin $pin): ?string => $pin->url, $pins));
        $this->assertSame([1.0, 2.0, 'Pier 1'], [$pins[0]->location->latitude, $pins[0]->location->longitude, $pins[0]->location->address]);
        $this->assertSame([3.0, 4.0], [$pins[1]->location->latitude, $pins[1]->location->longitude]);
    }

    #[DataProvider('offices')]
    public function test_no_more_places_are_read_than_asked_for(string $key): void
    {
        $this->office('Nowhere', ['sort' => 1]);

        foreach (['A' => 2, 'B' => 3, 'C' => 4] as $name => $sort) {
            $this->office($name, ['sort' => $sort, 'location' => "{$sort},{$sort}"]);
        }

        // A record without a point takes none of the places.
        $this->assertSame(['A', 'B'], array_map(static fn (Pin $pin): string => $pin->title, $this->places($key)->places(2)));
    }

    #[DataProvider('offices')]
    public function test_the_list_the_places_were_read_from_is_remembered_for_the_page_cache(string $key): void
    {
        $this->office('A', ['location' => '1,2']);
        $cache = $this->app->make(RecordCache::class);
        $cache->reset();

        $this->places($key)->places(10);

        $this->assertContains('list:'.($key === 'offices' ? Office::class : CachedOffice::class), $cache->readNames());
    }

    public function test_cached_places_are_read_once(): void
    {
        $this->office('A', ['location' => '1,2']);
        $this->places('cached_offices')->places(10);
        DB::enableQueryLog();

        $this->assertCount(1, $this->places('cached_offices')->places(10));

        $this->assertSame([], preg_grep('/from [`"]offices[`"]/', array_column(DB::getQueryLog(), 'query')));
    }

    public function test_a_module_has_places_when_a_map_field_of_its_form_has_a_column(): void
    {
        $this->assertTrue($this->places('offices')->hasPlaces());
        $this->assertTrue($this->places('cached_offices')->hasPlaces());
        $this->assertFalse($this->places('offers')->hasPlaces());

        $this->offer('Chair');

        $this->assertSame([], $this->places('offers')->places(10));
    }

    public function test_the_block_offers_the_modules_that_have_places(): void
    {
        Hook::register(Sources::REGISTRY, 'plain', $this->createStub(Source::class));
        Hook::register(Sources::REGISTRY, 'depots', new FixedPlaces);

        $source = $this->field([], 'source');

        $this->assertSame([
            ['value' => 'offices', 'label' => 'Offices'],
            ['value' => 'cached_offices', 'label' => 'Offices'],
            ['value' => 'depots', 'label' => 'Depots'],
        ], $source['options']);
        $this->assertSame('Places from a module', $source['label']);
        $this->assertSame(['', 'offices', 'cached_offices', 'depots'], array_keys($this->map()->variants()));
        $this->assertTrue($this->accepts('source', 'offices'));
        $this->assertTrue($this->accepts('source', null));
        $this->assertFalse($this->accepts('source', 'offers'));
        $this->assertFalse($this->accepts('source', 'plain'));
    }

    public function test_a_module_is_offered_only_to_who_may_view_it(): void
    {
        $user = AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-secret']);
        $user->roles()->attach(AdminRole::query()->create(['name' => 'Cached', 'permissions' => ['cached_offices.view']]));
        $this->actingAs($user, 'admin');

        $this->assertSame(['cached_offices'], array_column($this->field([], 'source')['options'], 'value'));
        $this->assertSame(['', 'cached_offices'], array_keys($this->map()->variants()));
        $this->assertFalse($this->accepts('source', 'offices'));
    }

    public function test_no_module_is_taken_from_who_may_view_none(): void
    {
        $this->actingAs(AdminUser::query()->create(['name' => 'Guest', 'email' => 'guest@example.com', 'password' => 'secret-secret']), 'admin');

        $this->assertSame([], $this->field([], 'source')['options']);
        $this->assertFalse($this->accepts('source', 'offices'));
        $this->assertTrue($this->accepts('source', null));
    }

    public function test_a_block_with_a_module_asks_for_a_limit_in_place_of_a_point(): void
    {
        $names = array_map(static fn (Field $field): string => $field->getName(), $this->map()->fieldsFor(['source' => 'offices']));
        $limit = $this->field(['source' => 'offices'], 'limit');

        $this->assertSame(['source', 'provider', 'zoom', 'limit'], $names);
        $this->assertSame(['Records at most', 1.0, 500.0, 100], [$limit['label'], $limit['min'], $limit['max'], $limit['default']]);

        foreach ([[1, true], [500, true], ['20', true], [0, false], [501, false], [1.5, false]] as [$value, $accepted]) {
            $this->assertSame($accepted, $this->accepts('limit', $value, 'offices'), var_export($value, true));
        }
    }

    public function test_the_block_takes_the_providers_there_are(): void
    {
        $provider = $this->field([], 'provider');

        $this->assertSame(['osm', 'yandex', 'google'], array_column($provider['options'], 'value'));
        $this->assertTrue($this->accepts('provider', 'google'));
        $this->assertTrue($this->accepts('provider', null));
        $this->assertFalse($this->accepts('provider', 'here'));
    }

    public function test_the_block_gives_the_places_of_its_module(): void
    {
        $this->office('Central', ['location' => '1,2']);

        $data = $this->map()->data(['source' => 'offices', 'point' => '48,2', 'address' => 'Ignored']);

        $this->assertSame(['pins', 'provider', 'zoom', 'address'], array_keys((array) $data));
        $this->assertSame(['Central'], array_map(static fn (Pin $pin): string => $pin->title, $data['pins']));
        $this->assertSame([null, 15, ''], [$data['provider'], $data['zoom'], $data['address']]);

        $chosen = $this->map()->data(['source' => 'offices', 'provider' => 'google', 'zoom' => '5']);

        $this->assertSame(['google', 5], [$chosen['provider'] ?? null, $chosen['zoom'] ?? null]);
    }

    /**
     * @return array<string,array{array<string,mixed>,int}>
     */
    public static function limits(): array
    {
        return [
            'nothing stored' => [[], 100],
            'a word' => [['limit' => 'all'], 100],
            'written as text' => [['limit' => '5'], 5],
            'a fraction loses its tail' => [['limit' => 3.9], 3],
            'the fewest' => [['limit' => 1], 1],
            'none' => [['limit' => 0], 1],
            'the most' => [['limit' => 500], 500],
            'too many' => [['limit' => 600], 500],
        ];
    }

    /**
     * @param  array<string,mixed>  $settings
     */
    #[DataProvider('limits')]
    public function test_a_stored_limit_is_brought_into_range(array $settings, int $limit): void
    {
        $depots = new FixedPlaces;
        Hook::register(Sources::REGISTRY, 'depots', $depots);

        $this->assertNull($this->map()->data(['source' => 'depots', ...$settings]));
        $this->assertSame([$limit], $depots->asked);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function nothingToDraw(): array
    {
        return [
            'a module that is gone' => ['shops'],
            'a source without places' => ['plain'],
            'a module without a map field' => ['offers'],
            'a module with no places yet' => ['offices'],
        ];
    }

    #[DataProvider('nothingToDraw')]
    public function test_a_block_with_nothing_to_show_is_left_out(string $source): void
    {
        Hook::register(Sources::REGISTRY, 'plain', $this->createStub(Source::class));

        // A point left from before does not stand in for the module's.
        $this->assertNull($this->map()->data(['source' => $source, 'point' => '1,2']));
    }

    public function test_one_place_is_a_frame_on_openstreetmap_and_a_map_elsewhere(): void
    {
        $settings = ['point' => '48.8584, 2.2945', 'address' => 'Champ de Mars', 'zoom' => 12];

        // A provider without a key is OpenStreetMap.
        $this->assertArrayHasKey('src', (array) $this->map()->data([...$settings, 'provider' => 'google']));

        config(['atrium.maps.google_api_key' => 'fake-google-key']);

        $google = $this->map()->data([...$settings, 'provider' => 'google']);

        $this->assertSame(['pins', 'provider', 'zoom', 'address'], array_keys((array) $google));
        $this->assertCount(1, $google['pins']);
        $this->assertSame([48.8584, 2.2945, '', null], [$google['pins'][0]->location->latitude, $google['pins'][0]->location->longitude, $google['pins'][0]->title, $google['pins'][0]->url]);
        $this->assertSame(['google', 12, 'Champ de Mars'], [$google['provider'], $google['zoom'], $google['address']]);
        // The site is still on OpenStreetMap.
        $this->assertArrayHasKey('src', (array) $this->map()->data($settings));
    }

    public function test_a_block_without_a_provider_follows_the_sites(): void
    {
        $this->app->make(Settings::class)->save('maps', ['provider' => 'yandex', 'yandex_api_key' => 'fake-yandex-key']);

        $site = $this->map()->data(['point' => '1,2']);

        $this->assertArrayHasKey('pins', (array) $site);
        $this->assertNull($site['provider']);
        $this->assertArrayHasKey('src', (array) $this->map()->data(['point' => '1,2', 'provider' => 'osm']));
    }

    public function test_a_page_draws_the_places_of_a_module_on_one_map(): void
    {
        $this->office('Central', ['sort' => 1, 'location' => '1,2']);
        $this->office('Harbour', ['sort' => 2, 'location' => '3,4']);

        $html = $this->visit([$this->block('map', ['source' => 'offices', 'zoom' => 7])]);

        $this->assertStringContainsString('class="atrium-map-wrap b-map-places" data-atrium-map="', $html);
        $this->assertStringContainsString('&quot;provider&quot;:&quot;osm&quot;', $html);
        $this->assertStringContainsString('&quot;zoom&quot;:7', $html);
        $this->assertStringContainsString('aria-label="Map"', $html);
        $this->assertStringContainsString('<a href="'.$this->root().'/offices/central">Central</a>', $html);
        $this->assertStringContainsString('<a href="'.$this->root().'/offices/harbour">Harbour</a>', $html);
        $this->assertStringNotContainsString('<iframe', $html);
        $this->assertStringNotContainsString('<figcaption>', $html);
    }

    public function test_a_page_with_two_maps_has_their_styles_once(): void
    {
        $this->office('Central', ['location' => '1,2']);

        $html = $this->visit([
            $this->block('map', ['source' => 'offices']),
            $this->block('map', ['source' => 'offices'], 'b2'),
        ]);

        $this->assertSame(2, substr_count($html, 'data-atrium-map-canvas role="group"'));
        $this->assertSame(1, substr_count($html, '.atrium-map-popup a {'));
    }

    public function test_one_place_on_another_provider_is_named_after_its_address(): void
    {
        config(['atrium.maps.yandex_api_key' => 'fake-yandex-key']);

        $html = $this->visit([$this->block('map', ['point' => '1,2', 'provider' => 'yandex', 'address' => ['en' => 'Pier 1']])]);

        $this->assertStringContainsString('&quot;provider&quot;:&quot;yandex&quot;', $html);
        $this->assertStringContainsString('aria-label="Pier 1"', $html);
        $this->assertStringContainsString('<span class="b-map-address">Pier 1</span>', $html);
        $this->assertStringNotContainsString('<iframe', $html);
        $this->assertStringNotContainsString('Open the map', $html);
    }
}

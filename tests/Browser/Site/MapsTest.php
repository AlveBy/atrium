<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Site;

use Atrium\Pages\Models\Page;
use Atrium\Stores\Models\Store;
use Laravel\Dusk\Browser;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Browser\Admin\AdminTestCase;
use Tests\Browser\Admin\Concerns\EditsPageBlocks;
use Tests\Browser\Concerns\FakesMaps;

/**
 * <x-atrium::map> on a page of the site: every store of the module on the map,
 * each marker with a balloon that leads to its page. The providers are
 * stand-ins (tests/Browser/Fakes/maps).
 */
final class MapsTest extends AdminTestCase
{
    use EditsPageBlocks, FakesMaps;

    private const MAP = '[data-atrium-map]';

    private const SCRIPT = 'script[src*="/vendor/atrium/assets/site-"]';

    public function test_every_store_is_on_the_map_with_a_balloon_to_its_page(): void
    {
        $this->stores();
        $this->contacts();

        $this->withFakeMaps(function (): void {
            $this->browse(function (Browser $browser): void {
                $browser->visit('/camp')
                    ->assertPresent(self::SCRIPT)
                    ->scrollIntoView(self::MAP)
                    ->waitFor(self::MAP.'[data-atrium-map-state="ready"]')
                    ->assertMissing('[data-atrium-map-error]')
                    // The list stays for screen readers.
                    ->assertPresent('[data-atrium-map-list] a[href$="/stores/riverside-outlet"]');
                $this->assertCount(2, $browser->elements('.atrium-map-pin'));

                $browser->click('.atrium-map-pin[title="City centre"]')
                    ->waitFor('.leaflet-popup-content a')
                    ->assertSeeIn('.leaflet-popup-content', 'City centre')
                    ->assertSeeIn('.leaflet-popup-content', '12 Market Street')
                    ->screenshot('maps/site')
                    ->click('.leaflet-popup-content a')
                    ->waitForLocation('/stores/city-centre')
                    ->assertSeeIn('h1', 'City centre');
            });
        });
    }

    public function test_the_map_is_drawn_only_when_it_comes_near_the_screen(): void
    {
        $this->stores();
        $far = $this->textBlock('t1', str_repeat('Read on.</p><p>', 80));
        $this->pageOf([[[$far, $this->mapBlock()]]]);
        Page::query()->create(['name' => 'Words', 'code' => 'words', 'layout' => $this->layoutOf([[[$this->textBlock('t1', 'No map here.')]]])]);

        $this->withFakeMaps(function (): void {
            $this->browse(function (Browser $browser): void {
                $browser->resize(1200, 700)->visit('/camp')->waitFor(self::MAP)->pause(500);
                $this->assertNull($browser->script('return document.querySelector("'.self::MAP.'").dataset.atriumMapState ?? null;')[0]);
                $browser->assertMissing('.leaflet-container')
                    ->scrollIntoView(self::MAP)
                    ->waitFor(self::MAP.'[data-atrium-map-state="ready"]')
                    ->assertPresent('.leaflet-container');

                // A page without a map asks for no map script.
                $browser->visit('/words')->assertSee('No map here.')->assertMissing(self::SCRIPT);
                $browser->resize(1920, 1080);
            });
        });
    }

    /** @return array<string,array{string,string}> */
    public static function providers(): array
    {
        return [
            'Yandex Maps' => ['yandex', '.fake-placemark'],
            'Google Maps' => ['google', '.fake-marker'],
        ];
    }

    #[DataProvider('providers')]
    public function test_the_map_of_a_provider_with_a_key(string $provider, string $marker): void
    {
        $this->stores();
        $this->contacts();

        $this->withFakeMaps(function () use ($provider, $marker): void {
            $this->chooseMaps($provider, "fake-{$provider}-key");

            $this->browse(function (Browser $browser) use ($provider, $marker): void {
                $browser->visit('/camp')
                    ->scrollIntoView(self::MAP)
                    ->waitFor(self::MAP.'[data-atrium-map-state="ready"]')
                    ->assertAttribute(".fake-{$provider}", 'data-key', "fake-{$provider}-key")
                    // The page scrolls past the map.
                    ->assertAttribute(".fake-{$provider}", 'data-scroll-zoom', 'off');
                $this->assertCount(2, $browser->elements($marker));

                $browser->click($marker.'[title="City centre"]')
                    ->waitFor('.fake-balloon a')
                    ->assertSeeIn('.fake-balloon', '12 Market Street')
                    ->screenshot("maps/site-{$provider}")
                    ->click('.fake-balloon a')
                    ->waitForLocation('/stores/city-centre');
            });
        });
    }

    public function test_without_the_map_the_stores_are_listed(): void
    {
        $this->stores();
        $this->contacts();

        $this->withFakeMaps(function (): void {
            $this->chooseMaps('yandex', 'fake-yandex-key');

            $this->browse(function (Browser $browser): void {
                $browser->visit('/camp')
                    ->scrollIntoView(self::MAP)
                    ->waitFor(self::MAP.'[data-atrium-map-state="failed"]')
                    ->assertSeeIn('[data-atrium-map-error]', 'The map did not load.')
                    ->assertMissing('[data-atrium-map-canvas]')
                    ->assertSeeIn('[data-atrium-map-list]', 'Riverside outlet')
                    ->screenshot('maps/site-failed')
                    ->clickLink('City centre')
                    ->waitForLocation('/stores/city-centre');
            });
        }, ['ATRIUM_MAPS_YANDEX_SCRIPT' => '/dusk-maps/missing.js']);
    }

    private function stores(): void
    {
        foreach ([
            ['City centre', 'city-centre', 100, ['lat' => 52.52, 'lng' => 13.405, 'address' => '12 Market Street']],
            ['Riverside outlet', 'riverside-outlet', 200, ['lat' => 52.507, 'lng' => 13.444, 'address' => '3 River Road']],
        ] as [$name, $code, $sort, $location]) {
            Store::query()->create(['name' => $name, 'code' => $code, 'sort' => $sort, 'active' => true, 'location' => $location]);
        }
    }

    private function contacts(): void
    {
        $this->pageOf([[[$this->mapBlock()]]]);
    }

    /** @return array<string,mixed> */
    private function mapBlock(): array
    {
        return ['id' => 'm1', 'type' => 'map', 'settings' => ['source' => 'stores']];
    }
}

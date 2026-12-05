<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use Atrium\Admin\Modules\Settings;
use Atrium\Stores\Models\Store;
use Facebook\WebDriver\WebDriverBy;
use Illuminate\Support\Facades\DB;
use Laravel\Dusk\Browser;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Browser\Concerns\FakesMaps;

/**
 * The map field of a store: a point put and dragged with the mouse, found by
 * its address, an area around it, on each provider, and what an editor sees
 * when a map or the search does not answer. The providers are stand-ins
 * (tests/Browser/Fakes/maps).
 */
final class MapFieldTest extends AdminTestCase
{
    use FakesMaps;

    private const CANVAS = '[data-map-canvas]';

    public function test_a_point_is_put_dragged_found_and_given_an_area_on_openstreetmap(): void
    {
        $admin = $this->admin();
        $store = $this->store();

        $this->withFakeMaps(function () use ($admin, $store): void {
            $this->browse(function (Browser $browser) use ($admin, $store): void {
                $browser->loginAs($admin, 'admin');
                $this->openMap($browser, $store, 'osm');
                $browser->assertInputValue('[data-map-value]', '')
                    ->assertMissing('.atrium-map-pin')
                    ->assertMissing('[data-map-fallback]');

                // A click puts the point: right of the centre and below it.
                $this->clickMap($browser, 100, 50);
                $browser->waitFor('.atrium-map-pin');
                [$latitude, $longitude] = $this->point($browser);
                $this->assertLessThan(55.7558, $latitude);
                $this->assertGreaterThan(37.6173, $longitude);

                // The marker is dragged to the left.
                $this->dragWithMouse($browser, '.atrium-map-pin', -150, 0);
                $browser->waitUntil('Number(document.querySelector("[data-map-lng]").value) < '.($longitude - 0.1));
                $this->assertEqualsWithDelta($latitude, $this->point($browser)[0], 0.01);

                $browser->type('[data-map-search]', 'square')
                    ->click('[data-map-search-button]')
                    ->waitFor('[data-map-results] button')
                    ->assertSeeIn('[data-map-results]', 'Red Square, Moscow')
                    ->click('[data-map-results] li:first-child button')
                    ->assertMissing('[data-map-results]')
                    ->assertInputValue('[data-map-value]', '59.9386,30.3141')
                    ->assertInputValue('[data-map-lat]', '59.9386');

                $browser->click('[data-map-draw]')
                    ->assertAttribute('[data-map-draw]', 'aria-pressed', 'true')
                    ->assertSeeIn('[data-map-hint]', 'corners of the area');
                foreach ([[-120, -60], [120, -60], [0, 90]] as $number => [$right, $down]) {
                    $this->clickMap($browser, $right, $down);
                    $browser->waitForTextIn('[data-map-corners]', 'Corners: '.($number + 1));
                }
                // Clicks add corners now: the point has stayed.
                $browser->assertInputValue('[data-map-value]', '59.9386,30.3141');

                $before = $this->corners($browser);
                $this->dragWithMouse($browser, '.atrium-map-corner', -60, 0);
                $browser->waitUntil('document.querySelectorAll(".atrium-map-corner").length === 3');
                $browser->click('[data-map-draw]')
                    ->assertAttribute('[data-map-draw]', 'aria-pressed', 'false')
                    ->assertMissing('.atrium-map-corner')
                    ->assertPresent(self::CANVAS.' path[stroke="#1d4ed8"]')
                    ->screenshot('maps/field');
                $this->assertSame(3, $before);

                $browser->press('[data-action="save"]')->waitFor('[data-flash="success"]');

                $location = $store->fresh()->location;
                $this->assertSame([59.9386, 30.3141], [$location['lat'], $location['lng']]);
                $this->assertCount(3, $location['area']);
                // The dragged corner lies west of where it was put.
                $this->assertLessThan($location['area'][1][1] - 0.001 * 3, $location['area'][0][1]);

                $this->openMap($browser, $store, 'osm');
                $browser->assertSeeIn('[data-map-corners]', 'Corners: 3')
                    ->assertPresent(self::CANVAS.' path[stroke="#1d4ed8"]')
                    ->assertSeeIn('[data-map-draw]', 'Change the area')
                    ->click('[data-map-area-remove]')
                    ->assertMissing('[data-map-corners]')
                    ->assertMissing(self::CANVAS.' path[stroke="#1d4ed8"]')
                    ->click('[data-map-clear]')
                    ->assertInputValue('[data-map-value]', '')
                    ->waitUntilMissing('.atrium-map-pin')
                    ->press('[data-action="save"]')
                    ->waitFor('[data-flash="success"]');
                $this->assertEmpty($store->fresh()->location);
            });
        });
    }

    public function test_a_search_that_finds_nothing_or_does_not_answer_says_so(): void
    {
        $admin = $this->admin();
        $store = $this->store();

        foreach ([
            '/dusk-maps/nothing.json' => 'Nothing found.',
            '/dusk-maps/missing.json' => 'The address search did not answer.',
        ] as $address => $message) {
            $this->withFakeMaps(function () use ($admin, $store, $message): void {
                $this->browse(function (Browser $browser) use ($admin, $store, $message): void {
                    $browser->loginAs($admin, 'admin');
                    $this->openMap($browser, $store, 'osm');
                    $browser->type('[data-map-search]', 'nowhere')
                        ->keys('[data-map-search]', '{enter}')
                        ->waitForTextIn('[data-map-search-message]', $message)
                        ->assertMissing('[data-map-results]')
                        // Enter searched and did not send the form.
                        ->assertPathIs("/admin/stores/{$store->id}/edit")
                        ->assertInputValue('[data-map-value]', '');
                });
            }, ['ATRIUM_MAPS_SEARCH' => $address]);
        }
    }

    public function test_the_provider_and_its_key_are_chosen_on_the_maps_screen(): void
    {
        $admin = $this->admin();
        $store = $this->store();

        $this->withFakeMaps(function () use ($admin, $store): void {
            $this->browse(function (Browser $browser) use ($admin, $store): void {
                $browser->loginAs($admin, 'admin')
                    ->visit('/admin/map-settings')
                    ->waitFor('[data-settings-form]');
                $this->assertInPanel($browser, 'admin.map-settings.index');
                $browser->select('#provider', 'yandex')
                    ->type('#yandex_api_key', 'fake-yandex-key')
                    ->press('[data-action="save"]')
                    ->waitForText('Settings saved.')
                    ->screenshot('maps/settings');

                $stored = (string) DB::table(Settings::TABLE)->where('module', 'maps')->value('values');
                $this->assertStringContainsString('yandex', $stored);
                $this->assertStringNotContainsString('fake-yandex-key', $stored);

                // Saved, the key never comes back to the screen.
                $browser->visit('/admin/map-settings')->waitFor('[data-settings-form]')
                    ->assertSelected('#provider', 'yandex');
                $this->assertStringNotContainsString('fake-yandex-key', $browser->driver->getPageSource());
                $this->assertStringNotContainsString('fake-yandex-key', (string) $browser->inputValue('#yandex_api_key'));

                // The map of the panel is drawn with it.
                $this->openMap($browser, $store, 'yandex');
                $browser->assertAttribute('.fake-yandex', 'data-key', 'fake-yandex-key')
                    ->assertAttribute('.fake-yandex', 'data-lang', 'en_US')
                    ->assertMissing('[data-map-fallback]');
            });
        });
    }

    /**
     * Each provider of another company: its stand-in, what its markers are
     * called there, and where its address search finds a place.
     *
     * @return array<string,array{string,string,string,string,string}>
     */
    public static function providers(): array
    {
        return [
            'Yandex Maps' => ['yandex', '.fake-placemark[data-preset="islands#blueDotIcon"]', '.fake-placemark[data-preset="islands#blueCircleDotIcon"]', 'Yandex found: Minsk', '53.9023,27.5619'],
            'Google Maps' => ['google', '.fake-marker', '.fake-corner', 'Google found: Minsk', '52.2297,21.0122'],
        ];
    }

    #[DataProvider('providers')]
    public function test_a_point_and_an_area_on_a_provider_with_a_key(string $provider, string $marker, string $corner, string $label, string $found): void
    {
        $admin = $this->admin();
        $store = $this->store();

        $this->withFakeMaps(function () use ($admin, $store, $provider, $marker, $corner, $label, $found): void {
            $this->chooseMaps($provider, "fake-{$provider}-key");

            $this->browse(function (Browser $browser) use ($admin, $store, $provider, $marker, $corner, $label, $found): void {
                $browser->loginAs($admin, 'admin');
                $this->openMap($browser, $store, $provider);

                $this->clickMap($browser, 100, 50);
                $browser->waitFor($marker);
                $this->assertEqualsWithDelta(55.7058, $this->point($browser)[0], 0.002);
                $this->assertEqualsWithDelta(37.7173, $this->point($browser)[1], 0.002);

                $this->dragStandIn($browser, $marker, 55.5, 37.5);
                $browser->assertInputValue('[data-map-value]', '55.5,37.5')
                    ->type('[data-map-search]', 'Minsk')
                    ->click('[data-map-search-button]')
                    ->waitForTextIn('[data-map-results]', $label)
                    ->click('[data-map-results] button')
                    ->assertInputValue('[data-map-value]', $found)
                    ->click('[data-map-draw]');

                foreach ([[-120, -60], [120, -60], [0, 90]] as $number => [$right, $down]) {
                    $this->clickMap($browser, $right, $down);
                    $browser->waitForTextIn('[data-map-corners]', 'Corners: '.($number + 1));
                }

                $this->assertCount(3, $browser->elements($corner));
                $this->dragStandIn($browser, $corner, 54.0, 27.0);
                $browser->click('[data-map-draw]')
                    ->assertMissing($corner)
                    ->assertAttribute('.fake-polygon', 'data-corners', '3')
                    ->screenshot("maps/field-{$provider}")
                    ->press('[data-action="save"]')
                    ->waitFor('[data-flash="success"]');

                $location = $store->fresh()->location;
                $this->assertSame($found, "{$location['lat']},{$location['lng']}");
                $this->assertCount(3, $location['area']);
                $this->assertEquals([54.0, 27.0], $location['area'][0]);
            });
        });
    }

    public function test_without_a_key_openstreetmap_stands_in_and_says_why(): void
    {
        $admin = $this->admin();
        $store = $this->store();

        $this->withFakeMaps(function () use ($admin, $store): void {
            $this->chooseMaps('yandex');

            $this->browse(function (Browser $browser) use ($admin, $store): void {
                $browser->loginAs($admin, 'admin');
                $this->openMap($browser, $store, 'osm');
                $browser->assertSeeIn('[data-map-fallback]', 'There is no key for Yandex Maps')
                    ->assertMissing('.fake-yandex')
                    ->assertPresent(self::CANVAS.' .leaflet-tile-pane');
            });
        });
    }

    /**
     * @return array<string,array{string,array<string,string>}>
     */
    public static function failures(): array
    {
        return [
            'the script does not load' => ['fake-google-key', ['ATRIUM_MAPS_GOOGLE_SCRIPT' => '/dusk-maps/missing.js']],
            'the key is refused' => ['refused-key', []],
        ];
    }

    /** @param  array<string,string>  $env */
    #[DataProvider('failures')]
    public function test_without_a_map_the_coordinates_are_still_typed_in(string $key, array $env): void
    {
        $admin = $this->admin();
        $store = $this->store();

        $this->withFakeMaps(function () use ($admin, $store, $key): void {
            $this->chooseMaps('google', $key);

            $this->browse(function (Browser $browser) use ($admin, $store): void {
                $browser->loginAs($admin, 'admin')
                    ->visit("/admin/stores/{$store->id}/edit")
                    ->waitFor(self::CANVAS)
                    ->scrollIntoView(self::CANVAS)
                    ->waitFor(self::CANVAS.'[data-map-state="failed"]')
                    ->assertSeeIn('[data-map-error]', 'The map did not load.')
                    ->assertButtonDisabled('[data-map-search-button]')
                    ->type('[data-map-value]', '53.9, 27.56')
                    ->assertInputValue('[data-map-lat]', '53.9')
                    ->press('[data-action="save"]')
                    ->waitFor('[data-flash="success"]');
            });

            $this->assertSame('53.9,27.56', $store->fresh()->location);
        }, $env);
    }

    private function store(): Store
    {
        return Store::query()->create(['name' => 'City centre', 'code' => 'city-centre', 'active' => true, 'sort' => 100]);
    }

    /** The edit form of the store, its map drawn and in the middle of the window. */
    private function openMap(Browser $browser, Store $store, string $provider): void
    {
        $browser->visit("/admin/stores/{$store->id}/edit")->waitFor(self::CANVAS);
        $this->centre($browser);
        $browser->waitFor(self::CANVAS."[data-map-state=\"ready\"][data-map-provider=\"{$provider}\"]");
    }

    private function centre(Browser $browser): void
    {
        $browser->script('document.querySelector("'.self::CANVAS.'").scrollIntoView({ block: "center" });');
    }

    /** Clicks the map so many pixels right of its centre and below it. */
    private function clickMap(Browser $browser, int $right, int $down): void
    {
        $this->centre($browser);
        // Two clicks in a row close together would be read as one double click.
        $browser->pause(300);
        $browser->driver->action()
            ->moveToElement($browser->driver->findElement(WebDriverBy::cssSelector(self::CANVAS)), $right, $down)
            ->click()
            ->perform();
    }

    private function dragWithMouse(Browser $browser, string $selector, int $right, int $down): void
    {
        $this->centre($browser);
        $browser->driver->action()
            ->moveToElement($browser->driver->findElement(WebDriverBy::cssSelector($selector)))
            ->clickAndHold()
            ->moveByOffset(intdiv($right, 2), intdiv($down, 2))
            ->moveByOffset($right - intdiv($right, 2), $down - intdiv($down, 2))
            ->release()
            ->perform();
    }

    /** What a stand-in's marker reports once the mouse has dragged it. */
    private function dragStandIn(Browser $browser, string $selector, float $latitude, float $longitude): void
    {
        $browser->script('document.querySelector('.json_encode($selector).').dispatchEvent(new CustomEvent("fake-drag", { detail: '.json_encode([$latitude, $longitude]).' }));');
    }

    /** @return array{float,float} */
    private function point(Browser $browser): array
    {
        return [(float) $browser->inputValue('[data-map-lat]'), (float) $browser->inputValue('[data-map-lng]')];
    }

    private function corners(Browser $browser): int
    {
        return count($browser->elements('.atrium-map-corner'));
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Site;

use Atrium\Admin\Models\Site;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Gallery\Models\Album;
use Illuminate\Support\Facades\Cache;
use Laravel\Dusk\Browser;
use Tests\Browser\Admin\AdminTestCase;
use Tests\Browser\Concerns\FakesMaps;

/**
 * The company website, installed from "Themes and templates" and read on
 * the site: the home page from the builder's blocks with its cost
 * calculator, the services, the projects in the gallery, the offices on
 * the map and the estimate request.
 */
final class CompanySolutionTest extends AdminTestCase
{
    use FakesMaps;

    private const MAP = '[data-atrium-map]';

    /**
     * The served app keeps the sites in its file cache, which outlives the
     * database of a test: the next test would find the site in this skin.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Cache::store('file')->flush();
    }

    protected function tearDown(): void
    {
        Cache::store('file')->flush();

        parent::tearDown();
    }

    public function test_the_company_is_installed_from_the_panel_and_its_pages_work(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->resize(1440, 900)
                ->loginAs($admin, 'admin')
                ->visit('/admin/designs')
                ->waitFor('[data-template="company"]')
                ->assertSeeIn('[data-template="company"]', 'Company website')
                ->click('[data-template="company"] [data-action="see"]')
                ->waitFor('[data-plan="records"]')
                ->assertAttribute('[data-look]', 'data-status', 'switch')
                ->assertSeeIn('[data-plan="records"]', 'Library extension')
                ->screenshot('company/preview')
                ->click('[data-action="install"]')
                ->waitFor('[data-flash="success"]', 30)
                ->assertPresent('[data-template="company"] [data-added]');
        });

        $this->assertSame('company', Site::query()->where('is_default', true)->sole()->getAttributes()['skin']);
        $this->assertSame(4, Album::query()->count());

        $this->withFakeMaps(function (): void {
            $this->withEnv(['ATRIUM_FORMS_MIN_SECONDS' => '1'], function (): void {
                $this->browse(function (Browser $browser): void {
                    // The home page, drawn from its blocks, counts a first price.
                    $browser->visit('/')
                        ->assertSeeIn('h1', 'We design and build in Portland')
                        ->assertPresent('header .sk-logo svg')
                        ->scrollIntoView('[data-atrium-calculator]')
                        ->waitFor('[data-atrium-calculator][data-started]')
                        ->assertSeeIn('[data-calculator-result="0"]', '25,000')
                        ->type('[data-calculator-input="#1"]', '200')
                        ->select('[data-calculator-input="#2"]', '900')
                        ->waitForTextIn('[data-calculator-result="0"]', '180,000')
                        ->screenshot('company/home');
                    $this->assertSame('company', $browser->script('return document.documentElement.dataset.skin ?? null;')[0]);

                    // The services, a tree of pages.
                    $browser->clickLink('Our services')
                        ->waitForLocation('/services')
                        ->assertSeeIn('h1', 'Services')
                        ->clickLink('Design and permits')
                        ->waitForLocation('/services/design')
                        ->assertSeeIn('h1', 'Design and permits');

                    // A finished project, its photos in the viewer.
                    $browser->visit('/gallery')
                        ->assertSee('Library extension')
                        ->clickLink('Library extension')
                        ->waitForLocation('/gallery/library')
                        ->assertSeeIn('h1', 'Library extension')
                        ->click('@gallery-tile-1')
                        ->waitFor('[dusk="gallery-viewer"][open]')
                        ->assertSeeIn('@gallery-caption', 'The new reading room from the park')
                        ->screenshot('company/project')
                        ->keys('@gallery-viewer', '{escape}');

                    // The offices on the map, and the estimate request beside them.
                    $browser->visit('/contacts')
                        ->scrollIntoView(self::MAP)
                        ->waitFor(self::MAP.'[data-atrium-map-state="ready"]')
                        ->assertMissing('[data-atrium-map-error]');
                    $this->assertCount(2, $browser->elements('.atrium-map-pin'));

                    $browser->type('#form-estimate-name', 'Ann Lee')
                        ->type('#form-estimate-phone', '+1 503 555 0199')
                        ->check('#form-estimate-consent')
                        ->pause(1100)
                        ->press('Request an estimate')
                        ->waitForTextIn('[data-atrium-sent]', 'An engineer will call you')
                        ->screenshot('company/contacts');
                    $this->assertSame(1, FormSubmission::query()->count());

                    // On a phone, nothing sticks out to the side.
                    $browser->resize(375, 812)->visit('/');
                    [$page, $screen] = $browser->script('return [document.documentElement.scrollWidth, document.documentElement.clientWidth];')[0];
                    $this->assertLessThanOrEqual($screen, $page, "The page is {$page}px wide on a {$screen}px screen.");
                    $browser->screenshot('company/home-phone')->resize(1440, 900);
                });
            });
        });
    }
}

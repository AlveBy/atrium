<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Tests\Browser\Admin;

use App\Models\Article;
use Atrium\Admin\Models\Activity;
use Atrium\Admin\Models\PageTiming;
use Illuminate\Support\Facades\Cache;
use Laravel\Dusk\Browser;

final class DashboardTest extends AdminTestCase
{
    public function test_the_speed_tiles_show_the_measured_pages(): void
    {
        $admin = $this->admin();

        foreach ([['/', 400], ['/catalog', 700], ['/catalog/heavy', 1200]] as [$path, $ms]) {
            PageTiming::query()->create(['path' => $path, 'duration_ms' => $ms]);
        }

        Cache::flush();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-gadget="site-speed"]')
                // Median 0.7 s: the "Fast" band, named in words.
                ->assertSeeIn('[data-gadget="site-speed"] [data-speed-band]', 'Fast')
                ->assertSeeIn('[data-gadget="site-speed"]', '0,70')
                ->assertMissing('[data-performance-details]')
                ->click('[data-action="performance-details"]')
                ->waitFor('[data-performance-details]')
                ->assertSeeIn('[data-performance-details]', '/catalog/heavy')
                ->assertAttribute('[data-action="performance-details"]', 'aria-expanded', 'true');
        });
    }

    public function test_the_greeting_and_the_first_steps_lead_to_their_screens_and_can_be_hidden(): void
    {
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-gadget="first-steps"]')
                // "Good morning, Ada" (or afternoon, or evening): the first name only.
                ->assertSeeIn('[data-greeting]', 'Ada')
                ->assertDontSeeIn('[data-greeting]', 'Ada Admin')
                // One administrator so far: that step is still to do, said in words.
                ->assertAttribute('[data-step="second-admin"]', 'data-step-state', 'todo')
                ->assertSeeIn('[data-step="second-admin"]', 'Administrators')
                ->assertSeeIn('[data-first-steps-count]', 'First steps')
                ->click('[data-step="second-admin"] [data-action="do-step"]')
                ->waitForLocation('/admin/users/create')
                ->visit('/admin')
                ->waitFor('[data-gadget="first-steps"]')
                ->click('[data-action="hide-first-steps"]')
                ->waitUntilMissing('[data-gadget="first-steps"]')
                // The browser remembers it for this site.
                ->refresh()
                ->waitFor('[data-greeting]')
                ->assertMissing('[data-gadget="first-steps"]');
        });
    }

    public function test_recently_edited_records_link_back_to_their_forms(): void
    {
        $admin = $this->admin();
        $article = Article::query()->create(['name' => 'Opening hours', 'active' => true]);
        Activity::query()->delete();
        Activity::query()->create(['module' => 'articles', 'record_id' => $article->id + 100, 'record_title' => 'Old price list', 'event' => 'deleted', 'source' => 'admin', 'admin_name' => 'Kate']);
        Activity::query()->create(['module' => 'articles', 'record_id' => $article->id, 'record_title' => 'Opening hours', 'event' => 'updated', 'source' => 'admin', 'admin_user_id' => $admin->id, 'admin_name' => $admin->name]);

        $this->browse(function (Browser $browser) use ($admin, $article): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-gadget="recent-changes"] [data-change]')
                // What happened is in words, not only in the icon.
                ->assertSeeIn('[data-change="updated"] [data-change-meta]', 'you')
                ->assertSeeIn('[data-change="deleted"] [data-change-meta]', 'Kate')
                // A deleted record has no form to go back to.
                ->assertMissing('[data-change="deleted"] [data-action="open-record"]')
                ->click('[data-change="updated"] [data-action="open-record"]')
                ->waitForLocation("/admin/articles/{$article->id}/edit")
                ->visit('/admin')
                ->waitFor('[data-gadget="recent-changes"]')
                ->click('[data-gadget="recent-changes"] [data-action="activity-log"]')
                ->waitForLocation('/admin/activity');
        });
    }

    public function test_with_nothing_edited_the_tile_says_so(): void
    {
        $admin = $this->admin();
        Activity::query()->delete();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin, 'admin')
                ->visit('/admin')
                ->waitFor('[data-gadget="recent-changes"]')
                ->assertVisible('[data-recent-empty]')
                ->assertMissing('[data-change]');
        });
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Tests;

use Atrium\Admin\History\Trash;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Models\TrashedRecord;
use Atrium\Admin\Support\RecordDeleter;
use Atrium\Admin\Support\Sites;
use Atrium\Pages\Addresses\AddressHistory;
use Atrium\Pages\Addresses\PageAddresses;
use Atrium\Pages\Models\Page;
use Atrium\Seo\Models\Redirect;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Where pages stand, and what keeps their old addresses working when they
 * move.
 */
final class AddressHistoryTest extends PublishingTestCase
{
    private function addresses(): PageAddresses
    {
        return app(PageAddresses::class);
    }

    public function test_a_page_stands_under_its_parents_in_every_language(): void
    {
        $this->german();
        $about = $this->page('about');
        $team = $this->page('team', $about, ['name' => ['en' => 'Team', 'de' => 'Mannschaft']]);

        $this->assertSame([
            'en' => ['path' => '/about/team', 'live' => true],
            'de' => ['path' => '/de/about/team', 'live' => true],
        ], $this->addresses()->of($team));
        // Without a German name there is no German page to open.
        $this->assertSame([
            'en' => ['path' => '/about', 'live' => true],
            'de' => ['path' => '/de/about', 'live' => false],
        ], $this->addresses()->of($about));
    }

    /**
     * @return array<string,array{0:string}>
     */
    public static function hiddenOnes(): array
    {
        return ['the page itself' => ['team'], 'a page above it' => ['about']];
    }

    #[DataProvider('hiddenOnes')]
    public function test_a_hidden_page_or_one_below_it_cannot_be_opened(string $hidden): void
    {
        $about = $this->page('about');
        $team = $this->page('team', $about);
        Page::query()->where('code', $hidden)->update(['active' => false]);

        $this->assertSame(['en' => ['path' => '/about/team', 'live' => false]], $this->addresses()->of($team->fresh()));
    }

    /**
     * @return array<string,array{0:array<string,mixed>,1:array<string,mixed>}>
     */
    public static function nowhere(): array
    {
        return [
            'no code' => [['code' => ''], []],
            'a parent without a code' => [[], ['code' => '']],
            'a parent that is gone' => [['parent_id' => 999], []],
            'a loop' => [[], ['parent_id' => 'child']],
        ];
    }

    /**
     * @param  array<string,mixed>  $child
     * @param  array<string,mixed>  $parent
     */
    #[DataProvider('nowhere')]
    public function test_a_page_that_stands_nowhere_has_no_address(array $child, array $parent): void
    {
        $about = $this->page('about');
        $team = $this->page('team', $about);

        Page::query()->whereKey($team->id)->update($child === [] ? ['active' => true] : $child);
        Page::query()->whereKey($about->id)->update($parent === [] ? ['active' => true] : array_map(static fn (mixed $value): mixed => $value === 'child' ? $team->id : $value, $parent));

        $this->assertSame([], $this->addresses()->of($team->fresh()));
    }

    public function test_a_parent_on_another_site_is_no_parent(): void
    {
        $sites = app(Sites::class);
        $second = Site::query()->create(['code' => 'de', 'name' => 'Deutschland', 'domains' => ['example.de'], 'languages' => ['en']]);
        $sites->flush();
        $about = $this->page('about');
        $team = $this->page('team', $about);
        Page::query()->withoutGlobalScopes()->whereKey($about->id)->update(['site_id' => $second->id]);

        $this->assertSame([], $this->addresses()->of($team->fresh()));
    }

    public function test_an_address_is_followed_through_twenty_levels_and_no_further(): void
    {
        $page = $this->page('l1');

        foreach (range(2, 20) as $level) {
            $page = $this->page('l'.$level, $page);
        }

        $path = implode('/', array_map(static fn (int $level): string => 'l'.$level, range(1, 20)));
        $this->assertSame('/'.$path, $this->addresses()->of($page)['en']['path']);
        $this->assertSame($path, $this->addresses()->paths()[$page->id]);

        $deeper = $this->page('l21', $page);

        $this->assertSame([], $this->addresses()->of($deeper));
        // The preview of an address shows the twenty levels nearest the page.
        $this->assertSame(substr($path, 3).'/l21', $this->addresses()->paths()[$deeper->id]);
    }

    public function test_the_paths_of_the_sites_pages_are_listed_by_page(): void
    {
        $sites = app(Sites::class);
        $second = Site::query()->create(['code' => 'de', 'name' => 'Deutschland', 'domains' => ['example.de'], 'languages' => ['en']]);
        $sites->flush();
        $sites->setCurrent($sites->default());
        $about = $this->page('about');
        $team = $this->page('team', $about, ['active' => false]);
        $theirs = $this->page('theirs');
        Page::query()->withoutGlobalScopes()->whereKey($theirs->id)->update(['site_id' => $second->id]);

        $this->assertSame([$about->id => 'about', $team->id => 'about/team'], $this->addresses()->paths());
    }

    public function test_a_renamed_page_leaves_a_permanent_redirect_behind(): void
    {
        $page = $this->page('about');

        $page->update(['code' => 'company']);

        $this->assertSame(['/about' => ['/company', 301, true]], $this->redirects());
        $this->get('/about')->assertRedirect('/company');
    }

    public function test_a_page_with_pages_below_takes_their_addresses_along(): void
    {
        $about = $this->page('about');
        $this->page('team', $about);

        $about->update(['code' => 'company']);

        $this->assertSame(['/about/*' => ['/company/*', 301, true]], $this->redirects());
        $this->get('/about')->assertRedirect('/company');
        $this->get('/about/team')->assertRedirect('/company/team');
    }

    public function test_a_page_moved_under_another_one_leaves_a_redirect_for_every_language_it_has(): void
    {
        $this->german();
        $company = $this->page('company');
        $page = $this->page('team', null, ['name' => ['en' => 'Team', 'de' => 'Mannschaft']]);

        $page->update(['parent_id' => $company->id]);

        // The parent has no German name, so the new German address opens
        // only once it gets one: the redirect is in place for that day.
        $this->assertSame([
            '/de/team' => ['/de/company/team', 301, true],
            '/team' => ['/company/team', 301, true],
        ], $this->redirects());
    }

    /**
     * @return array<string,array{0:array<string,mixed>}>
     */
    public static function savesThatMoveNothing(): array
    {
        return [
            'another text' => [['content' => ['en' => 'New']]],
            'another name' => [['name' => ['en' => 'About us']]],
            'hidden' => [['active' => false]],
        ];
    }

    /**
     * @param  array<string,mixed>  $changes
     */
    #[DataProvider('savesThatMoveNothing')]
    public function test_a_save_that_moves_nothing_leaves_the_redirects_alone(array $changes): void
    {
        $page = $this->page('about');
        $this->redirect('/old', '/about');
        $this->redirect('/About', '/elsewhere', active: true);

        $page->update($changes);

        $this->assertSame(['/About' => ['/elsewhere', 301, true], '/old' => ['/about', 301, true]], $this->redirects());
    }

    public function test_a_page_nobody_could_open_leaves_no_redirect_but_its_followers_move_with_it(): void
    {
        $page = $this->page('draft', null, ['active' => false]);
        $this->redirect('/old', '/draft');
        $this->redirect('/offer', '/somewhere');

        $page->update(['code' => 'offer']);

        // A hidden page takes no address away from a redirect either.
        $this->assertSame(['/offer' => ['/somewhere', 301, true], '/old' => ['/offer', 301, true]], $this->redirects());
    }

    public function test_what_led_to_the_old_address_leads_to_the_new_one(): void
    {
        $page = $this->page('about');
        $this->redirect('/exact', '/about', 302);
        $this->redirect('/below', '/about/team');
        $this->redirect('/all/*', '/about/*', active: false);
        $this->redirect('/neighbour', '/about-us');

        $page->update(['code' => 'company']);

        $this->assertSame([
            '/about' => ['/company', 301, true],
            '/all/*' => ['/company/*', 301, false],
            '/below' => ['/company/team', 301, true],
            '/exact' => ['/company', 302, true],
            '/neighbour' => ['/about-us', 301, true],
        ], $this->redirects());
    }

    public function test_a_redirect_that_would_lead_to_itself_goes(): void
    {
        $page = $this->page('about');
        $this->redirect('/company/history', '/about/history');

        $page->update(['code' => 'company']);

        $this->assertSame(['/about' => ['/company', 301, true]], $this->redirects());
    }

    public function test_a_page_renamed_back_leaves_one_redirect_pointing_the_new_way(): void
    {
        $page = $this->page('about');
        $page->update(['code' => 'company']);

        $page->update(['code' => 'about']);

        $this->assertSame(['/company' => ['/about', 301, true]], $this->redirects());
    }

    public function test_a_page_with_pages_below_renamed_back_takes_the_folder_redirect_away(): void
    {
        $about = $this->page('about');
        $this->page('team', $about);
        $about->update(['code' => 'company']);

        $about->update(['code' => 'about']);

        $this->assertSame(['/company/*' => ['/about/*', 301, true]], $this->redirects());
    }

    public function test_an_old_redirect_at_the_address_left_is_pointed_at_the_new_one(): void
    {
        $page = $this->page('about');
        $old = $this->redirect('/about', '/somewhere', 302, false);

        $page->update(['code' => 'company']);

        $this->assertSame(['/about' => ['/company', 301, true]], $this->redirects());
        $this->assertSame($old->id, Redirect::query()->sole()->id);
    }

    public function test_a_redirect_standing_where_the_page_moves_is_switched_off(): void
    {
        $page = $this->page('about');
        $this->redirect('/Company', '/elsewhere');
        $this->redirect('/company/*', '/elsewhere/*');
        $this->redirect('/company-news', '/elsewhere');

        $page->update(['code' => 'company']);

        $this->assertSame([
            '/Company' => ['/elsewhere', 301, false],
            '/about' => ['/company', 301, true],
            '/company-news' => ['/elsewhere', 301, true],
            '/company/*' => ['/elsewhere/*', 301, false],
        ], $this->redirects());
    }

    public function test_a_redirect_from_the_new_address_back_to_anything_of_the_old_one_is_removed(): void
    {
        $page = $this->page('about');
        // Neither would lead to itself once the address has moved.
        $this->redirect('/company', '/about/*');
        $this->redirect('/company/*', '/about');

        $page->update(['code' => 'company']);

        $this->assertSame(['/about' => ['/company', 301, true]], $this->redirects());
    }

    public function test_a_page_of_another_site_keeps_its_old_address_on_that_site(): void
    {
        $sites = app(Sites::class);
        $second = Site::query()->create(['code' => 'de', 'name' => 'Deutschland', 'domains' => ['example.de'], 'languages' => ['en']]);
        $sites->flush();
        $sites->setCurrent($sites->default());
        $page = $this->page('about', null, ['site_id' => $second->id]);

        $page->update(['code' => 'company']);

        $redirect = Redirect::query()->withoutGlobalScopes()->sole();
        $this->assertSame([$second->id, '/about', '/company'], [$redirect->site_id, $redirect->source, $redirect->target]);
    }

    /**
     * @return array<string,array{0:bool,1:bool}>
     */
    public static function newPages(): array
    {
        return ['a page on the site' => [true, false], 'a hidden page' => [false, true]];
    }

    #[DataProvider('newPages')]
    public function test_a_new_page_takes_its_address_from_a_redirect_once_it_is_on_the_site(bool $active, bool $stillOn): void
    {
        $this->redirect('/offer', '/elsewhere');

        $this->page('offer', null, ['active' => $active]);

        $this->assertSame(['/offer' => ['/elsewhere', 301, $stillOn]], $this->redirects());
    }

    #[DataProvider('newPages')]
    public function test_a_page_back_from_the_trash_takes_its_address_from_a_redirect_once_it_is_on_the_site(bool $active, bool $stillOn): void
    {
        $sale = $this->page('sale', null, ['active' => $active]);
        app(RecordDeleter::class)->delete($sale);
        // While the page is away, its address is free to lead elsewhere.
        $this->redirect('/sale', '/offers');

        $this->restoreFromTrash();

        $this->assertSame(['/sale' => ['/offers', 301, $stillOn]], $this->redirects());
    }

    public function test_a_page_below_one_in_the_trash_stands_nowhere(): void
    {
        $about = $this->page('about');
        $team = $this->page('team', $about);

        app(RecordDeleter::class)->delete($about);
        $this->assertSame([], $this->addresses()->of($team->fresh()));

        $this->restoreFromTrash();
        $this->assertSame(['en' => ['path' => '/about/team', 'live' => true]], $this->addresses()->of($team->fresh()));
    }

    private function restoreFromTrash(): void
    {
        $trash = app(Trash::class);
        $entry = TrashedRecord::query()->sole();
        $record = $trash->record($entry);
        $this->assertNotNull($record);

        $trash->restore($entry, $record);
    }

    public function test_a_page_switched_on_takes_its_address_back(): void
    {
        $page = $this->page('offer', null, ['active' => false]);
        $this->redirect('/offer', '/elsewhere');

        $page->update(['active' => true]);

        $this->assertSame(['/offer' => ['/elsewhere', 301, false]], $this->redirects());
    }

    public function test_a_page_named_in_another_language_takes_its_address_there(): void
    {
        $this->german();
        $page = $this->page('offer');
        $this->redirect('/de/offer', '/elsewhere');
        $this->redirect('/offer', '/elsewhere');

        $page->update(['name' => ['en' => 'Offer', 'de' => 'Angebot']]);

        // The English address was the page's already: nothing to take there.
        $this->assertSame(['/de/offer' => ['/elsewhere', 301, false], '/offer' => ['/elsewhere', 301, true]], $this->redirects());
    }

    public function test_a_page_losing_its_address_leaves_the_redirects_as_they_are(): void
    {
        $page = $this->page('about');

        $page->update(['parent_id' => 999]);
        $this->assertSame([], $this->redirects());

        // And gaining one again knows of no old address to keep.
        $page->update(['parent_id' => null, 'code' => 'company']);
        $this->assertSame([], $this->redirects());
    }

    public function test_the_redirects_of_another_site_are_not_touched(): void
    {
        $sites = app(Sites::class);
        $second = Site::query()->create(['code' => 'de', 'name' => 'Deutschland', 'domains' => ['example.de'], 'languages' => ['en']]);
        $sites->flush();
        $page = $this->page('about', null, ['site_id' => $sites->default()->id]);
        Redirect::query()->create(['site_id' => $second->id, 'source' => '/old', 'target' => '/about']);
        Redirect::query()->create(['site_id' => $second->id, 'source' => '/company', 'target' => '/theirs']);

        $page->update(['code' => 'company']);

        $this->assertSame([
            [$second->id, '/company', '/theirs', true],
            [$second->id, '/old', '/about', true],
            [$sites->default()->id, '/about', '/company', true],
        ], Redirect::query()->withoutGlobalScopes()->orderByDesc('site_id')->orderBy('source')->get()
            ->map(static fn (Redirect $redirect): array => [$redirect->site_id, $redirect->source, $redirect->target, $redirect->active])->all());
    }

    public function test_what_a_save_has_decided_is_told_once(): void
    {
        $page = $this->page('about');
        $this->redirect('/company/history', '/about/history');
        $this->redirect('/company', '/elsewhere');
        $history = app(AddressHistory::class);

        $page->update(['code' => 'company']);

        $this->assertEquals(['/about' => true, '/company' => true, '/company/history' => true], $history->take($page));
        $this->assertSame([], $history->take($page));
    }
}

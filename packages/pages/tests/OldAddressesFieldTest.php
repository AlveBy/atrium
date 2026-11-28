<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Tests;

use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Support\Sites;
use Atrium\Pages\Fields\OldAddressesField;
use Atrium\Pages\Models\Page;
use Atrium\Seo\Models\Redirect;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The old addresses of a page on its own form: listed, added, switched off and
 * removed there, as far as the redirects' permissions allow.
 */
final class OldAddressesFieldTest extends PublishingTestCase
{
    private const ALL = ['seo_redirects.view', 'seo_redirects.create', 'seo_redirects.update', 'seo_redirects.delete'];

    private function field(): OldAddressesField
    {
        return OldAddressesField::make('old_addresses');
    }

    /**
     * @param  array<int,string>  $permissions
     */
    private function actingWith(array $permissions): void
    {
        $user = AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-password', 'is_active' => true]);
        $user->roles()->attach(AdminRole::query()->create(['name' => 'Editors', 'permissions' => $permissions]));
        $this->actingAs($user->fresh(), 'admin');
    }

    /**
     * @param  array<int,mixed>  $addresses
     */
    private function write(Page $page, array $addresses): void
    {
        $this->field()->writeValue($page, $addresses);
    }

    /**
     * @return array<string,mixed>
     */
    private static function address(string $source, int $status = 301, string $language = 'en', bool $active = true): array
    {
        return ['source' => $source, 'status' => $status, 'language' => $language, 'active' => $active];
    }

    private function siteRoot(): string
    {
        return rtrim(app(Sites::class)->current()->url(), '/');
    }

    public function test_the_form_gets_the_choices_there_are_and_what_may_be_done(): void
    {
        $this->german();
        $this->actingAs($this->admin(), 'admin');

        $props = $this->field()->toArray();

        $this->assertSame('oldAddresses', $props['type']);
        $this->assertSame([301, 302, 307, 308], array_column($props['statuses'], 'value'));
        $this->assertSame('301 — '.__('atrium-seo::seo.statuses.301'), $props['statuses'][0]['label']);
        $this->assertSame(['en', 'de'], array_column($props['languages'], 'code'));
        $this->assertSame('Deutsch', $props['languages'][1]['name']);
        $this->assertSame(100, $props['maxAddresses']);
        $this->assertSame([true, true, true], [$props['canCreate'], $props['canUpdate'], $props['canDelete']]);
    }

    /**
     * @return array<string,array{0:string,1:array<int,bool>}>
     */
    public static function singlePermissions(): array
    {
        return [
            'viewing only' => ['view', [false, false, false]],
            'creating' => ['create', [true, false, false]],
            'updating' => ['update', [false, true, false]],
            'deleting' => ['delete', [false, false, true]],
        ];
    }

    /**
     * @param  array<int,bool>  $may
     */
    #[DataProvider('singlePermissions')]
    public function test_the_form_offers_what_each_permission_allows(string $action, array $may): void
    {
        $this->actingWith(['seo_redirects.view', 'seo_redirects.'.$action]);

        $props = $this->field()->toArray();

        $this->assertSame($may, [$props['canCreate'], $props['canUpdate'], $props['canDelete']]);
    }

    public function test_without_an_administrator_nothing_may_be_changed(): void
    {
        $props = $this->field()->toArray();

        $this->assertSame([false, false, false], [$props['canCreate'], $props['canUpdate'], $props['canDelete']]);
    }

    public function test_the_field_is_shown_to_who_may_see_the_redirects(): void
    {
        $this->assertTrue($this->field()->shouldShowOnCreate());
        $this->assertTrue($this->field()->shouldShowOnEdit());

        $this->actingWith(['seo_redirects.view']);

        $this->assertTrue($this->field()->shouldShowOnCreate());
        $this->assertTrue($this->field()->shouldShowOnEdit());
        // What the form hides by itself stays hidden.
        $this->assertFalse($this->field()->onlyOnEdit()->shouldShowOnCreate());
        $this->assertFalse($this->field()->onlyOnCreate()->shouldShowOnEdit());
    }

    public function test_the_field_is_hidden_from_who_may_not_see_the_redirects(): void
    {
        $this->actingWith(['pages.view', 'pages.update']);

        $this->assertFalse($this->field()->shouldShowOnCreate());
        $this->assertFalse($this->field()->shouldShowOnEdit());
    }

    /**
     * @return array<string,array{0:mixed}>
     */
    public static function goodValues(): array
    {
        return [
            'nothing' => [null],
            'an empty list' => [[]],
            'an address alone' => [[['source' => '/old']]],
            'a status sent as text' => [[['source' => '/old', 'status' => '308']]],
            'a temporary redirect' => [[['source' => '/old', 'status' => 307]]],
            'a status left empty' => [[['source' => '/old', 'status' => null]]],
            'a status as a form sends it' => [[['source' => '/old', 'status' => '307']]],
            'the longest address' => [[['source' => '/'.str_repeat('я', 2047)]]],
            'the most addresses' => [array_fill(0, 100, ['source' => '/old'])],
        ];
    }

    #[DataProvider('goodValues')]
    public function test_a_list_of_addresses_is_accepted(mixed $value): void
    {
        $validator = Validator::make(['old_addresses' => $value], ['old_addresses' => $this->field()->getValidationRules()]);

        $this->assertSame([], $validator->errors()->all());
    }

    /**
     * @return array<string,array{0:mixed,1:string|null}>
     */
    public static function badValues(): array
    {
        return [
            'not a list' => ['/old', null],
            'a list with names' => [['a' => ['source' => '/old']], null],
            'one address too many' => [array_fill(0, 101, ['source' => '/old']), null],
            'an address that is not one' => [['/old'], 'source'],
            'no address' => [[['status' => 301]], 'source'],
            'a blank address' => [[['source' => '   ']], 'source'],
            'a number' => [[['source' => 5]], 'source'],
            'an address too long' => [[['source' => '/'.str_repeat('a', 2048)]], 'source'],
            'a page gone for good' => [[['source' => '/old', 'status' => 410]], 'status'],
            'not a redirect' => [[['source' => '/old', 'status' => 200]], 'status'],
            'a status in words' => [[['source' => '/old', 'status' => 'moved']], 'status'],
        ];
    }

    #[DataProvider('badValues')]
    public function test_a_broken_list_is_refused(mixed $value, ?string $reason): void
    {
        $validator = Validator::make(['old_addresses' => $value], ['old_addresses' => $this->field()->getValidationRules()]);

        $this->assertTrue($validator->fails());

        if ($reason !== null) {
            $this->assertContains(__('atrium-pages::pages.addresses.errors.'.$reason), $validator->errors()->all());
        }
    }

    public function test_a_list_broken_twice_says_so_once(): void
    {
        $validator = Validator::make(
            ['old_addresses' => [['source' => ''], ['source' => '/old', 'status' => 410]]],
            ['old_addresses' => $this->field()->getValidationRules()],
        );

        $this->assertSame([__('atrium-pages::pages.addresses.errors.source')], $validator->errors()->all());

        $validator = Validator::make(
            ['old_addresses' => [['source' => '/old', 'status' => 410], ['source' => '']]],
            ['old_addresses' => $this->field()->getValidationRules()],
        );

        $this->assertSame([__('atrium-pages::pages.addresses.errors.status')], $validator->errors()->all());
    }

    public function test_the_value_lists_the_redirects_that_lead_to_the_page_in_any_language(): void
    {
        $this->german();
        $about = $this->page('about', null, ['name' => ['en' => 'About', 'de' => 'Über uns']]);
        $root = $this->siteRoot();
        $this->redirect('/h', '/about');
        $this->redirect('/b', '/about/', 302);
        $this->redirect('/c/*', '/about/*', 307);
        $this->redirect('/d', $root.'/about', 308, false);
        $this->redirect('/e', '/de/about');
        $this->redirect('/f', $root.'/de/about/');
        $this->redirect('/a', $root.'/about/*');
        $this->redirect('/to-a-neighbour', '/about-us');
        $this->redirect('/to-a-page-below', '/about/team');
        $this->redirect('/in-capitals', '/About');
        $this->redirect('/elsewhere', 'https://example.org/about');
        $this->redirect('/gone', null, 410);

        $this->assertSame([
            self::address('/a'),
            self::address('/b', 302),
            self::address('/c/*', 307),
            self::address('/d', 308, 'en', false),
            self::address('/e', 301, 'de'),
            self::address('/f', 301, 'de'),
            self::address('/h'),
        ], $this->field()->readValue($about));
    }

    public function test_a_redirect_kept_with_a_status_that_leads_nowhere_is_not_listed(): void
    {
        $about = $this->page('about');
        $this->redirect('/gone', '/about');
        Redirect::query()->update(['status' => 410]);

        $this->assertSame([], $this->field()->readValue($about));
    }

    public function test_the_redirects_of_another_site_are_not_listed(): void
    {
        $sites = app(Sites::class);
        $second = Site::query()->create(['code' => 'de', 'name' => 'Deutschland', 'domains' => ['example.de'], 'languages' => ['en']]);
        $sites->flush();
        $sites->setCurrent($sites->default());
        $about = $this->page('about');
        Redirect::query()->create(['site_id' => $second->id, 'source' => '/theirs', 'target' => '/about']);

        $this->assertSame([], $this->field()->readValue($about));
    }

    public function test_a_page_not_saved_yet_or_another_record_has_no_old_addresses(): void
    {
        $this->german();
        $this->redirect('/old', '/about');

        $this->assertSame([], $this->field()->readValue(new Page(['code' => 'about'])));
        $this->assertSame([], $this->field()->readValue(Language::query()->where('code', 'de')->sole()));
    }

    public function test_an_address_added_leads_to_the_page(): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');

        $this->write($about, [['source' => 'promo-2025/']]);

        $redirect = Redirect::query()->sole();
        $this->assertSame(['/promo-2025', '/about', 301, true, $about->site_id], [$redirect->source, $redirect->target, $redirect->status, $redirect->active, $redirect->site_id]);
        $this->get('/promo-2025')->assertRedirect('/about');
    }

    public function test_a_folder_added_leads_into_the_page(): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');

        $this->write($about, [self::address('/company/*', 302)]);

        $this->assertSame(['/company/*' => ['/about/*', 302, true]], $this->redirects());
    }

    /**
     * @return array<string,array{0:mixed,1:string}>
     */
    public static function languagesSent(): array
    {
        return [
            'german' => ['de', '/de/about'],
            'the default one' => ['en', '/about'],
            'one the site has not' => ['fr', '/about'],
            'not a language' => [['de'], '/about'],
            'none' => [null, '/about'],
        ];
    }

    #[DataProvider('languagesSent')]
    public function test_an_address_leads_to_the_language_asked_for(mixed $language, string $target): void
    {
        $this->german();
        $this->actingWith(self::ALL);
        $about = $this->page('about', null, ['name' => ['en' => 'About', 'de' => 'Über uns']]);

        $this->write($about, [['source' => '/old', 'language' => $language]]);

        $this->assertSame($target, Redirect::query()->sole()->target);
    }

    /**
     * @return array<string,array{0:mixed,1:bool}>
     */
    public static function switches(): array
    {
        return [
            'off as a flag' => [false, false],
            'off as a form sends it' => ['0', false],
            'off in words' => ['false', false],
            'on as a form sends it' => ['1', true],
        ];
    }

    #[DataProvider('switches')]
    public function test_the_switch_and_the_status_are_read_as_a_form_sends_them(mixed $active, bool $stored): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');

        $this->write($about, [['source' => '/old', 'status' => '307', 'active' => $active]]);

        $this->assertSame(['/old' => ['/about', 307, $stored]], $this->redirects());
    }

    /**
     * @return array<string,array{0:array<string,mixed>,1:array{0:string,1:int,2:bool}}>
     */
    public static function changes(): array
    {
        return [
            'another status' => [self::address('/old', 302), ['/about', 302, true]],
            'switched off' => [self::address('/old', 301, 'en', false), ['/about', 301, false]],
            'another language' => [self::address('/old', 301, 'de'), ['/de/about', 301, true]],
        ];
    }

    /**
     * @param  array<string,mixed>  $sent
     * @param  array{0:string,1:int,2:bool}  $stored
     */
    #[DataProvider('changes')]
    public function test_an_address_changed_stays_the_same_redirect(array $sent, array $stored): void
    {
        $this->german();
        $this->actingWith(self::ALL);
        $about = $this->page('about', null, ['name' => ['en' => 'About', 'de' => 'Über uns']]);
        $redirect = $this->redirect('/old', '/about');

        $this->write($about, [$sent]);

        $this->assertSame(['/old' => $stored], $this->redirects());
        $this->assertSame($redirect->id, Redirect::query()->sole()->id);
    }

    public function test_an_address_sent_as_it_is_stays_untouched(): void
    {
        $this->actingWith(['seo_redirects.view']);
        $about = $this->page('about');
        Carbon::setTestNow('2026-01-01 10:00:00');
        $this->redirect('/old', $this->siteRoot().'/about/', 302);
        $this->redirect('/off', '/about', 301, false);
        Carbon::setTestNow('2026-02-01 10:00:00');

        $this->write($about, $this->field()->readValue($about));

        $this->assertSame($this->siteRoot().'/about/', Redirect::query()->where('source', '/old')->sole()->target);
        $this->assertSame(['2026-01-01 10:00:00', '2026-01-01 10:00:00'], Redirect::query()->get()->map(static fn (Redirect $redirect): string => (string) $redirect->updated_at)->all());
    }

    public function test_a_row_sent_back_as_text_is_left_alone_even_where_it_goes_round(): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');
        $this->redirect('/old', '/about');
        $this->redirect('/about', '/old');
        $before = $this->redirects();

        // As a browser form with a file sends it. A change would be refused as a circle.
        $this->write($about, [['source' => '/old', 'status' => '301', 'language' => 'en', 'active' => '1']]);

        $this->assertSame($before, $this->redirects());
    }

    public function test_the_rules_of_the_field_come_before_its_own(): void
    {
        $rules = $this->field()->required()->rules(['filled'])->getValidationRules();

        $this->assertSame(['required', 'filled', 'array', 'list', 'max:100'], array_slice($rules, 0, 5));
    }

    public function test_an_address_left_out_is_removed_and_the_others_stay(): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');
        $this->redirect('/one', '/about');
        $this->redirect('/two', '/about');
        $this->redirect('/someone-elses', '/contacts');

        $this->write($about, [self::address('/two')]);

        $this->assertSame(['/someone-elses', '/two'], array_keys($this->redirects()));

        $this->write($about, []);

        $this->assertSame(['/someone-elses'], array_keys($this->redirects()));
    }

    public function test_an_address_retyped_is_one_removed_and_one_added(): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');
        $this->redirect('/Promo', '/about');

        $this->write($about, [self::address('/promo')]);

        $this->assertSame(['/promo' => ['/about', 301, true]], $this->redirects());
    }

    /**
     * What a save may do without one of the permissions: the sources left, and
     * the status of the one that was to change.
     *
     * @return array<string,array{0:string,1:array<string,int>}>
     */
    public static function withoutOnePermission(): array
    {
        return [
            'without create' => ['create', ['/changed' => 302]],
            'without update' => ['update', ['/added' => 301, '/changed' => 301]],
            'without delete' => ['delete', ['/added' => 301, '/changed' => 302, '/removed' => 301]],
        ];
    }

    /**
     * @param  array<string,int>  $left
     */
    #[DataProvider('withoutOnePermission')]
    public function test_each_change_needs_its_own_permission(string $missing, array $left): void
    {
        $this->actingWith(array_values(array_diff(self::ALL, ['seo_redirects.'.$missing])));
        $about = $this->page('about');
        $this->redirect('/changed', '/about');
        $this->redirect('/removed', '/about');

        $this->write($about, [self::address('/added'), self::address('/changed', 302)]);

        $this->assertSame($left, Redirect::query()->orderBy('source')->pluck('status', 'source')->all());
    }

    public function test_without_an_administrator_nothing_changes(): void
    {
        $about = $this->page('about');
        $this->redirect('/old', '/about');

        $this->write($about, [self::address('/added')]);

        $this->assertSame(['/old'], array_keys($this->redirects()));
    }

    public function test_of_two_rows_for_one_address_the_first_counts(): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');

        $this->write($about, ['not a row', self::address('/old', 302), self::address('old/', 307)]);

        $this->assertSame(['/old' => ['/about', 302, true]], $this->redirects());
    }

    public function test_a_value_that_is_no_list_changes_nothing(): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');
        $this->redirect('/old', '/about');

        $this->field()->writeValue($about, null);
        $this->field()->writeValue(Language::query()->create(['code' => 'fr', 'name' => 'Français']), [self::address('/new')]);

        $this->assertSame(['/old'], array_keys($this->redirects()));
    }

    public function test_a_page_that_stands_nowhere_takes_no_addresses(): void
    {
        $this->actingWith(self::ALL);
        $page = $this->page('about', null, ['parent_id' => 999]);

        $this->write($page, [self::address('/old')]);

        $this->assertSame([], $this->redirects());
    }

    /**
     * Addresses that are not free: the reason, and what the message names.
     *
     * @return array<string,array{0:string,1:string,2?:array<string,string>}>
     */
    public static function takenAddresses(): array
    {
        return [
            'the home page' => ['/', 'home'],
            'the whole site' => ['/*', 'home'],
            'the page itself' => ['/company/about', 'own', ['source' => '/company/about']],
            'the page in capitals' => ['/Company/About', 'own', ['source' => '/Company/About']],
            'the page in german' => ['/de/company/about', 'own', ['source' => '/de/company/about']],
            'a folder the page is in' => ['/company/*', 'own', ['source' => '/company/*']],
            'the folder of the page' => ['/company/about/*', 'own', ['source' => '/company/about/*']],
            'another page' => ['/company', 'page', ['source' => '/company']],
            'another page written with capitals' => ['/contacts', 'page', ['source' => '/contacts']],
            'another page in german' => ['/de/contacts', 'page', ['source' => '/de/contacts']],
            'another page in a language with a long code' => ['/pt_br/contacts', 'page', ['source' => '/pt_br/contacts']],
            'the folder of another page' => ['/contacts/*', 'page', ['source' => '/contacts/*']],
            'a page whose code starts like a language' => ['/delivery', 'page', ['source' => '/delivery']],
            'an address redirected already' => ['/promo', 'taken', ['source' => '/promo', 'target' => '/contacts']],
            'the same in another spelling' => ['/PROMO', 'taken', ['source' => '/PROMO', 'target' => '/contacts']],
            'an address gone for good' => ['/Retired', 'taken', ['source' => '/Retired', 'target' => '410']],
            'a cyrillic address redirected already' => ['/Акция', 'taken', ['source' => '/Акция', 'target' => '/contacts']],
        ];
    }

    /**
     * @param  array<string,string>  $with
     */
    #[DataProvider('takenAddresses')]
    public function test_an_address_that_is_not_free_is_refused(string $source, string $reason, array $with = []): void
    {
        $this->german();
        Language::query()->create(['code' => 'pt_BR', 'name' => 'Português', 'sort' => 300]);
        $this->actingWith(self::ALL);
        $company = $this->page('company');
        $names = ['en' => 'Name', 'de' => 'Name', 'pt_BR' => 'Nome'];
        $about = $this->page('about', $company, ['name' => $names]);
        $this->page('Contacts', null, ['name' => $names]);
        $this->page('delivery');
        $this->redirect('/promo', '/contacts');
        $this->redirect('/Акция', '/contacts');
        $this->redirect('/retired', null, 410);
        $before = $this->redirects();

        try {
            $this->write($about, [self::address($source)]);
            $this->fail('The address was accepted.');
        } catch (ValidationException $refused) {
            $this->assertSame(['old_addresses' => [__('atrium-pages::pages.addresses.errors.'.$reason, $with)]], $refused->errors());
        }

        $this->assertSame($before, $this->redirects());
    }

    /**
     * @return array<string,array{0:string}>
     */
    public static function freeAddresses(): array
    {
        return [
            'a neighbour of the page' => ['/company/about-us'],
            'a folder beside the page' => ['/company/about-us/*'],
            'a folder whose name starts like the page' => ['/company/abo/*'],
            'below another page' => ['/contacts/old'],
            'a hidden page' => ['/draft'],
            'the default language with a prefix' => ['/en/contacts'],
            'a prefix that is no language' => ['/fr/contacts'],
            'a word that starts like a language' => ['/dealers'],
            'below a redirected folder' => ['/shop/sale'],
        ];
    }

    #[DataProvider('freeAddresses')]
    public function test_a_free_address_is_accepted(string $source): void
    {
        $this->german();
        $this->actingWith(self::ALL);
        $about = $this->page('about', $this->page('company'));
        $this->page('contacts', null, ['name' => ['en' => 'Contacts', 'de' => 'Kontakt']]);
        $this->page('draft', null, ['active' => false]);
        $this->redirect('/shop/*', '/contacts/*');

        $this->write($about, [self::address($source)]);

        $target = str_ends_with($source, '/*') ? '/company/about/*' : '/company/about';
        $this->assertSame([$target, 301, true], $this->redirects()[$source]);
    }

    public function test_a_page_with_capitals_in_its_address_knows_it_in_small_letters(): void
    {
        $this->actingWith(self::ALL);
        $sale = $this->page('Summer-Sale');

        try {
            $this->write($sale, [self::address('/summer-sale')]);
            $this->fail('The address was accepted.');
        } catch (ValidationException $refused) {
            $this->assertSame(['old_addresses' => [__('atrium-pages::pages.addresses.errors.own', ['source' => '/summer-sale'])]], $refused->errors());
        }

        $this->assertSame([], $this->redirects());
    }

    public function test_an_address_that_would_go_round_in_a_circle_is_refused(): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');
        $this->redirect('/about', '/start');

        try {
            $this->write($about, [self::address('/start')]);
            $this->fail('The circle was accepted.');
        } catch (ValidationException $refused) {
            $this->assertSame(['old_addresses' => [__('atrium-pages::pages.addresses.errors.loop', ['chain' => '/start → /about → /start'])]], $refused->errors());
        }

        $this->assertSame(['/about'], array_keys($this->redirects()));
    }

    public function test_a_switched_off_address_closes_no_circle(): void
    {
        $this->actingWith(self::ALL);
        $about = $this->page('about');
        $this->redirect('/about', '/start');

        $this->write($about, [self::address('/start', 301, 'en', false)]);

        $this->assertSame(['/about' => ['/start', 301, true], '/start' => ['/about', 301, false]], $this->redirects());
    }

    public function test_a_list_sent_with_a_rename_does_not_undo_what_the_rename_did(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $page = $this->page('about');
        $this->redirect('/legacy', '/about', 302);
        $this->redirect('/company', '/about');
        // The form knows the addresses as they were when it was opened.
        $sent = $this->field()->readValue($page);

        $page->update(['code' => 'company']);
        $this->write($page, [...$sent, self::address('/added')]);

        $this->assertSame([
            '/about' => ['/company', 301, true],
            '/added' => ['/company', 301, true],
            '/legacy' => ['/company', 302, true],
        ], $this->redirects());

        // The next save speaks for itself again.
        $this->write($page, [self::address('/added')]);

        $this->assertSame(['/added'], array_keys($this->redirects()));
    }

    public function test_the_schema_tells_an_api_client_what_to_send(): void
    {
        $schema = $this->field()->valueSchema();

        $this->assertSame([
            'type' => 'array',
            'maxItems' => 100,
            'items' => [
                'type' => 'object',
                'properties' => [
                    'source' => ['type' => 'string', 'maxLength' => 2048],
                    'status' => ['type' => 'integer', 'enum' => [301, 302, 307, 308]],
                    'language' => ['type' => 'string'],
                    'active' => ['type' => 'boolean'],
                ],
                'required' => ['source'],
            ],
        ], $schema['schema']);
        $this->assertStringContainsString('seo_redirects', $schema['note']);
    }
}

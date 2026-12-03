<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Designs;

use Atrium\Admin\Http\Middleware\ResolveSite;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Modules\Module;
use Atrium\Admin\Modules\Modules;
use Atrium\Admin\Support\Menu;
use Atrium\Theme\Designs\Installer;
use Atrium\Theme\Designs\SiteInstall;
use Atrium\Theme\Http\Controllers\DesignController;
use Atrium\Theme\Skins\Skin;
use Atrium\Theme\Skins\Skins;
use Atrium\Theme\Tests\Fixtures\Designs\Tag;
use Atrium\Theme\ThemeServiceProvider;
use Illuminate\Support\Facades\File;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;

/**
 * The "Themes and templates" screen: who may open it, what it lists, and what
 * its buttons do.
 */
final class DesignScreenTest extends DesignTestCase
{
    private string $pictures;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->pictures = sys_get_temp_dir().'/atrium-designs-'.bin2hex(random_bytes(6));
        File::makeDirectory($this->pictures);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->pictures);

        parent::tearDown();
    }

    /**
     * @return array<string,array{string,string}>
     */
    public static function requests(): array
    {
        return [
            'the list' => ['get', '/admin/designs'],
            'a preview' => ['get', '/admin/designs/theme/clinic'],
            'an install' => ['post', '/admin/designs/theme/travel'],
            'the account of an undo' => ['get', '/admin/designs/installs/{install}'],
            'an undo' => ['delete', '/admin/designs/installs/{install}'],
        ];
    }

    #[DataProvider('requests')]
    public function test_a_guest_is_sent_to_sign_in(string $method, string $uri): void
    {
        $uri = $this->withInstall($uri);

        $this->{$method}($uri, ['site_id' => $this->defaultSite()->id])->assertRedirect(route('admin.login'));

        $this->assertNothingTouched();
    }

    #[DataProvider('requests')]
    public function test_only_a_superadmin_gets_in(string $method, string $uri): void
    {
        $uri = $this->withInstall($uri);
        $editor = AdminUser::query()->create(['name' => 'Eve', 'email' => 'eve@example.com', 'password' => 'secret-secret', 'is_active' => true]);

        $this->actingAs($editor, 'admin')->{$method}($uri, ['site_id' => $this->defaultSite()->id])->assertForbidden();

        $this->assertNothingTouched();
    }

    public function test_the_menu_entry_is_there_for_a_superadmin_only(): void
    {
        $editor = AdminUser::query()->create(['name' => 'Eve', 'email' => 'eve@example.com', 'password' => 'secret-secret', 'is_active' => true]);
        $routes = static fn (AdminUser $admin): array => array_column(app(Menu::class)->items($admin), 'route');

        $this->assertContains('admin.designs.index', $routes($this->superadmin()));
        $this->assertNotContains('admin.designs.index', $routes($editor));

        $entry = array_values(array_filter((array) config('atrium.menu'), static fn (array $item): bool => ($item['route'] ?? null) === 'admin.designs.index'));
        $this->assertSame([['label' => 'atrium-theme::designs.menu', 'route' => 'admin.designs.index', 'icon' => 'swatch']], $entry);
    }

    public function test_an_application_that_lists_the_screen_itself_keeps_its_own_entry(): void
    {
        $mine = ['label' => 'Looks', 'route' => 'admin.designs.index', 'icon' => 'star'];
        config(['atrium.menu' => [$mine]]);

        (new ThemeServiceProvider($this->app))->boot();

        $this->assertSame([$mine], config('atrium.menu'));
    }

    public function test_the_list_shows_every_theme_with_what_it_brings(): void
    {
        $this->actingAs($this->superadmin(), 'admin')->get('/admin/designs')->assertOk()->assertInertia(function (AssertableInertia $page): void {
            $page->component('Admin/Designs/Index', false)
                ->where('labels.title', 'Themes and templates')
                ->where('templates', [])
                ->where('installs', []);

            $themes = $page->toArray()['props']['themes'];

            $this->assertSame(['travel', 'restaurant', 'clinic', 'shop', 'atrium', 'neutral'], array_column($themes, 'name'));
            $this->assertSame(['Travel', 'Restaurant', 'Clinic', 'Shop', 'Atrium', 'Neutral'], array_column($themes, 'label'));
            $this->assertSame([false, false, false, false, false, true], array_column($themes, 'inUse'));
            $this->assertSame([
                ['Light colours', 'Fonts: Unbounded, Manrope', 'A home page of its own'],
                ['Dark colours', 'Fonts: Cormorant Garamond, Inter', 'A home page of its own'],
                ['Light colours', 'Fonts: Manrope', 'A home page of its own'],
                ['Light colours', 'Fonts: Space Grotesk, Inter, JetBrains Mono', 'A home page of its own'],
                ['Light colours', 'Fonts: Unbounded, Inter', 'A home page of its own', 'List and record pages of its own'],
                ['Plain pages in the system font'],
            ], array_column($themes, 'brings'));

            foreach ($themes as $theme) {
                $this->assertNotSame('', $theme['description'], $theme['name']);
                $file = dirname(__DIR__, 2)."/resources/skins/{$theme['name']}/preview.svg";
                $this->assertSame('data:image/svg+xml;base64,'.base64_encode((string) file_get_contents($file)), $theme['picture']);
            }
        });
    }

    public function test_the_theme_the_site_wears_is_marked(): void
    {
        $this->install('shop', Installer::THEME);

        $this->actingAs($this->superadmin(), 'admin')->get('/admin/designs')->assertInertia(fn (AssertableInertia $page) => $page
            ->where('themes.3.name', 'shop')
            ->where('themes.3.inUse', true)
            ->where('themes.5.inUse', false));
    }

    public function test_a_theme_of_another_package_is_shown_by_what_it_has(): void
    {
        $fixtures = dirname(__DIR__).'/Fixtures/Designs/skins';
        view()->addNamespace('acme', $fixtures);
        $skins = app(Skins::class);
        $skins->register(new Skin('nordic', ['acme-serif'], 'dark', $fixtures, 'acme'));
        $skins->register(new Skin('fjord', [], 'light', $fixtures, 'acme'));
        $skins->register(new Skin('dune', [], 'light', $fixtures, 'acme'));

        $this->actingAs($this->superadmin(), 'admin')->get('/admin/designs')->assertInertia(function (AssertableInertia $page): void {
            $themes = array_column($page->toArray()['props']['themes'], null, 'name');

            $this->assertSame(
                ['name' => 'nordic', 'label' => 'Nordic', 'description' => '', 'picture' => null, 'brings' => ['Dark colours', 'Fonts: Acme Serif', 'List and record pages of its own'], 'inUse' => false],
                $themes['nordic'],
            );
            $this->assertSame(['Light colours', 'List and record pages of its own'], $themes['fjord']['brings']);
            $this->assertSame(['Light colours'], $themes['dune']['brings']);
        });
    }

    public function test_templates_are_shown_with_the_modules_they_need(): void
    {
        app(Modules::class)->add(new Module(name: 'acme/atrium-shop', title: 'Shop'));
        $this->template(static fn () => null, modules: [self::NOTES, 'acme/atrium-nowhere', 'acme/atrium-shop'], theme: 'clinic');
        $this->template(static fn () => null, theme: Skins::NEUTRAL, name: 'plain', label: 'Plain');
        $this->template(static fn () => null, theme: 'lost', name: 'lost', label: 'Lost');
        $this->template(static fn () => null, name: 'bare', label: 'Bare');

        $this->actingAs($this->superadmin(), 'admin')->get('/admin/designs')->assertInertia(function (AssertableInertia $page): void {
            $templates = $page->toArray()['props']['templates'];

            $this->assertSame([
                'name' => 'starter',
                'label' => 'Starter',
                'description' => 'Notes, tags and a motto.',
                'picture' => null,
                'modules' => [
                    ['label' => 'Notebook', 'installed' => true],
                    ['label' => 'acme/atrium-nowhere', 'installed' => false],
                    ['label' => 'Shop', 'installed' => false],
                ],
                'theme' => 'Clinic',
                'added' => false,
            ], $templates[0]);
            $this->assertSame(['starter' => 'Clinic', 'plain' => 'Neutral', 'lost' => null, 'bare' => null], array_column($templates, 'theme', 'name'));
        });
    }

    /**
     * @return array<string,array{string,string|null}>
     */
    public static function pictureFiles(): array
    {
        return [
            'drawing' => ['a.svg', 'image/svg+xml'],
            'png' => ['a.png', 'image/png'],
            'jpg' => ['a.jpg', 'image/jpeg'],
            'jpeg' => ['a.jpeg', 'image/jpeg'],
            'webp' => ['a.webp', 'image/webp'],
            'capitals' => ['a.PNG', 'image/png'],
            'not a picture' => ['a.php', null],
            'no extension' => ['a', null],
        ];
    }

    #[DataProvider('pictureFiles')]
    public function test_only_a_picture_goes_into_the_page(string $name, ?string $type): void
    {
        $file = $this->pictures.'/'.$name;
        File::put($file, 'pixels');
        $this->template(static fn () => null, picture: $file);

        $this->actingAs($this->superadmin(), 'admin')->get('/admin/designs/template/starter')->assertInertia(fn (AssertableInertia $page) => $page
            ->where('design.picture', $type === null ? null : "data:{$type};base64,".base64_encode('pixels')));
    }

    public function test_a_picture_that_is_not_there_is_left_out(): void
    {
        $this->template(static fn () => null, picture: $this->pictures.'/gone.png');

        $this->actingAs($this->superadmin(), 'admin')->get('/admin/designs/template/starter')->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->where('design.picture', null));
    }

    public function test_what_was_installed_on_the_site_is_listed_the_latest_first(): void
    {
        $this->starter();
        $this->template(static fn () => null, name: 'clinic', label: 'Namesake');
        $admin = $this->superadmin();
        $this->travelTo('2026-11-05 10:30:00');
        $this->installer()->install(Installer::TEMPLATE, 'starter', $admin);
        $theme = $this->install('travel', Installer::THEME);
        // Not undone ones only, and this site's only.
        $this->installer()->undo($this->install('shop', Installer::THEME));
        $this->install('clinic', Installer::THEME);
        $second = $this->secondSite();
        $this->choose($second);
        $this->install('restaurant', Installer::THEME);
        $this->choose($this->defaultSite());

        $this->actingAs($admin, 'admin')->get('/admin/designs')->assertInertia(function (AssertableInertia $page) use ($theme): void {
            $installs = $page->toArray()['props']['installs'];

            $this->assertSame(['Clinic', 'Travel', 'Starter'], array_column($installs, 'title'));
            $this->assertSame(['id' => $theme->id, 'kind' => 'theme', 'title' => 'Travel', 'date' => '2026-11-05T10:30:00+00:00', 'by' => null], $installs[1]);
            $this->assertSame('Ada', $installs[2]['by']);
            // A theme of the same name is not the template.
            $this->assertSame(['starter' => true, 'clinic' => false], array_column($page->toArray()['props']['templates'], 'added', 'name'));
        });
    }

    public function test_an_install_without_a_date_is_listed_all_the_same(): void
    {
        $install = $this->install('travel', Installer::THEME);
        SiteInstall::query()->whereKey($install->id)->toBase()->update(['created_at' => null]);

        $this->actingAs($this->superadmin(), 'admin')->get('/admin/designs')->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->where('installs.0.id', $install->id)
            ->where('installs.0.date', null));
    }

    public function test_the_list_is_about_the_site_chosen_in_the_panel(): void
    {
        $this->starter();
        $this->install();
        $second = $this->secondSite();

        $this->actingAs($this->superadmin(), 'admin')->withSession([ResolveSite::SESSION_KEY => $second->id])
            ->get('/admin/designs')->assertInertia(fn (AssertableInertia $page) => $page
            ->where('installs', [])
            ->where('templates.0.added', false)
            ->where('themes.2.inUse', false)
            ->where('currentSite.name', 'Second'));
    }

    public function test_a_preview_of_a_theme_and_of_a_template(): void
    {
        $this->starter();
        $this->actingAs($this->superadmin(), 'admin');

        $this->get('/admin/designs/theme/clinic')->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Admin/Designs/Show', false)
            ->where('kind', 'theme')
            ->where('design.name', 'clinic')
            ->where('design.label', 'Clinic')
            ->where('plan.theme.status', 'switch')
            ->where('plan.changes', 1)
            ->where('labels.install', 'Install'));
        $this->get('/admin/designs/theme/neutral')->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->where('design.label', 'Neutral')
            ->where('plan.theme.status', 'same'));
        $this->get('/admin/designs/template/starter')->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->where('kind', 'template')
            ->where('design.name', 'starter')
            ->where('design.theme', 'Clinic')
            ->where('plan.changes', 6)
            ->where('plan.records.0.label', 'Home'));

        $this->assertSame([], $this->notes());
    }

    /**
     * @return array<string,array{string}>
     */
    public static function unknownAddresses(): array
    {
        return [
            'theme' => ['/admin/designs/theme/nope'],
            'template' => ['/admin/designs/template/nope'],
            'kind' => ['/admin/designs/plugin/clinic'],
            'name with a space' => ['/admin/designs/theme/no%20pe'],
            'install' => ['/admin/designs/installs/999999999'],
            'install that is no number' => ['/admin/designs/installs/first'],
        ];
    }

    #[DataProvider('unknownAddresses')]
    public function test_what_does_not_exist_is_not_found(string $uri): void
    {
        $this->actingAs($this->superadmin(), 'admin')->get($uri)->assertNotFound();
    }

    public function test_a_theme_nobody_registered_cannot_be_installed(): void
    {
        $this->actingAs($this->superadmin(), 'admin')->post('/admin/designs/theme/nope', ['site_id' => $this->defaultSite()->id])->assertNotFound();
        $this->post('/admin/designs/plugin/clinic', ['site_id' => $this->defaultSite()->id])->assertNotFound();

        $this->assertSame(0, SiteInstall::query()->count());
    }

    public function test_installing_from_the_screen(): void
    {
        $this->starter();
        $admin = $this->superadmin();

        // A form sends the id as text.
        $this->actingAs($admin, 'admin')->post('/admin/designs/template/starter', ['site_id' => (string) $this->defaultSite()->id])
            ->assertRedirect(route('admin.designs.index'))
            ->assertSessionHas('success', '“Starter” is installed.');

        $this->assertSame(['home', 'about'], $this->notes());
        $this->assertSame([$admin->id, 'Ada'], [SiteInstall::query()->firstOrFail()->admin_user_id, SiteInstall::query()->firstOrFail()->admin_name]);
    }

    /**
     * @return array<string,array{array<string,mixed>}>
     */
    public static function badSites(): array
    {
        return ['none' => [[]], 'not a number' => [['site_id' => 'this one']]];
    }

    /**
     * @param  array<string,mixed>  $data
     */
    #[DataProvider('badSites')]
    public function test_an_install_must_say_which_site_it_was_previewed_for(array $data): void
    {
        $this->starter();

        $this->actingAs($this->superadmin(), 'admin')->post('/admin/designs/template/starter', $data)->assertSessionHasErrors('site_id');

        $this->assertSame([], $this->notes());
    }

    public function test_an_install_previewed_for_another_site_is_not_done(): void
    {
        $this->starter();
        $second = $this->secondSite();

        $this->actingAs($this->superadmin(), 'admin')->withSession([ResolveSite::SESSION_KEY => $second->id])
            ->post('/admin/designs/template/starter', ['site_id' => $this->defaultSite()->id])
            ->assertRedirect(route('admin.designs.index'))
            ->assertSessionHas('error', 'Another site is chosen now. Check the preview again.')
            ->assertSessionMissing('success');

        $this->assertSame([], $this->notes());
        $this->assertSame(0, SiteInstall::query()->count());
    }

    public function test_an_install_goes_to_the_site_chosen_in_the_panel(): void
    {
        $this->starter();
        $second = $this->secondSite();

        $this->actingAs($this->superadmin(), 'admin')->withSession([ResolveSite::SESSION_KEY => $second->id])
            ->post('/admin/designs/template/starter', ['site_id' => $second->id])
            ->assertSessionHas('success');

        $this->assertSame($second->id, SiteInstall::query()->firstOrFail()->site_id);
        $this->assertSame('clinic', $this->skinOf($second));
        $this->assertNull($this->skinOf($this->defaultSite()));
    }

    public function test_an_install_that_cannot_be_done_says_why(): void
    {
        $this->template(static fn () => null, modules: ['acme/atrium-nowhere']);

        $this->actingAs($this->superadmin(), 'admin')->from('/admin/designs/template/starter')
            ->post('/admin/designs/template/starter', ['site_id' => $this->defaultSite()->id])
            ->assertRedirect('/admin/designs/template/starter')
            ->assertSessionHasErrors(['install' => 'Install these modules first: acme/atrium-nowhere.']);
    }

    public function test_the_account_of_an_undo_and_the_undo(): void
    {
        $this->starter();
        $admin = $this->superadmin();
        $install = $this->installer()->install(Installer::TEMPLATE, 'starter', $admin);
        $this->actingAs($admin, 'admin');

        $this->get("/admin/designs/installs/{$install->id}")->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Admin/Designs/Undo', false)
            ->where('install.id', $install->id)
            ->where('install.title', 'Starter')
            ->where('install.by', 'Ada')
            ->where('plan.theme.status', 'restore')
            ->where('plan.records.2.status', 'delete')
            ->where('labels.undo_confirm', 'Undo the install'));

        $this->delete("/admin/designs/installs/{$install->id}")
            ->assertRedirect(route('admin.designs.index'))
            ->assertSessionHas('success', '“Starter” is undone.')
            ->assertSessionMissing('warning');

        $this->assertNotNull($install->refresh()->undone_at);
        $this->delete("/admin/designs/installs/{$install->id}")->assertNotFound();
        $this->get("/admin/designs/installs/{$install->id}")->assertNotFound();
    }

    public function test_an_undo_that_leaves_something_says_how_much(): void
    {
        $this->starter();
        $install = $this->install();
        Tag::$keep = true;

        $this->actingAs($this->superadmin(), 'admin')->delete("/admin/designs/installs/{$install->id}")
            ->assertRedirect(route('admin.designs.index'))
            ->assertSessionHas('warning', '“Starter” is undone. Records left on the site: 1.')
            ->assertSessionMissing('success');
    }

    public function test_an_install_of_another_site_is_neither_shown_nor_undone(): void
    {
        $this->starter();
        $install = $this->install();
        $second = $this->secondSite();
        $this->actingAs($this->superadmin(), 'admin')->withSession([ResolveSite::SESSION_KEY => $second->id]);

        $this->get("/admin/designs/installs/{$install->id}")->assertNotFound();
        $this->delete("/admin/designs/installs/{$install->id}")
            ->assertRedirect(route('admin.designs.index'))
            ->assertSessionHas('error', 'Another site is chosen now. Check the preview again.');

        $this->assertNull($install->refresh()->undone_at);
        $this->assertSame(1, Tag::query()->count());
    }

    /**
     * The router calls a controller without Laravel's callAction() from
     * outside, so what a route calls is public.
     */
    public function test_every_action_of_the_screen_is_public(): void
    {
        $this->starter();
        $this->actingAs($this->superadmin(), 'admin');
        $this->get('/admin/designs')->assertOk();
        $this->get('/admin/designs/template/starter')->assertOk();
        $this->post('/admin/designs/template/starter', ['site_id' => $this->defaultSite()->id])->assertSessionHas('success');
        $install = SiteInstall::query()->firstOrFail();
        $this->get("/admin/designs/installs/{$install->id}")->assertOk();
        $this->delete("/admin/designs/installs/{$install->id}")->assertSessionHas('success');

        foreach (['index', 'show', 'install', 'removal', 'undo'] as $action) {
            $this->assertTrue((new ReflectionMethod(DesignController::class, $action))->isPublic(), $action);
        }
    }

    /**
     * An address of the data provider with the id of an install made now:
     * only SQLite starts the ids over in every test.
     */
    private function withInstall(string $uri): string
    {
        return str_replace('{install}', (string) $this->install('clinic', Installer::THEME)->id, $uri);
    }

    /** The install made before a refused request is as it was. */
    private function assertNothingTouched(): void
    {
        $this->assertSame(1, SiteInstall::query()->count());
        $this->assertNull(SiteInstall::query()->firstOrFail()->undone_at);
        $this->assertSame('clinic', $this->skinOf($this->defaultSite()));
    }
}

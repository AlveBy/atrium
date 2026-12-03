<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Tests\Feature;

use Atrium\Admin\Facades\Setting;
use Atrium\Admin\Models\AdminRole;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Support\Menu as AdminMenu;
use Atrium\Captcha\CaptchaSettings;
use Atrium\Captcha\Menu;
use Atrium\Captcha\Providers;
use Atrium\Captcha\Tests\TestCase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The "Captcha" screen of the panel. The keys are made up.
 */
final class ScreenTest extends TestCase
{
    private const SCREEN = '/admin/captcha';

    private const SAVE = '/admin/modules/captcha/settings';

    private const SECRET = 'fake-Turnstile_secret-0001';

    private function stored(): string
    {
        return (string) DB::table(Settings::TABLE)->where('module', 'captcha')->value('values');
    }

    private function editor(): AdminUser
    {
        $user = AdminUser::query()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'secret-password', 'is_active' => true]);
        $user->roles()->attach(AdminRole::query()->create(['name' => 'Everything of the captcha', 'permissions' => ['captcha.settings']]));

        return $user->fresh();
    }

    public function test_a_superadmin_chooses_the_captcha_and_its_keys(): void
    {
        $this->actingAs($this->admin(), 'admin')->get(self::SCREEN)
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Modules/Settings')
                ->where('module.key', 'captcha')
                ->where('module.label', 'Captcha')
                ->where('description', __('atrium-captcha::captcha.description'))
                ->has('fields', 11)
                ->where('fields.0.name', 'provider')
                ->where('fields.0.label', 'Captcha')
                ->where('fields.0.default', 'builtin')
                ->where('fields.0.required', true)
                ->where('fields.0.hint', __('atrium-captcha::captcha.provider_hint'))
                ->where('fields.0.options', [
                    ['value' => 'builtin', 'label' => 'Built-in: a hidden field and the time to fill the form (no keys)'],
                    ['value' => 'image', 'label' => 'A sum to work out, drawn as a picture (no keys)'],
                    ['value' => 'turnstile', 'label' => 'Cloudflare Turnstile'],
                    ['value' => 'recaptcha_v3', 'label' => 'Google reCAPTCHA v3 (invisible)'],
                    ['value' => 'recaptcha_v2', 'label' => 'Google reCAPTCHA v2 ("I\'m not a robot")'],
                    ['value' => 'hcaptcha', 'label' => 'hCaptcha'],
                    ['value' => 'yandex', 'label' => 'Yandex SmartCaptcha'],
                    ['value' => 'none', 'label' => 'Off'],
                ])
                ->where('fields.1.name', 'turnstile_site_key')
                ->where('fields.1.label', 'Cloudflare Turnstile: site key')
                ->where('fields.1.maxLength', 200)
                ->where('fields.1.hint', 'Keys: dash.cloudflare.com → Turnstile → Add widget.')
                ->where('fields.2.name', 'turnstile_secret_key')
                ->where('fields.2.label', 'Cloudflare Turnstile: secret key')
                ->where('fields.2.maxLength', 200)
                ->where('fields.2.hint', null)
                ->where('fields.3.name', 'recaptcha_v3_site_key')
                ->where('fields.5.name', 'recaptcha_v2_site_key')
                ->where('fields.7.name', 'hcaptcha_site_key')
                ->where('fields.9.name', 'yandex_site_key')
                ->where('fields.10.name', 'yandex_secret_key')
                ->where('values', []));
    }

    public function test_the_keys_are_kept_encrypted_and_never_come_back(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')->from(self::SCREEN)
            ->put(self::SAVE, ['provider' => 'turnstile', 'turnstile_site_key' => 'fake-site-key', 'turnstile_secret_key' => self::SECRET])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', __('atrium::modules.saved'));

        $this->assertStringNotContainsString(self::SECRET, $this->stored());
        $this->assertStringNotContainsString('fake-site-key', $this->stored());
        $this->assertSame(self::SECRET, Crypt::decryptString(json_decode($this->stored(), true)['turnstile_secret_key']));
        app(Settings::class)->flush();
        $this->assertSame(['turnstile', 'fake-site-key', self::SECRET], [Setting::get('captcha.provider'), Setting::get('captcha.turnstile_site_key'), Setting::get('captcha.turnstile_secret_key')]);

        $response = $this->actingAs($admin, 'admin')->get(self::SCREEN);
        $response->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->where('values', ['provider' => 'turnstile'])
            ->where('fields.1.placeholder', '••••••••')
            ->where('fields.2.placeholder', '••••••••')
            ->where('fields.3.placeholder', null));
        $this->assertStringNotContainsString(self::SECRET, (string) $response->getContent());
    }

    public function test_every_key_is_kept_as_a_secret(): void
    {
        $settings = new CaptchaSettings(new Providers);

        $this->assertSame([
            'turnstile_site_key', 'turnstile_secret_key',
            'recaptcha_v3_site_key', 'recaptcha_v3_secret_key',
            'recaptcha_v2_site_key', 'recaptcha_v2_secret_key',
            'hcaptcha_site_key', 'hcaptcha_secret_key',
            'yandex_site_key', 'yandex_secret_key',
        ], $settings->secrets());
        $this->assertTrue($settings->perSite);
    }

    /**
     * @return array<string,array{array<string,mixed>,string}>
     */
    public static function refused(): array
    {
        return [
            'no captcha' => [['provider' => ''], 'provider'],
            'an unknown one' => [['provider' => 'mine'], 'provider'],
            'a key with a space' => [['provider' => 'builtin', 'turnstile_site_key' => 'two words'], 'turnstile_site_key'],
            'a key with markup' => [['provider' => 'builtin', 'hcaptcha_secret_key' => '"><script>'], 'hcaptcha_secret_key'],
            'a key with a line break' => [['provider' => 'builtin', 'yandex_site_key' => "key\nnext"], 'yandex_site_key'],
            'a key too long' => [['provider' => 'builtin', 'recaptcha_v3_secret_key' => str_repeat('a', 201)], 'recaptcha_v3_secret_key'],
            'a key with a dot' => [['provider' => 'builtin', 'recaptcha_v2_site_key' => 'key.next'], 'recaptcha_v2_site_key'],
        ];
    }

    /**
     * @param  array<string,mixed>  $values
     */
    #[DataProvider('refused')]
    public function test_what_is_no_captcha_or_no_key_is_refused(array $values, string $field): void
    {
        $this->actingAs($this->admin(), 'admin')->from(self::SCREEN)->put(self::SAVE, $values)
            ->assertRedirect(self::SCREEN)
            ->assertSessionHasErrors($field);

        $this->assertSame(0, DB::table(Settings::TABLE)->count());
    }

    public function test_keys_of_every_allowed_letter_are_taken(): void
    {
        $key = 'Az09_-'.str_repeat('k', 194);

        $this->actingAs($this->admin(), 'admin')->put(self::SAVE, ['provider' => 'hcaptcha', 'hcaptcha_site_key' => $key, 'hcaptcha_secret_key' => '0x-secret'])
            ->assertSessionHasNoErrors();
        app(Settings::class)->flush();

        $this->assertSame([$key, '0x-secret'], [Setting::get('captcha.hcaptcha_site_key'), Setting::get('captcha.hcaptcha_secret_key')]);
    }

    public function test_only_a_superadmin_opens_the_screen(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor, 'admin')->get(self::SCREEN)->assertForbidden();
        $this->assertNotContains(Menu::ROUTE, array_column(app(AdminMenu::class)->items($editor), 'route'));
    }

    public function test_a_guest_is_sent_to_sign_in(): void
    {
        $this->get(self::SCREEN)->assertRedirect('/admin/login');
        $this->put(self::SAVE, ['provider' => 'none'])->assertRedirect('/admin/login');
        $this->assertSame(0, DB::table(Settings::TABLE)->count());
    }

    public function test_the_menu_leads_to_the_captcha_right_after_the_maps(): void
    {
        $menu = app(AdminMenu::class)->items($this->admin());
        $routes = array_column($menu, 'route');
        $captcha = array_search(Menu::ROUTE, $routes, true);

        $this->assertSame(['label' => 'Captcha', 'route' => Menu::ROUTE, 'icon' => 'shield'], $menu[$captcha]);
        $this->assertSame(array_search('admin.map-settings.index', $routes, true) + 1, $captcha);
    }

    public function test_without_the_maps_the_captcha_comes_last(): void
    {
        $menu = Menu::add([['label' => 'Home', 'route' => 'admin.dashboard'], ['label' => 'Group', 'children' => []]]);

        $this->assertSame([
            ['label' => 'Home', 'route' => 'admin.dashboard'],
            ['label' => 'Group', 'children' => []],
            ['label' => 'atrium-captcha::captcha.title', 'route' => Menu::ROUTE, 'icon' => 'shield'],
        ], $menu);
        $this->assertSame([
            ['label' => 'Maps', 'route' => 'admin.map-settings.index'],
            ['label' => 'atrium-captcha::captcha.title', 'route' => Menu::ROUTE, 'icon' => 'shield'],
            ['label' => 'Home', 'route' => 'admin.dashboard'],
            ['label' => 'Pages', 'route' => 'admin.pages.index'],
        ], Menu::add([['label' => 'Maps', 'route' => 'admin.map-settings.index'], ['label' => 'Home', 'route' => 'admin.dashboard'], ['label' => 'Pages', 'route' => 'admin.pages.index']]));
    }

    public function test_a_menu_that_lists_the_captcha_keeps_it_where_it_put_it(): void
    {
        $listed = [['label' => 'Setup', 'children' => [['label' => 'Other', 'children' => [['label' => 'Spam', 'route' => Menu::ROUTE]]]]]];
        $this->assertSame($listed, Menu::add($listed));

        $top = [['label' => 'Spam', 'route' => Menu::ROUTE], ['label' => 'Maps', 'route' => 'admin.map-settings.index']];
        $this->assertSame($top, Menu::add($top));

        config(['atrium.menu' => [['label' => 'Setup', 'children' => [['label' => 'Our captcha', 'route' => Menu::ROUTE]]]]]);
        $menu = app(AdminMenu::class)->items($this->admin());
        $this->assertSame('Our captcha', $menu[0]['children'][0]['label']);
        $this->assertNotContains(Menu::ROUTE, array_column($menu, 'route'));
    }
}

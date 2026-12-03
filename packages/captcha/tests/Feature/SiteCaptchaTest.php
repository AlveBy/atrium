<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Tests\Feature;

use Atrium\Admin\Captcha\CaptchaDriver;
use Atrium\Admin\Captcha\ImageCaptcha;
use Atrium\Admin\Captcha\NoCaptcha;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Modules\Settings;
use Atrium\Admin\Support\Sites;
use Atrium\Captcha\Captchas\BuiltIn;
use Atrium\Captcha\Captchas\HCaptcha;
use Atrium\Captcha\Captchas\RecaptchaV2;
use Atrium\Captcha\Captchas\RecaptchaV3;
use Atrium\Captcha\Captchas\RemoteCaptcha;
use Atrium\Captcha\Captchas\SmartCaptcha;
use Atrium\Captcha\Captchas\Turnstile;
use Atrium\Captcha\Provider;
use Atrium\Captcha\Providers;
use Atrium\Captcha\SiteCaptcha;
use Atrium\Captcha\Tests\TestCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionProperty;

/**
 * Which captcha the forms of a site ask: the one chosen on the "Captcha"
 * screen. The keys are made up.
 */
final class SiteCaptchaTest extends TestCase
{
    private function site(): SiteCaptcha
    {
        return app(SiteCaptcha::class);
    }

    public function test_a_site_that_chose_nothing_has_the_built_in_check(): void
    {
        $this->assertInstanceOf(BuiltIn::class, $this->site()->driver());
        $this->assertTrue($this->captcha()->enabled());
        $this->assertInstanceOf(BuiltIn::class, $this->captcha()->driver(), 'the forms ask it in place of the config');
        $this->assertStringContainsString('name="atrium_captcha"', Blade::render('<x-atrium::captcha />'));
    }

    public function test_the_config_of_the_panel_is_not_asked_any_more(): void
    {
        config(['atrium.captcha.driver' => 'image']);

        $this->assertInstanceOf(BuiltIn::class, $this->captcha()->driver());
        $this->assertInstanceOf(ImageCaptcha::class, $this->captcha()->driver('image'));
    }

    public function test_off_means_no_captcha_at_all(): void
    {
        $this->choose(['provider' => 'none']);

        $this->assertInstanceOf(NoCaptcha::class, $this->site()->driver());
        $this->assertFalse($this->captcha()->enabled());
        $this->assertSame([], $this->captcha()->rules());
        $this->assertSame('', trim(Blade::render('<x-atrium::captcha />')));
    }

    public function test_the_sum_in_a_picture_needs_no_keys(): void
    {
        $this->choose(['provider' => 'image']);

        $this->assertInstanceOf(ImageCaptcha::class, $this->site()->driver());
    }

    /**
     * @return array<string,array{string,class-string<RemoteCaptcha>}>
     */
    public static function keyed(): array
    {
        return [
            'turnstile' => ['turnstile', Turnstile::class],
            'recaptcha v3' => ['recaptcha_v3', RecaptchaV3::class],
            'recaptcha v2' => ['recaptcha_v2', RecaptchaV2::class],
            'hcaptcha' => ['hcaptcha', HCaptcha::class],
            'yandex' => ['yandex', SmartCaptcha::class],
        ];
    }

    /**
     * @param  class-string<RemoteCaptcha>  $class
     */
    #[DataProvider('keyed')]
    public function test_a_service_is_asked_with_the_saved_keys(string $name, string $class): void
    {
        $this->choose(['provider' => $name, "{$name}_site_key" => 'fake-site', "{$name}_secret_key" => 'fake-secret']);

        $driver = $this->site()->driver();
        $this->assertInstanceOf($class, $driver);
        $this->assertSame(['fake-site', 'fake-secret'], [$this->key($driver, 'siteKey'), $this->key($driver, 'secretKey')]);
        $this->assertSame($driver, $this->site()->driver(), 'made once per request');
    }

    /**
     * @return array<string,array{array<string,string>}>
     */
    public static function missingKeys(): array
    {
        return [
            'none' => [[]],
            'no secret' => [['turnstile_site_key' => 'fake-site']],
            'no site key' => [['turnstile_secret_key' => 'fake-secret']],
            'the keys of another service' => [['hcaptcha_site_key' => 'fake-site', 'hcaptcha_secret_key' => 'fake-secret']],
        ];
    }

    /**
     * @param  array<string,string>  $keys
     */
    #[DataProvider('missingKeys')]
    public function test_a_service_without_both_keys_gives_way_to_the_built_in_check(array $keys): void
    {
        $this->choose(['provider' => 'turnstile', ...$keys]);

        $this->assertInstanceOf(BuiltIn::class, $this->site()->driver());
    }

    public function test_other_keys_make_another_captcha(): void
    {
        $this->choose(['provider' => 'turnstile', 'turnstile_site_key' => 'fake-one', 'turnstile_secret_key' => 'fake-secret']);
        $first = $this->site()->driver();

        $this->choose(['turnstile_site_key' => 'fake-two']);
        app(Settings::class)->flush();
        $second = $this->site()->driver();

        $this->assertNotSame($first, $second);
        $this->assertSame('fake-two', $this->key($second, 'siteKey'));

        $this->choose(['turnstile_secret_key' => 'fake-other']);
        app(Settings::class)->flush();
        $this->assertSame('fake-other', $this->key($this->site()->driver(), 'secretKey'));

        $this->choose(['provider' => 'hcaptcha', 'hcaptcha_site_key' => 'fake-two', 'hcaptcha_secret_key' => 'fake-other']);
        app(Settings::class)->flush();
        $this->assertInstanceOf(HCaptcha::class, $this->site()->driver(), 'the same keys of another service');
    }

    public function test_a_provider_nobody_registers_any_more_is_the_built_in_check(): void
    {
        $this->choose(['provider' => 'gone']);

        $this->assertInstanceOf(BuiltIn::class, $this->site()->driver());
    }

    public function test_every_site_has_its_own(): void
    {
        $other = Site::query()->create(['name' => 'Other', 'code' => 'other', 'domains' => ['other.example']]);
        app(Settings::class)->save(SiteCaptcha::MODULE, ['provider' => 'none'], $other);

        $this->assertInstanceOf(BuiltIn::class, $this->site()->driver());

        app(Sites::class)->setCurrent($other);
        $this->assertInstanceOf(NoCaptcha::class, $this->site()->driver());
    }

    public function test_the_service_chosen_checks_the_forms(): void
    {
        $this->choose(['provider' => 'turnstile', 'turnstile_site_key' => 'fake-site', 'turnstile_secret_key' => 'fake-secret']);
        Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

        $this->assertStringContainsString('"sitekey":"fake-site"', Blade::render('<x-atrium::captcha />'));
        $this->app->instance('request', Request::create('/', 'POST', ['cf-turnstile-response' => 'answer']));
        $validator = validator([], $this->captcha()->rules());

        $this->assertTrue($validator->fails());
        $this->assertSame('The check that you are not a robot did not pass. Please try again.', $validator->errors()->first('captcha'));
    }

    public function test_another_package_brings_a_captcha_of_its_own(): void
    {
        $mine = new class implements CaptchaDriver
        {
            public function widget(): HtmlString
            {
                return new HtmlString('<input name="friendly">');
            }

            public function verify(Request $request): bool
            {
                return true;
            }
        };
        $made = [];
        app(Providers::class)->register(new Provider('friendly', 'Friendly Captcha', true, static function (string $site, string $secret) use ($mine, &$made): CaptchaDriver {
            $made[] = [$site, $secret];

            return $mine;
        }, 'Keys: friendly.example'));
        $this->choose(['provider' => 'friendly', 'friendly_site_key' => 'fake-site', 'friendly_secret_key' => 'fake-secret']);

        $this->assertSame($mine, $this->site()->driver());
        $this->assertSame([['fake-site', 'fake-secret']], $made);
    }

    public function test_a_provider_is_made_of_its_parts(): void
    {
        app()->setLocale('ru');
        $provider = new Provider('builtin', 'atrium-captcha::captcha.providers.none', false, static fn (): CaptchaDriver => new NoCaptcha, 'atrium-captcha::captcha.title');

        $this->assertSame('builtin', $provider->name());
        $this->assertSame('Выключена', $provider->label());
        $this->assertFalse($provider->keyed());
        $this->assertSame('Капча', $provider->hint());
        $this->assertInstanceOf(NoCaptcha::class, $provider->make('', ''));
        $this->assertSame('', (new Provider('x', 'X', true, static fn (): CaptchaDriver => new NoCaptcha))->hint());
    }

    public function test_the_providers_come_in_their_order_and_one_of_a_name_replaces_the_other(): void
    {
        $providers = new Providers;

        $this->assertSame(['builtin', 'image', 'turnstile', 'recaptcha_v3', 'recaptcha_v2', 'hcaptcha', 'yandex'], array_keys($providers->all()));
        $this->assertSame([false, false, true, true, true, true, true], array_values(array_map(static fn ($provider): bool => $provider->keyed(), $providers->all())));
        $this->assertSame('builtin', $providers->get('unknown')->name());
        $this->assertSame('hcaptcha', $providers->get('hcaptcha')->name());

        $replacement = new Provider('image', 'Another image', false, static fn (): CaptchaDriver => new NoCaptcha);
        $providers->register($replacement);
        $this->assertSame($replacement, $providers->get('image'));
        $this->assertSame(['builtin', 'image', 'turnstile', 'recaptcha_v3', 'recaptcha_v2', 'hcaptcha', 'yandex'], array_keys($providers->all()));
    }

    public function test_the_providers_make_their_own_captchas(): void
    {
        $providers = new Providers;

        $this->assertInstanceOf(BuiltIn::class, $providers->get('builtin')->make('', ''));
        $this->assertInstanceOf(ImageCaptcha::class, $providers->get('image')->make('', ''));

        foreach (self::keyed() as [$name, $class]) {
            $made = $providers->get($name)->make('fake-site', 'fake-secret');
            $this->assertInstanceOf($class, $made);
            $this->assertSame(['fake-site', 'fake-secret'], [$this->key($made, 'siteKey'), $this->key($made, 'secretKey')]);
        }
    }

    private function key(CaptchaDriver $driver, string $name): string
    {
        return (string) (new ReflectionProperty(RemoteCaptcha::class, $name))->getValue($driver);
    }
}

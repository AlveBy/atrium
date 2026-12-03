<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha;

use Atrium\Admin\Captcha\ImageCaptcha;
use Atrium\Captcha\Captchas\BuiltIn;
use Atrium\Captcha\Captchas\HCaptcha;
use Atrium\Captcha\Captchas\RecaptchaV2;
use Atrium\Captcha\Captchas\RecaptchaV3;
use Atrium\Captcha\Captchas\SmartCaptcha;
use Atrium\Captcha\Captchas\Turnstile;
use Atrium\Captcha\Contracts\CaptchaProvider;

/**
 * The captchas to choose from on the "Captcha" screen, in the order shown.
 * The built-in one is always there: it is what a site gets until a
 * superadmin chooses, and what a keyed one gives way to while its keys are
 * missing.
 */
final class Providers
{
    public const BUILT_IN = 'builtin';

    /** @var array<string,CaptchaProvider> */
    private array $providers = [];

    public function __construct()
    {
        $this->register(new Provider(self::BUILT_IN, 'atrium-captcha::captcha.providers.builtin', false, static fn (): BuiltIn => app(BuiltIn::class)));
        $this->register(new Provider('image', 'atrium-captcha::captcha.providers.image', false, static fn (): ImageCaptcha => app(ImageCaptcha::class)));
        $this->register(new Provider('turnstile', 'atrium-captcha::captcha.providers.turnstile', true, static fn (string $site, string $secret): Turnstile => new Turnstile($site, $secret), 'atrium-captcha::captcha.hints.turnstile'));
        $this->register(new Provider('recaptcha_v3', 'atrium-captcha::captcha.providers.recaptcha_v3', true, static fn (string $site, string $secret): RecaptchaV3 => new RecaptchaV3($site, $secret), 'atrium-captcha::captcha.hints.recaptcha'));
        $this->register(new Provider('recaptcha_v2', 'atrium-captcha::captcha.providers.recaptcha_v2', true, static fn (string $site, string $secret): RecaptchaV2 => new RecaptchaV2($site, $secret), 'atrium-captcha::captcha.hints.recaptcha'));
        $this->register(new Provider('hcaptcha', 'atrium-captcha::captcha.providers.hcaptcha', true, static fn (string $site, string $secret): HCaptcha => new HCaptcha($site, $secret), 'atrium-captcha::captcha.hints.hcaptcha'));
        $this->register(new Provider('yandex', 'atrium-captcha::captcha.providers.yandex', true, static fn (string $site, string $secret): SmartCaptcha => new SmartCaptcha($site, $secret), 'atrium-captcha::captcha.hints.yandex'));
    }

    /**
     * Add a provider, or put another in the place of one of the same name.
     */
    public function register(CaptchaProvider $provider): void
    {
        $this->providers[$provider->name()] = $provider;
    }

    /**
     * @return array<string,CaptchaProvider> by name
     */
    public function all(): array
    {
        return $this->providers;
    }

    /**
     * The provider of that name; the built-in one for a name nobody registered.
     */
    public function get(string $name): CaptchaProvider
    {
        return $this->providers[$name] ?? $this->providers[self::BUILT_IN];
    }
}

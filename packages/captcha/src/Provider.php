<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha;

use Atrium\Admin\Captcha\CaptchaDriver;
use Atrium\Captcha\Contracts\CaptchaProvider;
use Closure;

/**
 * A provider made of its parts, for those that need no class of their own:
 *
 *     app(Providers::class)->register(new Provider(
 *         'friendly', 'my-package::captcha.friendly', keyed: true,
 *         make: fn (string $siteKey, string $secretKey) => new FriendlyCaptcha($siteKey, $secretKey),
 *         hint: 'my-package::captcha.friendly_keys',
 *     ));
 */
final readonly class Provider implements CaptchaProvider
{
    /**
     * @param  string  $label  A translation key or the text itself.
     * @param  Closure(string,string):CaptchaDriver  $make
     * @param  string  $hint  A translation key or the text itself.
     */
    public function __construct(
        private string $name,
        private string $label,
        private bool $keyed,
        private Closure $make,
        private string $hint = '',
    ) {}

    public function name(): string
    {
        return $this->name;
    }

    public function label(): string
    {
        return __($this->label);
    }

    public function keyed(): bool
    {
        return $this->keyed;
    }

    public function hint(): string
    {
        return __($this->hint);
    }

    public function make(string $siteKey, string $secretKey): CaptchaDriver
    {
        return ($this->make)($siteKey, $secretKey);
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha;

use Atrium\Admin\Captcha\CaptchaDriver;
use Atrium\Admin\Captcha\NoCaptcha;
use Atrium\Admin\Modules\Settings;

/**
 * The captcha of the current site, as chosen on the "Captcha" screen. A
 * keyed one whose keys are not both there gives way to the built-in one:
 * the forms stay protected while the keys are on their way.
 */
final class SiteCaptcha
{
    /** The key of the module and of its settings (`captcha.provider`). */
    public const MODULE = 'captcha';

    /** The choice that turns the captcha off. */
    public const OFF = 'none';

    /** @var array<string,array<string,array<string,CaptchaDriver>>> one per provider, site key and secret key */
    private array $made = [];

    public function __construct(
        private readonly Settings $settings,
        private readonly Providers $providers,
    ) {}

    /**
     * Null while the module is not installed: the config's captcha then.
     */
    public function driver(): ?CaptchaDriver
    {
        if ($this->settings->declaration(self::MODULE) === null) {
            return null;
        }

        $values = $this->settings->all(self::MODULE);

        if ($values['provider'] === self::OFF) {
            return new NoCaptcha;
        }

        $provider = $this->providers->get((string) $values['provider']);
        $keys = ['', ''];

        if ($provider->keyed()) {
            $keys = [(string) $values[$provider->name().'_site_key'], (string) $values[$provider->name().'_secret_key']];

            if (in_array('', $keys, true)) {
                [$provider, $keys] = [$this->providers->get(Providers::BUILT_IN), ['', '']];
            }
        }

        [$site, $secret] = $keys;

        return $this->made[$provider->name()][$site][$secret] ??= $provider->make($site, $secret);
    }
}

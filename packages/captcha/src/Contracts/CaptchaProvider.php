<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Contracts;

use Atrium\Admin\Captcha\CaptchaDriver;

/**
 * A captcha a superadmin can choose on the "Captcha" screen. Register one
 * with app(\Atrium\Captcha\Providers::class)->register(...): the screen
 * lists it and, when it is keyed, asks for its site key and secret key.
 */
interface CaptchaProvider
{
    /** What the settings keep: small Latin letters, digits and "_". */
    public function name(): string;

    /** What the superadmin sees in the list, translated. */
    public function label(): string;

    /** Whether it needs a site key and a secret key. */
    public function keyed(): bool;

    /** A line under its keys: where they are made. Empty for none. */
    public function hint(): string;

    /** The captcha with the site's keys; empty strings for one without keys. */
    public function make(string $siteKey, string $secretKey): CaptchaDriver;
}

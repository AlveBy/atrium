<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Captchas;

/**
 * Cloudflare Turnstile: most visitors see a tick, a few a click. Keys:
 * https://dash.cloudflare.com → Turnstile.
 */
final class Turnstile extends RemoteCaptcha
{
    public function field(): string
    {
        return 'cf-turnstile-response';
    }

    protected function verifyUrl(): string
    {
        return 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    }

    protected function script(string $language): string
    {
        // The widget follows the visitor's own browser language.
        return 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
    }

    protected function api(): string
    {
        return 'turnstile';
    }
}

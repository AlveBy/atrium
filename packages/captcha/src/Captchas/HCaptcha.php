<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Captchas;

use Illuminate\Http\Request;

/**
 * hCaptcha: a box to tick, and pictures when it is in doubt. Keys:
 * https://dashboard.hcaptcha.com.
 */
final class HCaptcha extends RemoteCaptcha
{
    public function field(): string
    {
        return 'h-captcha-response';
    }

    protected function verifyUrl(): string
    {
        return 'https://api.hcaptcha.com/siteverify';
    }

    protected function script(string $language): string
    {
        return 'https://js.hcaptcha.com/1/api.js?render=explicit&hl='.rawurlencode($language);
    }

    protected function api(): string
    {
        return 'hcaptcha';
    }

    protected function payload(string $answer, Request $request): array
    {
        // hCaptcha also checks the answer was given for this site.
        return [...parent::payload($answer, $request), 'sitekey' => $this->siteKey];
    }
}

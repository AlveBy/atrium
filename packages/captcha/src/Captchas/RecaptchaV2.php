<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Captchas;

/**
 * Google reCAPTCHA v2, the "I'm not a robot" box. Keys:
 * https://www.google.com/recaptcha/admin, of the v2 checkbox type.
 */
final class RecaptchaV2 extends RemoteCaptcha
{
    public function field(): string
    {
        return 'g-recaptcha-response';
    }

    protected function verifyUrl(): string
    {
        return 'https://www.google.com/recaptcha/api/siteverify';
    }

    protected function script(string $language): string
    {
        return 'https://www.google.com/recaptcha/api.js?render=explicit&hl='.rawurlencode($language);
    }

    protected function api(): string
    {
        return 'grecaptcha';
    }
}

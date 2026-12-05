<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Captchas;

/**
 * Google reCAPTCHA v3: nothing to tick, Google scores the visitor from 0 (a
 * bot) to 1 (a person) and a form below atrium-captcha.recaptcha_v3.score is
 * refused. Keys: https://www.google.com/recaptcha/admin, of the v3 type.
 * The page asks Google for a new answer every 90 seconds: one lasts two
 * minutes.
 */
final class RecaptchaV3 extends RemoteCaptcha
{
    /** What the answers are asked for, and what the server expects back. */
    private const ACTION = 'submit';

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
        return 'https://www.google.com/recaptcha/api.js?render='.rawurlencode($this->siteKey).'&hl='.rawurlencode($language);
    }

    protected function api(): string
    {
        return 'grecaptcha';
    }

    protected function browser(string $language): array
    {
        return ['execute' => $this->siteKey];
    }

    protected function place(): string
    {
        return '<input type="hidden" name="'.$this->field().'" value="">';
    }

    protected function passed(array $reply): bool
    {
        $score = $reply['score'] ?? null;

        return parent::passed($reply)
            && ($reply['action'] ?? null) === self::ACTION
            && (is_int($score) || is_float($score))
            && $score >= config()->float('atrium-captcha.recaptcha_v3.score');
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Captchas;

use Illuminate\Http\Request;

/**
 * Yandex SmartCaptcha: a box to tick, and a task when it is in doubt. Keys:
 * https://console.yandex.cloud → SmartCaptcha (the client key and the
 * server key).
 */
final class SmartCaptcha extends RemoteCaptcha
{
    public function field(): string
    {
        return 'smart-token';
    }

    protected function verifyUrl(): string
    {
        return 'https://smartcaptcha.yandexcloud.net/validate';
    }

    protected function script(string $language): string
    {
        return 'https://smartcaptcha.yandexcloud.net/captcha.js?render=onload';
    }

    protected function api(): string
    {
        return 'smartCaptcha';
    }

    protected function browser(string $language): array
    {
        // Its own list of languages: the first part of the code (ru, kk, uz).
        return ['options' => ['sitekey' => $this->siteKey, 'hl' => explode('-', $language)[0]]];
    }

    protected function payload(string $answer, Request $request): array
    {
        return ['secret' => $this->secretKey, 'token' => $answer, 'ip' => $request->ip()];
    }

    protected function passed(array $reply): bool
    {
        return ($reply['status'] ?? null) === 'ok';
    }
}

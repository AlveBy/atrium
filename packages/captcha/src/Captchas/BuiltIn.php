<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Captcha\Captchas;

use Atrium\Admin\Cache\RecordCache;
use Atrium\Admin\Captcha\CaptchaDriver;
use Atrium\Admin\Captcha\ExplainsFailure;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * The check that needs no keys, no outside service and no JavaScript: a
 * field hidden from people that bots fill in, and the time the form was
 * drawn, encrypted with the application key. Too soon after that is a bot,
 * too late a page left open for a day; each drawn form is accepted once.
 */
final class BuiltIn implements CaptchaDriver, ExplainsFailure
{
    /** The hidden field with the encrypted time. */
    public const TOKEN = 'atrium_captcha';

    /** The field people do not see. */
    public const TRAP = 'homepage';

    private string $failure = 'atrium-captcha::captcha.failed';

    public function __construct(
        private readonly Encrypter $encrypter,
        private readonly Cache $cache,
    ) {}

    public function widget(): HtmlString
    {
        // Each drawn form is accepted once: a kept page would give every
        // visitor the same one.
        app(RecordCache::class)->dontKeepPage();

        $token = $this->encrypter->encrypt(['t' => now()->getTimestamp(), 'n' => Str::random(20)]);

        return new HtmlString(
            '<input type="hidden" name="'.self::TOKEN.'" value="'.e($token).'">'
            .'<span style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden" aria-hidden="true">'
            .'<label>'.e(__('atrium-captcha::captcha.trap')).' <input type="text" name="'.self::TRAP.'" value="" tabindex="-1" autocomplete="off"></label>'
            .'</span>'
        );
    }

    public function verify(Request $request): bool
    {
        $this->failure = 'atrium-captcha::captcha.failed';
        $drawn = $this->drawn($request->input(self::TOKEN));

        if ($drawn === null || (string) $request->input(self::TRAP) !== '') {
            return false;
        }

        $age = now()->getTimestamp() - $drawn['t'];

        if ($age < config()->integer('atrium-captcha.builtin.min_seconds')) {
            $this->failure = 'atrium-captcha::captcha.too_fast';

            return false;
        }

        if ($age > $this->maxMinutes() * 60) {
            $this->failure = 'atrium-captcha::captcha.expired';

            return false;
        }

        // Once: a bot must not send one drawn form a thousand times.
        return $this->cache->add('atrium-captcha:'.$drawn['n'], true, now()->addMinutes($this->maxMinutes()));
    }

    public function failure(): string
    {
        return $this->failure;
    }

    /**
     * @return array{t:int,n:string}|null
     */
    private function drawn(mixed $token): ?array
    {
        try {
            $drawn = is_string($token) ? $this->encrypter->decrypt($token) : null;
        } catch (DecryptException) {
            return null;
        }

        return is_array($drawn) && is_int($drawn['t'] ?? null) && is_string($drawn['n'] ?? null) ? $drawn : null;
    }

    private function maxMinutes(): int
    {
        return config()->integer('atrium-captcha.builtin.max_minutes');
    }
}

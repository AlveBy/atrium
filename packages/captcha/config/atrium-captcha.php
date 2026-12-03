<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | When the service does not answer
    |--------------------------------------------------------------------------
    |
    | Turnstile, reCAPTCHA, hCaptcha and SmartCaptcha check the visitor's answer
    | on their servers. When one does not answer in `timeout` seconds (or
    | answers with an error), the form is refused and the visitor is asked to
    | try again in a minute: a bot must not get in by waiting for an outage.
    | True lets such forms through and writes a warning to the log, for a site
    | that would rather take some spam than lose a request.
    |
    */
    'fail_open' => (bool) env('ATRIUM_CAPTCHA_FAIL_OPEN', false),

    'timeout' => (int) env('ATRIUM_CAPTCHA_TIMEOUT', 5),

    /*
    |--------------------------------------------------------------------------
    | The built-in check
    |--------------------------------------------------------------------------
    |
    | No keys, no outside service, no JavaScript: a hidden field that people
    | do not see and bots fill in, and the time the form was drawn. A form
    | sent sooner than `min_seconds` after that, or later than `max_minutes`,
    | is refused; each drawn form is accepted once.
    |
    */
    'builtin' => [
        'min_seconds' => (int) env('ATRIUM_CAPTCHA_MIN_SECONDS', 3),
        'max_minutes' => 720,
    ],

    /*
    |--------------------------------------------------------------------------
    | reCAPTCHA v3
    |--------------------------------------------------------------------------
    |
    | v3 shows nothing and gives each visitor a score from 0 (a bot) to 1 (a
    | person); a form below `score` is refused. Google suggests 0.5 to start.
    |
    */
    'recaptcha_v3' => [
        'score' => (float) env('ATRIUM_CAPTCHA_RECAPTCHA_SCORE', 0.5),
    ],
];

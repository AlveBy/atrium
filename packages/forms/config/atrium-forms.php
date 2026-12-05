<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Where the forms are sent
    |--------------------------------------------------------------------------
    |
    | POST /{prefix}/{code}, and /{language}/{prefix}/{code} for the other
    | content languages. The Blade component builds the address by itself.
    | GET on the same address is the form's own page (what the button of a
    | form in a window leads to without JavaScript), /{prefix}/script.js the
    | script that sends the forms without reloading the page.
    |
    */
    'prefix' => 'forms',

    /*
    |--------------------------------------------------------------------------
    | Anti-spam
    |--------------------------------------------------------------------------
    |
    | No outside service. Every form carries a hidden field that people do not
    | see and bots fill in (the honeypot), and the time it was drawn: a form
    | sent sooner than `min_seconds` after that is a bot's.
    |
    */
    'honeypot' => 'website',

    'min_seconds' => (int) env('ATRIUM_FORMS_MIN_SECONDS', 3),

    /*
    | The site's captcha too, on every form that asks it (the "Captcha" box of
    | the form, on by default): the one chosen on the "Captcha" screen with
    | alveby/atrium-captcha, else ATRIUM_CAPTCHA in config/atrium.php (image,
    | recaptcha or none). False: never on the forms.
    */
    'captcha' => true,

    /*
    |--------------------------------------------------------------------------
    | Rate limit
    |--------------------------------------------------------------------------
    |
    | Submissions of one form from one address per minute.
    |
    */
    'per_minute' => (int) env('ATRIUM_FORMS_PER_MINUTE', 5),
];

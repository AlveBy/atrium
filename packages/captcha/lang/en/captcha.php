<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The captcha module (alveby/atrium-captcha).
 */

return [
    'title' => 'Captcha',
    'description' => 'The check the forms of this site ask before a submission is stored, and the keys of the services. The keys are kept encrypted and never shown again: leave a key field empty to keep the saved one.',
    'provider' => 'Captcha',
    'provider_hint' => 'The built-in check needs no keys and no outside service. A service whose two keys are not both saved gives way to the built-in check until they are.',
    'providers' => [
        'builtin' => 'Built-in: a hidden field and the time to fill the form (no keys)',
        'image' => 'A sum to work out, drawn as a picture (no keys)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (invisible)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 ("I\'m not a robot")',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'Off',
    ],
    'site_key' => ':provider: site key',
    'secret_key' => ':provider: secret key',
    'hints' => [
        'turnstile' => 'Keys: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Keys: google.com/recaptcha/admin; the type of the keys must match the version.',
        'hcaptcha' => 'Keys: dashboard.hcaptcha.com → Sites; the secret key is in the account settings.',
        'yandex' => 'Keys: console.yandex.cloud → SmartCaptcha: the client key and the server key.',
    ],
    'trap' => 'Leave this field empty',
    'failed' => 'The check that you are not a robot did not pass. Please try again.',
    'too_fast' => 'The form was sent too quickly. Wait a few seconds and send it again.',
    'expired' => 'The form was open too long. Please send it again.',
    'unavailable' => 'The check that you are not a robot is not answering right now. Please try again in a minute.',
];

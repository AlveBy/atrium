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
    'description' => 'Sprawdzenie, o które proszą formularze tej witryny przed zapisaniem zgłoszenia, oraz klucze usług. Klucze są przechowywane w postaci zaszyfrowanej i nigdy więcej nie są pokazywane: zostaw pole klucza puste, aby zachować zapisany.',
    'provider' => 'Captcha',
    'provider_hint' => 'Wbudowane sprawdzenie nie potrzebuje kluczy ani zewnętrznej usługi. Usługa bez obu zapisanych kluczy ustępuje miejsca wbudowanemu sprawdzeniu, dopóki nie zostaną zapisane.',
    'providers' => [
        'builtin' => 'Wbudowane: ukryte pole i czas wypełniania formularza (bez kluczy)',
        'image' => 'Działanie do rozwiązania narysowane jako obrazek (bez kluczy)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (niewidoczna)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 („Nie jestem robotem”)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'Wyłączona',
    ],
    'site_key' => ':provider: klucz witryny',
    'secret_key' => ':provider: klucz tajny',
    'hints' => [
        'turnstile' => 'Klucze: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Klucze: google.com/recaptcha/admin; typ kluczy musi odpowiadać wersji.',
        'hcaptcha' => 'Klucze: dashboard.hcaptcha.com → Sites; klucz tajny jest w ustawieniach konta.',
        'yandex' => 'Klucze: console.yandex.cloud → SmartCaptcha: klucz klienta i klucz serwera.',
    ],
    'trap' => 'Zostaw to pole puste',
    'failed' => 'Sprawdzenie, czy nie jesteś robotem, nie powiodło się. Spróbuj ponownie.',
    'too_fast' => 'Formularz został wysłany zbyt szybko. Odczekaj kilka sekund i wyślij go ponownie.',
    'expired' => 'Formularz był otwarty zbyt długo. Wyślij go ponownie.',
    'unavailable' => 'Sprawdzenie, czy nie jesteś robotem, teraz nie odpowiada. Spróbuj ponownie za minutę.',
];

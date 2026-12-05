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
    'title' => 'Капча',
    'description' => 'Какую проверку проходят формы этого сайта перед тем, как заявка сохранится, и ключи сервисов. Ключи хранятся зашифрованными и больше не показываются: оставьте поле ключа пустым, чтобы сохранённый остался.',
    'provider' => 'Капча',
    'provider_hint' => 'Встроенной проверке не нужны ни ключи, ни внешний сервис. Пока у сервиса не сохранены оба ключа, вместо него работает встроенная проверка.',
    'providers' => [
        'builtin' => 'Встроенная: скрытое поле и время заполнения формы (без ключей)',
        'image' => 'Пример на сложение картинкой (без ключей)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (невидимая)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 («Я не робот»)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Яндекс SmartCaptcha',
        'none' => 'Выключена',
    ],
    'site_key' => ':provider: ключ сайта',
    'secret_key' => ':provider: секретный ключ',
    'hints' => [
        'turnstile' => 'Ключи: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Ключи: google.com/recaptcha/admin; тип ключей должен совпадать с версией.',
        'hcaptcha' => 'Ключи: dashboard.hcaptcha.com → Sites; секретный ключ — в настройках аккаунта.',
        'yandex' => 'Ключи: console.yandex.cloud → SmartCaptcha: ключ клиента и ключ сервера.',
    ],
    'trap' => 'Оставьте это поле пустым',
    'failed' => 'Проверка «я не робот» не пройдена. Попробуйте ещё раз.',
    'too_fast' => 'Форма отправлена слишком быстро. Подождите несколько секунд и отправьте её снова.',
    'expired' => 'Форма была открыта слишком долго. Отправьте её ещё раз.',
    'unavailable' => 'Проверка «я не робот» сейчас не отвечает. Попробуйте ещё раз через минуту.',
];

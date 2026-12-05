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
    'description' => 'Яку перевірку проходять форми цього сайту перед тим, як заявка збережеться, і ключі сервісів. Ключі зберігаються зашифрованими й більше не показуються: залиште поле ключа порожнім, щоб збережений лишився.',
    'provider' => 'Капча',
    'provider_hint' => 'Вбудованій перевірці не потрібні ні ключі, ні зовнішній сервіс. Поки в сервісу не збережено обидва ключі, замість нього працює вбудована перевірка.',
    'providers' => [
        'builtin' => 'Вбудована: приховане поле й час заповнення форми (без ключів)',
        'image' => 'Приклад на додавання картинкою (без ключів)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (невидима)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 («Я не робот»)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Яндекс SmartCaptcha',
        'none' => 'Вимкнена',
    ],
    'site_key' => ':provider: ключ сайту',
    'secret_key' => ':provider: секретний ключ',
    'hints' => [
        'turnstile' => 'Ключі: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Ключі: google.com/recaptcha/admin; тип ключів має збігатися з версією.',
        'hcaptcha' => 'Ключі: dashboard.hcaptcha.com → Sites; секретний ключ — у налаштуваннях акаунта.',
        'yandex' => 'Ключі: console.yandex.cloud → SmartCaptcha: ключ клієнта й ключ сервера.',
    ],
    'trap' => 'Залиште це поле порожнім',
    'failed' => 'Перевірку «я не робот» не пройдено. Спробуйте ще раз.',
    'too_fast' => 'Форму надіслано надто швидко. Зачекайте кілька секунд і надішліть її знову.',
    'expired' => 'Форма була відкрита надто довго. Надішліть її ще раз.',
    'unavailable' => 'Перевірка «я не робот» зараз не відповідає. Спробуйте ще раз за хвилину.',
];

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
    'title' => 'Kapcha',
    'description' => 'Ushbu sayt shakllari ariza saqlanishidan oldin so‘raydigan tekshiruv va xizmatlarning kalitlari. Kalitlar shifrlangan holda saqlanadi va qayta ko‘rsatilmaydi: saqlanganini qoldirish uchun kalit maydonini bo‘sh qoldiring.',
    'provider' => 'Kapcha',
    'provider_hint' => 'Ichki tekshiruvga na kalit, na tashqi xizmat kerak. Xizmatning ikkala kaliti saqlanmaguncha, uning o‘rnida ichki tekshiruv ishlaydi.',
    'providers' => [
        'builtin' => 'Ichki: yashirin maydon va shaklni to‘ldirish vaqti (kalitsiz)',
        'image' => 'Rasm ko‘rinishida chizilgan qo‘shish misoli (kalitsiz)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (ko‘rinmas)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 («Men robot emasman»)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'O‘chirilgan',
    ],
    'site_key' => ':provider: sayt kaliti',
    'secret_key' => ':provider: maxfiy kalit',
    'hints' => [
        'turnstile' => 'Kalitlar: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Kalitlar: google.com/recaptcha/admin; kalitlar turi versiyaga mos bo‘lishi kerak.',
        'hcaptcha' => 'Kalitlar: dashboard.hcaptcha.com → Sites; maxfiy kalit hisob sozlamalarida.',
        'yandex' => 'Kalitlar: console.yandex.cloud → SmartCaptcha: mijoz kaliti va server kaliti.',
    ],
    'trap' => 'Bu maydonni bo‘sh qoldiring',
    'failed' => '«Men robot emasman» tekshiruvidan o‘tilmadi. Qaytadan urinib ko‘ring.',
    'too_fast' => 'Shakl juda tez yuborildi. Bir necha soniya kutib, qayta yuboring.',
    'expired' => 'Shakl juda uzoq ochiq turdi. Uni qayta yuboring.',
    'unavailable' => '«Men robot emasman» tekshiruvi hozir javob bermayapti. Bir daqiqadan so‘ng qaytadan urinib ko‘ring.',
];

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
    'description' => 'Bu sitenin formlarının bir gönderim kaydedilmeden önce istediği doğrulama ve hizmetlerin anahtarları. Anahtarlar şifreli saklanır ve bir daha gösterilmez: kayıtlı anahtarı korumak için anahtar alanını boş bırakın.',
    'provider' => 'Captcha',
    'provider_hint' => 'Yerleşik doğrulama ne anahtar ne de dış hizmet ister. İki anahtarı da kaydedilmemiş bir hizmetin yerine, kaydedilene kadar yerleşik doğrulama çalışır.',
    'providers' => [
        'builtin' => 'Yerleşik: gizli bir alan ve formu doldurma süresi (anahtarsız)',
        'image' => 'Resim olarak çizilmiş bir toplama işlemi (anahtarsız)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (görünmez)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 ("Ben robot değilim")',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'Kapalı',
    ],
    'site_key' => ':provider: site anahtarı',
    'secret_key' => ':provider: gizli anahtar',
    'hints' => [
        'turnstile' => 'Anahtarlar: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Anahtarlar: google.com/recaptcha/admin; anahtarların türü sürümle aynı olmalıdır.',
        'hcaptcha' => 'Anahtarlar: dashboard.hcaptcha.com → Sites; gizli anahtar hesap ayarlarındadır.',
        'yandex' => 'Anahtarlar: console.yandex.cloud → SmartCaptcha: istemci anahtarı ve sunucu anahtarı.',
    ],
    'trap' => 'Bu alanı boş bırakın',
    'failed' => 'Robot olmadığınızı gösteren doğrulama geçilemedi. Lütfen yeniden deneyin.',
    'too_fast' => 'Form çok hızlı gönderildi. Birkaç saniye bekleyip yeniden gönderin.',
    'expired' => 'Form çok uzun süre açık kaldı. Lütfen yeniden gönderin.',
    'unavailable' => 'Robot olmadığınızı gösteren doğrulama şu anda yanıt vermiyor. Lütfen bir dakika sonra yeniden deneyin.',
];

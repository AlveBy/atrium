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
    'description' => 'La comprobación que piden los formularios de este sitio antes de guardar un envío, y las claves de los servicios. Las claves se guardan cifradas y no vuelven a mostrarse: deje vacío un campo de clave para conservar la guardada.',
    'provider' => 'Captcha',
    'provider_hint' => 'La comprobación integrada no necesita claves ni servicios externos. Un servicio sin sus dos claves guardadas cede su lugar a la comprobación integrada hasta que lo estén.',
    'providers' => [
        'builtin' => 'Integrada: un campo oculto y el tiempo para rellenar el formulario (sin claves)',
        'image' => 'Una suma para resolver, dibujada como imagen (sin claves)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (invisible)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 («No soy un robot»)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'Desactivado',
    ],
    'site_key' => ':provider: clave del sitio',
    'secret_key' => ':provider: clave secreta',
    'hints' => [
        'turnstile' => 'Claves: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Claves: google.com/recaptcha/admin; el tipo de las claves debe coincidir con la versión.',
        'hcaptcha' => 'Claves: dashboard.hcaptcha.com → Sites; la clave secreta está en los ajustes de la cuenta.',
        'yandex' => 'Claves: console.yandex.cloud → SmartCaptcha: la clave de cliente y la de servidor.',
    ],
    'trap' => 'Deje este campo vacío',
    'failed' => 'No se superó la comprobación de que no es un robot. Inténtelo de nuevo.',
    'too_fast' => 'El formulario se envió demasiado rápido. Espere unos segundos y envíelo de nuevo.',
    'expired' => 'El formulario estuvo abierto demasiado tiempo. Envíelo de nuevo.',
    'unavailable' => 'La comprobación de que no es un robot no responde ahora mismo. Inténtelo de nuevo en un minuto.',
];

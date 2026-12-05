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
    'description' => 'Il controllo che i moduli di questo sito chiedono prima di salvare un invio, e le chiavi dei servizi. Le chiavi sono conservate cifrate e non vengono più mostrate: lascia vuoto un campo chiave per mantenere quella salvata.',
    'provider' => 'Captcha',
    'provider_hint' => 'Il controllo integrato non richiede chiavi né servizi esterni. Un servizio senza entrambe le chiavi salvate lascia il posto al controllo integrato finché non lo sono.',
    'providers' => [
        'builtin' => 'Integrato: un campo nascosto e il tempo per compilare il modulo (senza chiavi)',
        'image' => 'Una somma da risolvere, disegnata come immagine (senza chiavi)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (invisibile)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 («Non sono un robot»)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'Disattivato',
    ],
    'site_key' => ':provider: chiave del sito',
    'secret_key' => ':provider: chiave segreta',
    'hints' => [
        'turnstile' => 'Chiavi: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Chiavi: google.com/recaptcha/admin; il tipo delle chiavi deve corrispondere alla versione.',
        'hcaptcha' => 'Chiavi: dashboard.hcaptcha.com → Sites; la chiave segreta è nelle impostazioni dell’account.',
        'yandex' => 'Chiavi: console.yandex.cloud → SmartCaptcha: la chiave client e la chiave server.',
    ],
    'trap' => 'Lascia vuoto questo campo',
    'failed' => 'Il controllo che non sei un robot non è stato superato. Riprova.',
    'too_fast' => 'Il modulo è stato inviato troppo in fretta. Attendi qualche secondo e invialo di nuovo.',
    'expired' => 'Il modulo è rimasto aperto troppo a lungo. Invialo di nuovo.',
    'unavailable' => 'Il controllo che non sei un robot non risponde in questo momento. Riprova tra un minuto.',
];

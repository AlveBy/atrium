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
    'description' => 'Die Prüfung, die die Formulare dieser Website verlangen, bevor eine Einsendung gespeichert wird, und die Schlüssel der Dienste. Die Schlüssel werden verschlüsselt gespeichert und nie wieder angezeigt: Lassen Sie ein Schlüsselfeld leer, um den gespeicherten zu behalten.',
    'provider' => 'Captcha',
    'provider_hint' => 'Die eingebaute Prüfung braucht weder Schlüssel noch einen fremden Dienst. Ein Dienst, dessen beide Schlüssel nicht gespeichert sind, wird so lange durch die eingebaute Prüfung ersetzt.',
    'providers' => [
        'builtin' => 'Eingebaut: ein verstecktes Feld und die Zeit zum Ausfüllen (ohne Schlüssel)',
        'image' => 'Eine Rechenaufgabe als Bild (ohne Schlüssel)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (unsichtbar)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 („Ich bin kein Roboter“)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'Aus',
    ],
    'site_key' => ':provider: Websiteschlüssel',
    'secret_key' => ':provider: geheimer Schlüssel',
    'hints' => [
        'turnstile' => 'Schlüssel: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Schlüssel: google.com/recaptcha/admin; der Typ der Schlüssel muss zur Version passen.',
        'hcaptcha' => 'Schlüssel: dashboard.hcaptcha.com → Sites; der geheime Schlüssel steht in den Kontoeinstellungen.',
        'yandex' => 'Schlüssel: console.yandex.cloud → SmartCaptcha: der Client- und der Serverschlüssel.',
    ],
    'trap' => 'Dieses Feld leer lassen',
    'failed' => 'Die Prüfung, dass Sie kein Roboter sind, ist fehlgeschlagen. Bitte versuchen Sie es erneut.',
    'too_fast' => 'Das Formular wurde zu schnell gesendet. Warten Sie ein paar Sekunden und senden Sie es erneut.',
    'expired' => 'Das Formular war zu lange geöffnet. Bitte senden Sie es erneut.',
    'unavailable' => 'Die Prüfung, dass Sie kein Roboter sind, antwortet gerade nicht. Bitte versuchen Sie es in einer Minute erneut.',
];

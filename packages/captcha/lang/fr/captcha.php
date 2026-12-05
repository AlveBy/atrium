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
    'description' => 'La vérification demandée par les formulaires de ce site avant qu’un envoi soit enregistré, et les clés des services. Les clés sont conservées chiffrées et ne sont plus jamais affichées : laissez un champ de clé vide pour garder celle enregistrée.',
    'provider' => 'Captcha',
    'provider_hint' => 'La vérification intégrée ne demande ni clé ni service extérieur. Un service dont les deux clés ne sont pas enregistrées laisse la place à la vérification intégrée en attendant.',
    'providers' => [
        'builtin' => 'Intégrée : un champ caché et le temps de remplir le formulaire (sans clé)',
        'image' => 'Une addition à résoudre, dessinée en image (sans clé)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (invisible)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 (« Je ne suis pas un robot »)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'Désactivé',
    ],
    'site_key' => ':provider : clé du site',
    'secret_key' => ':provider : clé secrète',
    'hints' => [
        'turnstile' => 'Clés : dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Clés : google.com/recaptcha/admin ; le type des clés doit correspondre à la version.',
        'hcaptcha' => 'Clés : dashboard.hcaptcha.com → Sites ; la clé secrète se trouve dans les paramètres du compte.',
        'yandex' => 'Clés : console.yandex.cloud → SmartCaptcha : la clé client et la clé serveur.',
    ],
    'trap' => 'Laissez ce champ vide',
    'failed' => 'La vérification que vous n’êtes pas un robot a échoué. Veuillez réessayer.',
    'too_fast' => 'Le formulaire a été envoyé trop vite. Attendez quelques secondes et envoyez-le à nouveau.',
    'expired' => 'Le formulaire est resté ouvert trop longtemps. Veuillez l’envoyer à nouveau.',
    'unavailable' => 'La vérification que vous n’êtes pas un robot ne répond pas pour le moment. Veuillez réessayer dans une minute.',
];

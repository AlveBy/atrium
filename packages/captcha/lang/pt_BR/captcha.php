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
    'description' => 'A verificação que os formulários deste site pedem antes de um envio ser salvo, e as chaves dos serviços. As chaves ficam guardadas criptografadas e nunca mais são mostradas: deixe um campo de chave vazio para manter a salva.',
    'provider' => 'Captcha',
    'provider_hint' => 'A verificação integrada não precisa de chaves nem de serviço externo. Um serviço sem as duas chaves salvas dá lugar à verificação integrada até que estejam.',
    'providers' => [
        'builtin' => 'Integrada: um campo oculto e o tempo para preencher o formulário (sem chaves)',
        'image' => 'Uma soma para resolver, desenhada como imagem (sem chaves)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (invisível)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 ("Não sou um robô")',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'Desligado',
    ],
    'site_key' => ':provider: chave do site',
    'secret_key' => ':provider: chave secreta',
    'hints' => [
        'turnstile' => 'Chaves: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Chaves: google.com/recaptcha/admin; o tipo das chaves deve corresponder à versão.',
        'hcaptcha' => 'Chaves: dashboard.hcaptcha.com → Sites; a chave secreta fica nas configurações da conta.',
        'yandex' => 'Chaves: console.yandex.cloud → SmartCaptcha: a chave do cliente e a do servidor.',
    ],
    'trap' => 'Deixe este campo vazio',
    'failed' => 'A verificação de que você não é um robô não passou. Tente novamente.',
    'too_fast' => 'O formulário foi enviado rápido demais. Aguarde alguns segundos e envie de novo.',
    'expired' => 'O formulário ficou aberto por tempo demais. Envie-o de novo.',
    'unavailable' => 'A verificação de que você não é um robô não está respondendo agora. Tente novamente em um minuto.',
];

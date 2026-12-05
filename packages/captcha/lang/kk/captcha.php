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
    'description' => 'Өтінім сақталмас бұрын осы сайттың формалары сұрайтын тексеру және қызметтердің кілттері. Кілттер шифрланып сақталады және қайта көрсетілмейді: сақталғанын қалдыру үшін кілт өрісін бос қалдырыңыз.',
    'provider' => 'Капча',
    'provider_hint' => 'Кірістірілген тексеруге кілттер де, сыртқы қызмет те керек емес. Қызметтің екі кілті де сақталмайынша, оның орнына кірістірілген тексеру жұмыс істейді.',
    'providers' => [
        'builtin' => 'Кірістірілген: жасырын өріс және форманы толтыру уақыты (кілтсіз)',
        'image' => 'Сурет түрінде салынған қосу мысалы (кілтсіз)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (көрінбейтін)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 («Мен робот емеспін»)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Яндекс SmartCaptcha',
        'none' => 'Өшірулі',
    ],
    'site_key' => ':provider: сайт кілті',
    'secret_key' => ':provider: құпия кілт',
    'hints' => [
        'turnstile' => 'Кілттер: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Кілттер: google.com/recaptcha/admin; кілттердің түрі нұсқамен сәйкес болуы керек.',
        'hcaptcha' => 'Кілттер: dashboard.hcaptcha.com → Sites; құпия кілт аккаунт баптауларында.',
        'yandex' => 'Кілттер: console.yandex.cloud → SmartCaptcha: клиент кілті және сервер кілті.',
    ],
    'trap' => 'Бұл өрісті бос қалдырыңыз',
    'failed' => '«Мен робот емеспін» тексеруінен өтпеді. Қайталап көріңіз.',
    'too_fast' => 'Форма тым жылдам жіберілді. Бірнеше секунд күтіп, қайта жіберіңіз.',
    'expired' => 'Форма тым ұзақ ашық тұрды. Қайта жіберіңіз.',
    'unavailable' => '«Мен робот емеспін» тексеруі қазір жауап бермей тұр. Бір минуттан кейін қайталап көріңіз.',
];

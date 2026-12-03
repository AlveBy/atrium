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
    'description' => 'Якую праверку праходзяць формы гэтага сайта перад тым, як заяўка захаваецца, і ключы сэрвісаў. Ключы захоўваюцца зашыфраванымі і больш не паказваюцца: пакіньце поле ключа пустым, каб захаваны застаўся.',
    'provider' => 'Капча',
    'provider_hint' => 'Убудаванай праверцы не патрэбныя ні ключы, ні вонкавы сэрвіс. Пакуль у сэрвісу не захаваныя абодва ключы, замест яго працуе ўбудаваная праверка.',
    'providers' => [
        'builtin' => 'Убудаваная: схаванае поле і час запаўнення формы (без ключоў)',
        'image' => 'Прыклад на складанне малюнкам (без ключоў)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (нябачная)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 («Я не робат»)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Яндекс SmartCaptcha',
        'none' => 'Выключаная',
    ],
    'site_key' => ':provider: ключ сайта',
    'secret_key' => ':provider: сакрэтны ключ',
    'hints' => [
        'turnstile' => 'Ключы: dash.cloudflare.com → Turnstile → Add widget.',
        'recaptcha' => 'Ключы: google.com/recaptcha/admin; тып ключоў павінен супадаць з версіяй.',
        'hcaptcha' => 'Ключы: dashboard.hcaptcha.com → Sites; сакрэтны ключ — у наладах акаўнта.',
        'yandex' => 'Ключы: console.yandex.cloud → SmartCaptcha: ключ кліента і ключ сервера.',
    ],
    'trap' => 'Пакіньце гэтае поле пустым',
    'failed' => 'Праверка «я не робат» не пройдзеная. Паспрабуйце яшчэ раз.',
    'too_fast' => 'Форма адпраўленая занадта хутка. Пачакайце некалькі секунд і адпраўце яе зноў.',
    'expired' => 'Форма была адкрытая занадта доўга. Адпраўце яе яшчэ раз.',
    'unavailable' => 'Праверка «я не робат» зараз не адказвае. Паспрабуйце яшчэ раз праз хвіліну.',
];

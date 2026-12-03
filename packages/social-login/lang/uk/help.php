<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the social sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/social-login',

    'pages' => [
        'social' => [
            'summary' => 'Вхід через Google, Yandex, Apple, Telegram та інші сервіси — у панель і в особистий кабінет.',
            'about' => '«Провайдери» перелічує сервіси й дає змогу налаштувати кожен і ввімкнути його кнопку. «Прив’язані акаунти» показує сервіси, прив’язані до вашого власного акаунта. Так у панелі ніхто не реєструється: через соціальний акаунт входить лише вже наявний активний адміністратор.',
            'steps' => [
                'У «Провайдерах» натисніть «Налаштувати» біля сервісу й перенесіть «Адреси перенаправлення» в застосунок, який ви там реєструєте.',
                'Вставте Client ID і Client secret, які видав сервіс.',
                'Позначте, де показувати кнопку — «Панель адміністратора» чи «Особистий кабінет», — і збережіть.',
                'Адміністратори прив’язують свої акаунти в «Прив’язаних акаунтах»; це потрібно для Microsoft, Entra ID, VK ID і Telegram.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];

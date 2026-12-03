<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the social sign-in's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/ru/docs/social-login',

    'pages' => [
        'social' => [
            'summary' => 'Вход через Google, Яндекс, Apple, Telegram и другие сервисы — в панель и в личный кабинет.',
            'about' => 'В разделе «Провайдеры» — список сервисов: здесь каждый настраивается и для него включается кнопка. В разделе «Привязанные аккаунты» — сервисы, привязанные к вашей учётной записи. Регистрации в панели так не бывает: через соцсеть входит только уже существующий активный администратор.',
            'steps' => [
                'В «Провайдерах» нажмите «Настроить» у сервиса и перенесите «Адреса перенаправления» в приложение, которое регистрируете у него.',
                'Вставьте Client ID и Client secret, которые выдал сервис.',
                'Отметьте, где показывать кнопку — в панели администратора или в личном кабинете, — и сохраните.',
                'Администраторы привязывают свои аккаунты в «Привязанных аккаунтах»; для Microsoft, Entra ID, VK ID и Telegram без этого не войти.',
            ],
            'related' => ['users', 'two-factor'],
        ],
    ],
];

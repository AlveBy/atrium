<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Апавяшчэнні',

    'modules' => [
        'channels' => 'Каналы',
        'rules' => 'Правілы',
    ],
    'create' => [
        'channel' => 'Дадаць канал',
        'rule' => 'Дадаць правіла',
    ],
    'actions' => [
        'test' => 'Адправіць прабнае паведамленне',
    ],

    'fields' => [
        'name' => 'Назва',
        'driver' => 'Мессенджар',
        'token' => 'Токен',
        'recipient' => 'Атрымальнікі',
        'sender' => 'Адпраўшчык (WhatsApp)',
        'template' => 'Шаблон (WhatsApp)',
        'events' => 'Падзеі',
        'channels' => 'Каналы',
        'template_text' => 'Тэкст паведамлення',
    ],
    'hints' => [
        'token' => 'Telegram: токен бота ад @BotFather. Slack: адрас уваходнага вебхука або токен бота (xoxb-…), калі ніжэй пазначаны каналы. WhatsApp: токен доступу Cloud API. Захоўваецца зашыфраваным і больш не паказваецца; пакіньце пустым, каб не змяняць захаваны.',
        'recipient' => 'Па адным у радку. Telegram: id чатаў (бот павінен быць у групе). Slack з токенам бота: id каналаў. WhatsApp: нумары тэлефонаў з кодам краіны.',
        'sender' => 'Толькі WhatsApp: id бізнес-нумара ў Meta.',
        'template' => 'Толькі WhatsApp: зацверджаны шаблон з адным параметрам {{1}} і яго мова: atrium_alert:be.',
        'template_text' => 'Пуста: усе значэнні падзеі, па адным у радку. Інакш ваш тэкст, дзе {fields.email} або {page_url} замяняецца значэннем падзеі.',
    ],

    'errors' => [
        'driver' => 'Гэты мессенджар не ўсталяваны.',
        'token' => 'Увядзіце токен.',
        'recipient' => 'Пазначце хаця б аднаго атрымальніка.',
        'telegram_token' => 'Токен бота Telegram выглядае так: 123456789:AAE….',
        'slack_webhook' => 'Без каналаў увядзіце адрас уваходнага вебхука Slack (https://hooks.slack.com/…).',
        'slack_token' => 'Калі пазначаны каналы, увядзіце токен бота Slack (xoxb-…).',
        'whatsapp_sender' => 'Увядзіце id бізнес-нумара: толькі лічбы.',
        'whatsapp_recipient' => 'Увядзіце нумары з кодам краіны, толькі лічбы: +375291234567.',
        'whatsapp_template' => 'Увядзіце імя шаблона малымі лацінскімі літарамі, лічбамі і _, а праз двукроп’е — мову, калі гэта не en_US.',
        'events' => 'Невядомыя падзеі: :events.',
        'channels' => 'Выберыце каналы гэтага сайта.',
    ],

    'message' => [
        'open' => 'Адкрыць у панэлі адміністравання',
        'yes' => 'так',
        'no' => 'не',
    ],

    'test' => [
        'title' => 'Прабнае паведамленне',
        'line' => 'Канал наладжаны: сюды будзе пісаць :site.',
        'sent' => 'Прабнае паведамленне адпраўлена.',
        'failed' => 'Прабнае паведамленне не адпраўлена: :error',
    ],
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Уведомления',

    'modules' => [
        'channels' => 'Каналы',
        'rules' => 'Правила',
    ],
    'create' => [
        'channel' => 'Добавить канал',
        'rule' => 'Добавить правило',
    ],
    'actions' => [
        'test' => 'Отправить пробное сообщение',
    ],

    'fields' => [
        'name' => 'Название',
        'driver' => 'Мессенджер',
        'token' => 'Токен',
        'recipient' => 'Получатели',
        'sender' => 'Отправитель (WhatsApp)',
        'template' => 'Шаблон (WhatsApp)',
        'events' => 'События',
        'channels' => 'Каналы',
        'template_text' => 'Текст сообщения',
    ],
    'hints' => [
        'token' => 'Telegram: токен бота от @BotFather. Slack: адрес входящего вебхука или токен бота (xoxb-…), если ниже указаны каналы. WhatsApp: токен доступа Cloud API. Хранится зашифрованным и больше не показывается; оставьте пустым, чтобы не менять сохранённый.',
        'recipient' => 'По одному в строке. Telegram: id чатов (бот должен быть в группе). Slack с токеном бота: id каналов. WhatsApp: номера телефонов с кодом страны.',
        'sender' => 'Только WhatsApp: id бизнес-номера в Meta.',
        'template' => 'Только WhatsApp: одобренный шаблон с одним параметром {{1}} и его язык: atrium_alert:ru.',
        'template_text' => 'Пусто: все значения события, по одному в строке. Иначе ваш текст, где {fields.email} или {page_url} заменяется значением события.',
    ],

    'errors' => [
        'driver' => 'Этот мессенджер не установлен.',
        'token' => 'Введите токен.',
        'recipient' => 'Укажите хотя бы одного получателя.',
        'telegram_token' => 'Токен бота Telegram выглядит так: 123456789:AAE….',
        'slack_webhook' => 'Без каналов введите адрес входящего вебхука Slack (https://hooks.slack.com/…).',
        'slack_token' => 'Если указаны каналы, введите токен бота Slack (xoxb-…).',
        'whatsapp_sender' => 'Введите id бизнес-номера: только цифры.',
        'whatsapp_recipient' => 'Введите номера с кодом страны, только цифры: +375291234567.',
        'whatsapp_template' => 'Введите имя шаблона строчными латинскими буквами, цифрами и _, а через двоеточие — язык, если это не en_US.',
        'events' => 'Неизвестные события: :events.',
        'channels' => 'Выберите каналы этого сайта.',
    ],

    'message' => [
        'open' => 'Открыть в админке',
        'yes' => 'да',
        'no' => 'нет',
    ],

    'test' => [
        'title' => 'Пробное сообщение',
        'line' => 'Канал настроен: сюда будет писать :site.',
        'sent' => 'Пробное сообщение отправлено.',
        'failed' => 'Пробное сообщение не отправлено: :error',
    ],
];

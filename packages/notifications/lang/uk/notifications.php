<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Сповіщення',

    'modules' => [
        'channels' => 'Канали',
        'rules' => 'Правила',
    ],
    'create' => [
        'channel' => 'Додати канал',
        'rule' => 'Додати правило',
    ],
    'actions' => [
        'test' => 'Надіслати пробне повідомлення',
    ],

    'fields' => [
        'name' => 'Назва',
        'driver' => 'Месенджер',
        'token' => 'Токен',
        'recipient' => 'Одержувачі',
        'sender' => 'Відправник (WhatsApp)',
        'template' => 'Шаблон (WhatsApp)',
        'events' => 'Події',
        'channels' => 'Канали',
        'template_text' => 'Текст повідомлення',
    ],
    'hints' => [
        'token' => 'Telegram: токен бота від @BotFather. Slack: адреса вхідного вебхука або токен бота (xoxb-…), якщо нижче вказано канали. WhatsApp: токен доступу Cloud API. Зберігається зашифрованим і більше не показується; залиште порожнім, щоб не змінювати збережений.',
        'recipient' => 'По одному в рядку. Telegram: id чатів (бот має бути в групі). Slack із токеном бота: id каналів. WhatsApp: номери телефонів із кодом країни.',
        'sender' => 'Лише WhatsApp: id бізнес-номера в Meta.',
        'template' => 'Лише WhatsApp: схвалений шаблон з одним параметром {{1}} та його мова: atrium_alert:uk.',
        'template_text' => 'Порожньо: усі значення події, по одному в рядку. Інакше ваш текст, де {fields.email} або {page_url} замінюється значенням події.',
    ],

    'errors' => [
        'driver' => 'Цей месенджер не встановлено.',
        'token' => 'Введіть токен.',
        'recipient' => 'Вкажіть принаймні одного одержувача.',
        'telegram_token' => 'Токен бота Telegram виглядає так: 123456789:AAE….',
        'slack_webhook' => 'Без каналів введіть адресу вхідного вебхука Slack (https://hooks.slack.com/…).',
        'slack_token' => 'Якщо вказано канали, введіть токен бота Slack (xoxb-…).',
        'whatsapp_sender' => 'Введіть id бізнес-номера: лише цифри.',
        'whatsapp_recipient' => 'Введіть номери з кодом країни, лише цифри: +375291234567.',
        'whatsapp_template' => 'Введіть назву шаблона малими латинськими літерами, цифрами та _, а через двокрапку — мову, якщо це не en_US.',
        'events' => 'Невідомі події: :events.',
        'channels' => 'Оберіть канали цього сайту.',
    ],

    'message' => [
        'open' => 'Відкрити в панелі адміністратора',
        'yes' => 'так',
        'no' => 'ні',
    ],

    'test' => [
        'title' => 'Пробне повідомлення',
        'line' => 'Канал налаштовано: сюди писатиме :site.',
        'sent' => 'Пробне повідомлення надіслано.',
        'failed' => 'Пробне повідомлення не надіслано: :error',
    ],
];

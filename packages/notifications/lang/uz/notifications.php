<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Bildirishnomalar',

    'modules' => [
        'channels' => 'Kanallar',
        'rules' => 'Qoidalar',
    ],
    'create' => [
        'channel' => 'Kanal qo‘shish',
        'rule' => 'Qoida qo‘shish',
    ],
    'actions' => [
        'test' => 'Sinov xabarini yuborish',
    ],

    'fields' => [
        'name' => 'Nomi',
        'driver' => 'Messenjer',
        'token' => 'Token',
        'recipient' => 'Qabul qiluvchilar',
        'sender' => 'Yuboruvchi (WhatsApp)',
        'template' => 'Shablon (WhatsApp)',
        'events' => 'Hodisalar',
        'channels' => 'Kanallar',
        'template_text' => 'Xabar matni',
    ],
    'hints' => [
        'token' => 'Telegram: @BotFather bergan bot tokeni. Slack: kiruvchi vebxuk manzili yoki quyida kanallar ko‘rsatilgan bo‘lsa, bot tokeni (xoxb-…). WhatsApp: Cloud API kirish tokeni. Shifrlangan holda saqlanadi va boshqa ko‘rsatilmaydi; saqlanganini o‘zgartirmaslik uchun bo‘sh qoldiring.',
        'recipient' => 'Har qatorga bittadan. Telegram: chat id lari (bot guruhda bo‘lishi kerak). Bot tokeni bilan Slack: kanal id lari. WhatsApp: davlat kodi bilan telefon raqamlari.',
        'sender' => 'Faqat WhatsApp: Meta’dagi biznes raqamining id si.',
        'template' => 'Faqat WhatsApp: bitta {{1}} parametrli tasdiqlangan shablon va uning tili: atrium_alert:uz.',
        'template_text' => 'Bo‘sh: hodisaning barcha qiymatlari, har qatorga bittadan. Aks holda sizning matningiz; unda {fields.email} yoki {page_url} hodisa qiymatiga almashtiriladi.',
    ],

    'errors' => [
        'driver' => 'Bu messenjer o‘rnatilmagan.',
        'token' => 'Tokenni kiriting.',
        'recipient' => 'Kamida bitta qabul qiluvchini ko‘rsating.',
        'telegram_token' => 'Telegram bot tokeni quyidagicha ko‘rinadi: 123456789:AAE….',
        'slack_webhook' => 'Kanallarsiz Slack kiruvchi vebxukining manzilini kiriting (https://hooks.slack.com/…).',
        'slack_token' => 'Kanallar ko‘rsatilgan bo‘lsa, Slack bot tokenini kiriting (xoxb-…).',
        'whatsapp_sender' => 'Biznes raqamining id sini kiriting: faqat raqamlar.',
        'whatsapp_recipient' => 'Raqamlarni davlat kodi bilan kiriting, faqat raqamlar: +375291234567.',
        'whatsapp_template' => 'Shablon nomini kichik lotin harflari, raqamlar va _ bilan kiriting; en_US bo‘lmasa, ikki nuqtadan keyin tilini yozing.',
        'events' => 'Noma’lum hodisalar: :events.',
        'channels' => 'Ushbu saytning kanallarini tanlang.',
    ],

    'message' => [
        'open' => 'Administrator panelida ochish',
        'yes' => 'ha',
        'no' => 'yo‘q',
    ],

    'test' => [
        'title' => 'Sinov xabari',
        'line' => 'Kanal sozlandi: bu yerga :site yozadi.',
        'sent' => 'Sinov xabari yuborildi.',
        'failed' => 'Sinov xabari yuborilmadi: :error',
    ],
];

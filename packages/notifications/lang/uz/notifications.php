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
        'connect' => 'Javoblarni ulash',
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
        'reply_secret' => 'Signing secret (Slack javoblari)',
    ],
    'hints' => [
        'token' => 'Telegram: @BotFather bergan bot tokeni. Slack: kiruvchi vebxuk manzili yoki quyida kanallar ko‘rsatilgan bo‘lsa, bot tokeni (xoxb-…). WhatsApp: Cloud API kirish tokeni. Shifrlangan holda saqlanadi va boshqa ko‘rsatilmaydi; saqlanganini o‘zgartirmaslik uchun bo‘sh qoldiring.',
        'recipient' => 'Har qatorga bittadan. Telegram: chat id lari (bot guruhda bo‘lishi kerak). Bot tokeni bilan Slack: kanal id lari. WhatsApp: davlat kodi bilan telefon raqamlari.',
        'sender' => 'Faqat WhatsApp: Meta’dagi biznes raqamining id si.',
        'template' => 'Faqat WhatsApp: bitta {{1}} parametrli tasdiqlangan shablon va uning tili: atrium_alert:uz.',
        'template_text' => 'Bo‘sh: hodisaning barcha qiymatlari, har qatorga bittadan. Aks holda sizning matningiz; unda {fields.email} yoki {page_url} hodisa qiymatiga almashtiriladi.',
        'reply_secret' => 'Faqat Slack uchun, javoblar uchun: Slack ilovangizning Basic Information bo‘limidagi Signing Secret. Telegram uchun bu yerga hech narsa kerak emas: hammasini «Javoblarni ulash» sozlaydi. Shifrlangan holda saqlanadi; saqlanganini o‘zgartirmaslik uchun bo‘sh qoldiring.',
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

    'replies' => [
        'none' => 'Bu messenjer javoblarni orqaga yubormaydi.',
        'failed' => 'Javoblar ulanmadi: :error',
        'telegram_connected' => 'Javoblar ulandi: Telegramdagi botning xabarlariga javob bering, javoblar shu yerga keladi.',
        'slack_webhook' => 'Javoblar uchun kiruvchi vebxuk emas, bot tokeni va kanallar kerak.',
        'slack_secret' => 'Avval Slack ilovangizning Signing Secret qiymatini kiriting va kanalni saqlang.',
        'slack_connect' => 'Slack ilovangizda Event Subscriptions bo‘limini ochib, uni yoqing, Request URL sifatida :url kiriting va botni message.channels, message.groups hamda message.im hodisalariga obuna qiling.',
        'linked' => 'Panelda :name foydalanuvchisiga bog‘landi. Botning xabarlariga bergan javoblaringiz endi uning javobi hisoblanadi.',
        'bad_code' => 'Kod noto‘g‘ri yoki eskirgan. Panelda Bildirishnomalar → Mening messenjerlarim bo‘limidan yangisini oling.',
        'link_first' => 'Avval hisobingizni bog‘lang: panelda Bildirishnomalar → Mening messenjerlarim bo‘limidan kod olib, bu yerga /link CODE yuboring.',
    ],

    'permissions' => [
        'reply' => 'Messenjerdan javob berish',
    ],

    'messengers' => [
        'title' => 'Mening messenjerlarim',
        'hint' => 'Telegram yoki Slack hisobingizni bog‘lang, shunda u yerda botga bergan javobingiz o‘zingizniki hisoblanadi: chatdagi xabarga javob tashrif buyuruvchiga yetib boradi.',
        'linked_title' => 'Bog‘langan hisoblar',
        'none' => 'Hozircha birorta messenjer bog‘lanmagan.',
        'who' => 'Foydalanuvchi :id',
        'unlink' => 'Bog‘lanishni uzish',
        'link_title' => 'Hisobni bog‘lash',
        'step_code' => '«Kod olish» tugmasini bosing. U bir marta va bir necha daqiqa amal qiladi.',
        'step_telegram' => 'Telegram: kodli qatorni saytning botiga shaxsiy chatda yoki bot yozadigan guruhda yuboring.',
        'step_slack' => 'Slack: shu qatorni saytning ilovasiga to‘g‘ridan-to‘g‘ri xabar bilan yuboring.',
        'code_label' => 'Bu qatorni botga :minutes daqiqa ichida yuboring:',
        'get_code' => 'Kod olish',
    ],
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the notifications' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/notifications',

    'groups' => [
        'notifications' => 'Saytda biror narsa sodir bo‘lganda Telegram, Slack va WhatsApp’ga xabarlar.',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'Xabarlar qayerga ketadi — Telegram boti, Slack kanali yoki WhatsApp raqami, tokeni va qabul qiluvchilari bilan.',
            'about' => 'Kanal — bu saytning messenjerdagi bitta akkaunti va u yozadigan chatlar, kanallar yoki raqamlar. Token shifrlangan holda saqlanadi va qayta ko‘rsatilmaydi. Kanal o‘zi hech narsa yubormaydi, unga qaysi hodisalar borishini qoida hal qiladi.',
            'steps' => [
                '«Kanal qo‘shish» tugmasini bosing, messenjerni tanlang va undan olgan tokenni qo‘ying.',
                'Qabul qiluvchilarni har qatorga bittadan yozing va saqlang.',
                'Kanalni oching va yetib borishini tekshirish uchun «Sinov xabarini yuborish» tugmasini bosing.',
            ],
            'empty' => 'Telegram boti, Slack kanali yoki WhatsApp raqamini qo‘shganingizda kanallar shu yerda paydo bo‘ladi.',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'Qaysi hodisalarni va qaysi kanallarga yuborish — formalarning yangi arizalari, buyurtmalar, monitoring hodisalari, almashinuv nosozliklari.',
            'about' => 'Qoida tanlangan hodisalarni kutadi va har birini yozuvga havola bilan o‘z kanallariga yuboradi. U muallifining huquqlari bilan ishlaydi, shuning uchun muallif ko‘ra olmaydigan modul hodisasi yuborilmaydi. Har bir yuborish integratsiyalar jurnalidagi bitta qator, nosozlik sababi ham o‘sha yerda ko‘rinadi.',
            'steps' => [
                'Avval kanal qo‘shing, keyin «Qoida qo‘shish» tugmasini bosing.',
                'Hodisalar va kanallarni tanlang va saqlang.',
                'Hodisaning barcha qiymatlarini yuborish uchun xabar matnini bo‘sh qoldiring yoki {fields.email} kabi qiymatlar bilan o‘z matningizni yozing.',
            ],
            'empty' => 'Qaysi hodisalar qaysi kanallarga borishini tanlaganingizda qoidalar shu yerda paydo bo‘ladi.',
            'related' => ['notification_channels', 'integration_logs'],
        ],
    ],
];

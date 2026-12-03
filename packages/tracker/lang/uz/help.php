<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the tracker's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/tracker',

    'groups' => [
        'tracker' => 'Panelda ishlaydigan odamlar uchun vazifalar: loyihalar, doska va vazifani tavsiflovchi roʻyxatlar.',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => 'Vazifalar turadigan loyihalar; loyiha kaliti uning vazifalarini raqamlaydi (SHOP-1, SHOP-2).',
            'about' => 'Loyiha bitta ishning vazifalarini birlashtiradi. Uning rahbari va ishtirokchilari bor: ishtirokchilar koʻrsatilgan boʻlsa, loyiha vazifalarini faqat ularga berish mumkin. Arxivlangan loyiha yangi vazifalarni qabul qilmaydi, eskilari esa qoladi.',
            'steps' => [
                'Loyiha yarating va unga katta harflardan iborat qisqa kalit bering, masalan SHOP.',
                'Rahbarni va, agar unda faqat ayrim administratorlar ishlasa, ishtirokchilarni tanlang.',
                '«Vazifalar»ni oching va loyihaga birinchi vazifani qoʻshing.',
            ],
            'empty' => 'Siz yaratgan loyihalar shu yerda koʻrinadi. Har bir vazifa ulardan biriga tegishli, shuning uchun loyihadan boshlang.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => 'Ishning oʻzi: kim nima qiladi, qaysi muddatgacha va qaysi bosqichda turibdi. Doska koʻrinishida ham koʻrsatiladi.',
            'about' => 'Vazifa loyihada turadi va uning turi, holati, ustuvorligi va ijrochisi bor. Uning «Izohlar va tarix» yorligʻi aytilganlarni hamda holat, ijrochi va ustuvorlikning har bir oʻzgarishini saqlaydi. «Mening vazifalarim» tugmasi sizga berilgan va bajarilmagan narsalarni koʻrsatadi.',
            'steps' => [
                'Agar loyiha hali yoʻq boʻlsa, avval uni yarating.',
                'Vazifa qoʻshing: sarlavha, loyiha va uni kim bajaradi.',
                'Ish borishi bilan uni holatlar boʻyicha suring — formada yoki doskada.',
            ],
            'empty' => 'Siz qoʻshgan vazifalar shu yerda koʻrinadi. Har biriga loyiha kerak, shuning uchun avval loyiha yarating.',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => 'Vazifa oʻtadigan bosqichlar, masalan «Bajarilishi kerak», «Jarayonda» va «Tayyor». Ulardan vazifalar va doska foydalanadi.',
            'about' => 'Har bir vazifa bitta holatda turadi, doskada esa har bir holat uchun ustun bor. Holat toifaga tegishli (bajarilishi kerak, jarayonda, tayyor): «tayyor» toifasidagi holat, qanday atalishidan qatʼi nazar, vazifani yopadi. «Standart» belgisi bor holatni yangi vazifa oladi.',
            'steps' => [
                'Toʻrtta oʻrnatilgan holatni qoldiring yoki ularni jamoangiz soʻzlari bilan qayta nomlang.',
                'Kerakli bosqichlarni ish boradigan tartibda qoʻshing va har birining toifasini tanlang.',
                'Yangi vazifalar boshlanadigan holatni «Standart» deb belgilang.',
            ],
            'empty' => 'Vazifa bosqichlari shu yerda koʻrinadi. Vazifalar va doskaga kamida bitta holat kerak.',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => 'Vazifa turlari, masalan «Vazifa», «Xato», «Hikoya», «Epik» va «Kichik vazifa». Har bir vazifada tanlanadi.',
            'about' => 'Tur vazifa qanday ish ekanini bildiradi. «Asosiy vazifasiz» belgisi bor tur (epik) eng yuqorida turadi; «Asosiy vazifa kerak» belgisi bor tur (kichik vazifa) doim boshqa vazifaga tegishli. «Standart» belgisi bor turni yangi vazifa oladi.',
            'steps' => [
                'Oʻrnatilgan turlarni qoldiring yoki qayta nomlang.',
                'Oʻrnatilganlari yetmasa, oʻz ish turlaringizni qoʻshing.',
                'Eng koʻp ishlatiladiganini «Standart» deb belgilang.',
            ],
            'empty' => 'Vazifa turlari shu yerda koʻrinadi. Har bir vazifaning turi bor, shuning uchun kamida bittasini qoldiring.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => 'Vazifa qanchalik shoshilinch, «Eng past»dan «Eng yuqori»gacha, har birining oʻz strelkasi bor.',
            'about' => 'Ustuvorlik jamoaga avval nima qilishni hal qilishga yordam beradi. Har birining nomi oldida belgisi bor, shuning uchun u hech qachon faqat rangi boʻyicha ajratilmaydi. «Standart» belgisi bor ustuvorlikni yangi vazifa oladi.',
            'steps' => [
                'Beshta oʻrnatilgan ustuvorlikni qoldiring yoki qayta nomlang.',
                'Ularni eng kam shoshilinchidan eng shoshilinchigacha tartiblang.',
                'Odatdagisini «Standart» deb belgilang.',
            ],
            'empty' => 'Ustuvorliklar shu yerda koʻrinadi. Har bir vazifaning ustuvorligi bor, shuning uchun kamida bittasini qoldiring.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => 'Vazifa nega yopilgan: «Bajarildi», «Bajarilmaydi», «Dublikat», «Takrorlanmaydi».',
            'about' => 'Holat vazifa hozir qayerda ekanini aytadi; yechim u qanday tugaganini aytadi. U vazifa yopilganda qoʻlda tanlanadi, shunda yopilgan vazifalar roʻyxatida bajarilgan ishni tashlab qoʻyilgan ishdan ajratish mumkin.',
            'steps' => [
                'Oʻrnatilgan yechimlarni qoldiring yoki qayta nomlang.',
                'Jamoangiz foydalanadigan yakunlanish variantlarini qoʻshing.',
            ],
            'empty' => 'Vazifa qanday tugashi mumkinligi variantlari shu yerda koʻrinadi.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => 'Barcha vazifalarning barcha izohlari bitta roʻyxatda, faqat oʻqish uchun.',
            'about' => 'Izohlar vazifaning oʻzida, «Izohlar va tarix» yorligʻida yoziladi va keyin oʻzgartirilmaydi. Bu roʻyxat nima aytilganini topish uchun ularni barcha vazifalardan yigʻadi.',
            'steps' => [
                'Vazifani oching va «Yangi izoh»ga yozing, soʻng vazifani saqlang.',
                'Barcha vazifalar izohlaridan qidirish uchun bu yerga qayting.',
            ],
            'empty' => 'Vazifalarda yozilgan izohlar shu yerda koʻrinadi.',
            'related' => ['tracker_tasks'],
        ],
    ],
];

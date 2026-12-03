<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the integrations' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/integrations',

    'pages' => [
        'integration_logs' => [
            'summary' => '1C, Bitrix24 va boshqa tizimlar bilan har bir almashuv: nima qilindi, qanday tugadi va nega muvaffaqiyatsiz boʻldi.',
            'about' => 'Konnektorning har bir urinishi — alohida qator. Muvaffaqiyatsiz chaqiruv takrorlanadi, jami beshtagacha urinish, oxirgisi ham muvaffaqiyatsiz boʻlsa, administratorlar xat oladi. Modul sozlamalaridagi muddatdan eski qatorlar har kecha oʻchiriladi.',
            'steps' => [
                'Bitta konnektorni koʻrish uchun «Integratsiya», nosozliklarni topish uchun «Natija» boʻyicha filtrlang.',
                'Xabar va xatoni toʻliq oʻqish uchun qatorni oching.',
                '«Ogohlantirish e-mail manzillari» va jurnal saqlanish muddatini «Modullar» boʻlimidagi «Integratsiyalar» sozlamalarida belgilang.',
            ],
            'empty' => 'Konnektor, masalan Bitrix24 yoki 1C, boshqa tizim bilan maʼlumot almashganda qatorlar shu yerda paydo boʻladi.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];

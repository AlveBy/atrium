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
            'summary' => 'Кожны абмен з 1C, Bitrix24 і іншымі сістэмамі: што зроблена, чым скончылася і чаму не атрымалася.',
            'about' => 'Кожная спроба канектара — асобны радок. Няўдалы выклік паўтараецца, усяго да пяці спроб, а калі не ўдалася апошняя, адміністратары атрымліваюць ліст. Радкі, старэйшыя за тэрмін з налад модуля, выдаляюцца кожную ноч.',
            'steps' => [
                'Адфільтруйце па «Інтэграцыя», каб убачыць адзін канектар, або па «Вынік», каб знайсці збоі.',
                'Адкрыйце радок, каб прачытаць паведамленне і памылку цалкам.',
                'Задайце «E-mail для апавяшчэнняў» і тэрмін захоўвання журнала ў наладах «Інтэграцыі» ў раздзеле «Модулі».',
            ],
            'empty' => 'Радкі з’яўляюцца тут, калі канектар, напрыклад Bitrix24 або 1C, абменьваецца данымі з іншай сістэмай.',
            'related' => ['bitrix24_forms', 'onec_runs', 'modules'],
        ],
    ],
];

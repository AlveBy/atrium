<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the Bitrix24 connector's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/bitrix24',

    'pages' => [
        'bitrix24_forms' => [
            'summary' => 'Як кожная форма трапляе ў Bitrix24: лідам або здзелкай, і якое поле куды.',
            'about' => 'Калі ў наладах модуля зададзены вэбхук, кожная форма адпраўляецца ў Bitrix24 лідам, а яе палі раскладваюцца па тыпе. Радок тут мяняе гэта для адной формы: адпраўляць яе здзелкай з кантактам, раскласці палі самому або не адпраўляць у Bitrix24 зусім. Кожная адпраўка — радок у журнале абмену.',
            'steps' => [
                'Адкрыйце «Модулі», націсніце «Налады» ў Bitrix24, устаўце «Уваходны вэбхук» і націсніце «Праверыць злучэнне».',
                'Націсніце «Дадаць элемент» і выберыце «Форма».',
                'Выберыце «Адправіць як» і, калі раскладка па змаўчанні не падыходзіць, упішыце ў «Палі» радкі накшталт phone = PHONE.',
                'Адпраўце форму на сайце і знайдзіце яе радок у «Журнале абмену».',
            ],
            'empty' => 'Пакуль тут пуста, кожная форма адпраўляецца ў Bitrix24 лідам, калі зададзены вэбхук. Дадайце радок, каб адпраўляць форму інакш.',
            'related' => ['forms', 'integration_logs', 'modules'],
        ],
    ],
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the FAQ's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/faq',

    'groups' => [
        'faq' => '面向访客的问题与解答，按主题分组，并在网站上有常见问题页面。',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => '问题按其分组的主题，例如配送或付款。每个主题都有自己的页面。',
            'about' => '分类包含问题，并在网站上以其代码为地址拥有自己的页面。常见问题页面按“排序”设定的顺序，列出每个启用的分类及其问题。',
            'steps' => [
                '添加一个分类并命名，例如“配送”。',
                '设置分类的排列顺序。',
                '打开“常见问题条目”，添加此分类的问题。',
            ],
            'empty' => '您添加的分类会显示在这里。每个问题都属于一个分类，所以请先从分类开始。',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => '问题及其解答，每个都属于一个分类，显示在网站的常见问题页面上。',
            'about' => '问题和它的分类都启用时，问题才会在网站上显示；只有问题和解答都用某种语言写好后，才会以该语言显示。“看板”视图为每个分类设一列：拖动卡片即可移动问题。',
            'steps' => [
                '如果还没有分类，请先创建一个。',
                '添加问题：填写问题、解答和所属分类。',
                '设置问题在分类内的排列顺序。',
            ],
            'empty' => '添加后，问题会显示在这里。每个问题都需要一个分类，所以请先创建分类。',
            'related' => ['faq_categories'],
        ],
    ],
];

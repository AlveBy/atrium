<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => '页面',
    'create' => '添加页面',
    'root' => '顶层',
    'actions' => [
        'subpage' => '子页面',
        'show' => '显示',
        'hide' => '隐藏',
        'shown' => '已在网站上显示 :count 个页面。',
        'hidden' => '已在网站上隐藏 :count 个页面。',
    ],
    'fields' => [
        'name' => '名称',
        'code' => '地址',
        'parent' => '上级页面',
        'template' => '模板',
        'content' => '正文',
        'layout' => '分区与区块',
        'updated_at' => '更新时间',
        'preview' => '搜索与分享时的显示',
        'old_addresses' => '旧地址',
        'menu_places' => '菜单中的位置',
    ],
    'tabs' => [
        'menus' => '菜单',
    ],
    'hints' => [
        'code' => '页面地址的最后一部分。同一上级页面下的页面地址必须不同。',
        'layout' => '有分区的页面按分区显示，而不是按正文显示。删除所有分区即可重新显示正文。落地页模板自带标题：请为它选择页面模板“全宽，无标题”。',
        'old_addresses' => '访问者和搜索引擎会从这些地址跳转到本页面。已发布页面的地址变更时，原地址会自动添加到这里。',
        'menu_places' => '访问者在哪里能找到指向本页面的链接。随页面一起保存。',
    ],
    'addresses' => [
        'errors' => [
            'source' => '请填写旧地址，例如 /old-page。',
            'status' => '请选择重定向方式：301、302、307 或 308。',
            'home' => '不能在此重定向首页。',
            'own' => ':source 就是本页面的地址。',
            'page' => ':source 打开的是另一个页面。',
            'taken' => ':source 已重定向到 :target。请在“SEO → 重定向”中修改。',
            'loop' => '重定向会形成循环：:chain。',
        ],
    ],
    'templates' => [
        'default' => '页面',
        'children' => '带子页面列表的页面',
        'landing' => '全宽，无标题',
    ],
    'errors' => [
        'code_taken' => '同一上级页面下已有使用此地址的页面。',
    ],
];

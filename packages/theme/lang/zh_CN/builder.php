<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => '文本',
        'picture' => '图片',
        'gallery' => '图库',
        'button' => '按钮',
        'map' => '地图',
        'list' => '列表',
        'card' => '卡片',
        'filter' => '筛选',
    ],
    'fields' => [
        'html' => '文本',
        'image' => '图片',
        'alt' => '供屏幕阅读器使用的说明',
        'caption' => '图片说明',
        'link' => '链接',
        'images' => '图片',
        'label' => '按钮文字',
        'style' => '外观',
        'new_tab' => '在新标签页中打开',
        'point' => '地点（纬度, 经度）',
        'zoom' => '缩放级别',
        'address' => '地址',
    ],
    'styles' => [
        'primary' => '实心',
        'secondary' => '描边',
    ],
    'image' => '图片 :number',
    'map' => [
        'invalid_point' => '请用纬度和经度填写地点，例如 48.8584, 2.2945。',
        'open' => '打开地图',
        'title' => '地图',
    ],
    'data' => [
        'source' => '模块',
        'record' => '记录',
        'per_page' => '每页记录数',
        'pages' => '分页显示',
        'filtered' => '跟随本页的筛选区块',
        'sort' => '排序依据',
        'module_order' => '模块默认顺序',
        'title' => '标题',
        'direction' => '排序方向',
        'asc' => '升序',
        'desc' => '降序',
        'show' => '卡片上显示',
        'picture' => '图片',
        'date' => '日期',
        'text' => '摘要',
        'only' => '仅显示',
        'from' => ':field（起）',
        'to' => ':field（止）',
        'yes' => '是',
        'no' => '否',
        'any' => '不限',
        'facets' => '筛选依据',
        'empty' => '这里还没有内容。',
        'nothing_found' => '没有符合筛选条件的内容。',
        'apply' => '应用',
        'reset' => '重置',
        'range_from' => '从',
        'range_to' => '到',
    ],
    'condition' => [
        'group' => '显示条件',
        'label' => '仅在以下情况显示',
        'hint' => '结果为“是”或“否”的公式，例如 Language = "zh" 或 PARAM("promo") = "1"。留空时始终显示该区块。这并不能保护内容：请勿用它隐藏机密。',
        'problem' => ':label：:message',
        'broken' => '访客看不到此区块：它的条件有错误。',
    ],
];

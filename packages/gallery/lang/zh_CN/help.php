<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the gallery's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/gallery',

    'pages' => [
        'gallery_albums' => [
            'summary' => '照片和视频相册，每个相册在网站上都有页面和查看器。',
            'about' => '相册包含照片和视频：视频可以是 YouTube、VK Video 或 Rutube 的链接，也可以是 mp4 或 webm 文件。每个网站都有自己的相册。页面编辑器中的“图库”区块可以在任意页面上展示相册。',
            'steps' => [
                '添加相册：填写名称，如果愿意，再加上封面和描述。',
                '在“照片和视频”标签页中点击“添加照片”，或把文件拖放到上面。',
                '粘贴视频链接并点击“添加链接”，或上传视频文件。',
                '拖动图片排好顺序，填写说明文字，然后保存。',
            ],
            'empty' => '您添加的相册会显示在这里，并附有封面和条目数量。',
            'related' => ['pages'],
        ],
    ],
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => '相册',
    ],
    'create' => '添加相册',
    'tabs' => [
        'items' => '照片和视频',
    ],
    'fields' => [
        'name' => '名称',
        'cover' => '封面',
        'description' => '描述',
        'items' => '照片和视频',
        'items_count' => '数量',
    ],
    'hints' => [
        'cover' => '未设置封面时显示相册中的第一张图片。',
    ],
    'block' => [
        'album' => '相册',
        'hint' => '显示相册中的照片和视频。留空则显示下面的图片。',
    ],
    'site' => [
        'title' => '图库',
        'count' => '照片和视频：:count',
        'video' => '视频',
        'viewer' => '照片和视频查看器',
        'close' => '关闭',
        'previous' => '上一个',
        'next' => '下一个',
        'photo_alt' => ':album — 照片 :number',
        'video_alt' => ':album — 视频 :number',
    ],
    'errors' => [
        'item' => '第 :number 项：无法读取数据。',
        'image' => '第 :number 项：图片地址无效。',
        'video_url' => '第 :number 项：请填写 YouTube、VK Video 或 Rutube 的视频链接。',
        'video_file' => '第 :number 项：需要 mp4 或 webm 视频文件。',
        'two_videos' => '第 :number 项：视频链接和视频文件只能填写一个。',
        'empty' => '第 :number 项：请添加图片、视频链接或视频文件。',
        'caption' => '第 :number 项：每种语言的说明文字不超过 1000 个字符。',
    ],
    'items' => [
        'add_photos' => '添加照片',
        'add_video_file' => '上传视频',
        'link_label' => '视频链接（YouTube、VK Video、Rutube）',
        'add_link' => '添加链接',
        'drop_hint' => '将照片和视频拖到此处。拖动图片可调整顺序。',
        'empty' => '还没有照片或视频。',
        'photo' => '照片',
        'video_link' => '链接视频',
        'video_file' => '视频文件',
        'caption' => '说明文字',
        'preview_upload' => '上传预览图',
        'preview_replace' => '更换预览图',
        'preview_remove' => '删除预览图',
        'preview_pending' => '保存后自动获取预览图',
        'no_preview' => '无预览图',
        'up' => '前移',
        'down' => '后移',
        'remove' => '移除',
        'count' => '已添加：:count / :max',
        'uploading' => '正在上传：:done / :total',
        'upload_failed' => '文件“:name”上传失败。',
        'too_big' => '文件“:name”超过 :max MB。',
        'limit' => '每个相册最多包含 :max 个照片和视频。',
    ],
];

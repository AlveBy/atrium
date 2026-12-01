<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'アルバム',
    ],
    'create' => 'アルバムを追加',
    'tabs' => [
        'items' => '写真と動画',
    ],
    'fields' => [
        'name' => '名前',
        'cover' => 'カバー',
        'description' => '説明',
        'items' => '写真と動画',
        'items_count' => '件数',
    ],
    'hints' => [
        'cover' => 'カバーがない場合は、アルバムの最初の画像が表示されます。',
    ],
    'block' => [
        'album' => 'アルバム',
        'hint' => 'アルバムの写真と動画を表示します。下の画像を表示する場合は空欄にしてください。',
    ],
    'site' => [
        'title' => 'ギャラリー',
        'count' => '写真と動画：:count',
        'video' => '動画',
        'viewer' => '写真と動画のビューアー',
        'close' => '閉じる',
        'previous' => '前へ',
        'next' => '次へ',
        'photo_alt' => ':album — 写真 :number',
        'video_alt' => ':album — 動画 :number',
    ],
    'errors' => [
        'item' => ':number 番目：データを読み取れません。',
        'image' => ':number 番目：画像のアドレスが正しくありません。',
        'video_url' => ':number 番目：YouTube、VK Video、Rutube の動画へのリンクを指定してください。',
        'video_file' => ':number 番目：mp4 または webm の動画ファイルを指定してください。',
        'two_videos' => ':number 番目：動画のリンクかファイルのどちらか一方を指定してください。',
        'empty' => ':number 番目：画像、動画のリンク、または動画ファイルを追加してください。',
        'caption' => ':number 番目：キャプションは各言語 1000 文字以内のテキストです。',
    ],
    'items' => [
        'add_photos' => '写真を追加',
        'add_video_file' => '動画をアップロード',
        'link_label' => '動画のリンク（YouTube、VK Video、Rutube）',
        'add_link' => 'リンクを追加',
        'drop_hint' => 'ここに写真や動画をドロップします。画像をドラッグすると順番を変更できます。',
        'empty' => '写真や動画はまだありません。',
        'photo' => '写真',
        'video_link' => 'リンクの動画',
        'video_file' => '動画ファイル',
        'caption' => 'キャプション',
        'preview_upload' => 'プレビュー画像をアップロード',
        'preview_replace' => 'プレビュー画像を差し替え',
        'preview_remove' => 'プレビュー画像を削除',
        'preview_pending' => 'プレビュー画像は保存後に取得されます',
        'no_preview' => 'プレビューなし',
        'up' => '前に移動',
        'down' => '後ろに移動',
        'remove' => '削除',
        'count' => '追加済み：:count / :max',
        'uploading' => 'アップロード中：:done / :total',
        'upload_failed' => '「:name」をアップロードできませんでした。',
        'too_big' => '「:name」は :max MB を超えています。',
        'limit' => '1 つのアルバムに追加できる写真と動画は :max 件までです。',
    ],
];

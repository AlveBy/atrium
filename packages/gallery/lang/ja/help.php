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
            'summary' => '写真と動画のアルバムです。それぞれサイト上のページとビューアーを持ちます。',
            'about' => 'アルバムには写真と動画を入れられます。動画は YouTube、VK Video、Rutube へのリンクか、mp4 または webm ファイルです。アルバムはサイトごとに別々です。ページエディターの「ギャラリー」ブロックを使うと、どのページにもアルバムを表示できます。',
            'steps' => [
                'アルバムを追加します。名前と、必要なら表紙と説明を入力します。',
                '「写真と動画」タブで「写真を追加」を押すか、ファイルをドロップします。',
                '動画のリンクを貼り付けて「リンクを追加」を押すか、動画ファイルをアップロードします。',
                '画像をドラッグして並べ、キャプションを書いて保存します。',
            ],
            'empty' => '追加したアルバムが、表紙と項目数とともにここに表示されます。',
            'related' => ['pages'],
        ],
    ],
];

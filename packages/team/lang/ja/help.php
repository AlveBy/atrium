<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the team's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/team',

    'groups' => [
        'team' => '組織のメンバーです。部署ごとにまとめ、それぞれサイト上にページを持ちます。',
    ],

    'pages' => [
        'team_members' => [
            'summary' => '組織のメンバーです。写真、役職、経歴、連絡先を持ち、それぞれサイト上にページがあります。',
            'about' => 'メンバーは一つの部署に属し、そのコードがメンバーのページのアドレスになります。サイトのチームページには、有効なメンバーが部署ごとに「並び順」の順で並びます。名前、役職、テキストは、コンテンツの言語ごとに書きます。',
            'steps' => [
                'メンバーを部署で分ける場合は、先に部署を追加します。',
                '「メンバーを追加」を押し、名前、役職、部署を入力します。',
                '写真をアップロードし、短い説明と経歴を書いて、メールアドレスか電話番号を追加します。',
                '「並び順」で、部署内でのメンバーの順番を決めます。',
            ],
            'empty' => '追加したメンバーが、こことサイトのチームページに表示されます。部署で分ける場合は、部署から始めましょう。',
            'related' => ['team_departments'],
        ],
        'team_departments' => [
            'summary' => 'サイト上でチームのメンバーをまとめる部署です。設定した順に並びます。',
            'about' => 'サイトのチームページでは、メンバーが部署名の下に並び、部署は「並び順」の順に並びます。部署のないメンバーは最後に表示されます。',
            'steps' => [
                '「部署を追加」を押して名前を付けます。',
                '「並び順」でほかの部署の中での位置を決めます。数が小さいほど上に表示されます。',
                '「チーム」を開き、各メンバーの部署を選びます。',
            ],
            'empty' => '追加した部署がここに表示されます。部署がなければ、チームは一つの一覧になります。',
            'related' => ['team_members'],
        ],
    ],
];

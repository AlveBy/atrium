<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => '訪問者がサイトで入力するフォームと、その送信内容です。',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'サイトのフォームです。フィールド、送信内容のメール送信先、書き込み先のモジュールを設定します。',
            'about' => 'フォームはここで一度作れば、コードを使ってどのページにも置けます。訪問者が送った内容は「送信内容」に保存され、「送信先」のアドレスにメールで届きます。「モジュールにも書き込む」を使うと、送信のたびにそのモジュールの非公開レコードも作られます。',
            'steps' => [
                '「項目を追加」を押し、フォームに名前と contact のようなコードを付けます。',
                '「項目」でフィールドを追加します。種類を選び、ラベルと必須かどうかを設定します。',
                '「送信先」に、送信内容を受け取るアドレスを入力します。',
                'フォームをページに置きます。テキストエディターの「フォームまたはパーツを挿入」か、「サイトに置く」のスニペットを使います。',
            ],
            'empty' => '作成したフォームがここに表示されます。フォームはページに置くとサイトに表示されます。',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => '訪問者がサイトのフォームから送った内容です。新しい順に並び、閲覧のみできます。',
            'about' => '送信内容には、送信時点のラベル付きのフィールド、送信元のページ、言語、IP アドレス、ブラウザーが保存されます。フォームがモジュールに書き込む場合、「レコード」に作成されたレコード、または作成されなかった理由が表示されます。',
            'steps' => [
                '送信内容を開くと、送られたすべてを読めます。',
                'フォームの名前で検索すると、一つのフォームの送信内容を見られます。',
                '送信内容をメールで受け取るには、フォームの「送信先」を入力します。',
            ],
            'empty' => '訪問者がサイトでフォームを送信すると、ここに表示されます。',
            'related' => ['forms'],
        ],
    ],
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'テキスト',
        'picture' => '画像',
        'gallery' => 'ギャラリー',
        'button' => 'ボタン',
        'map' => '地図',
        'list' => '一覧',
        'card' => 'カード',
        'filter' => '絞り込み',
    ],
    'fields' => [
        'html' => 'テキスト',
        'image' => '画像',
        'alt' => 'スクリーンリーダー向けの説明',
        'caption' => 'キャプション',
        'link' => 'リンク',
        'images' => '画像',
        'label' => 'ボタンの文字',
        'style' => '外観',
        'new_tab' => '新しいタブで開く',
        'point' => '場所（緯度, 経度）',
        'zoom' => 'ズーム',
        'address' => '住所',
    ],
    'styles' => [
        'primary' => '塗りつぶし',
        'secondary' => '枠線のみ',
    ],
    'image' => '画像 :number',
    'map' => [
        'invalid_point' => '場所は緯度と経度で入力してください（例: 48.8584, 2.2945）。',
        'open' => '地図を開く',
        'title' => '地図',
    ],
    'data' => [
        'source' => 'モジュール',
        'record' => 'レコード',
        'per_page' => '1ページの件数',
        'pages' => 'ページに分ける',
        'filtered' => 'このページの絞り込みブロックに従う',
        'sort' => '並び順の基準',
        'module_order' => 'モジュールの順序',
        'title' => 'タイトル',
        'direction' => '並び方向',
        'asc' => '昇順',
        'desc' => '降順',
        'show' => 'カードに表示する項目',
        'picture' => '画像',
        'date' => '日付',
        'text' => '概要文',
        'only' => '次のものだけ表示',
        'from' => ':field（下限）',
        'to' => ':field（上限）',
        'yes' => 'はい',
        'no' => 'いいえ',
        'any' => '指定なし',
        'facets' => '絞り込みに使う項目',
        'empty' => 'まだ何もありません。',
        'nothing_found' => '条件に合うものはありません。',
        'apply' => '適用',
        'reset' => 'リセット',
        'range_from' => '下限',
        'range_to' => '上限',
    ],
    'condition' => [
        'group' => '表示条件',
        'label' => '次の場合のみ表示',
        'hint' => '結果が「はい」か「いいえ」になる数式です。例: Language = "ja" や PARAM("promo") = "1"。空欄の場合、ブロックは常に表示されます。これは保護機能ではありません。秘密の内容を隠すためには使わないでください。',
        'problem' => ':label：:message',
        'broken' => '訪問者にはこのブロックは表示されません。条件に誤りがあります。',
    ],
];

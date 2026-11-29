<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The names and the texts of the landing templates (resources/landing). The
 * texts go into the pages that start from a template, in every content
 * language that has them.
 */

return [
    'product' => [
        'name' => '商品・サービス',
        'description' => '画像付きの見出し、3つの強み、利用の流れ、問い合わせボタン。',
        'hero' => '<h1>商品をひと言でわかりやすく</h1><p>誰のためのもので、何が変わるのかを書きます。短い文を2つほどで十分です。</p>',
        'hero_button' => 'お問い合わせ',
        'hero_alt' => '画面に表示された商品',
        'benefit_1' => '<h2>時間を節約</h2><p>いま何時間もかかっている作業と、利用後にかかる時間を書きます。</p>',
        'benefit_2' => '<h2>すぐに始められる</h2><p>最初の手順と、成果が見えるまでの期間を説明します。</p>',
        'benefit_3' => '<h2>身近なサポート</h2><p>質問に誰が、いつ、どのように答えるかを伝えます。</p>',
        'steps' => '<h2>ご利用の流れ</h2><ol><li>ご要望をお聞かせください。</li><li>一緒に準備を進めます。</li><li>使い始めて成果を確認します。</li></ol>',
        'steps_alt' => '最初の連絡から成果までの3つの手順',
        'closing' => '<h2>試してみませんか</h2><p>お気軽にご連絡ください。1営業日以内に返信します。</p>',
        'closing_button' => 'メールを送る',
    ],
    'event' => [
        'name' => 'イベント',
        'description' => '日時と場所、プログラム、登壇者、地図、申し込みボタン。',
        'hero' => '<h1>イベント名</h1><p><strong>6月12日 10:00 · 都市名、会場名</strong></p><p>参加する理由と対象となる方を、2文で説明します。</p>',
        'hero_button' => '申し込む',
        'hero_alt' => '照明のあるステージで観客の前に立つ登壇者',
        'programme' => '<h2>プログラム</h2><ul><li><strong>10:00</strong> — 開場とコーヒー</li><li><strong>10:30</strong> — 開会講演</li><li><strong>12:00</strong> — ワークショップ</li><li><strong>16:00</strong> — 質疑応答と交流</li></ul>',
        'speakers' => '<h2>登壇者</h2>',
        'speaker_1' => '<h3>登壇者1</h3><p>講演のテーマと、参加者が得られること。</p>',
        'speaker_2' => '<h3>登壇者2</h3><p>講演のテーマと、参加者が得られること。</p>',
        'speaker_3' => '<h3>登壇者3</h3><p>講演のテーマと、参加者が得られること。</p>',
        'speaker_alt' => '登壇者の肖像',
        'venue' => '<h2>アクセス</h2><p>利用する入口、駐車場、最寄りの停留所を案内します。</p>',
        'address' => '都市名、番地',
    ],
    'business' => [
        'name' => '会社案内',
        'description' => '会社の紹介、事業内容、実績、営業時間、地図。',
        'hero' => '<h1>会社名</h1><p>どこで何をしている会社かを、ひと文で書きます。</p>',
        'call' => '電話する',
        'write' => 'メールを送る',
        'hero_alt' => '店舗またはオフィスの外観',
        'service_1' => '<h2>サービス1</h2><p>内容と、どんな方の役に立つか。</p>',
        'service_2' => '<h2>サービス2</h2><p>内容と、どんな方の役に立つか。</p>',
        'service_3' => '<h2>サービス3</h2><p>内容と、どんな方の役に立つか。</p>',
        'work' => '<h2>実績</h2>',
        'contacts' => '<h2>お問い合わせ先</h2><p>月曜日から金曜日 9:00–18:00<br><a href="tel:+15550100">+1 555 0100</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>',
        'address' => '都市名、番地',
    ],
    'lead' => [
        'name' => '申し込みフォーム',
        'description' => '案内とフォーム、その後の流れ。公開する前にフォームを選んでください。',
        'offer' => '<h1>無料相談を受け付けています</h1><p>課題をお聞かせください。最初に何をすべきかご提案します。</p><ul><li>1営業日以内に返信</li><li>購入の義務はありません</li><li>作業前に料金を明示</li></ul>',
        'offer_alt' => '送信されるメッセージ',
        'form_title' => '<h2>お申し込み</h2><p>フォームにご記入ください。こちらからご連絡します。</p>',
        'step_1' => '<h2>1. ご記入</h2><p>課題を数行書くだけで十分です。</p>',
        'step_2' => '<h2>2. 折り返しのご連絡</h2><p>必要な点を確認し、日時を決めます。</p>',
        'step_3' => '<h2>3. ご提案</h2><p>手順、日程、料金をお知らせします。</p>',
    ],
];

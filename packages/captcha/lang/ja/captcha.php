<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The captcha module (alveby/atrium-captcha).
 */

return [
    'title' => 'CAPTCHA',
    'description' => 'このサイトのフォームが送信内容を保存する前に求める確認と、各サービスのキー。キーは暗号化して保存され、二度と表示されません。保存済みのキーを残すには、キーの欄を空のままにしてください。',
    'provider' => 'CAPTCHA',
    'provider_hint' => '組み込みの確認にはキーも外部サービスも要りません。2 つのキーがそろって保存されていないサービスの代わりに、保存されるまで組み込みの確認が使われます。',
    'providers' => [
        'builtin' => '組み込み: 隠しフィールドとフォームの入力時間 (キー不要)',
        'image' => '画像で表示する足し算 (キー不要)',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3 (非表示)',
        'recaptcha_v2' => 'Google reCAPTCHA v2 (「私はロボットではありません」)',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => 'オフ',
    ],
    'site_key' => ':provider: サイトキー',
    'secret_key' => ':provider: シークレットキー',
    'hints' => [
        'turnstile' => 'キー: dash.cloudflare.com → Turnstile → Add widget。',
        'recaptcha' => 'キー: google.com/recaptcha/admin。キーの種類はバージョンと一致させてください。',
        'hcaptcha' => 'キー: dashboard.hcaptcha.com → Sites。シークレットキーはアカウント設定にあります。',
        'yandex' => 'キー: console.yandex.cloud → SmartCaptcha。クライアントキーとサーバーキー。',
    ],
    'trap' => 'この欄は空のままにしてください',
    'failed' => 'ロボットでないことの確認に失敗しました。もう一度お試しください。',
    'too_fast' => 'フォームの送信が早すぎます。数秒待ってからもう一度送信してください。',
    'expired' => 'フォームが長時間開かれたままでした。もう一度送信してください。',
    'unavailable' => 'ロボットでないことの確認が現在応答していません。1 分後にもう一度お試しください。',
];

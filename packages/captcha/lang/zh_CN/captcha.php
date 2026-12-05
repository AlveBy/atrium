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
    'title' => '验证码',
    'description' => '本站表单在保存提交内容之前要求的验证，以及各服务的密钥。密钥加密保存，之后不再显示：将密钥栏留空即可保留已保存的密钥。',
    'provider' => '验证码',
    'provider_hint' => '内置验证不需要密钥，也不依赖外部服务。某个服务的两个密钥未全部保存之前，由内置验证代替它。',
    'providers' => [
        'builtin' => '内置：隐藏字段和填写表单所用的时间（无需密钥）',
        'image' => '以图片显示的加法题（无需密钥）',
        'turnstile' => 'Cloudflare Turnstile',
        'recaptcha_v3' => 'Google reCAPTCHA v3（不可见）',
        'recaptcha_v2' => 'Google reCAPTCHA v2（“我不是机器人”）',
        'hcaptcha' => 'hCaptcha',
        'yandex' => 'Yandex SmartCaptcha',
        'none' => '关闭',
    ],
    'site_key' => ':provider：站点密钥',
    'secret_key' => ':provider：私密密钥',
    'hints' => [
        'turnstile' => '密钥：dash.cloudflare.com → Turnstile → Add widget。',
        'recaptcha' => '密钥：google.com/recaptcha/admin；密钥类型必须与版本一致。',
        'hcaptcha' => '密钥：dashboard.hcaptcha.com → Sites；私密密钥在账户设置中。',
        'yandex' => '密钥：console.yandex.cloud → SmartCaptcha：客户端密钥和服务器密钥。',
    ],
    'trap' => '请将此栏留空',
    'failed' => '“我不是机器人”验证未通过，请重试。',
    'too_fast' => '表单提交得太快了。请等待几秒后再提交。',
    'expired' => '表单打开的时间太长了，请重新提交。',
    'unavailable' => '“我不是机器人”验证暂时没有响应，请一分钟后重试。',
];

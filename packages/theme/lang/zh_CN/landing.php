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
        'name' => '产品或服务',
        'description' => '带图片的标题、三项优势、使用流程和联系按钮。',
        'hero' => '<h1>用一句话讲清您的产品</h1><p>说明它适合谁，能为他们带来什么改变。两句简短的话就够了。</p>',
        'hero_button' => '联系我们',
        'hero_alt' => '屏幕上展示的产品',
        'benefit_1' => '<h2>节省时间</h2><p>指出现在要花几个小时的工作，以及使用您的服务后需要多久。</p>',
        'benefit_2' => '<h2>轻松上手</h2><p>描述第一步，以及客户多久能看到效果。</p>',
        'benefit_3' => '<h2>支持就在身边</h2><p>说明由谁、在何时、以何种方式解答问题。</p>',
        'steps' => '<h2>使用流程</h2><ol><li>您告诉我们需求。</li><li>我们与您一起完成设置。</li><li>您开始使用并看到效果。</li></ol>',
        'steps_alt' => '从第一条消息到结果的三个步骤',
        'closing' => '<h2>想试一试吗？</h2><p>给我们写信，我们会在一个工作日内回复。</p>',
        'closing_button' => '写信给我们',
    ],
    'event' => [
        'name' => '活动',
        'description' => '时间地点、日程、嘉宾、地图和报名按钮。',
        'hero' => '<h1>您的活动名称</h1><p><strong>6月12日 10:00 · 城市、场地</strong></p><p>用两句话说明为什么值得参加、适合哪些人。</p>',
        'hero_button' => '报名',
        'hero_alt' => '灯光舞台上面向观众的演讲者',
        'programme' => '<h2>日程</h2><ul><li><strong>10:00</strong> — 签到与茶歇</li><li><strong>10:30</strong> — 开场演讲</li><li><strong>12:00</strong> — 工作坊</li><li><strong>16:00</strong> — 问答与交流</li></ul>',
        'speakers' => '<h2>嘉宾</h2>',
        'speaker_1' => '<h3>第一位嘉宾</h3><p>演讲主题以及听众的收获。</p>',
        'speaker_2' => '<h3>第二位嘉宾</h3><p>演讲主题以及听众的收获。</p>',
        'speaker_3' => '<h3>第三位嘉宾</h3><p>演讲主题以及听众的收获。</p>',
        'speaker_alt' => '嘉宾肖像',
        'venue' => '<h2>交通指引</h2><p>说明从哪个入口进入、在哪里停车、最近的车站是哪个。</p>',
        'address' => '城市、街道和门牌号',
    ],
    'business' => [
        'name' => '企业名片',
        'description' => '公司介绍、业务内容、作品案例、营业时间和地图。',
        'hero' => '<h1>公司名称</h1><p>用一句话说明您在哪里做什么。</p>',
        'call' => '致电我们',
        'write' => '写信给我们',
        'hero_alt' => '您的店面或办公室外观',
        'service_1' => '<h2>服务一</h2><p>包含哪些内容，能帮助谁。</p>',
        'service_2' => '<h2>服务二</h2><p>包含哪些内容，能帮助谁。</p>',
        'service_3' => '<h2>服务三</h2><p>包含哪些内容，能帮助谁。</p>',
        'work' => '<h2>我们的作品</h2>',
        'contacts' => '<h2>联系方式</h2><p>周一至周五 9:00–18:00<br><a href="tel:+15550100">+1 555 0100</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>',
        'address' => '城市、街道和门牌号',
    ],
    'lead' => [
        'name' => '预约表单',
        'description' => '优惠说明配合表单，并介绍后续流程。发布前请选择您的表单。',
        'offer' => '<h1>获取免费咨询</h1><p>告诉我们您的需求，我们会建议第一步该做什么。</p><ul><li>一个工作日内回复</li><li>无需承诺购买</li><li>开工前明确报价</li></ul>',
        'offer_alt' => '正在发送的消息',
        'form_title' => '<h2>提交申请</h2><p>请填写表单，我们会与您联系。</p>',
        'step_1' => '<h2>1. 您来填写</h2><p>简单几行说明需求即可。</p>',
        'step_2' => '<h2>2. 我们回电</h2><p>了解必要信息并约定时间。</p>',
        'step_3' => '<h2>3. 您收到方案</h2><p>包含步骤、日期和价格。</p>',
    ],
];

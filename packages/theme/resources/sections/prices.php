<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Prices" (docs/site-builder.md, "Ready sections").
return [
    'prices-three' => new SectionTemplate(
        category: 'prices',
        name: 'atrium-theme::sections.prices-three.name',
        picture: __DIR__.'/previews/prices-three.svg',
        description: 'atrium-theme::sections.prices-three.description',
        sections: [
            [
                'settings' => ['width' => 'default', 'tone' => 'plain'],
                'screens' => [
                    'desktop' => ['padding' => 'large'],
                    'tablet' => ['padding' => 'medium'],
                    'phone' => ['padding' => 'medium'],
                ],
                'columns' => [
                    [
                        'settings' => ['span' => 12],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.prices-three.heading'],
                            ],
                            [
                                'type' => 'pricing',
                                'settings' => [
                                    'plan1_name' => 'atrium-theme::sections.common.plan_1_name',
                                    'plan1_price' => 'atrium-theme::sections.common.plan_1_price',
                                    'plan1_period' => 'atrium-theme::sections.common.plan_1_period',
                                    'plan1_features' => 'atrium-theme::sections.common.plan_1_features',
                                    'plan1_button' => 'atrium-theme::sections.common.choose',
                                    'plan1_link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                    'plan2_name' => 'atrium-theme::sections.common.plan_2_name',
                                    'plan2_price' => 'atrium-theme::sections.common.plan_2_price',
                                    'plan2_period' => 'atrium-theme::sections.common.plan_2_period',
                                    'plan2_features' => 'atrium-theme::sections.common.plan_2_features',
                                    'plan2_badge' => 'atrium-theme::sections.common.plan_2_badge',
                                    'plan2_button' => 'atrium-theme::sections.common.choose',
                                    'plan2_link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                    'plan3_name' => 'atrium-theme::sections.common.plan_3_name',
                                    'plan3_price' => 'atrium-theme::sections.common.plan_3_price',
                                    'plan3_period' => 'atrium-theme::sections.common.plan_3_period',
                                    'plan3_features' => 'atrium-theme::sections.common.plan_3_features',
                                    'plan3_button' => 'atrium-theme::sections.common.choose',
                                    'plan3_link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'prices-two' => new SectionTemplate(
        category: 'prices',
        name: 'atrium-theme::sections.prices-two.name',
        picture: __DIR__.'/previews/prices-two.svg',
        description: 'atrium-theme::sections.prices-two.description',
        sections: [
            [
                'settings' => ['width' => 'narrow', 'tone' => 'tinted'],
                'screens' => [
                    'desktop' => ['padding' => 'large'],
                    'tablet' => ['padding' => 'medium'],
                    'phone' => ['padding' => 'medium'],
                ],
                'columns' => [
                    [
                        'settings' => ['span' => 12],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.prices-two.heading'],
                            ],
                            [
                                'type' => 'pricing',
                                'settings' => [
                                    'plan1_name' => 'atrium-theme::sections.common.plan_1_name',
                                    'plan1_price' => 'atrium-theme::sections.common.plan_1_price',
                                    'plan1_period' => 'atrium-theme::sections.common.plan_1_period',
                                    'plan1_features' => 'atrium-theme::sections.common.plan_1_features',
                                    'plan1_button' => 'atrium-theme::sections.common.choose',
                                    'plan1_link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                    'plan2_name' => 'atrium-theme::sections.common.plan_2_name',
                                    'plan2_price' => 'atrium-theme::sections.common.plan_2_price',
                                    'plan2_period' => 'atrium-theme::sections.common.plan_2_period',
                                    'plan2_features' => 'atrium-theme::sections.common.plan_2_features',
                                    'plan2_badge' => 'atrium-theme::sections.common.plan_2_badge',
                                    'plan2_button' => 'atrium-theme::sections.common.choose',
                                    'plan2_link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'prices-list' => new SectionTemplate(
        category: 'prices',
        name: 'atrium-theme::sections.prices-list.name',
        picture: __DIR__.'/previews/prices-list.svg',
        description: 'atrium-theme::sections.prices-list.description',
        sections: [
            [
                'settings' => ['width' => 'narrow', 'tone' => 'plain'],
                'screens' => [
                    'desktop' => ['padding' => 'large'],
                    'tablet' => ['padding' => 'medium'],
                    'phone' => ['padding' => 'medium'],
                ],
                'columns' => [
                    [
                        'settings' => ['span' => 12],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.prices-list.text'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
];

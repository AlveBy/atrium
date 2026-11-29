<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\LandingTemplate;

// A product or a service: what it is, three benefits, how it works, and a way to write.
return new LandingTemplate(
    name: 'atrium-theme::landing.product.name',
    picture: __DIR__.'/previews/product.svg',
    sections: [
        [
            'settings' => ['width' => 'default', 'tone' => 'tinted'],
            'screens' => [
                'desktop' => ['padding' => 'large'],
                'tablet' => ['padding' => 'medium'],
                'phone' => ['padding' => 'small'],
            ],
            'columns' => [
                [
                    'settings' => ['span' => 7],
                    'screens' => [
                        'tablet' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.product.hero'],
                        ],
                        [
                            'type' => 'button',
                            'settings' => [
                                'label' => 'atrium-theme::landing.product.hero_button',
                                'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                'style' => 'primary',
                            ],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 5],
                    'screens' => [
                        'tablet' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'picture',
                            'settings' => ['image' => 'picture:product', 'alt' => 'atrium-theme::landing.product.hero_alt'],
                        ],
                    ],
                ],
            ],
        ],
        [
            'settings' => ['width' => 'default', 'tone' => 'plain'],
            'columns' => [
                [
                    'settings' => ['span' => 4],
                    'screens' => [
                        'tablet' => ['span' => 6],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.product.benefit_1'],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 4],
                    'screens' => [
                        'tablet' => ['span' => 6],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.product.benefit_2'],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 4],
                    'screens' => [
                        'tablet' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.product.benefit_3'],
                        ],
                    ],
                ],
            ],
        ],
        [
            'settings' => ['width' => 'default', 'tone' => 'plain'],
            'columns' => [
                [
                    'settings' => ['span' => 6],
                    'screens' => [
                        'tablet' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'picture',
                            'settings' => ['image' => 'picture:steps', 'alt' => 'atrium-theme::landing.product.steps_alt'],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 6],
                    'screens' => [
                        'tablet' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.product.steps'],
                        ],
                    ],
                ],
            ],
        ],
        [
            'settings' => ['width' => 'narrow', 'tone' => 'tinted'],
            'screens' => [
                'desktop' => ['padding' => 'large'],
                'tablet' => ['padding' => 'medium'],
                'phone' => ['padding' => 'small'],
            ],
            'columns' => [
                [
                    'settings' => ['span' => 12],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.product.closing'],
                        ],
                        [
                            'type' => 'button',
                            'settings' => [
                                'label' => 'atrium-theme::landing.product.closing_button',
                                'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                'style' => 'primary',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    description: 'atrium-theme::landing.product.description',
    files: [
        'picture:product' => __DIR__.'/pictures/product.svg',
        'picture:steps' => __DIR__.'/pictures/steps.svg',
    ],
);

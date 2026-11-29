<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\LandingTemplate;

// A business card of a small company: who, what, examples of work, hours and a map.
return new LandingTemplate(
    name: 'atrium-theme::landing.business.name',
    picture: __DIR__.'/previews/business.svg',
    sections: [
        [
            'settings' => ['width' => 'default', 'tone' => 'plain'],
            'screens' => [
                'desktop' => ['padding' => 'large'],
                'tablet' => ['padding' => 'medium'],
                'phone' => ['padding' => 'small'],
            ],
            'columns' => [
                [
                    'settings' => ['span' => 5],
                    'screens' => [
                        'tablet' => ['span' => 5],
                        'phone' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'picture',
                            'settings' => ['image' => 'picture:business', 'alt' => 'atrium-theme::landing.business.hero_alt'],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 7],
                    'screens' => [
                        'tablet' => ['span' => 7],
                        'phone' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.business.hero'],
                        ],
                        [
                            'type' => 'button',
                            'settings' => [
                                'label' => 'atrium-theme::landing.business.call',
                                'link' => ['type' => 'url', 'url' => 'tel:+15550100'],
                                'style' => 'primary',
                            ],
                        ],
                        [
                            'type' => 'button',
                            'settings' => [
                                'label' => 'atrium-theme::landing.business.write',
                                'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                'style' => 'secondary',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'settings' => ['width' => 'default', 'tone' => 'tinted'],
            'columns' => [
                [
                    'settings' => ['span' => 4],
                    'screens' => [
                        'tablet' => ['span' => 6],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.business.service_1'],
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
                            'settings' => ['html' => 'atrium-theme::landing.business.service_2'],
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
                            'settings' => ['html' => 'atrium-theme::landing.business.service_3'],
                        ],
                    ],
                ],
            ],
        ],
        [
            'settings' => ['width' => 'default', 'tone' => 'plain'],
            'columns' => [
                [
                    'settings' => ['span' => 12],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.business.work'],
                        ],
                        [
                            'type' => 'gallery',
                            'settings' => [
                                'images' => [
                                    'picture:work-1',
                                    'picture:work-2',
                                    'picture:work-3',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'settings' => ['width' => 'default', 'tone' => 'tinted'],
            'columns' => [
                [
                    'settings' => ['span' => 5],
                    'screens' => [
                        'tablet' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.business.contacts'],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 7],
                    'screens' => [
                        'tablet' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'map',
                            'settings' => [
                                'point' => '51.4779, -0.0015',
                                'zoom' => 15,
                                'address' => 'atrium-theme::landing.business.address',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    description: 'atrium-theme::landing.business.description',
    files: [
        'picture:business' => __DIR__.'/pictures/business.svg',
        'picture:work-1' => __DIR__.'/pictures/work-1.svg',
        'picture:work-2' => __DIR__.'/pictures/work-2.svg',
        'picture:work-3' => __DIR__.'/pictures/work-3.svg',
    ],
);

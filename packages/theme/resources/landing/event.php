<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\LandingTemplate;

// An event: when and where, the programme, the speakers and how to get there.
return new LandingTemplate(
    name: 'atrium-theme::landing.event.name',
    picture: __DIR__.'/previews/event.svg',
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
                    'settings' => ['span' => 6],
                    'screens' => [
                        'tablet' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.event.hero'],
                        ],
                        [
                            'type' => 'button',
                            'settings' => [
                                'label' => 'atrium-theme::landing.event.hero_button',
                                'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                'style' => 'primary',
                            ],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 6],
                    'screens' => [
                        'tablet' => ['span' => 12],
                        'phone' => ['visibility' => 'hidden'],
                    ],
                    'blocks' => [
                        [
                            'type' => 'picture',
                            'settings' => ['image' => 'picture:event', 'alt' => 'atrium-theme::landing.event.hero_alt'],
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
                            'settings' => ['html' => 'atrium-theme::landing.event.programme'],
                        ],
                    ],
                ],
            ],
        ],
        [
            'settings' => ['width' => 'default', 'tone' => 'plain'],
            'screens' => [
                'desktop' => ['padding' => 'none'],
            ],
            'columns' => [
                [
                    'settings' => ['span' => 12],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.event.speakers'],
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
                        'tablet' => ['span' => 4],
                        'phone' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'picture',
                            'settings' => ['image' => 'picture:speaker-1', 'alt' => 'atrium-theme::landing.event.speaker_alt'],
                        ],
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.event.speaker_1'],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 4],
                    'screens' => [
                        'tablet' => ['span' => 4],
                        'phone' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'picture',
                            'settings' => ['image' => 'picture:speaker-2', 'alt' => 'atrium-theme::landing.event.speaker_alt'],
                        ],
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.event.speaker_2'],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 4],
                    'screens' => [
                        'tablet' => ['span' => 4],
                        'phone' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'picture',
                            'settings' => ['image' => 'picture:speaker-3', 'alt' => 'atrium-theme::landing.event.speaker_alt'],
                        ],
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.event.speaker_3'],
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
                            'settings' => ['html' => 'atrium-theme::landing.event.venue'],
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
                                'address' => 'atrium-theme::landing.event.address',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    description: 'atrium-theme::landing.event.description',
    files: [
        'picture:event' => __DIR__.'/pictures/event.svg',
        'picture:speaker-1' => __DIR__.'/pictures/speaker-1.svg',
        'picture:speaker-2' => __DIR__.'/pictures/speaker-2.svg',
        'picture:speaker-3' => __DIR__.'/pictures/speaker-3.svg',
    ],
);

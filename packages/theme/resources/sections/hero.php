<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Cover" (docs/site-builder.md, "Ready sections").
return [
    'hero-split' => new SectionTemplate(
        category: 'hero',
        name: 'atrium-theme::sections.hero-split.name',
        picture: __DIR__.'/previews/hero-split.svg',
        description: 'atrium-theme::sections.hero-split.description',
        sections: [
            [
                'settings' => ['width' => 'default', 'tone' => 'tinted'],
                'screens' => [
                    'desktop' => ['padding' => 'large'],
                    'tablet' => ['padding' => 'medium'],
                    'phone' => ['padding' => 'medium'],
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
                                'settings' => ['html' => 'atrium-theme::sections.hero-split.text'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.request',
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
                                'settings' => ['image' => 'picture:hero', 'alt' => 'atrium-theme::sections.hero-split.alt'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: ['picture:hero' => __DIR__.'/pictures/hero.svg'],
    ),
    'hero-centered' => new SectionTemplate(
        category: 'hero',
        name: 'atrium-theme::sections.hero-centered.name',
        picture: __DIR__.'/previews/hero-centered.svg',
        description: 'atrium-theme::sections.hero-centered.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.hero-centered.text'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.contact',
                                    'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                    'style' => 'primary',
                                    'align' => 'center',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'hero-banner' => new SectionTemplate(
        category: 'hero',
        name: 'atrium-theme::sections.hero-banner.name',
        picture: __DIR__.'/previews/hero-banner.svg',
        description: 'atrium-theme::sections.hero-banner.description',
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
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:hero-wide',
                                    'alt' => 'atrium-theme::sections.hero-banner.alt',
                                ],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 8],
                        'screens' => [
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.hero-banner.text'],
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
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.request',
                                    'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                    'style' => 'primary',
                                ],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.more',
                                    'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                    'style' => 'secondary',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: ['picture:hero-wide' => __DIR__.'/pictures/hero-wide.svg'],
    ),
];

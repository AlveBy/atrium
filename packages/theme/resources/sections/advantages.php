<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Advantages" (docs/site-builder.md, "Ready sections").
return [
    'advantages-icons' => new SectionTemplate(
        category: 'advantages',
        name: 'atrium-theme::sections.advantages-icons.name',
        picture: __DIR__.'/previews/advantages-icons.svg',
        description: 'atrium-theme::sections.advantages-icons.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.advantages-icons.heading'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => ['image' => 'picture:icon-clock'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.reason_1'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => ['image' => 'picture:icon-tag'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.reason_2'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => ['image' => 'picture:icon-star'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.reason_3'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => ['image' => 'picture:icon-chat'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.reason_4'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: [
            'picture:icon-clock' => __DIR__.'/pictures/icon-clock.svg',
            'picture:icon-tag' => __DIR__.'/pictures/icon-tag.svg',
            'picture:icon-star' => __DIR__.'/pictures/icon-star.svg',
            'picture:icon-chat' => __DIR__.'/pictures/icon-chat.svg',
        ],
    ),
    'advantages-split' => new SectionTemplate(
        category: 'advantages',
        name: 'atrium-theme::sections.advantages-split.name',
        picture: __DIR__.'/previews/advantages-split.svg',
        description: 'atrium-theme::sections.advantages-split.description',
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
                        'settings' => ['span' => 6],
                        'screens' => [
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:checklist',
                                    'alt' => 'atrium-theme::sections.advantages-split.alt',
                                ],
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
                                'settings' => ['html' => 'atrium-theme::sections.advantages-split.text'],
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
                ],
            ],
        ],
        files: ['picture:checklist' => __DIR__.'/pictures/checklist.svg'],
    ),
    'advantages-grid' => new SectionTemplate(
        category: 'advantages',
        name: 'atrium-theme::sections.advantages-grid.name',
        picture: __DIR__.'/previews/advantages-grid.svg',
        description: 'atrium-theme::sections.advantages-grid.description',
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
                        'settings' => ['span' => 12],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.advantages-grid.heading'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 6],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.reason_1'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 6],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.reason_2'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 6],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.reason_3'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 6],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.reason_4'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'advantages-numbered' => new SectionTemplate(
        category: 'advantages',
        name: 'atrium-theme::sections.advantages-numbered.name',
        picture: __DIR__.'/previews/advantages-numbered.svg',
        description: 'atrium-theme::sections.advantages-numbered.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.advantages-numbered.heading'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.advantages-numbered.reason_1'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.advantages-numbered.reason_2'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.advantages-numbered.reason_3'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.advantages-numbered.reason_4'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'advantages-compare' => new SectionTemplate(
        category: 'advantages',
        name: 'atrium-theme::sections.advantages-compare.name',
        picture: __DIR__.'/previews/advantages-compare.svg',
        description: 'atrium-theme::sections.advantages-compare.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.advantages-compare.text'],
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
                ],
            ],
        ],
    ),
];

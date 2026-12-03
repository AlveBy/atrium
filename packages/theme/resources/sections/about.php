<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "About" (docs/site-builder.md, "Ready sections").
return [
    'about-picture' => new SectionTemplate(
        category: 'about',
        name: 'atrium-theme::sections.about-picture.name',
        picture: __DIR__.'/previews/about-picture.svg',
        description: 'atrium-theme::sections.about-picture.description',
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
                                    'image' => 'picture:about',
                                    'alt' => 'atrium-theme::sections.about-picture.alt',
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
                                'settings' => ['html' => 'atrium-theme::sections.about-picture.text'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: ['picture:about' => __DIR__.'/pictures/about.svg'],
    ),
    'about-numbers' => new SectionTemplate(
        category: 'about',
        name: 'atrium-theme::sections.about-numbers.name',
        picture: __DIR__.'/previews/about-numbers.svg',
        description: 'atrium-theme::sections.about-numbers.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.about-numbers.text'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.about-numbers.number_1'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.about-numbers.number_2'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.about-numbers.number_3'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'about-statement' => new SectionTemplate(
        category: 'about',
        name: 'atrium-theme::sections.about-statement.name',
        picture: __DIR__.'/previews/about-statement.svg',
        description: 'atrium-theme::sections.about-statement.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.about-statement.text'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
];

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
    'about-history' => new SectionTemplate(
        category: 'about',
        name: 'atrium-theme::sections.about-history.name',
        picture: __DIR__.'/previews/about-history.svg',
        description: 'atrium-theme::sections.about-history.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.about-history.heading'],
                            ],
                            [
                                'type' => 'steps',
                                'settings' => [
                                    'layout' => 'column',
                                    'step1_title' => 'atrium-theme::sections.about-history.year_1_title',
                                    'step1_text' => 'atrium-theme::sections.about-history.year_1_text',
                                    'step2_title' => 'atrium-theme::sections.about-history.year_2_title',
                                    'step2_text' => 'atrium-theme::sections.about-history.year_2_text',
                                    'step3_title' => 'atrium-theme::sections.about-history.year_3_title',
                                    'step3_text' => 'atrium-theme::sections.about-history.year_3_text',
                                    'step4_title' => 'atrium-theme::sections.about-history.year_4_title',
                                    'step4_text' => 'atrium-theme::sections.about-history.year_4_text',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'about-values' => new SectionTemplate(
        category: 'about',
        name: 'atrium-theme::sections.about-values.name',
        picture: __DIR__.'/previews/about-values.svg',
        description: 'atrium-theme::sections.about-values.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.about-values.heading'],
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
                                'type' => 'picture',
                                'settings' => ['image' => 'picture:icon-star'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.about-values.value_1'],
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
                                'type' => 'picture',
                                'settings' => ['image' => 'picture:icon-chat'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.about-values.value_2'],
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
                                'type' => 'picture',
                                'settings' => ['image' => 'picture:icon-tools'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.about-values.value_3'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: [
            'picture:icon-star' => __DIR__.'/pictures/icon-star.svg',
            'picture:icon-chat' => __DIR__.'/pictures/icon-chat.svg',
            'picture:icon-tools' => __DIR__.'/pictures/icon-tools.svg',
        ],
    ),
    'about-gallery' => new SectionTemplate(
        category: 'about',
        name: 'atrium-theme::sections.about-gallery.name',
        picture: __DIR__.'/previews/about-gallery.svg',
        description: 'atrium-theme::sections.about-gallery.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.about-gallery.text'],
                            ],
                            [
                                'type' => 'gallery',
                                'settings' => [
                                    'images' => [
                                        'picture:photo-1',
                                        'picture:photo-2',
                                        'picture:photo-3',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: [
            'picture:photo-1' => __DIR__.'/pictures/photo-1.svg',
            'picture:photo-2' => __DIR__.'/pictures/photo-2.svg',
            'picture:photo-3' => __DIR__.'/pictures/photo-3.svg',
        ],
    ),
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Reviews" (docs/site-builder.md, "Ready sections").
return [
    'reviews-three' => new SectionTemplate(
        category: 'reviews',
        name: 'atrium-theme::sections.reviews-three.name',
        picture: __DIR__.'/previews/reviews-three.svg',
        description: 'atrium-theme::sections.reviews-three.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_reviews'],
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
                                'settings' => ['html' => 'atrium-theme::sections.common.review_1'],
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
                                'settings' => ['html' => 'atrium-theme::sections.common.review_2'],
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
                                'settings' => ['html' => 'atrium-theme::sections.common.review_3'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'reviews-single' => new SectionTemplate(
        category: 'reviews',
        name: 'atrium-theme::sections.reviews-single.name',
        picture: __DIR__.'/previews/reviews-single.svg',
        description: 'atrium-theme::sections.reviews-single.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.review_2'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'reviews-portraits' => new SectionTemplate(
        category: 'reviews',
        name: 'atrium-theme::sections.reviews-portraits.name',
        picture: __DIR__.'/previews/reviews-portraits.svg',
        description: 'atrium-theme::sections.reviews-portraits.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_reviews'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 2],
                        'screens' => [
                            'tablet' => ['span' => 3],
                            'phone' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:portrait-3',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 9],
                            'phone' => ['span' => 8],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.review_1'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 2],
                        'screens' => [
                            'tablet' => ['span' => 3],
                            'phone' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:portrait-4',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 9],
                            'phone' => ['span' => 8],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.review_3'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: [
            'picture:portrait-3' => __DIR__.'/pictures/portrait-3.svg',
            'picture:portrait-4' => __DIR__.'/pictures/portrait-4.svg',
        ],
    ),
];

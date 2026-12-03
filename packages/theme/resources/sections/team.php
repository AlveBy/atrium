<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Team" (docs/site-builder.md, "Ready sections").
return [
    'team-four' => new SectionTemplate(
        category: 'team',
        name: 'atrium-theme::sections.team-four.name',
        picture: __DIR__.'/previews/team-four.svg',
        description: 'atrium-theme::sections.team-four.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_team'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                            'phone' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:portrait-1',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.member_1'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                            'phone' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:portrait-2',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.member_2'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                            'phone' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:portrait-3',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.member_3'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                            'phone' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:portrait-4',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.member_4'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: [
            'picture:portrait-1' => __DIR__.'/pictures/portrait-1.svg',
            'picture:portrait-2' => __DIR__.'/pictures/portrait-2.svg',
            'picture:portrait-3' => __DIR__.'/pictures/portrait-3.svg',
            'picture:portrait-4' => __DIR__.'/pictures/portrait-4.svg',
        ],
    ),
    'team-three' => new SectionTemplate(
        category: 'team',
        name: 'atrium-theme::sections.team-three.name',
        picture: __DIR__.'/previews/team-three.svg',
        description: 'atrium-theme::sections.team-three.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_team'],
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
                                'settings' => [
                                    'image' => 'picture:portrait-2',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.member_1'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.bio'],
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
                                'settings' => [
                                    'image' => 'picture:portrait-3',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.member_2'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.bio'],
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
                                'settings' => [
                                    'image' => 'picture:portrait-4',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.member_3'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.bio'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: [
            'picture:portrait-2' => __DIR__.'/pictures/portrait-2.svg',
            'picture:portrait-3' => __DIR__.'/pictures/portrait-3.svg',
            'picture:portrait-4' => __DIR__.'/pictures/portrait-4.svg',
        ],
    ),
    'team-founder' => new SectionTemplate(
        category: 'team',
        name: 'atrium-theme::sections.team-founder.name',
        picture: __DIR__.'/previews/team-founder.svg',
        description: 'atrium-theme::sections.team-founder.description',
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
                        'settings' => ['span' => 5],
                        'screens' => [
                            'tablet' => ['span' => 5],
                            'phone' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:portrait-1',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 7],
                        'screens' => [
                            'tablet' => ['span' => 7],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.team-founder.text'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: ['picture:portrait-1' => __DIR__.'/pictures/portrait-1.svg'],
    ),
    'team-list' => new SectionTemplate(
        category: 'team',
        name: 'atrium-theme::sections.team-list.name',
        picture: __DIR__.'/previews/team-list.svg',
        description: 'atrium-theme::sections.team-list.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_team'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 4],
                            'phone' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:portrait-1',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 9],
                        'screens' => [
                            'tablet' => ['span' => 8],
                            'phone' => ['span' => 8],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.team-list.member_1'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 4],
                            'phone' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:portrait-2',
                                    'alt' => 'atrium-theme::sections.common.member_alt',
                                ],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 9],
                        'screens' => [
                            'tablet' => ['span' => 8],
                            'phone' => ['span' => 8],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.team-list.member_2'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: [
            'picture:portrait-1' => __DIR__.'/pictures/portrait-1.svg',
            'picture:portrait-2' => __DIR__.'/pictures/portrait-2.svg',
        ],
    ),
    'team-specialist' => new SectionTemplate(
        category: 'team',
        name: 'atrium-theme::sections.team-specialist.name',
        picture: __DIR__.'/previews/team-specialist.svg',
        description: 'atrium-theme::sections.team-specialist.description',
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
                        'settings' => ['span' => 5],
                        'screens' => [
                            'tablet' => ['span' => 5],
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
                        'settings' => ['span' => 7],
                        'screens' => [
                            'tablet' => ['span' => 7],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.team-specialist.text'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.book',
                                    'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                    'style' => 'primary',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: ['picture:portrait-3' => __DIR__.'/pictures/portrait-3.svg'],
    ),
];

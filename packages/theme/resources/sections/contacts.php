<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Contacts" (docs/site-builder.md, "Ready sections").
return [
    'contacts-map' => new SectionTemplate(
        category: 'contacts',
        name: 'atrium-theme::sections.contacts-map.name',
        picture: __DIR__.'/previews/contacts-map.svg',
        description: 'atrium-theme::sections.contacts-map.description',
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
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.contacts'],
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
                                    'address' => 'atrium-theme::sections.common.address',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'contacts-wide' => new SectionTemplate(
        category: 'contacts',
        name: 'atrium-theme::sections.contacts-wide.name',
        picture: __DIR__.'/previews/contacts-wide.svg',
        description: 'atrium-theme::sections.contacts-wide.description',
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
                                'type' => 'map',
                                'settings' => [
                                    'point' => '51.4779, -0.0015',
                                    'zoom' => 15,
                                    'address' => 'atrium-theme::sections.common.address',
                                ],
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-wide.address'],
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-wide.phone'],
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-wide.hours'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'contacts-cards' => new SectionTemplate(
        category: 'contacts',
        name: 'atrium-theme::sections.contacts-cards.name',
        picture: __DIR__.'/previews/contacts-cards.svg',
        description: 'atrium-theme::sections.contacts-cards.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-cards.heading'],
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-cards.call'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.call',
                                    'link' => ['type' => 'url', 'url' => 'tel:+15550100'],
                                    'style' => 'secondary',
                                ],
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-cards.write'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.write',
                                    'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                    'style' => 'secondary',
                                ],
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-cards.come'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'contacts-branches' => new SectionTemplate(
        category: 'contacts',
        name: 'atrium-theme::sections.contacts-branches.name',
        picture: __DIR__.'/previews/contacts-branches.svg',
        description: 'atrium-theme::sections.contacts-branches.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-branches.heading'],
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-branches.branch_1'],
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-branches.branch_2'],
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
                                'settings' => ['html' => 'atrium-theme::sections.contacts-branches.branch_3'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'contacts-form' => new SectionTemplate(
        category: 'contacts',
        name: 'atrium-theme::sections.contacts-form.name',
        picture: __DIR__.'/previews/contacts-form.svg',
        description: 'atrium-theme::sections.contacts-form.description',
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
                        'settings' => ['span' => 6],
                        'screens' => [
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.contacts'],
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
                                'type' => 'form',
                                'settings' => [],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
];

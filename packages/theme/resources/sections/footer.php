<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Footer" (docs/site-builder.md, "Ready sections").
return [
    'footer-columns' => new SectionTemplate(
        category: 'footer',
        name: 'atrium-theme::sections.footer-columns.name',
        picture: __DIR__.'/previews/footer-columns.svg',
        description: 'atrium-theme::sections.footer-columns.description',
        sections: [
            [
                'settings' => ['width' => 'default', 'tone' => 'tinted'],
                'screens' => [
                    'desktop' => ['padding' => 'medium'],
                    'tablet' => ['padding' => 'medium'],
                    'phone' => ['padding' => 'small'],
                ],
                'columns' => [
                    [
                        'settings' => ['span' => 3],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.footer-columns.about'],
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
                                'settings' => ['html' => 'atrium-theme::sections.footer-columns.pages'],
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
                                'settings' => ['html' => 'atrium-theme::sections.footer-columns.contacts'],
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
                                'settings' => ['html' => 'atrium-theme::sections.footer-columns.hours'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 12],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.footer-columns.copyright'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'footer-line' => new SectionTemplate(
        category: 'footer',
        name: 'atrium-theme::sections.footer-line.name',
        picture: __DIR__.'/previews/footer-line.svg',
        description: 'atrium-theme::sections.footer-line.description',
        sections: [
            [
                'settings' => ['width' => 'default', 'tone' => 'plain'],
                'screens' => [
                    'desktop' => ['padding' => 'small'],
                    'tablet' => ['padding' => 'small'],
                    'phone' => ['padding' => 'small'],
                ],
                'columns' => [
                    [
                        'settings' => ['span' => 12],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.footer-line.text'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'footer-closing' => new SectionTemplate(
        category: 'footer',
        name: 'atrium-theme::sections.footer-closing.name',
        picture: __DIR__.'/previews/footer-closing.svg',
        description: 'atrium-theme::sections.footer-closing.description',
        sections: [
            [
                'settings' => ['width' => 'default', 'tone' => 'tinted'],
                'screens' => [
                    'desktop' => ['padding' => 'medium'],
                    'tablet' => ['padding' => 'medium'],
                    'phone' => ['padding' => 'small'],
                ],
                'columns' => [
                    [
                        'settings' => ['span' => 12],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.footer-closing.heading'],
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
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.footer-closing.text'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'footer-social' => new SectionTemplate(
        category: 'footer',
        name: 'atrium-theme::sections.footer-social.name',
        picture: __DIR__.'/previews/footer-social.svg',
        description: 'atrium-theme::sections.footer-social.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.footer-social.text'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'footer-map' => new SectionTemplate(
        category: 'footer',
        name: 'atrium-theme::sections.footer-map.name',
        picture: __DIR__.'/previews/footer-map.svg',
        description: 'atrium-theme::sections.footer-map.description',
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
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.footer-map.text'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 8],
                        'screens' => [
                            'tablet' => ['span' => 6],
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
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Call to action" (docs/site-builder.md, "Ready sections").
return [
    'cta-form' => new SectionTemplate(
        category: 'cta',
        name: 'atrium-theme::sections.cta-form.name',
        picture: __DIR__.'/previews/cta-form.svg',
        description: 'atrium-theme::sections.cta-form.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.cta-form.text'],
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
    'cta-banner' => new SectionTemplate(
        category: 'cta',
        name: 'atrium-theme::sections.cta-banner.name',
        picture: __DIR__.'/previews/cta-banner.svg',
        description: 'atrium-theme::sections.cta-banner.description',
        sections: [
            [
                'settings' => ['width' => 'narrow', 'tone' => 'tinted'],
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
                                'settings' => ['html' => 'atrium-theme::sections.cta-banner.text'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.request',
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
    'cta-contacts' => new SectionTemplate(
        category: 'cta',
        name: 'atrium-theme::sections.cta-contacts.name',
        picture: __DIR__.'/previews/cta-contacts.svg',
        description: 'atrium-theme::sections.cta-contacts.description',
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
                        'settings' => ['span' => 8],
                        'screens' => [
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.cta-contacts.text'],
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
                                    'label' => 'atrium-theme::sections.common.call',
                                    'link' => ['type' => 'url', 'url' => 'tel:+15550100'],
                                    'style' => 'primary',
                                ],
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
                ],
            ],
        ],
    ),
    'cta-picture' => new SectionTemplate(
        category: 'cta',
        name: 'atrium-theme::sections.cta-picture.name',
        picture: __DIR__.'/previews/cta-picture.svg',
        description: 'atrium-theme::sections.cta-picture.description',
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
                                    'image' => 'picture:storefront',
                                    'alt' => 'atrium-theme::sections.cta-picture.alt',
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
                                'settings' => ['html' => 'atrium-theme::sections.cta-picture.text'],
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
        files: ['picture:storefront' => __DIR__.'/pictures/storefront.svg'],
    ),
    'cta-two-ways' => new SectionTemplate(
        category: 'cta',
        name: 'atrium-theme::sections.cta-two-ways.name',
        picture: __DIR__.'/previews/cta-two-ways.svg',
        description: 'atrium-theme::sections.cta-two-ways.description',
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
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.cta-two-ways.people'],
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
                        'settings' => ['span' => 6],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.cta-two-ways.companies'],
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
                ],
            ],
        ],
    ),
];

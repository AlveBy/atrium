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
    'hero-left' => new SectionTemplate(
        category: 'hero',
        name: 'atrium-theme::sections.hero-left.name',
        picture: __DIR__.'/previews/hero-left.svg',
        description: 'atrium-theme::sections.hero-left.description',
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
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:workshop',
                                    'alt' => 'atrium-theme::sections.hero-left.alt',
                                ],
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
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.hero-left.text'],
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
        files: ['picture:workshop' => __DIR__.'/pictures/workshop.svg'],
    ),
    'hero-benefits' => new SectionTemplate(
        category: 'hero',
        name: 'atrium-theme::sections.hero-benefits.name',
        picture: __DIR__.'/previews/hero-benefits.svg',
        description: 'atrium-theme::sections.hero-benefits.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.hero-benefits.text'],
                            ],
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
                    [
                        'settings' => ['span' => 5],
                        'screens' => [
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:storefront',
                                    'alt' => 'atrium-theme::sections.hero-benefits.alt',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: ['picture:storefront' => __DIR__.'/pictures/storefront.svg'],
    ),
    'hero-event' => new SectionTemplate(
        category: 'hero',
        name: 'atrium-theme::sections.hero-event.name',
        picture: __DIR__.'/previews/hero-event.svg',
        description: 'atrium-theme::sections.hero-event.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.hero-event.text'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.sign_up',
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
    'hero-offer' => new SectionTemplate(
        category: 'hero',
        name: 'atrium-theme::sections.hero-offer.name',
        picture: __DIR__.'/previews/hero-offer.svg',
        description: 'atrium-theme::sections.hero-offer.description',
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
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.hero-offer.text'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.choose',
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
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:price-tag',
                                    'alt' => 'atrium-theme::sections.hero-offer.alt',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: ['picture:price-tag' => __DIR__.'/pictures/price-tag.svg'],
    ),
    'hero-trio' => new SectionTemplate(
        category: 'hero',
        name: 'atrium-theme::sections.hero-trio.name',
        picture: __DIR__.'/previews/hero-trio.svg',
        description: 'atrium-theme::sections.hero-trio.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.hero-trio.text'],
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
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 4],
                            'phone' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:service-1',
                                    'alt' => 'atrium-theme::sections.common.service_alt',
                                ],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 4],
                            'phone' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:service-2',
                                    'alt' => 'atrium-theme::sections.common.service_alt',
                                ],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 4],
                            'phone' => ['span' => 4],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:service-3',
                                    'alt' => 'atrium-theme::sections.common.service_alt',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: [
            'picture:service-1' => __DIR__.'/pictures/service-1.svg',
            'picture:service-2' => __DIR__.'/pictures/service-2.svg',
            'picture:service-3' => __DIR__.'/pictures/service-3.svg',
        ],
    ),
];

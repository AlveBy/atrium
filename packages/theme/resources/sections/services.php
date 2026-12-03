<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Services" (docs/site-builder.md, "Ready sections").
return [
    'services-three' => new SectionTemplate(
        category: 'services',
        name: 'atrium-theme::sections.services-three.name',
        picture: __DIR__.'/previews/services-three.svg',
        description: 'atrium-theme::sections.services-three.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.services-three.heading'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => ['image' => 'picture:icon-tools'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.service_1'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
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
                                'settings' => ['html' => 'atrium-theme::sections.common.service_2'],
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
                                'type' => 'picture',
                                'settings' => ['image' => 'picture:icon-chart'],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.service_3'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: [
            'picture:icon-tools' => __DIR__.'/pictures/icon-tools.svg',
            'picture:icon-chat' => __DIR__.'/pictures/icon-chat.svg',
            'picture:icon-chart' => __DIR__.'/pictures/icon-chart.svg',
        ],
    ),
    'services-list' => new SectionTemplate(
        category: 'services',
        name: 'atrium-theme::sections.services-list.name',
        picture: __DIR__.'/previews/services-list.svg',
        description: 'atrium-theme::sections.services-list.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.services-list.heading'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.contact',
                                    'link' => ['type' => 'url', 'url' => 'mailto:hello@example.com'],
                                    'style' => 'secondary',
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
                                'settings' => ['html' => 'atrium-theme::sections.services-list.list'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'services-cards' => new SectionTemplate(
        category: 'services',
        name: 'atrium-theme::sections.services-cards.name',
        picture: __DIR__.'/previews/services-cards.svg',
        description: 'atrium-theme::sections.services-cards.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.services-cards.heading'],
                            ],
                        ],
                    ],
                    [
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:service-1',
                                    'alt' => 'atrium-theme::sections.common.service_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.service_1'],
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
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:service-2',
                                    'alt' => 'atrium-theme::sections.common.service_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.service_2'],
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
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 6],
                        ],
                        'blocks' => [
                            [
                                'type' => 'picture',
                                'settings' => [
                                    'image' => 'picture:service-3',
                                    'alt' => 'atrium-theme::sections.common.service_alt',
                                ],
                            ],
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.common.service_3'],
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
        files: [
            'picture:service-1' => __DIR__.'/pictures/service-1.svg',
            'picture:service-2' => __DIR__.'/pictures/service-2.svg',
            'picture:service-3' => __DIR__.'/pictures/service-3.svg',
        ],
    ),
    'services-prices' => new SectionTemplate(
        category: 'services',
        name: 'atrium-theme::sections.services-prices.name',
        picture: __DIR__.'/previews/services-prices.svg',
        description: 'atrium-theme::sections.services-prices.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.services-prices.heading'],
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
                                'settings' => ['html' => 'atrium-theme::sections.services-prices.service_1'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.choose',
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
                                'settings' => ['html' => 'atrium-theme::sections.services-prices.service_2'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.choose',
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
                                'settings' => ['html' => 'atrium-theme::sections.services-prices.service_3'],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.choose',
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
    'services-columns' => new SectionTemplate(
        category: 'services',
        name: 'atrium-theme::sections.services-columns.name',
        picture: __DIR__.'/previews/services-columns.svg',
        description: 'atrium-theme::sections.services-columns.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.services-columns.heading'],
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
                                'settings' => ['html' => 'atrium-theme::sections.services-columns.list_1'],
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
                                'settings' => ['html' => 'atrium-theme::sections.services-columns.list_2'],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'services-rows' => new SectionTemplate(
        category: 'services',
        name: 'atrium-theme::sections.services-rows.name',
        picture: __DIR__.'/previews/services-rows.svg',
        description: 'atrium-theme::sections.services-rows.description',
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
                                    'image' => 'picture:service-1',
                                    'alt' => 'atrium-theme::sections.common.service_alt',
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
                                'settings' => ['html' => 'atrium-theme::sections.services-rows.service_1'],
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
            [
                'settings' => ['width' => 'default', 'tone' => 'plain'],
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
                                'settings' => ['html' => 'atrium-theme::sections.services-rows.service_2'],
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
                                    'image' => 'picture:service-2',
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
        ],
    ),
];

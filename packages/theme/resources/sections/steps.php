<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Steps of work" (docs/site-builder.md, "Ready sections").
return [
    'steps-row' => new SectionTemplate(
        category: 'steps',
        name: 'atrium-theme::sections.steps-row.name',
        picture: __DIR__.'/previews/steps-row.svg',
        description: 'atrium-theme::sections.steps-row.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_steps'],
                            ],
                            [
                                'type' => 'steps',
                                'settings' => [
                                    'layout' => 'row',
                                    'step1_title' => 'atrium-theme::sections.common.step_1_title',
                                    'step1_text' => 'atrium-theme::sections.common.step_1_text',
                                    'step2_title' => 'atrium-theme::sections.common.step_2_title',
                                    'step2_text' => 'atrium-theme::sections.common.step_2_text',
                                    'step3_title' => 'atrium-theme::sections.common.step_3_title',
                                    'step3_text' => 'atrium-theme::sections.common.step_3_text',
                                    'step4_title' => 'atrium-theme::sections.common.step_4_title',
                                    'step4_text' => 'atrium-theme::sections.common.step_4_text',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'steps-timeline' => new SectionTemplate(
        category: 'steps',
        name: 'atrium-theme::sections.steps-timeline.name',
        picture: __DIR__.'/previews/steps-timeline.svg',
        description: 'atrium-theme::sections.steps-timeline.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_steps'],
                            ],
                            [
                                'type' => 'steps',
                                'settings' => [
                                    'layout' => 'column',
                                    'step1_title' => 'atrium-theme::sections.common.step_1_title',
                                    'step1_text' => 'atrium-theme::sections.common.step_1_text',
                                    'step2_title' => 'atrium-theme::sections.common.step_2_title',
                                    'step2_text' => 'atrium-theme::sections.common.step_2_text',
                                    'step3_title' => 'atrium-theme::sections.common.step_3_title',
                                    'step3_text' => 'atrium-theme::sections.common.step_3_text',
                                    'step4_title' => 'atrium-theme::sections.common.step_4_title',
                                    'step4_text' => 'atrium-theme::sections.common.step_4_text',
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
                                    'image' => 'picture:checklist',
                                    'alt' => 'atrium-theme::sections.steps-timeline.alt',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        files: ['picture:checklist' => __DIR__.'/pictures/checklist.svg'],
    ),
    'steps-action' => new SectionTemplate(
        category: 'steps',
        name: 'atrium-theme::sections.steps-action.name',
        picture: __DIR__.'/previews/steps-action.svg',
        description: 'atrium-theme::sections.steps-action.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.steps-action.heading'],
                            ],
                            [
                                'type' => 'steps',
                                'settings' => [
                                    'layout' => 'row',
                                    'step1_title' => 'atrium-theme::sections.common.step_1_title',
                                    'step1_text' => 'atrium-theme::sections.common.step_1_text',
                                    'step2_title' => 'atrium-theme::sections.common.step_2_title',
                                    'step2_text' => 'atrium-theme::sections.common.step_2_text',
                                    'step3_title' => 'atrium-theme::sections.common.step_3_title',
                                    'step3_text' => 'atrium-theme::sections.common.step_3_text',
                                ],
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
    'steps-split' => new SectionTemplate(
        category: 'steps',
        name: 'atrium-theme::sections.steps-split.name',
        picture: __DIR__.'/previews/steps-split.svg',
        description: 'atrium-theme::sections.steps-split.description',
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
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.steps-split.heading'],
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
                        'settings' => ['span' => 7],
                        'screens' => [
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'steps',
                                'settings' => [
                                    'layout' => 'column',
                                    'step1_title' => 'atrium-theme::sections.common.step_1_title',
                                    'step1_text' => 'atrium-theme::sections.common.step_1_text',
                                    'step2_title' => 'atrium-theme::sections.common.step_2_title',
                                    'step2_text' => 'atrium-theme::sections.common.step_2_text',
                                    'step3_title' => 'atrium-theme::sections.common.step_3_title',
                                    'step3_text' => 'atrium-theme::sections.common.step_3_text',
                                    'step4_title' => 'atrium-theme::sections.common.step_4_title',
                                    'step4_text' => 'atrium-theme::sections.common.step_4_text',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'steps-detailed' => new SectionTemplate(
        category: 'steps',
        name: 'atrium-theme::sections.steps-detailed.name',
        picture: __DIR__.'/previews/steps-detailed.svg',
        description: 'atrium-theme::sections.steps-detailed.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.steps-detailed.heading'],
                            ],
                            [
                                'type' => 'steps',
                                'settings' => [
                                    'layout' => 'column',
                                    'step1_title' => 'atrium-theme::sections.common.step_1_title',
                                    'step1_text' => 'atrium-theme::sections.common.step_1_text',
                                    'step2_title' => 'atrium-theme::sections.common.step_2_title',
                                    'step2_text' => 'atrium-theme::sections.common.step_2_text',
                                    'step3_title' => 'atrium-theme::sections.common.step_3_title',
                                    'step3_text' => 'atrium-theme::sections.common.step_3_text',
                                    'step4_title' => 'atrium-theme::sections.common.step_5_title',
                                    'step4_text' => 'atrium-theme::sections.common.step_5_text',
                                    'step5_title' => 'atrium-theme::sections.common.step_4_title',
                                    'step5_text' => 'atrium-theme::sections.common.step_4_text',
                                ],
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
];

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\SectionTemplate;

// Ready sections of the category "Questions" (docs/site-builder.md, "Ready sections").
return [
    'faq-single' => new SectionTemplate(
        category: 'faq',
        name: 'atrium-theme::sections.faq-single.name',
        picture: __DIR__.'/previews/faq-single.svg',
        description: 'atrium-theme::sections.faq-single.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_faq'],
                            ],
                            [
                                'type' => 'faq',
                                'settings' => [
                                    'open' => false,
                                    'item1_question' => 'atrium-theme::sections.common.question_1',
                                    'item1_answer' => 'atrium-theme::sections.common.answer_1',
                                    'item2_question' => 'atrium-theme::sections.common.question_2',
                                    'item2_answer' => 'atrium-theme::sections.common.answer_2',
                                    'item3_question' => 'atrium-theme::sections.common.question_3',
                                    'item3_answer' => 'atrium-theme::sections.common.answer_3',
                                    'item4_question' => 'atrium-theme::sections.common.question_4',
                                    'item4_answer' => 'atrium-theme::sections.common.answer_4',
                                    'item5_question' => 'atrium-theme::sections.common.question_5',
                                    'item5_answer' => 'atrium-theme::sections.common.answer_5',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'faq-split' => new SectionTemplate(
        category: 'faq',
        name: 'atrium-theme::sections.faq-split.name',
        picture: __DIR__.'/previews/faq-split.svg',
        description: 'atrium-theme::sections.faq-split.description',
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
                        'settings' => ['span' => 4],
                        'screens' => [
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'text',
                                'settings' => ['html' => 'atrium-theme::sections.faq-split.heading'],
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
                        'settings' => ['span' => 8],
                        'screens' => [
                            'tablet' => ['span' => 12],
                        ],
                        'blocks' => [
                            [
                                'type' => 'faq',
                                'settings' => [
                                    'open' => true,
                                    'item1_question' => 'atrium-theme::sections.common.question_1',
                                    'item1_answer' => 'atrium-theme::sections.common.answer_1',
                                    'item2_question' => 'atrium-theme::sections.common.question_2',
                                    'item2_answer' => 'atrium-theme::sections.common.answer_2',
                                    'item3_question' => 'atrium-theme::sections.common.question_3',
                                    'item3_answer' => 'atrium-theme::sections.common.answer_3',
                                    'item4_question' => 'atrium-theme::sections.common.question_4',
                                    'item4_answer' => 'atrium-theme::sections.common.answer_4',
                                    'item5_question' => 'atrium-theme::sections.common.question_5',
                                    'item5_answer' => 'atrium-theme::sections.common.answer_5',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
    'faq-tinted' => new SectionTemplate(
        category: 'faq',
        name: 'atrium-theme::sections.faq-tinted.name',
        picture: __DIR__.'/previews/faq-tinted.svg',
        description: 'atrium-theme::sections.faq-tinted.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_faq'],
                            ],
                            [
                                'type' => 'faq',
                                'settings' => [
                                    'open' => true,
                                    'item1_question' => 'atrium-theme::sections.common.question_1',
                                    'item1_answer' => 'atrium-theme::sections.common.answer_1',
                                    'item2_question' => 'atrium-theme::sections.common.question_2',
                                    'item2_answer' => 'atrium-theme::sections.common.answer_2',
                                    'item3_question' => 'atrium-theme::sections.common.question_3',
                                    'item3_answer' => 'atrium-theme::sections.common.answer_3',
                                    'item4_question' => 'atrium-theme::sections.common.question_4',
                                    'item4_answer' => 'atrium-theme::sections.common.answer_4',
                                ],
                            ],
                            [
                                'type' => 'button',
                                'settings' => [
                                    'label' => 'atrium-theme::sections.common.write',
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
    'faq-columns' => new SectionTemplate(
        category: 'faq',
        name: 'atrium-theme::sections.faq-columns.name',
        picture: __DIR__.'/previews/faq-columns.svg',
        description: 'atrium-theme::sections.faq-columns.description',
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
                                'settings' => ['html' => 'atrium-theme::sections.common.heading_faq'],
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
                                'type' => 'faq',
                                'settings' => [
                                    'open' => false,
                                    'item1_question' => 'atrium-theme::sections.common.question_1',
                                    'item1_answer' => 'atrium-theme::sections.common.answer_1',
                                    'item2_question' => 'atrium-theme::sections.common.question_2',
                                    'item2_answer' => 'atrium-theme::sections.common.answer_2',
                                    'item3_question' => 'atrium-theme::sections.common.question_3',
                                    'item3_answer' => 'atrium-theme::sections.common.answer_3',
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
                                'type' => 'faq',
                                'settings' => [
                                    'open' => false,
                                    'item1_question' => 'atrium-theme::sections.common.question_4',
                                    'item1_answer' => 'atrium-theme::sections.common.answer_4',
                                    'item2_question' => 'atrium-theme::sections.common.question_5',
                                    'item2_answer' => 'atrium-theme::sections.common.answer_5',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ),
];

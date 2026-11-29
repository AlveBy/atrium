<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use Atrium\Admin\Builder\LandingTemplate;

// Collecting requests: the offer beside a form, and what happens after it is sent. The form
// is chosen on the page: the template cannot know which forms a site has.
return new LandingTemplate(
    name: 'atrium-theme::landing.lead.name',
    picture: __DIR__.'/previews/lead.svg',
    sections: [
        [
            'settings' => ['width' => 'default', 'tone' => 'plain'],
            'screens' => [
                'desktop' => ['padding' => 'large'],
                'tablet' => ['padding' => 'medium'],
                'phone' => ['padding' => 'small'],
            ],
            'columns' => [
                [
                    'settings' => ['span' => 7],
                    'screens' => [
                        'tablet' => ['span' => 6],
                        'phone' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.lead.offer'],
                        ],
                        [
                            'type' => 'picture',
                            'settings' => ['image' => 'picture:lead', 'alt' => 'atrium-theme::landing.lead.offer_alt'],
                            'screens' => [
                                'phone' => ['visibility' => 'hidden'],
                            ],
                        ],
                    ],
                ],
                [
                    'settings' => ['span' => 5],
                    'screens' => [
                        'tablet' => ['span' => 6],
                        'phone' => ['span' => 12],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.lead.form_title'],
                        ],
                        [
                            'type' => 'form',
                            'settings' => [],
                        ],
                    ],
                ],
            ],
        ],
        [
            'settings' => ['width' => 'default', 'tone' => 'tinted'],
            'columns' => [
                [
                    'settings' => ['span' => 4],
                    'screens' => [
                        'tablet' => ['span' => 6],
                    ],
                    'blocks' => [
                        [
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.lead.step_1'],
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
                            'type' => 'text',
                            'settings' => ['html' => 'atrium-theme::landing.lead.step_2'],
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
                            'settings' => ['html' => 'atrium-theme::landing.lead.step_3'],
                        ],
                    ],
                ],
            ],
        ],
    ],
    description: 'atrium-theme::landing.lead.description',
    files: [
        'picture:lead' => __DIR__.'/pictures/lead.svg',
    ],
);

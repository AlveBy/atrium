<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/**
 * What the company charges, in US dollars at US prices: `fees` are written
 * as prices in the texts, `rates` (a square metre of each kind of work) are
 * the plain numbers the cost calculator multiplies.
 */
return [
    'fees' => [
        ':fee_design' => 4500,
        ':fee_survey' => 600,
    ],
    'rates' => [
        ':rate_light' => 250,
        ':rate_full' => 900,
        ':rate_new' => 2400,
    ],
];

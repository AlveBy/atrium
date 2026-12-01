<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Choices;

/**
 * One thing a list or radio buttons offer. In a dependent list it is offered
 * under one value of the list it depends on; one offered under several comes
 * once for each.
 */
final readonly class Choice
{
    public function __construct(
        public string $value,
        public string $label,
        public ?string $parent = null,
    ) {}
}

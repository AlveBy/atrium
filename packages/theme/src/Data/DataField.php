<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

/**
 * A field of a data source. Only what a source lists here can be shown,
 * filtered or sorted by: a name from a request or a block's settings is
 * looked up among them and never reaches the database as it is.
 */
final class DataField
{
    public function __construct(
        public readonly string $name,
        public readonly string $label,
        public readonly Kind $kind,
        public readonly bool $filterable = false,
        public readonly bool $sortable = false,
        public readonly bool $shown = true,
    ) {}
}

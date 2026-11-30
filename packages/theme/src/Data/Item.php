<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

use Illuminate\Support\Carbon;
use Illuminate\Support\HtmlString;

/**
 * A record as a card of a data block shows it.
 */
final class Item
{
    /**
     * @param  array<int,array{label:string,value:string}>  $lines  the chosen fields that are filled in
     */
    public function __construct(
        public readonly string $title,
        public readonly ?string $url = null,
        public readonly ?string $image = null,
        public readonly ?Carbon $date = null,
        public readonly ?HtmlString $text = null,
        public readonly array $lines = [],
    ) {}
}

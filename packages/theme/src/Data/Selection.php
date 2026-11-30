<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

/**
 * One page of the records of a source: what they have to match, their order
 * and what of each is wanted.
 */
final class Selection
{
    /** The order the module itself shows its records in. */
    public const MODULE_ORDER = '@module';

    public const BY_TITLE = '@title';

    /** The parts of a card besides the title and the fields. */
    public const PICTURE = '@picture';

    public const DATE = '@date';

    public const TEXT = '@text';

    /**
     * @param  array<int,Condition>  $conditions  all of them have to hold
     * @param  string  $sort  MODULE_ORDER, BY_TITLE or the name of a sortable field; anything else is the module's order
     * @param  array<int,string>  $show  PICTURE, DATE, TEXT and names of fields; nothing else of a record is worked out
     */
    public function __construct(
        public readonly array $conditions = [],
        public readonly string $sort = self::MODULE_ORDER,
        public readonly bool $descending = false,
        public readonly int $perPage = 12,
        public readonly int $page = 1,
        public readonly string $pageName = 'page',
        public readonly array $show = [],
    ) {}
}

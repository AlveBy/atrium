<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

use Atrium\Admin\Maps\Pin;

/**
 * A source whose records may have a point on a map: the map block offers it,
 * and puts all of its places on one map.
 */
interface HasPlaces extends Source
{
    /** Whether its records have somewhere to keep a point. */
    public function hasPlaces(): bool;

    /**
     * The places of the records a visitor may see, in the source's order, no
     * more than $limit records of them.
     *
     * @return array<int,Pin>
     */
    public function places(int $limit): array;
}

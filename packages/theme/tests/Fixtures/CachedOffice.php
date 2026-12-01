<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Fixtures;

use Atrium\Admin\Cache\CachesRecords;
use Atrium\Admin\Contracts\Cacheable;

/** The same offices, kept in the record cache. */
final class CachedOffice extends Office implements Cacheable
{
    use CachesRecords;
}

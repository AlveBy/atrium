<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests;

/**
 * A project with the modules of the company website.
 */
abstract class CompanyTestCase extends TestCase
{
    use CompanyModules;
}

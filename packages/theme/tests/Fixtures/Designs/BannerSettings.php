<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Fixtures\Designs;

use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Modules\ModuleSettings;

/**
 * Settings all sites share.
 */
final class BannerSettings extends ModuleSettings
{
    public function fields(): array
    {
        return [TextField::make('banner')->label('Banner')];
    }
}

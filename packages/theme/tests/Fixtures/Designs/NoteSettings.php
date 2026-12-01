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
 * Settings every site has of its own.
 */
final class NoteSettings extends ModuleSettings
{
    public bool $perSite = true;

    public function fields(): array
    {
        return [
            TextField::make('motto')->label('Motto'),
            TextField::make('author')->label('Author')->default('Nobody'),
        ];
    }
}

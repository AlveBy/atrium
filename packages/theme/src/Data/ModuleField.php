<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

use Atrium\Admin\Fields\Field;
use Closure;
use Illuminate\Database\Eloquent\Model;

/**
 * A field of a module's data source: what the source offers, the field of the
 * module's form it is made of and, for a field another package added (custom
 * fields), how to read a record's value.
 */
final class ModuleField
{
    /**
     * @param  Closure(Model): mixed|null  $value  null: the module's own field, its column or relation
     */
    public function __construct(
        public readonly DataField $data,
        public readonly Field $form,
        public readonly ?Closure $value = null,
    ) {}
}

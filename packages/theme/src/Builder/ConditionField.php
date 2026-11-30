<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder;

use Atrium\Admin\Fields\FieldContext;
use Atrium\Admin\Fields\TextareaField;
use Closure;

/**
 * The field a block's condition is written in: a text that is saved only when
 * it reads as a formula over the page, saying where it does not.
 */
final class ConditionField extends TextareaField
{
    public function getValidationRules(?FieldContext $context = null): array
    {
        $rules = parent::getValidationRules($context);
        $rules[] = function (string $attribute, mixed $value, Closure $fail) use ($context): void {
            // Anything else is refused by the rules of a text.
            if (! is_string($value)) {
                return;
            }

            foreach (app(Visibility::class)->problems($value, $context?->record) as $problem) {
                $fail(__('atrium-theme::builder.condition.problem', ['label' => $this->getLabel(), 'message' => $problem->message()]));
            }
        };

        return $rules;
    }
}

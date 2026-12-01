<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Fields;

use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\FieldContext;
use Atrium\Forms\Rules\TargetRule;
use Atrium\Forms\Targets\Modules;

/**
 * The module a form writes into, and for each of the module's fields the form
 * field that fills it: `{"module": "requests", "fields": {"title": "name"}}`,
 * null for a form that only keeps its submissions. The component comes with
 * the admin.
 */
final class FormTargetField extends Field
{
    public function getType(): string
    {
        return 'formTarget';
    }

    /**
     * @return array<int,mixed>
     */
    public function getValidationRules(?FieldContext $context = null): array
    {
        return [...$this->baseValidationRules($context), 'array', new TargetRule($context?->record)];
    }

    /**
     * @return array<string,mixed>
     */
    protected function getFieldProps(): array
    {
        $modules = app(Modules::class);
        $targets = [];

        foreach ($modules->targets() as $key => $model) {
            $needed = $modules->needed($model);
            $fields = [];

            foreach ($modules->fillable($model) as $name => $field) {
                $fields[] = [
                    'name' => $name,
                    'label' => $field->getLabel() ?: $name,
                    'needed' => isset($needed[$name]),
                    'types' => Modules::ACCEPTS[$field->getType()],
                ];
            }

            $targets[$key] = ['label' => $model::getAdminLabel(), 'fields' => $fields];
        }

        $texts = [];

        foreach (['none', 'module_field', 'form_field', 'not_filled', 'needed', 'note'] as $text) {
            $texts[$text] = __("atrium-forms::forms.target.{$text}");
        }

        return ['modules' => (object) $targets, 'texts' => $texts];
    }
}

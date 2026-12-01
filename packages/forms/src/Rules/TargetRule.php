<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Rules;

use Atrium\Admin\Auth\Permissions;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Forms\Choices\Choices;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Atrium\Forms\Targets\Modules;
use Atrium\Forms\Targets\Target;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;

/**
 * The module a form writes into: one the administrator may create records of,
 * each of its fields filled by a form field that can fill it, and every field
 * a record cannot do without filled by a required one.
 */
final class TargetRule implements DataAwareRule, ValidationRule
{
    /** @var array<string,mixed> */
    private array $data = [];

    public function __construct(private readonly ?Model $record = null) {}

    /**
     * @param  array<string,mixed>  $data
     */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $target = Target::from($value);

        if ($target === null) {
            return;
        }

        $modules = app(Modules::class);
        $model = $modules->targets()[$target->module] ?? null;

        if ($model === null) {
            $fail(__('atrium-forms::forms.validation.module_unavailable', ['module' => $target->module]));

            return;
        }

        // Writing into a module through a form takes the right to write into it.
        if (app(Permissions::class)->currentMay($target->module, Permissions::CREATE) === false) {
            $fail(__('atrium-forms::forms.validation.module_forbidden', ['module' => $model::getAdminLabel()]));

            return;
        }

        $items = $this->items();
        $fillable = $modules->fillable($model);

        foreach ($target->fields as $name => $code) {
            $field = $fillable[$name] ?? null;

            if ($field === null) {
                $fail(__('atrium-forms::forms.validation.field_not_fillable', ['field' => $name]));

                continue;
            }

            $problem = $this->mismatch($modules, $field, $items[$code] ?? null, $code);

            if ($problem !== null) {
                $fail($problem);
            }
        }

        foreach ($modules->needed($model) as $name => $field) {
            $label = $field->getLabel() ?: $name;
            $item = $items[$target->fields[$name] ?? ''] ?? null;

            if (! isset($fillable[$name])) {
                $fail(__('atrium-forms::forms.validation.needed_unfillable', ['field' => $label]));
            } elseif ($item === null) {
                $fail(__('atrium-forms::forms.validation.needed_missing', ['field' => $label]));
            } elseif (empty($item['required'])) {
                $fail(__('atrium-forms::forms.validation.needed_optional', ['field' => $label, 'code' => $target->fields[$name]]));
            }
        }
    }

    /**
     * The form's fields as this save leaves them, by code.
     *
     * @return array<string,array<string,mixed>>
     */
    private function items(): array
    {
        $builder = $this->data['builder'] ?? ($this->record instanceof Form ? $this->record->builder : []);
        $items = [];

        foreach (is_array($builder) ? $builder : [] as $item) {
            if (is_array($item) && is_string($item['name'] ?? null)) {
                $items[$item['name']] = $item;
            }
        }

        return $items;
    }

    /**
     * Why the form field cannot fill the module field, or null.
     *
     * @param  array<string,mixed>|null  $item
     */
    private function mismatch(Modules $modules, Field $field, ?array $item, string $code): ?string
    {
        $label = $field->getLabel() ?: $field->getName();
        $names = ['field' => $label, 'code' => $code];

        if ($item === null) {
            return __('atrium-forms::forms.validation.form_field_missing', $names);
        }

        if (! in_array($item['type'] ?? null, Modules::ACCEPTS[$field->getType()], true)) {
            return __('atrium-forms::forms.validation.type_mismatch', $names);
        }

        if (! in_array($item['type'], FormField::CHOICE_TYPES, true)) {
            return null;
        }

        $source = ($item['source'] ?? null) ?: null;

        return match ($field->getType()) {
            'text', 'textarea' => null,
            'select', 'multiSelect' => match ($source) {
                Choices::TARGET => null,
                null => $this->unknownOption($field, $item, $names),
                default => __('atrium-forms::forms.validation.needs_field_options', $names),
            },
            'number' => $source === null ? null : __('atrium-forms::forms.validation.type_mismatch', $names),
            default => $this->wrongRecords($modules, (string) $modules->related($field), $source, $names),
        };
    }

    /**
     * A relation is filled by a list of the related module's records.
     *
     * @param  array{field:string,code:string}  $names
     */
    private function wrongRecords(Modules $modules, string $related, mixed $source, array $names): ?string
    {
        return $source === $related
            ? null
            : __('atrium-forms::forms.validation.needs_records', [...$names, 'module' => $modules->all()[$related]::getAdminLabel()]);
    }

    /**
     * A typed choice the module field does not take, in any language.
     *
     * @param  array<string,mixed>  $item
     * @param  array{field:string,code:string}  $names
     */
    private function unknownOption(Field $field, array $item, array $names): ?string
    {
        $values = array_map(strval(...), array_column($field instanceof SelectField ? $field->getOptions() : [], 'value'));
        $dependent = ! empty($item['depends_on']);

        foreach (app(ContentLanguages::class)->codes() as $language) {
            $text = $item['options'][$language] ?? null;

            foreach (Choices::lines(is_string($text) ? $text : '', $dependent) as [$option]) {
                if ($values !== [] && ! in_array($option, $values, true)) {
                    return __('atrium-forms::forms.validation.unknown_option', [...$names, 'option' => $option]);
                }
            }
        }

        return null;
    }
}

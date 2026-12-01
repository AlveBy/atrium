<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Rules;

use Atrium\Admin\Auth\Permissions;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Forms\Choices\Choices;
use Atrium\Forms\Models\FormField;
use Atrium\Forms\Targets\Modules;
use Atrium\Forms\Targets\Target;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Where the lists of a form take their choices from, and which list each one
 * depends on: a list above it, with every typed choice under one of its
 * values.
 */
final class ChoicesRule implements DataAwareRule, ValidationRule
{
    /** @var array<string,mixed> */
    private array $data = [];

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
        $default = app(ContentLanguages::class)->default();
        $above = [];

        foreach (is_array($value) ? $value : [] as $item) {
            if (! is_array($item) || ! in_array($item['type'] ?? null, FormField::CHOICE_TYPES, true) || ! is_string($item['name'] ?? null)) {
                continue;
            }

            $problem = $this->problem($item, $above);

            if ($problem !== null) {
                $label = $item['label'][$default] ?? null;

                $fail(__('atrium::fields.form_builder.item_error', [
                    'item' => is_string($label) && trim($label) !== '' ? trim($label) : $item['name'],
                    'message' => $problem,
                ]));

                return;
            }

            $above[$item['name']] = $item;
        }
    }

    /**
     * @param  array<string,mixed>  $item
     * @param  array<string,array<string,mixed>>  $above  the lists before this one, by code
     */
    private function problem(array $item, array $above): ?string
    {
        $dependsOn = ($item['depends_on'] ?? null) ?: null;
        $source = ($item['source'] ?? null) ?: null;

        if ($dependsOn !== null && (! is_string($dependsOn) || ! isset($above[$dependsOn]))) {
            return __('atrium-forms::forms.validation.depends_above');
        }

        if ($source === Choices::TARGET) {
            return $dependsOn === null ? $this->targetProblem((string) $item['name']) : __('atrium-forms::forms.validation.target_dependent');
        }

        if ($source !== null) {
            return $this->recordsProblem(is_string($source) ? $source : '', $dependsOn === null ? null : ($item['source_filter'] ?? null), $dependsOn !== null);
        }

        return $dependsOn === null ? null : $this->headingProblem($item, $above[$dependsOn]);
    }

    /**
     * The choices of the module field a list fills: there has to be one.
     */
    private function targetProblem(string $code): ?string
    {
        // A save that leaves the target as it is says nothing about it.
        if (! array_key_exists('target', $this->data)) {
            return null;
        }

        $target = Target::from($this->data['target']);
        $modules = app(Modules::class);
        $model = $target === null ? null : ($modules->all()[$target->module] ?? null);

        if ($target !== null && $model !== null) {
            $fields = $modules->fillable($model);

            foreach ($target->filledBy($code) as $name) {
                if (($fields[$name] ?? null) instanceof SelectField) {
                    return null;
                }
            }
        }

        return __('atrium-forms::forms.validation.no_target_options');
    }

    private function recordsProblem(string $source, mixed $filter, bool $dependent): ?string
    {
        $model = app(Modules::class)->all()[$source] ?? null;

        if ($model === null) {
            return __('atrium-forms::forms.validation.module_unavailable', ['module' => $source]);
        }

        // The records' names are shown to every visitor.
        if (app(Permissions::class)->currentMay($source, Permissions::VIEW) === false) {
            return __('atrium-forms::forms.validation.records_forbidden', ['module' => $model::getAdminLabel()]);
        }

        if ($dependent && (! is_string($filter) || ! isset(app(Choices::class)->filters($model)[$filter]))) {
            return __('atrium-forms::forms.validation.filter_needed');
        }

        return null;
    }

    /**
     * Every typed choice of a dependent list stands under a heading, and a
     * heading under typed choices names one of them, in each language.
     *
     * @param  array<string,mixed>  $item
     * @param  array<string,mixed>  $parent
     */
    private function headingProblem(array $item, array $parent): ?string
    {
        $languages = app(ContentLanguages::class);

        foreach ($languages->codes() as $language) {
            $text = $item['options'][$language] ?? null;

            if (! is_string($text)) {
                continue;
            }

            $known = null;

            if (empty($parent['source'])) {
                $above = $parent['options'][$language] ?? null;
                $above = is_string($above) && trim($above) !== '' ? $above : (string) ($parent['options'][$languages->default()] ?? '');
                $known = array_column(Choices::lines($above, ! empty($parent['depends_on'])), 0);
            }

            foreach (Choices::lines($text, true) as [$option, $heading]) {
                if ($heading === null) {
                    return __('atrium-forms::forms.validation.heading_missing', ['option' => $option]);
                }

                if ($known !== null && ! in_array($heading, $known, true)) {
                    return __('atrium-forms::forms.validation.heading_unknown', ['heading' => $heading]);
                }
            }
        }

        return null;
    }
}

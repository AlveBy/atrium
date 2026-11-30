<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

use Atrium\Admin\Fields\BelongsToField;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Fields\TreeSelectField;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Http\Controllers\AdminController;
use Atrium\Admin\Support\PublicUrl;
use Atrium\Theme\Pages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * What a module offers to the data blocks, worked out from its admin form,
 * the fields other packages added to it included. A field is filtered and
 * sorted by only when the database can do it: a column of its own (not a
 * translated one), a relation, or whatever the package that added it says.
 */
final class ModuleFields
{
    /**
     * Shown in their own places on a card, or not meant for visitors.
     */
    private const HIDDEN = [
        'name', 'code', 'active', 'active_to', 'sort', 'site_id', 'preview_picture', 'detail_picture', 'picture',
        'preview_text', 'detail_text', 'description', 'created_at', 'updated_at', 'created_by', 'updated_by', 'parent_id', 'template',
        'publish_at', 'unpublish_at',
    ];

    public function __construct(
        private readonly Pages $pages,
        private readonly Hooks $hooks,
    ) {}

    /**
     * @param  class-string<Model>  $class
     * @return array<string,ModuleField> by name, in the form's order
     */
    public function of(string $class): array
    {
        $added = $this->hooks->apply(Sources::FIELDS, [], $class);
        $model = new $class;
        $fields = [];

        foreach (AdminController::fieldsOf($class) as $form) {
            $name = $form->getName();
            $kind = $this->kind($form);

            if ($kind === null || in_array($name, self::HIDDEN, true) || $form->getTab() === 'seo' || str_starts_with($name, 'meta_')) {
                continue;
            }

            $extra = $added[$name] ?? null;
            $data = $extra === null
                ? $this->own($model, $form, $kind)
                : new DataField($name, $form->getLabel(), $kind, $extra['filter'] && $kind !== Kind::Text, $extra['sort'], ! in_array($kind, [Kind::Flag, Kind::Section], true));

            $fields[$name] = new ModuleField($data, $form, $extra['value'] ?? null);
        }

        return $fields;
    }

    /**
     * The options of a choice field as value => label.
     *
     * @return array<array-key,string>
     */
    public static function choices(Field $form): array
    {
        $choices = [];

        foreach ($form instanceof SelectField ? $form->getOptions() : [] as $option) {
            if (isset($option['value']) && is_scalar($option['value'])) {
                $choices[(string) $option['value']] = (string) ($option['label'] ?? $option['value']);
            }
        }

        return $choices;
    }

    /**
     * The model a field chooses records of, when it chooses records.
     *
     * @return class-string<Model>|null
     */
    public static function related(Field $form): ?string
    {
        $class = $form instanceof BelongsToField || $form instanceof TreeSelectField ? $form->getModelClass() : null;

        return is_subclass_of($class, Model::class) ? $class : null;
    }

    private function kind(Field $form): ?Kind
    {
        return match ($form->getType()) {
            'text' => Kind::Text,
            'number' => Kind::Number,
            'date', 'datetime' => Kind::Date,
            'checkbox' => Kind::Flag,
            'select' => Kind::Choice,
            'multiSelect' => Kind::Choices,
            'belongsTo' => Kind::Link,
            'belongsToMany' => Kind::Links,
            'treeSelect' => $form instanceof TreeSelectField && ! $form->isMultiple() ? Kind::Section : null,
            default => null,
        };
    }

    private function own(Model $model, Field $form, Kind $kind): DataField
    {
        $name = $form->getName();
        $column = $form->getColumn();
        $real = isset($this->pages->columns($model)[$column]) && ! $this->pages->isTranslatable($model, $column);

        $filterable = match ($kind) {
            Kind::Text => false,
            Kind::Choice, Kind::Choices => $real && self::choices($form) !== [],
            Kind::Link, Kind::Section => $real && self::related($form) !== null,
            Kind::Links => self::related($form) !== null && method_exists($model, $name) && $model->{$name}() instanceof BelongsToMany,
            Kind::Flag => $real && $form instanceof CheckboxField,
            Kind::Number, Kind::Date => $real,
        };

        // A card has its own place for the date and shows no section: the
        // record's page does not either.
        $shown = ! in_array($kind, [Kind::Flag, Kind::Section], true)
            && ! in_array($name, ['active_from', 'section_id', PublicUrl::ruleFor($model::class)['parent'] ?? null], true);

        return new DataField($name, $form->getLabel(), $kind, $filterable, $real && $kind->isRange(), $shown);
    }
}

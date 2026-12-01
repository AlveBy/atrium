<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Targets;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\BelongsToField;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\DisplayField;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\SlugField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Fields\TreeSelectField;
use Atrium\Admin\History\ActivityLog;
use Atrium\Admin\Http\Controllers\AdminController;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Resources\ResourceRegistry;
use Atrium\Forms\Models\Form;
use Illuminate\Database\Eloquent\Model;

/**
 * The modules a form can write into and take choices from, and what of their
 * admin forms it can fill, the fields other packages added included.
 */
final class Modules
{
    /** A module field's type => the form field types that can fill it. */
    public const ACCEPTS = [
        'text' => ['text', 'email', 'tel', 'textarea', 'number', 'date', 'select', 'radio'],
        'textarea' => ['text', 'email', 'tel', 'textarea', 'number', 'date', 'select', 'radio'],
        'number' => ['number', 'select', 'radio'],
        'date' => ['date'],
        'datetime' => ['date'],
        'checkbox' => ['checkbox'],
        'select' => ['select', 'radio'],
        'multiSelect' => ['select', 'radio'],
        'belongsTo' => ['select', 'radio'],
        'belongsToMany' => ['select', 'radio'],
        'treeSelect' => ['select', 'radio'],
    ];

    /** Decided in the admin, never by a visitor: publication, order, site. */
    private const RESERVED = ['active', 'active_from', 'active_to', 'publish_at', 'unpublish_at', 'sort', 'site_id'];

    public function __construct(private readonly ResourceRegistry $resources) {}

    /**
     * The content modules of the panel, without the sites and the forms.
     *
     * @return array<string,class-string<Model&Administrable>>
     */
    public function all(): array
    {
        return array_filter($this->resources->content(), static fn (string $model): bool => ! in_array($model, [Site::class, Form::class], true));
    }

    /**
     * Those whose records may be created.
     *
     * @return array<string,class-string<Model&Administrable>>
     */
    public function targets(): array
    {
        return array_filter($this->all(), static fn (string $model): bool => ! method_exists($model, 'isCreatableInAdmin') || $model::isCreatableInAdmin());
    }

    /**
     * The fields of the form that creates a record of the module.
     *
     * @param  class-string<Model>  $model
     * @return array<string,Field> by name, in the form's order
     */
    public function fields(string $model): array
    {
        $fields = [];

        foreach (AdminController::fieldsOf($model) as $field) {
            if ($field->shouldShowOnCreate() && ! $field instanceof DisplayField) {
                $fields[$field->getName()] = $field;
            }
        }

        return $fields;
    }

    /**
     * The fields a public form may fill.
     *
     * @param  class-string<Model>  $model
     * @return array<string,Field>
     */
    public function fillable(string $model): array
    {
        $record = new $model;
        $modules = $this->all();

        return array_filter($this->fields($model), function (Field $field) use ($record, $modules): bool {
            $name = $field->getName();

            if (! isset(self::ACCEPTS[$field->getType()])
                || in_array($name, self::RESERVED, true)
                || $field->getTab() === 'seo' || str_starts_with($name, 'meta_')
                || $field->isLocked()
                || ($field instanceof TextField && $field->isPassword())
                || ActivityLog::isSecretName($name, $record)
                || ($field instanceof TreeSelectField && $field->isMultiple())) {
                return false;
            }

            if (! ($field instanceof BelongsToField || $field instanceof TreeSelectField)) {
                return true;
            }

            // A form's list offers a relation's records: those of a module,
            // named by their key.
            $related = $modules[$this->related($field) ?? ''] ?? null;

            return $related !== null && $field->getValueColumn() === (new $related)->getKeyName();
        });
    }

    /**
     * The fields a new record cannot be saved without, and nothing else
     * gives a value to: no default, not a checkbox (off) and not an address
     * (made from the name).
     *
     * @param  class-string<Model>  $model
     * @return array<string,Field>
     */
    public function needed(string $model): array
    {
        return array_filter(
            $this->fields($model),
            static fn (Field $field): bool => $field->isRequired() && $field->getDefault() === null
                && ! $field instanceof CheckboxField && ! $field instanceof SlugField,
        );
    }

    /**
     * The module a relation field chooses records of.
     */
    public function related(Field $field): ?string
    {
        $class = $field instanceof BelongsToField || $field instanceof TreeSelectField ? $field->getModelClass() : null;

        return $class === null ? null : $this->resources->keyOf($class);
    }
}

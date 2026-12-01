<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Choices;

use Atrium\Admin\Cache\RecordCache;
use Atrium\Admin\Fields\BelongsToManyField;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Hooks\Hooks;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Atrium\Forms\Targets\Modules;
use Atrium\Forms\Targets\Target;
use BackedEnum;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * What the lists and radio buttons of a form offer. The choices are typed on
 * the form, taken from the module field the list fills, or are the records a
 * visitor may see of a module; a list may depend on one above it.
 *
 * Typed choices of a dependent list stand under headings, one per value of
 * the list above:
 *
 *     [Germany]
 *     Berlin
 *     [France]
 *     Paris
 */
final class Choices
{
    /** `FormField::$source` for the choices of the module field the list fills. */
    public const TARGET = '@target';

    /** The records of a module a list offers, at most. */
    public const MAX_RECORDS = 1000;

    /** The module field types a dependent list of records may be filtered by. */
    public const FILTERS = ['belongsTo', 'belongsToMany', 'treeSelect', 'select', 'multiSelect', 'text', 'number'];

    public function __construct(
        private readonly Modules $modules,
        private readonly Hooks $hooks,
        private readonly RecordCache $cache,
    ) {}

    /**
     * What a list of a form offers now, in the current language: for markup
     * of the site's own.
     *
     * @return list<Choice>
     */
    public static function options(string $form, string $field): array
    {
        $found = Form::query()->where('code', $form)->with('fields')->first();

        return $found === null ? [] : (app(self::class)->of($found, app()->getLocale())[$field]->choices ?? []);
    }

    /**
     * @param  string  $locale  the language of the typed choices and of the records' names
     * @return array<string,Offer> by field code, for the lists and radio buttons of the form
     */
    public function of(Form $form, string $locale): array
    {
        $target = Target::from($form->target);
        $offers = [];

        foreach ($form->fields as $field) {
            if (! in_array($field->type, FormField::CHOICE_TYPES, true)) {
                continue;
            }

            // Only a list above: nothing can depend on itself that way.
            $parent = $offers[$field->depends_on ?? ''] ?? null;

            $offers[$field->name] = match ($field->source) {
                null => $this->typed((string) $field->getTranslation('options', $locale), $field->depends_on, $parent),
                self::TARGET => new Offer($this->ofTarget($target, $field->name)),
                default => $this->records($field, (string) $field->source, $parent, $locale),
            };
        }

        return $offers;
    }

    /**
     * The lines of typed choices with the heading each stands under, null
     * before the first heading and where there are none.
     *
     * @return list<array{0:string,1:string|null}>
     */
    public static function lines(string $text, bool $headings): array
    {
        $lines = [];
        $heading = null;

        foreach (preg_split('/\r\n|\r|\n/', $text) ?: [] as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            if ($headings && preg_match('/^\[(.+)\]$/', $line, $matches) === 1) {
                $heading = trim($matches[1]);
            } else {
                $lines[] = [$line, $heading];
            }
        }

        return $lines;
    }

    /**
     * The value of the choice a text means: its value, or else its name.
     */
    public static function resolve(Offer $offer, string $text): ?string
    {
        foreach ($offer->choices as $choice) {
            if ($choice->value === $text) {
                return $choice->value;
            }
        }

        foreach ($offer->choices as $choice) {
            if ($choice->label === $text) {
                return $choice->value;
            }
        }

        return null;
    }

    private function typed(string $text, ?string $dependsOn, ?Offer $parent): Offer
    {
        $choices = [];

        foreach (self::lines($text, $parent !== null) as [$line, $heading]) {
            if ($parent === null) {
                $choices[$line] = new Choice($line, $line);

                continue;
            }

            $under = $heading === null ? null : self::resolve($parent, $heading);

            if ($under !== null) {
                $choices["{$under}\n{$line}"] = new Choice($line, $line, $under);
            }
        }

        return new Offer(array_values($choices), $parent === null ? null : $dependsOn);
    }

    /**
     * The choices of the first list field of the module this field fills.
     *
     * @return list<Choice>
     */
    private function ofTarget(?Target $target, string $code): array
    {
        $model = $target === null ? null : ($this->modules->all()[$target->module] ?? null);

        if ($target === null || $model === null) {
            return [];
        }

        // In the module's order: the database keeps the target's in none.
        foreach (array_intersect_key($this->modules->fillable($model), array_flip($target->filledBy($code))) as $field) {
            if (! $field instanceof SelectField) {
                continue;
            }

            $choices = [];

            foreach ($field->getOptions() as $option) {
                if (is_scalar($option['value'] ?? null)) {
                    $choices[] = new Choice((string) $option['value'], (string) ($option['label'] ?? $option['value']));
                }
            }

            return $choices;
        }

        return [];
    }

    private function records(FormField $field, string $module, ?Offer $parent, string $locale): Offer
    {
        $model = $this->modules->all()[$module] ?? null;

        if ($model === null) {
            return new Offer([]);
        }

        $filter = $parent === null ? null : ($this->filters($model)[$field->source_filter ?? ''] ?? null);

        // A page kept in a cache is dropped when the module's records change.
        $this->cache->markRead(['list:'.$model]);
        $records = $this->visible($model)->limit(self::MAX_RECORDS)->get();
        $value = $filter === null ? null : $this->reader($model, $filter);

        if ($filter instanceof BelongsToManyField && method_exists($model, Str::camel($filter->getName()))) {
            $records->loadMissing(Str::camel($filter->getName()));
        }

        $choices = [];

        foreach ($records as $record) {
            $label = self::title($record, $locale);

            if ($label === '') {
                continue;
            }

            $key = (string) $record->getKey();

            if ($parent === null || $value === null) {
                $choices[] = new Choice($key, $label);

                continue;
            }

            foreach (self::texts($value($record)) as $text) {
                $under = self::resolve($parent, $text);

                if ($under !== null) {
                    $choices[] = new Choice($key, $label, $under);
                }
            }
        }

        return new Offer($choices, $value === null ? null : $field->depends_on);
    }

    /**
     * The module fields a dependent list of its records may be filtered by.
     *
     * @param  class-string<Model>  $model
     * @return array<string,Field>
     */
    public function filters(string $model): array
    {
        return array_filter($this->modules->fields($model), static fn (Field $field): bool => in_array($field->getType(), self::FILTERS, true));
    }

    /**
     * Reads the field's value of a record. A field another package added to
     * the module says itself where its value is (the site's data blocks ask
     * the same way).
     *
     * @param  class-string<Model>  $model
     * @return Closure(Model):mixed
     */
    private function reader(string $model, Field $field): Closure
    {
        $name = $field->getName();
        $added = $this->hooks->apply('atrium.site.data.fields', [], $model)[$name]['value'] ?? null;

        return match (true) {
            $added instanceof Closure => $added,
            // The relation of `related_posts` is relatedPosts().
            $field instanceof BelongsToManyField => static fn (Model $record): mixed => $record->getAttribute(Str::camel($name)),
            default => static fn (Model $record): mixed => $record->getAttribute($field->getColumn()),
        };
    }

    /**
     * One value or several, as the texts a choice may be known by.
     *
     * @return list<string>
     */
    private static function texts(mixed $value): array
    {
        $texts = [];

        foreach ($value instanceof Collection ? $value->all() : (is_array($value) ? $value : [$value]) as $item) {
            $item = match (true) {
                $item instanceof Model => $item->getKey(),
                $item instanceof BackedEnum => $item->value,
                default => $item,
            };

            if (is_scalar($item)) {
                $texts[] = (string) $item;
            }
        }

        return $texts;
    }

    /**
     * The records a visitor may see: of the current site, active and inside
     * their active period, where the module has those, in its order.
     *
     * @param  class-string<Model>  $model
     * @return Builder<Model>
     */
    private function visible(string $model): Builder
    {
        $query = $model::query();
        $record = $query->getModel();
        $columns = array_flip(Schema::connection($record->getConnectionName())->getColumnListing($record->getTable()));
        $now = $this->cache->now();

        if (isset($columns['active'])) {
            $query->where($record->qualifyColumn('active'), true);
        }

        foreach (['active_from' => '<=', 'active_to' => '>='] as $column => $side) {
            if (isset($columns[$column])) {
                $column = $record->qualifyColumn($column);
                $query->where(static fn (Builder $query): Builder => $query->whereNull($column)->orWhere($column, $side, $now));
            }
        }

        if (isset($columns['sort'])) {
            $query->orderBy($record->qualifyColumn('sort'));
        }

        return $query->orderBy($record->getQualifiedKeyName());
    }

    /**
     * The record's name in the language; empty for one not written in it.
     */
    private static function title(Model $record, string $locale): string
    {
        if (method_exists($record, 'isTranslatableAttribute') && method_exists($record, 'getTranslation') && $record->isTranslatableAttribute('name')) {
            return (string) $record->getTranslation('name', $locale, false);
        }

        return method_exists($record, 'getAdminTitle') ? (string) $record->getAdminTitle() : '';
    }
}

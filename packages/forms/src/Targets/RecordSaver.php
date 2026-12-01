<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Targets;

use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\SlugField;
use Atrium\Admin\Transfer\RecordWriter;
use Atrium\Forms\Choices\Offer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Writes what a visitor sent into the module of the form, the way the
 * module's own form saves a record: the same validation, custom fields,
 * history, hooks and events (`{module}.created`).
 */
final class RecordSaver
{
    public function __construct(private readonly Modules $modules) {}

    /**
     * @param  array<string,mixed>  $values  form field code => what the visitor sent, validated by the form
     * @param  array<string,Offer>  $offers  what the lists of the form offered
     *
     * @throws ValidationException when a value of the visitor's is refused, keyed by `fields.{code}`
     * @throws NotSaved when there is no record for a reason of the site's own
     */
    public function save(Target $target, array $values, array $offers): Model
    {
        $model = $this->modules->targets()[$target->module]
            ?? throw new NotSaved(__('atrium-forms::forms.record.module_missing', ['module' => $target->module]));

        $writer = new RecordWriter($model);
        $data = $this->data($model, $target, $values, $offers);
        $record = null;

        try {
            // The hooks after the save wait for this transaction.
            DB::transaction(static function () use ($writer, $data, &$record): void {
                $record = $writer->write($data, null);
            }, attempts: 3);
        } catch (ValidationException $exception) {
            throw $this->refusal($exception, $target, $values);
        } catch (Throwable $exception) {
            report($exception);

            // A listener that failed after the commit has not taken the record back.
            if ($record === null || ! $record->newQueryWithoutScopes()->whereKey($record->getKey())->exists()) {
                throw new NotSaved(__('atrium-forms::forms.record.failed'), previous: $exception);
            }
        }

        return $record;
    }

    /**
     * What the module's form would send: the visitor's values in the fields
     * they fill, the defaults in the rest. A record from the site is never
     * published by it.
     *
     * @param  class-string<Model>  $model
     * @param  array<string,mixed>  $values
     * @param  array<string,Offer>  $offers
     * @return array<string,mixed>
     */
    private function data(string $model, Target $target, array $values, array $offers): array
    {
        $fields = $this->modules->fields($model);
        $fillable = $this->modules->fillable($model);
        $data = [];

        foreach ($fields as $name => $field) {
            $code = isset($fillable[$name]) ? ($target->fields[$name] ?? null) : null;
            $value = $code === null ? null : ($values[$code] ?? null);

            if (filled($value)) {
                $data[$name] = self::value($field, $value, $offers[$code] ?? null);
            } elseif ($field instanceof CheckboxField) {
                $data[$name] = $name === 'active' ? false : ($field->getDefault() ?? false);
            } elseif ($field->getDefault() !== null) {
                $data[$name] = $field->getDefault();
            }
        }

        foreach ($fields as $name => $field) {
            $source = $field instanceof SlugField && ! isset($data[$name]) ? ($data[$field->getFromField()] ?? null) : null;

            if (is_string($source)) {
                // The end keeps two requests with the same name apart.
                $data[$name] = ltrim(Str::limit(Str::slug($source), 200, '').'-'.Str::lower(Str::random(6)), '-');
            }
        }

        return $data;
    }

    private static function value(Field $field, mixed $value, ?Offer $offer): mixed
    {
        return match ($field->getType()) {
            'multiSelect', 'belongsToMany' => [$value],
            // A record chosen from a list is written by its name into a text.
            'text', 'textarea' => $offer?->label((string) $value) ?? $value,
            default => $value,
        };
    }

    /**
     * The errors at the form's fields. One about a field the form does not
     * fill is not the visitor's to put right.
     *
     * @param  array<string,mixed>  $values
     */
    private function refusal(ValidationException $exception, Target $target, array $values): ValidationException|NotSaved
    {
        $errors = [];

        foreach ($exception->errors() as $key => $messages) {
            $code = $target->fields[Str::before($key, '.')] ?? null;

            if ($code !== null && array_key_exists($code, $values)) {
                $errors["fields.{$code}"] = [...($errors["fields.{$code}"] ?? []), ...$messages];
            }
        }

        return $errors === []
            ? new NotSaved(implode(' ', array_merge(...array_values($exception->errors()))), previous: $exception)
            : ValidationException::withMessages($errors);
    }
}

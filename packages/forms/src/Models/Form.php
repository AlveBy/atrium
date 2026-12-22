<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Models;

use Atrium\Admin\Columns\BooleanColumn;
use Atrium\Admin\Columns\DateColumn;
use Atrium\Admin\Columns\TextColumn;
use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Contracts\Previewable;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\DisplayField;
use Atrium\Admin\Fields\FormBuilderField;
use Atrium\Admin\Fields\TextareaField;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Traits\BelongsToSite;
use Atrium\Admin\Traits\InteractsWithAdmin;
use Atrium\Admin\Traits\Translatable;
use Atrium\Forms\Choices\Choices;
use Atrium\Forms\Fields\FormTargetField;
use Atrium\Forms\Rules\ChoicesRule;
use Atrium\Forms\Rules\EmailList;
use Atrium\Forms\Support\Places;
use Atrium\Forms\Support\Snippets;
use Atrium\Forms\Targets\Modules;
use Atrium\Forms\Targets\Target;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

/**
 * A form of one site. Its fields (FormField) are built on its own page, as
 * the `builder` attribute; the API reads and writes the same attribute. The
 * site shows it with <x-atrium-forms::form code="…" />.
 *
 * @property int $id
 * @property int|null $site_id
 * @property string $name
 * @property string $code
 * @property bool $active
 * @property string|null $recipients
 * @property array{module:string,fields:array<string,string>}|null $target see Target
 * @property int $submissions_count
 * @property-read array<int,array<string,mixed>> $builder
 * @property-read Collection<int,FormField> $fields
 */
class Form extends Model implements Administrable, Previewable
{
    use BelongsToSite, InteractsWithAdmin, Translatable;

    protected $table = 'forms';

    /** @var array<int,string> */
    protected array $translatable = ['button_label', 'success_message'];

    protected $fillable = ['site_id', 'name', 'code', 'active', 'captcha', 'recipients', 'button_label', 'success_message', 'target'];

    /** @var list<string> */
    protected $appends = ['builder'];

    /** @var array<string,mixed> */
    protected $attributes = ['captcha' => true];

    /**
     * The fields the editor has changed and not saved, for its preview.
     *
     * @var array<int,array<string,mixed>>|null
     */
    private ?array $unsavedFields = null;

    protected function casts(): array
    {
        return ['active' => 'boolean', 'captcha' => 'boolean', 'target' => 'array'];
    }

    /**
     * Whether the site's captcha guards this form: it is on for the form and
     * for the forms as a whole (atrium-forms.captcha).
     */
    public function usesCaptcha(): bool
    {
        return $this->captcha && config('atrium-forms.captcha');
    }

    /**
     * The fields go with the form; the submissions stay, with its name.
     * The foreign keys say the same, where the database enforces them.
     */
    protected static function booted(): void
    {
        static::deleting(function (Form $form): void {
            $form->fields()->delete();
            $form->submissions()->withoutGlobalScopes()->update(['form_id' => null]);
        });
    }

    /**
     * @return HasMany<FormField,$this>
     */
    public function fields(): HasMany
    {
        return $this->hasMany(FormField::class)->orderBy('sort')->orderBy('id');
    }

    /**
     * @return HasMany<FormSubmission,$this>
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(FormSubmission::class);
    }

    /**
     * The addresses a submission is mailed to.
     *
     * @return array<int,string>
     */
    public function recipientList(): array
    {
        return EmailList::split((string) $this->recipients);
    }

    public static function getAdminLabel(): string
    {
        return __('atrium-forms::forms.modules.forms');
    }

    public static function getDefaultSortColumn(): string
    {
        return 'name';
    }

    public static function getDefaultSortDirection(): string
    {
        return 'asc';
    }

    public static function getAdministrationFields(): array
    {
        return [
            CheckboxField::make('active')->label(__('atrium-forms::forms.fields.active'))->default(true),
            TextField::make('name')->label(__('atrium-forms::forms.fields.name'))->required(),
            TextField::make('code')
                ->label(__('atrium-forms::forms.fields.code'))
                ->hint(__('atrium-forms::forms.hints.code'))
                ->required()
                ->rules(['alpha_dash:ascii', 'max:100'])
                ->unique('forms', 'code'),
            TextareaField::make('recipients')
                ->label(__('atrium-forms::forms.fields.recipients'))
                ->hint(__('atrium-forms::forms.hints.recipients'))
                ->rules([new EmailList]),
            TextField::make('button_label')
                ->label(__('atrium-forms::forms.fields.button_label'))
                ->placeholder(__('atrium-forms::forms.public.submit')),
            TextareaField::make('success_message')
                ->label(__('atrium-forms::forms.fields.success_message'))
                ->placeholder(__('atrium-forms::forms.public.sent')),
            CheckboxField::make('captcha')
                ->label(__('atrium-forms::forms.fields.captcha'))
                ->hint(__('atrium-forms::forms.hints.captcha'))
                ->default(true),
            FormBuilderField::make('builder')
                ->label(__('atrium-forms::forms.fields.builder'))
                ->hint(__('atrium-forms::forms.hints.builder'))
                ->types(self::typeLabels())
                ->choiceTypes(FormField::CHOICE_TYPES)
                ->dynamicOptions(self::choiceSettings(...))
                ->alongside(['button_label', 'success_message'])
                ->checkedWith(['target'])
                ->usedIn(static fn (Model $form): array => $form instanceof self ? Places::of($form) : [])
                ->rules([new ChoicesRule]),
            FormTargetField::make('target')
                ->label(__('atrium-forms::forms.fields.target'))
                ->hint(__('atrium-forms::forms.hints.target')),
            DisplayField::make('snippets')
                ->label(__('atrium-forms::forms.snippets.label'))
                ->html(static fn (Model $form): string => $form instanceof self ? view('atrium-forms::admin.snippets', ['snippets' => new Snippets($form)])->render() : ''),
        ];
    }

    /**
     * @return array<string,string>
     */
    private static function typeLabels(): array
    {
        $types = [];

        foreach (FormField::TYPES as $type) {
            $types[$type] = __("atrium-forms::forms.types.{$type}");
        }

        return $types;
    }

    /**
     * The fields as the builder and the API see them.
     *
     * @return array<int,array<string,mixed>>
     */
    protected function getBuilderAttribute(): array
    {
        return $this->unsavedFields ?? $this->fields->map(fn (FormField $field): array => [
            'id' => $field->id,
            'name' => $field->name,
            'type' => $field->type,
            'required' => $field->required,
            'width' => $field->width,
            'min' => $field->min,
            'max' => $field->max,
            'label' => $field->getTranslations('label'),
            'hint' => $field->getTranslations('hint'),
            'placeholder' => $field->getTranslations('placeholder'),
            'options' => $field->getTranslations('options'),
            'depends_on' => $field->depends_on,
            'source' => $field->source,
            'source_filter' => $field->source_filter,
        ])->all();
    }

    /**
     * Sets the fields as the editor has them, in memory only: what the record
     * says of its fields and what its preview draws.
     *
     * @param  array<int,array<string,mixed>>  $fields
     */
    protected function setBuilderAttribute(array $fields): void
    {
        $this->unsavedFields = array_values($fields);
    }

    /**
     * The form as visitors see it, on the site's layout, from the fields and
     * texts it holds now, unsaved changes included. Nothing is sent from it.
     */
    public function adminPreview(string $language): Renderable
    {
        $fields = [];

        foreach ($this->builder as $index => $item) {
            $field = (new FormField)->forceFill(Arr::only($item, ['name', 'type', 'required', 'width', 'min', 'max', 'depends_on', 'source', 'source_filter']));

            foreach (['label', 'hint', 'placeholder', 'options'] as $text) {
                $field->setTranslations($text, is_array($item[$text] ?? null) ? $item[$text] : []);
            }

            // What the preview marks a field with: its number, or the key of one not saved yet (the editor's `key`, or the `_key` of the list).
            $field->setAttribute('mark', (string) ($item['id'] ?? $item['key'] ?? $item['_key'] ?? 'n'.$index));
            $fields[] = $field;
        }

        $this->setRelation('fields', new Collection($fields));

        return View::make('atrium-forms::preview', [
            'form' => $this,
            'layout' => View::exists('atrium-theme::layout') ? 'atrium-theme::layout' : 'atrium-forms::layout',
        ]);
    }

    /**
     * Writes the fields from the builder. A field keeps its id (and its
     * place in the submissions) while it is in the list; new ones are
     * created, the ones taken out are deleted. A save without the builder
     * (an API call that changes only the name) leaves the fields as they are.
     *
     * @param  array<string,mixed>  $data
     */
    public function afterAdminSave(array $data): void
    {
        if (! is_array($data['builder'] ?? null)) {
            return;
        }

        $codes = app(ContentLanguages::class)->codes();

        DB::transaction(function () use ($data, $codes): void {
            $existing = $this->fields()->pluck('id')->all();
            $kept = [];

            foreach (array_values($data['builder']) as $index => $item) {
                $attributes = [
                    'name' => $item['name'],
                    'type' => $item['type'],
                    'required' => $item['required'] ?? false,
                    'width' => $item['width'],
                    'min' => self::bound($item, 'min'),
                    'max' => self::bound($item, 'max'),
                    'sort' => ($index + 1) * 10,
                    ...self::choiceAttributes($item),
                ];

                foreach (['label', 'hint', 'placeholder', 'options'] as $text) {
                    $attributes[$text] = self::texts($item[$text] ?? [], $codes);
                }

                $field = in_array($item['id'] ?? null, $existing, false) ? $this->fields()->find($item['id']) : $this->fields()->make();
                $field->fill($attributes)->save();
                $kept[] = $field->id;
            }

            $this->fields()->whereKeyNot($kept)->delete();
        });

        $this->unsetRelation('fields');
    }

    /**
     * An empty module is no target.
     *
     * @param  array<string,mixed>  $data
     * @return array<string,mixed>
     */
    public function transformAdminData(array $data): array
    {
        if (array_key_exists('target', $data)) {
            $data['target'] = Target::from($data['target'])?->toArray();
        }

        return $data;
    }

    /**
     * What the builder offers to set a list up with: the modules whose records
     * a list can offer, and the texts of the settings.
     *
     * @return array{sources:array<string,array{label:string,fields:array<int,array{name:string,label:string}>}>,texts:array<string,string>}
     */
    private static function choiceSettings(): array
    {
        $choices = app(Choices::class);
        $sources = [];

        foreach (app(Modules::class)->all() as $key => $model) {
            $fields = [];

            foreach ($choices->filters($model) as $name => $field) {
                $fields[] = ['name' => $name, 'label' => $field->getLabel() ?: $name];
            }

            $sources[$key] = ['label' => $model::getAdminLabel(), 'fields' => $fields];
        }

        $texts = [];

        foreach (['depends_on', 'independent', 'source', 'typed', 'target', 'records', 'filter', 'choose', 'headings', 'from_source'] as $text) {
            $texts[$text] = __("atrium-forms::forms.choices.{$text}");
        }

        return ['sources' => $sources, 'texts' => $texts];
    }

    /**
     * @param  array<string,mixed>  $item
     * @return array{depends_on:string|null,source:string|null,source_filter:string|null}
     */
    private static function choiceAttributes(array $item): array
    {
        $choice = in_array($item['type'], FormField::CHOICE_TYPES, true);
        $dependsOn = $choice ? (($item['depends_on'] ?? null) ?: null) : null;
        $source = $choice ? (($item['source'] ?? null) ?: null) : null;
        // Only a list of records is filtered, and only under another list.
        $filtered = $dependsOn !== null && $source !== null && $source !== Choices::TARGET;

        return [
            'depends_on' => $dependsOn,
            'source' => $source,
            'source_filter' => $filtered ? (($item['source_filter'] ?? null) ?: null) : null,
        ];
    }

    /**
     * @param  array<string,mixed>  $item
     */
    private static function bound(array $item, string $name): ?int
    {
        return in_array($item['type'], FormField::BOUNDED_TYPES) && is_numeric($item[$name] ?? null) ? (int) $item[$name] : null;
    }

    /**
     * The texts of the site's languages, trimmed; empty ones are left out.
     *
     * @param  array<string,mixed>  $texts
     * @param  array<int,string>  $codes
     * @return array<string,string>
     */
    private static function texts(array $texts, array $codes): array
    {
        $kept = [];

        foreach ($codes as $code) {
            $text = trim($texts[$code] ?? '');

            if ($text !== '') {
                $kept[$code] = $text;
            }
        }

        return $kept;
    }

    public static function getAdministrationListColumns(): array
    {
        return [
            TextColumn::make('id')->label(__('atrium-forms::forms.fields.id'))->sortable(),
            TextColumn::make('name')->label(__('atrium-forms::forms.fields.name'))->sortable()->searchable(),
            TextColumn::make('code')->label(__('atrium-forms::forms.fields.code'))->sortable()->searchable(),
            BooleanColumn::make('active')->label(__('atrium-forms::forms.fields.active')),
            TextColumn::make('submissions_count')->label(__('atrium-forms::forms.fields.submissions_count'))->sortable(),
            DateColumn::make('updated_at')->label(__('atrium-forms::forms.fields.updated_at'))->sortable(),
        ];
    }
}

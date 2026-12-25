<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Builder;

use Atrium\Admin\Auth\Permissions;
use Atrium\Admin\Builder\BlockType;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Models\Revision;
use Atrium\Forms\FormsServiceProvider;
use Atrium\Forms\Models\Form;

/**
 * The block of the site builder that shows one of the site's forms, drawn by
 * the same component as <x-atrium-forms::form> and sent without reloading
 * the page.
 */
final class FormBlock extends BlockType
{
    public function label(): string
    {
        return __('atrium-forms::forms.fields.form');
    }

    public function fields(): array
    {
        return [
            SelectField::make('form')
                ->label(__('atrium-forms::forms.fields.form'))
                ->options(Form::query()->orderBy('name')->pluck('name', 'id')->all())
                ->required()
                ->rules('integer'),
            CheckboxField::make('modal')->label(__('atrium-forms::forms.builder.modal'))->default(false),
        ];
    }

    /**
     * Each form opens in its own editor, for those who may change forms; a
     * form that is switched off says the page does not show it, and one
     * with changes kept as a draft says they are not published.
     */
    public function opens(): array
    {
        if (app(Permissions::class)->currentMay(Form::getAdminRoutePrefix(), Permissions::UPDATE) !== true) {
            return [];
        }

        $forms = [];
        $drafts = Revision::query()
            ->where('module', Form::getAdminRoutePrefix())
            ->where('draft', 'builder')
            ->pluck('record_id')
            ->all();

        foreach (Form::query()->orderBy('name')->get(['id', 'name', 'active']) as $form) {
            $forms[$form->getKey()] = [
                'url' => route(Form::getAdminRouteName().'.builder', ['id' => $form->getKey(), 'field' => 'builder']),
                'element' => 'form.atrium-form',
                'label' => __('atrium-forms::forms.builder.edit', ['name' => $form->name]),
                'notice' => $form->active ? null : __('atrium-forms::forms.builder.off'),
                'pending' => in_array($form->getKey(), $drafts, true),
            ];
        }

        return ['form' => $forms];
    }

    public function view(): string
    {
        return 'atrium-forms::builder';
    }

    public function data(array $settings): ?array
    {
        $id = $settings['form'] ?? null;
        $code = is_numeric($id) ? Form::query()->whereKey((int) $id)->where('active', true)->value('code') : null;

        return $code === null ? null : ['code' => $code, 'modal' => (bool) ($settings['modal'] ?? false)];
    }

    public function available(): bool
    {
        return FormsServiceProvider::installed();
    }
}

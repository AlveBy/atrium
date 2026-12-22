<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Support;

use Atrium\Admin\Api\ApiResources;
use Atrium\Admin\Fields\ContentField;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\LayoutField;
use Atrium\Admin\Fields\WysiwygField;
use Atrium\Admin\History\ActivityLog;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Support\RecordSearch;
use Atrium\Admin\Transfer\RecordWriter;
use Atrium\Forms\Models\Form;
use Illuminate\Database\Eloquent\Model;

/**
 * Where a form stands on the site: the blocks of pages that show it and the
 * places in a text where it is inserted ("Insert → Form"), in the records the
 * administrator may see. A theme that writes <x-atrium-forms::form code="…" />
 * in its own templates cannot be seen from here.
 */
final class Places
{
    /** A placeholder of an embed in a text, and the attributes that make it one. */
    private const EMBED = '#<div\b[^>]*\sdata-atrium-embed\s*=[^>]*>#i';

    private const ATTRIBUTE = '#\sdata-(atrium-embed|id)\s*=\s*(["\'])(.*?)\2#i';

    /**
     * @return array<int,array{title:string,url:string,where:string}>
     */
    public static function of(Form $form): array
    {
        $user = auth()->guard(config('atrium.auth.guard', 'admin'))->user();
        $user = $user instanceof AdminUser ? $user : null;
        $places = [];

        foreach (app(ApiResources::class)->modules() as $key => $model) {
            if (! app(RecordSearch::class)->mayView($user, $model)) {
                continue;
            }

            foreach ((new RecordWriter($model))->fields() as $field) {
                if (self::holds($field)) {
                    $places = [...$places, ...self::in($model, $key, $field, $form)];
                }
            }
        }

        return $places;
    }

    /** Whether the field may hold a form: a layout or a text with embeds. */
    private static function holds(Field $field): bool
    {
        return $field instanceof LayoutField || $field instanceof ContentField || $field instanceof WysiwygField;
    }

    /**
     * @param  class-string<Model>  $model
     * @return array<int,array{title:string,url:string,where:string}>
     */
    private static function in(string $model, string $key, Field $field, Form $form): array
    {
        $places = [];

        foreach ($model::query()->lazy() as $record) {
            if (! self::shows($record->getAttribute($field->getColumn()), (string) $form->getKey())) {
                continue;
            }

            $places[] = [
                'title' => ActivityLog::titleOf($record),
                'url' => route("admin.{$key}.edit", $record->getKey()),
                'where' => __($field instanceof LayoutField ? 'atrium-forms::forms.places.block' : 'atrium-forms::forms.places.text', ['field' => $field->getLabel()]),
            ];
        }

        return $places;
    }

    /**
     * Whether the value has the form in a block of a layout or inserted in a
     * text, anywhere in it: a layout, a text, a text per language.
     */
    private static function shows(mixed $value, string $id): bool
    {
        if (is_string($value)) {
            return self::inserted($value, $id);
        }

        if (! is_array($value)) {
            return false;
        }

        if (($value['type'] ?? null) === 'form' && (string) ($value['settings']['form'] ?? '') === $id) {
            return true;
        }

        foreach ($value as $part) {
            if (self::shows($part, $id)) {
                return true;
            }
        }

        return false;
    }

    private static function inserted(string $html, string $id): bool
    {
        preg_match_all(self::EMBED, $html, $tags);

        foreach ($tags[0] as $tag) {
            preg_match_all(self::ATTRIBUTE, $tag, $found, PREG_SET_ORDER);

            $attributes = [];

            foreach ($found as [, $name, , $text]) {
                $attributes[strtolower($name)] = html_entity_decode($text);
            }

            if (($attributes['atrium-embed'] ?? null) === 'form' && ($attributes['id'] ?? null) === $id) {
                return true;
            }
        }

        return false;
    }
}

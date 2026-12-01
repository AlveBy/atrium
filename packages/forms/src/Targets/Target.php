<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Targets;

/**
 * Where a form writes its submissions: a module by its key, and which field
 * of the form fills which field of the module. Stored on the form as
 * `{"module": "requests", "fields": {"title": "name"}}`.
 */
final readonly class Target
{
    /**
     * @param  array<string,string>  $fields  module field => code of the form field that fills it
     */
    public function __construct(
        public string $module,
        public array $fields = [],
    ) {}

    /**
     * Null when no module is chosen. A module field left without a form
     * field is left out.
     */
    public static function from(mixed $value): ?self
    {
        $module = is_array($value) ? ($value['module'] ?? null) : null;

        if (! is_string($module) || $module === '') {
            return null;
        }

        $fields = [];

        foreach (is_array($value['fields'] ?? null) ? $value['fields'] : [] as $name => $code) {
            if (is_string($name) && is_string($code) && $code !== '') {
                $fields[$name] = $code;
            }
        }

        return new self($module, $fields);
    }

    /**
     * The module's fields one field of the form fills.
     *
     * @return list<string>
     */
    public function filledBy(string $code): array
    {
        return array_map(strval(...), array_keys($this->fields, $code, true));
    }

    /**
     * @return array{module:string,fields:array<string,string>}
     */
    public function toArray(): array
    {
        return ['module' => $this->module, 'fields' => $this->fields];
    }
}

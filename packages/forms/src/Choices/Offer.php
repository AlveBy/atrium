<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Choices;

/**
 * What one list of a form offers now, and the list it depends on.
 */
final readonly class Offer
{
    /**
     * @param  list<Choice>  $choices
     * @param  string|null  $parent  the code of the list this one depends on
     */
    public function __construct(
        public array $choices,
        public ?string $parent = null,
    ) {}

    /**
     * What may be chosen while the parent list says this: everything for a
     * list on its own, nothing while the parent has no value.
     *
     * @return list<Choice>
     */
    public function under(mixed $value): array
    {
        if ($this->parent === null) {
            return $this->choices;
        }

        return array_values(array_filter($this->choices, static fn (Choice $choice): bool => is_scalar($value) && $choice->parent === (string) $value));
    }

    public function label(string $value): ?string
    {
        foreach ($this->choices as $choice) {
            if ($choice->value === $value) {
                return $choice->label;
            }
        }

        return null;
    }
}

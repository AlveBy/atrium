<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Language;

use ArrayAccess;
use Closure;
use LogicException;

/**
 * The values of a context, each read only when a formula asks for it: a field
 * of a record may take a query to read.
 *
 * @implements ArrayAccess<string,mixed>
 */
final readonly class LazyValues implements ArrayAccess
{
    /** @param  array<string,Closure(): mixed>  $read  by field key */
    public function __construct(private array $read) {}

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->read[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return isset($this->read[$offset]) ? ($this->read[$offset])() : null;
    }

    public function offsetSet(mixed $offset, mixed $value): never
    {
        throw new LogicException('The values of a context cannot be changed.');
    }

    public function offsetUnset(mixed $offset): never
    {
        throw new LogicException('The values of a context cannot be changed.');
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Fixtures;

use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Maps\Pin;
use Atrium\Theme\Data\HasPlaces;
use Atrium\Theme\Data\Item;
use Atrium\Theme\Data\Selection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * A source of a package's own with places: it keeps how many were asked for.
 */
final class FixedPlaces implements HasPlaces
{
    /** @var array<int,int> */
    public array $asked = [];

    /**
     * @param  array<int,Pin>  $pins
     */
    public function __construct(private readonly array $pins = []) {}

    public function label(): string
    {
        return 'Depots';
    }

    public function allowed(): bool
    {
        return true;
    }

    public function fields(): array
    {
        return [];
    }

    public function options(string $field): array
    {
        return [];
    }

    public function items(Selection $selection): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, $selection->perPage);
    }

    public function item(string $id, array $show): ?Item
    {
        return null;
    }

    public function picker(string $name, string $searchUrl): Field
    {
        return TextField::make($name);
    }

    public function search(string $text, int $page): array
    {
        return ['data' => [], 'more' => false];
    }

    public function hasPlaces(): bool
    {
        return true;
    }

    public function places(int $limit): array
    {
        $this->asked[] = $limit;

        return $this->pins;
    }
}

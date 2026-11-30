<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

use Atrium\Admin\Fields\Field;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Where the data blocks of the site builder (list, card, filter) get their
 * records from. A module with public pages is one (ModuleSource); a package
 * with records of another kind puts its own in the registry:
 *
 *     $hooks->register(Sources::REGISTRY, 'my-source', new MySource);
 *
 * The key is what a block keeps in its `source` setting, so it must not
 * change once pages use it.
 *
 * What a source returns for the site is public: records a visitor of the
 * current site may see in the current language, and no others.
 */
interface Source
{
    /** The name the editor offers it under. */
    public function label(): string;

    /** Whether who is signed in to the panel may put it on a page. */
    public function allowed(): bool;

    /**
     * Everything that can be shown, filtered or sorted by, by name, in the
     * order of the module's form.
     *
     * @return array<string,DataField>
     */
    public function fields(): array;

    /**
     * The values to choose from for a field of a choice kind, as value =>
     * label, no more than a list can show.
     *
     * @return array<array-key,string>
     */
    public function options(string $field): array;

    /**
     * @return LengthAwarePaginator<int,Item>
     */
    public function items(Selection $selection): LengthAwarePaginator;

    /**
     * One record, or null when a visitor may not see it (or it is gone).
     *
     * @param  array<int,string>  $show  as Selection::$show
     */
    public function item(string $id, array $show): ?Item;

    /** The editor's field that chooses one record, searching at $searchUrl. */
    public function picker(string $name, string $searchUrl): Field;

    /**
     * One page of the records for the picker.
     *
     * @return array{data:array<int,array{value:mixed,label:mixed}>,more:bool}
     */
    public function search(string $text, int $page): array;
}

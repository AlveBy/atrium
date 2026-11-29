<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Tests\Fixtures;

use Atrium\Admin\Embeds\Embed;
use Atrium\Admin\Models\AdminUser;
use Illuminate\Support\Facades\Blade;

/**
 * An embed drawn by a view, as a form is: its style is marked @once. The
 * item "broken" has a view that fails.
 */
final class NoteEmbed implements Embed
{
    /** @var array<int,string> the ids asked for, in order */
    public array $drawn = [];

    public function label(): string
    {
        return 'Note';
    }

    public function available(): bool
    {
        return true;
    }

    public function permitted(?AdminUser $user): bool
    {
        return true;
    }

    public function options(string $search): array
    {
        return [];
    }

    public function labels(array $ids): array
    {
        return [];
    }

    public function render(string $id): string
    {
        $this->drawn[] = $id;

        return Blade::render(
            '@once<style>.note {}</style>@endonce<aside>NOTE {{ $id }}@if ($id === "broken"){{ throw new \RuntimeException("broken note") }}@endif</aside>',
            ['id' => $id],
        );
    }
}

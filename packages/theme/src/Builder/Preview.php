<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder;

use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Support\Locales;

/**
 * The page editor's preview: the one place where a page says what is wrong
 * with its blocks, to the editor and in the language of the panel.
 */
final class Preview
{
    public function __construct(private readonly Locales $locales) {}

    /** Whether the page is being drawn for the editor. */
    public function shown(): bool
    {
        return request()->routeIs('admin.*.builder.preview');
    }

    /** The language of the panel. */
    public function language(): string
    {
        $user = auth()->guard(config('atrium.auth.guard', 'admin'))->user();

        return $this->locales->resolve(request(), $user instanceof AdminUser ? $user : null);
    }
}

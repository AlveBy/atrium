<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests\Fixtures\Designs;

use Atrium\Theme\Designs\SiteTemplate;
use Atrium\Theme\Designs\SiteWriter;
use Closure;

/**
 * A site template that writes what the test tells it to.
 */
final class Template implements SiteTemplate
{
    /**
     * @param  Closure(SiteWriter):void  $writes
     * @param  array<int,string>  $modules
     */
    public function __construct(
        private readonly Closure $writes,
        private readonly array $modules = [],
        private readonly ?string $theme = null,
        private readonly string $label = 'Starter',
        private readonly ?string $picture = null,
    ) {}

    public function label(): string
    {
        return $this->label;
    }

    public function description(): string
    {
        return 'Notes, tags and a motto.';
    }

    public function picture(): ?string
    {
        return $this->picture;
    }

    public function modules(): array
    {
        return $this->modules;
    }

    public function theme(): ?string
    {
        return $this->theme;
    }

    public function write(SiteWriter $writer): void
    {
        ($this->writes)($writer);
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Designs;

/**
 * A ready site a package offers in the panel: pages, menus, forms and
 * settings, written into one site, and the theme it opens with. A package
 * registers it under a name of its own (letters, digits, dots, dashes and
 * underscores):
 *
 *     Hook::register(SiteTemplate::REGISTRY, 'bakery', new BakeryTemplate);
 */
interface SiteTemplate
{
    public const REGISTRY = 'atrium.site.templates';

    /** Its name, in the panel's language. */
    public function label(): string;

    /** What the site is for, in the panel's language. */
    public function description(): string;

    /** A picture file to show (svg, png, jpg or webp), or null. */
    public function picture(): ?string;

    /**
     * The module packages it fills. All of them must be installed.
     *
     * @return array<int,string> package names, "alveby/atrium-pages"
     */
    public function modules(): array;

    /** The theme it opens with, or null to leave the look as it is. */
    public function theme(): ?string;

    /**
     * Tell the writer what the site is made of. The writer creates it, or
     * only lists it for the preview ($writer->preview): create records and
     * settings through it alone, and touch nothing else while it previews.
     */
    public function write(SiteWriter $writer): void;
}

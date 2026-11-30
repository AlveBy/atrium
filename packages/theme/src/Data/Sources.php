<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Resources\ResourceRegistry;
use Atrium\Admin\Support\PublicUrl;
use Illuminate\Contracts\Container\Container;

/**
 * The data sources of the site builder's blocks: every module of the panel
 * whose records have pages on the site, by its key, and whatever packages put
 * into the registry (Source).
 */
final class Sources
{
    /** The hook registry of the sources. */
    public const REGISTRY = 'atrium.site.data';

    /**
     * The filter that says what the database can do with the fields a package
     * added to a module: `[name => ['filter' => bool, 'sort' => bool,
     * 'value' => Closure(Model): mixed]]`, for the model given to it. Such a
     * field is filtered through `atrium.query.filter` and sorted through
     * `atrium.query.sort`.
     */
    public const FIELDS = 'atrium.site.data.fields';

    public function __construct(
        private readonly Hooks $hooks,
        private readonly ResourceRegistry $resources,
        private readonly Container $container,
    ) {}

    /**
     * @return array<string,Source> by key
     */
    public function all(): array
    {
        $modules = [];

        foreach ($this->resources->all() as $key => $model) {
            if ((PublicUrl::ruleFor($model)['prefix'] ?? '') !== '') {
                $modules[$key] = $this->container->make(ModuleSource::class, ['key' => (string) $key, 'model' => $model]);
            }
        }

        return array_filter(
            $this->hooks->apply(self::REGISTRY, $modules),
            static fn (mixed $source): bool => $source instanceof Source,
        );
    }

    public function get(string $key): ?Source
    {
        return $this->all()[$key] ?? null;
    }
}

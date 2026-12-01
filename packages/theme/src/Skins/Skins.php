<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Skins;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Admin\Models\Site;
use Atrium\Admin\Support\Sites;
use Illuminate\Support\Str;

/**
 * The themes the site can wear: the skins the theme ships with and those
 * other packages register. A site wears the one installed on it from the
 * panel (Designs\Installer), and otherwise config('atrium-theme.skin'),
 * ATRIUM_THEME_SKIN in .env. No theme, or an unknown one, is the neutral
 * one.
 *
 * They are a list of the hooks registry, so a package adds its own like a
 * block type:
 *
 *     Hook::register(Skins::REGISTRY, 'nordic', new Skin('nordic', ['inter'], path: …, views: …));
 */
final class Skins
{
    public const REGISTRY = 'atrium.site.themes';

    /** The plain look: no skin. */
    public const NEUTRAL = 'neutral';

    public const TRAVEL = 'travel';

    public const RESTAURANT = 'restaurant';

    public const CLINIC = 'clinic';

    public const SHOP = 'shop';

    public const ATRIUM = 'atrium';

    public function __construct(private readonly Hooks $hooks, private readonly Sites $sites) {}

    /**
     * The skins the theme ships with.
     *
     * @return array<int,Skin>
     */
    public static function builtIn(): array
    {
        return [
            new Skin(self::TRAVEL, ['unbounded', 'manrope']),
            new Skin(self::RESTAURANT, ['cormorant-garamond', 'inter'], 'dark'),
            new Skin(self::CLINIC, ['manrope']),
            new Skin(self::SHOP, ['space-grotesk', 'inter', 'jetbrains-mono']),
            new Skin(self::ATRIUM, ['unbounded', 'inter']),
        ];
    }

    /**
     * @return array<string,Skin>
     */
    public function all(): array
    {
        return array_filter($this->hooks->registered(self::REGISTRY), static fn (mixed $skin): bool => $skin instanceof Skin);
    }

    /**
     * Adds a skin of another package, or replaces one of the same name.
     */
    public function register(Skin $skin): void
    {
        $this->hooks->register(self::REGISTRY, $skin->name, $skin);
    }

    public function find(?string $name): ?Skin
    {
        return $name === null ? null : ($this->all()[$name] ?? null);
    }

    /**
     * The name of the theme the site wears, "neutral" for the plain one.
     */
    public function nameFor(Site $site): string
    {
        $name = $site->getAttributes()['skin'] ?? config('atrium-theme.skin');
        $name = is_string($name) ? trim($name) : '';

        return $this->find($name) === null ? self::NEUTRAL : $name;
    }

    /**
     * The name an editor reads for a theme, the neutral one included.
     */
    public function label(string $name): string
    {
        return $name === self::NEUTRAL
            ? (string) __('atrium-theme::skins.neutral.label')
            : ($this->find($name)?->label() ?? Str::headline($name));
    }

    /**
     * The skin of the current site, null for the neutral theme.
     */
    public function current(): ?Skin
    {
        return $this->find($this->nameFor($this->sites->current()));
    }
}

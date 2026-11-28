<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Addresses;

use Atrium\Pages\Models\Page;
use Atrium\Seo\Models\Redirect;
use Atrium\Seo\Support\Paths;
use Illuminate\Database\Eloquent\Builder;

/**
 * Keeps a page's old addresses working, with the SEO module's redirects:
 * when a published page moves (its address or its parent changes), the old
 * address sends visitors to the new one, and so do the redirects that led to
 * the old one. A redirect standing at the address a page takes would hide
 * the page: it is removed when it leads back to where the page came from,
 * switched off otherwise.
 */
final class AddressHistory
{
    /** @var array<int,array<string,array{path:string,live:bool}>> page id => addresses before the save */
    private array $before = [];

    /** @var array<int,array<string,true>> page id => sources a save has changed */
    private array $decided = [];

    public function __construct(private readonly PageAddresses $addresses) {}

    public function updating(Page $page): void
    {
        $stored = $page->isDirty(['code', 'parent_id', 'active', 'name']) ? $page->fresh() : null;

        $this->before[$page->id] = $stored === null ? [] : $this->addresses->of($stored);
    }

    /**
     * A page that is new, or back from the trash, takes its address.
     */
    public function appeared(Page $page): void
    {
        foreach ($this->addresses->of($page) as $now) {
            if ($now['live']) {
                $this->clear($page, $now['path'], null, true);
            }
        }
    }

    public function updated(Page $page): void
    {
        $addresses = $this->addresses->of($page);

        // updating() has just written what was there before: nothing when the
        // save moves nothing or the page stood nowhere. A page that stands
        // nowhere now has nothing to compare with either.
        foreach (array_intersect_key($this->before[$page->id] ?? [], $addresses) as $language => $old) {
            $now = $addresses[$language];

            if ($old['path'] !== $now['path']) {
                $this->moved($page, $old, $now);
            } elseif ($now['live'] && ! $old['live']) {
                $this->clear($page, $now['path'], null, true);
            }
        }
    }

    /**
     * The sources whose redirects the save of this page has just changed,
     * told once: a form sent with that save does not know of the change yet.
     *
     * @return array<string,true>
     */
    public function take(Page $page): array
    {
        $decided = $this->decided[$page->id] ?? [];
        unset($this->decided[$page->id]);

        return $decided;
    }

    /**
     * @param  array{path:string,live:bool}  $old
     * @param  array{path:string,live:bool}  $new
     */
    private function moved(Page $page, array $old, array $new): void
    {
        $this->clear($page, $new['path'], $old['path'], $new['live']);

        // What led to the old address, or below it, leads to the new one.
        $leading = $this->redirects($page)
            ->where(static fn (Builder $query): Builder => $query->where('target', $old['path'])->orWhere('target', 'like', $old['path'].'/%'))
            ->get();

        foreach ($leading as $redirect) {
            $redirect->target = $new['path'].substr((string) $redirect->target, strlen($old['path']));

            // One that would now lead to itself has nothing left to do.
            if ($redirect->target === $redirect->source) {
                $this->drop($page, $redirect);
            } else {
                $this->keep($page, $redirect);
            }
        }

        // Only an address visitors could open is worth keeping.
        if (! $old['live']) {
            return;
        }

        // A page with pages below it takes them along.
        $below = Page::query()->withoutGlobalScopes()->where('parent_id', $page->id)->exists() ? '/*' : '';
        $source = $old['path'].$below;
        $redirect = $this->redirects($page)->where('source_hash', Paths::hash($source))->first()
            ?? new Redirect(['site_id' => $page->site_id, 'source' => $source]);

        $redirect->fill(['target' => $new['path'].$below, 'status' => 301, 'active' => true]);
        $this->keep($page, $redirect);
    }

    /**
     * Whatever redirects stand at an address the page takes.
     */
    private function clear(Page $page, string $path, ?string $from, bool $live): void
    {
        // In any spelling: the redirects match addresses regardless of case.
        $here = $this->redirects($page)
            ->whereRaw('LOWER(source) IN (LOWER(?), LOWER(?))', [$path, $path.'/*'])
            ->get();

        foreach ($here as $redirect) {
            if ($from !== null && in_array($redirect->target, [$from, $from.'/*'], true)) {
                $this->drop($page, $redirect);
            } elseif ($live) {
                $redirect->active = false;
                $this->keep($page, $redirect);
            }
        }
    }

    private function keep(Page $page, Redirect $redirect): void
    {
        $redirect->save();
        $this->decided[$page->id][$redirect->source] = true;
    }

    private function drop(Page $page, Redirect $redirect): void
    {
        $this->decided[$page->id][$redirect->source] = true;
        $redirect->delete();
    }

    /**
     * @return Builder<Redirect>
     */
    private function redirects(Page $page): Builder
    {
        return Redirect::query()->withoutGlobalScopes()->where('site_id', $page->site_id);
    }
}

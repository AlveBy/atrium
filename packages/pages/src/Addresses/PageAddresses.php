<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Addresses;

use Atrium\Admin\Scopes\SiteScope;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Pages\Models\Page;

/**
 * Where pages stand on their site, hidden ones included, read from the
 * database as it is now: PageTree answers for visitors and from the cache,
 * this answers in the middle of a save.
 */
final class PageAddresses
{
    /** As deep as PageTree follows a path; also stops a loop in broken data. */
    private const MAX_DEPTH = 20;

    public function __construct(private readonly ContentLanguages $languages) {}

    /**
     * The page's path below the site root in every content language
     * ("/about/team", "/de/about/team"), and whether a visitor can open it
     * there. Empty for a page that stands nowhere: without a code, or below
     * a page that is gone.
     *
     * @return array<string,array{path:string,live:bool}> language => address
     */
    public function of(Page $page): array
    {
        $parts = [];
        $live = true;
        $cursor = $page;

        while (true) {
            if ($cursor === null || count($parts) >= self::MAX_DEPTH || $cursor->code === '') {
                return [];
            }

            $live = $live && $cursor->active;
            array_unshift($parts, (string) $cursor->code);

            if ($cursor->parent_id === null) {
                break;
            }

            // A parent in the trash is gone, as it is for visitors.
            $cursor = Page::query()->withoutGlobalScope(SiteScope::class)->where('site_id', $page->site_id)->find($cursor->parent_id);
        }

        $names = $page->getTranslations('name');
        $addresses = [];

        foreach ($this->languages->codes() as $code) {
            $prefix = $code === $this->languages->default() ? '' : $code.'/';

            $addresses[$code] = [
                'path' => '/'.$prefix.implode('/', $parts),
                'live' => $live && (string) ($names[$code] ?? '') !== '',
            ];
        }

        return $addresses;
    }

    /**
     * The path of every page of the current site, without a language and a
     * leading slash: what the preview of an address is built on.
     *
     * @return array<int,string> page id => "about/team"
     */
    public function paths(): array
    {
        $rows = Page::query()->get(['id', 'parent_id', 'code'])->keyBy('id');
        $paths = [];

        foreach ($rows as $id => $row) {
            $parts = [];

            for ($cursor = $row; $cursor !== null && count($parts) < self::MAX_DEPTH; $cursor = $rows->get($cursor->parent_id ?? '')) {
                array_unshift($parts, (string) $cursor->code);
            }

            $paths[$id] = implode('/', $parts);
        }

        return $paths;
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Pages\Fields;

use Atrium\Admin\Auth\Permissions;
use Atrium\Admin\Contracts\KeepsOwnValue;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\Fields\FieldContext;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Support\Sites;
use Atrium\Pages\Addresses\AddressHistory;
use Atrium\Pages\Addresses\PageAddresses;
use Atrium\Pages\Models\Page;
use Atrium\Pages\PageTree;
use Atrium\Seo\Models\Redirect;
use Atrium\Seo\Redirects\RedirectMap;
use Atrium\Seo\Support\Paths;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * The old addresses that lead to a page, on the page's own form: the SEO
 * module's redirects whose target is this page. Editors add the addresses a
 * page has had elsewhere ("/promo-2025"), switch them off or remove them.
 *
 * The rows are the redirect manager's own (SEO → Redirects): nothing is kept
 * twice. The field follows the redirects' permissions: hidden without
 * "seo_redirects.view", and each of adding, changing and removing needs its
 * own.
 */
final class OldAddressesField extends Field implements KeepsOwnValue
{
    public const MAX_ADDRESSES = 100;

    /** An address that leads to a page redirects: 410 leads nowhere. */
    public const STATUSES = [301, 302, 307, 308];

    private const MODULE = 'seo_redirects';

    public function getType(): string
    {
        return 'oldAddresses';
    }

    public function shouldShowOnCreate(): bool
    {
        return parent::shouldShowOnCreate() && $this->mayBeSeen();
    }

    public function shouldShowOnEdit(): bool
    {
        return parent::shouldShowOnEdit() && $this->mayBeSeen();
    }

    /**
     * @return array<int,mixed>
     */
    public function getValidationRules(?FieldContext $context = null): array
    {
        return [...$this->baseValidationRules($context), 'array', 'list', 'max:'.self::MAX_ADDRESSES, static function (string $attribute, mixed $value, Closure $fail): void {
            foreach (is_array($value) ? $value : [] as $address) {
                $source = is_array($address) ? ($address['source'] ?? null) : null;

                if (! is_string($source) || trim($source) === '' || mb_strlen($source) > 2048) {
                    $fail(__('atrium-pages::pages.addresses.errors.source'));

                    return;
                }

                if (isset($address['status']) && ! in_array((int) $address['status'], self::STATUSES, true)) {
                    $fail(__('atrium-pages::pages.addresses.errors.status'));

                    return;
                }
            }
        }];
    }

    public function readValue(Model $record): array
    {
        if (! $record instanceof Page) {
            return [];
        }

        return $this->leadingTo($record)->map(static fn (array $row): array => [
            'source' => $row[0]->source,
            'status' => $row[0]->status,
            'language' => $row[1],
            'active' => $row[0]->active,
        ])->values()->all();
    }

    public function writeValue(Model $record, mixed $value): void
    {
        if (! $record instanceof Page || ! is_array($value)) {
            return;
        }

        $addresses = app(PageAddresses::class)->of($record);

        // A page that stands nowhere has nothing to lead to.
        if ($addresses === []) {
            return;
        }

        // What the save has just done about a changed address stands.
        $decided = app(AddressHistory::class)->take($record);
        $rows = $this->leadingTo($record);
        $sent = [];

        foreach ($value as $address) {
            if (is_array($address)) {
                $sent[Redirect::cleanSource((string) $address['source'])] ??= $address;
            }
        }

        // Removals first: an address retyped is one removed and one added.
        if ($this->may(Permissions::DELETE)) {
            foreach ($rows->diffKeys($sent)->diffKeys($decided) as $row) {
                $row[0]->delete();
            }
        }

        foreach (array_diff_key($sent, $decided) as $source => $address) {
            $this->put($record, $addresses, (string) $source, $address, $rows->get($source));
        }
    }

    public function valueSchema(): array
    {
        return [
            'schema' => ['type' => 'array', 'maxItems' => self::MAX_ADDRESSES, 'items' => [
                'type' => 'object',
                'properties' => [
                    'source' => ['type' => 'string', 'maxLength' => 2048],
                    'status' => ['type' => 'integer', 'enum' => self::STATUSES],
                    'language' => ['type' => 'string'],
                    'active' => ['type' => 'boolean'],
                ],
                'required' => ['source'],
            ]],
            'note' => 'The old addresses that redirect to this page: send the whole list. "source" is a path of the site ("/old-page", "/old/*"), "language" the language version of the page it leads to. An address left out is removed. These are the redirects of the "seo_redirects" module, with its permissions.',
        ];
    }

    protected function getFieldProps(): array
    {
        $statuses = [];

        foreach (self::STATUSES as $status) {
            $statuses[] = ['value' => $status, 'label' => $status.' — '.__('atrium-seo::seo.statuses.'.$status)];
        }

        return [
            'statuses' => $statuses,
            'languages' => app(ContentLanguages::class)->all()->map(static fn ($language): array => ['code' => $language->code, 'name' => $language->name])->values()->all(),
            'maxAddresses' => self::MAX_ADDRESSES,
            'canCreate' => $this->may(Permissions::CREATE),
            'canUpdate' => $this->may(Permissions::UPDATE),
            'canDelete' => $this->may(Permissions::DELETE),
        ];
    }

    private function mayBeSeen(): bool
    {
        return app(Permissions::class)->currentMay(self::MODULE, Permissions::VIEW) !== false;
    }

    private function may(string $action): bool
    {
        return app(Permissions::class)->currentMay(self::MODULE, $action) === true;
    }

    /**
     * The redirects of the current site that lead to the page, by source:
     * each with the language of the page's address it leads to.
     *
     * @return Collection<string,array{0:Redirect,1:string}>
     */
    private function leadingTo(Page $page): Collection
    {
        if (! $page->exists) {
            return new Collection;
        }

        $root = app(Sites::class)->current()->url();
        $targets = [];

        foreach (app(PageAddresses::class)->of($page) as $language => $address) {
            foreach (['', '/', '/*'] as $end) {
                $targets[$address['path'].$end] = $language;
                $targets[$root.$address['path'].$end] = $language;
            }
        }

        $rows = [];

        foreach (Redirect::query()->whereIn('target', array_keys($targets))->whereIn('status', self::STATUSES)->orderBy('source')->get() as $redirect) {
            // A database may find a target in another spelling of the address.
            $language = $targets[$redirect->target] ?? null;

            if ($language !== null) {
                $rows[$redirect->source] = [$redirect, $language];
            }
        }

        return new Collection($rows);
    }

    /**
     * Adds an address or changes the one there is, if this administrator may.
     *
     * @param  array<string,array{path:string,live:bool}>  $addresses  of the page
     * @param  array<array-key,mixed>  $sent
     * @param  array{0:Redirect,1:string}|null  $row
     */
    private function put(Page $page, array $addresses, string $source, array $sent, ?array $row): void
    {
        $default = app(ContentLanguages::class)->default();
        $language = is_string($sent['language'] ?? null) && isset($addresses[$sent['language']]) ? $sent['language'] : $default;
        $status = (int) ($sent['status'] ?? 301);
        $active = filter_var($sent['active'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if ($row !== null && $row[0]->status === $status && $row[0]->active === $active && $row[1] === $language) {
            return;
        }

        if (! $this->may($row === null ? Permissions::CREATE : Permissions::UPDATE)) {
            return;
        }

        if ($row === null) {
            $this->refuseTaken($page, $addresses, $source);
        }

        $redirect = $row[0] ?? new Redirect(['source' => $source]);
        $target = $addresses[$language]['path'].(str_ends_with($source, '/*') ? '/*' : '');
        $loop = $active ? app(RedirectMap::class)->loopWith($source, $target, $redirect->id, $page->site_id) : null;

        if ($loop !== null) {
            $this->refuse('loop', ['chain' => implode(' → ', $loop)]);
        }

        $redirect->fill(['target' => $target, 'status' => $status, 'active' => $active])->save();
    }

    /**
     * A new old address has to be free: not the home page, not an address of
     * this page or of another one on the site, and not redirected elsewhere.
     *
     * @param  array<string,array{path:string,live:bool}>  $addresses
     */
    private function refuseTaken(Page $page, array $addresses, string $source): void
    {
        // Letters are compared as the redirects match them: A to Z in any case.
        $folder = str_ends_with($source, '/*') ? substr($source, 0, -2) : null;
        $path = strtolower($folder ?? $source);

        if ($source === '/' || $path === '') {
            $this->refuse('home');
        }

        foreach ($addresses as $address) {
            $own = strtolower($address['path']);

            if ($own === $path || ($folder !== null && str_starts_with($own, $path.'/'))) {
                $this->refuse('own', ['source' => $source]);
            }
        }

        if ($this->isPage($path)) {
            $this->refuse('page', ['source' => $source]);
        }

        // In any spelling, as the redirects match addresses.
        $elsewhere = Redirect::query()->where(static fn (Builder $query): Builder => $query
            ->where('source_hash', Paths::hash($source))
            ->orWhereRaw('LOWER(source) = LOWER(?)', [$source]))->first();

        if ($elsewhere !== null) {
            $this->refuse('taken', ['source' => $source, 'target' => $elsewhere->target ?? $elsewhere->status]);
        }
    }

    /**
     * Whether a visitor opens a page at a path, in any spelling (the
     * redirects match addresses regardless of case) and below any language's
     * prefix.
     */
    private function isPage(string $path): bool
    {
        $languages = app(ContentLanguages::class);
        $default = $languages->default();
        $path = trim($path, '/');
        $other = collect($languages->codes())->first(
            static fn (string $code): bool => $code !== $default && str_starts_with($path, strtolower($code).'/'),
        );

        if ($other !== null) {
            $path = substr($path, strlen($other) + 1);
        }

        foreach (app(PageAddresses::class)->paths() as $stored) {
            if (strtolower($stored) === $path) {
                return app(PageTree::class)->find($stored) !== null;
            }
        }

        return false;
    }

    /**
     * @param  array<string,string|int>  $with
     */
    private function refuse(string $reason, array $with = []): never
    {
        throw ValidationException::withMessages([$this->getName() => __('atrium-pages::pages.addresses.errors.'.$reason, $with)]);
    }
}

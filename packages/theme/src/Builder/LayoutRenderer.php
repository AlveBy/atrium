<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Builder;

use Atrium\Admin\Builder\BlockContext;
use Atrium\Admin\Builder\BlockType;
use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Builder\Layout;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Admin\Support\Locales;
use Atrium\Language\FormulaError;
use Atrium\Language\Problem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\HtmlString;
use Illuminate\View\Factory;
use RuntimeException;
use Throwable;

/**
 * Draws a page's tree (Atrium\Admin\Builder\Layout) on the server: sections,
 * columns and blocks, set up for each screen width (ScreenRules), with the
 * styles and scripts of the block types the page uses and of no others. A block of an unknown type, and one that fails, is
 * left out and told to the log; the rest of the page is drawn.
 *
 * A block with a condition (Visibility) is drawn only when it is true. When
 * the condition cannot be worked out, a visitor does not get the block; the
 * preview of the page editor shows what is wrong in its place.
 *
 * Call it before the page's view is rendered, as the controller of the pages
 * module does: a view that fails inside makes Laravel forget the sections of
 * the views around it.
 */
final class LayoutRenderer
{
    /** Kept among the factory's "rendered once" marks to see it was reset. */
    private const MARK = 'atrium.site.layout';

    public function __construct(
        private readonly BlockTypes $types,
        private readonly ContentLanguages $languages,
        private readonly Factory $views,
        private readonly Filesystem $files,
        private readonly Visibility $visibility,
        private readonly Locales $locales,
    ) {}

    /**
     * The tree as HTML in the current language.
     *
     * @param  array<int,array<array-key,mixed>>  $sections  Layout::sections()
     * @param  Model|null  $record  whose page it is, for the conditions of its blocks
     */
    public function render(array $sections, ?Model $record = null): HtmlString
    {
        $grid = __DIR__.'/../../resources/css/builder/layout.css';
        $assets = ['styles' => [$grid => $this->files->get($grid)], 'scripts' => []];
        $unknown = [];

        // One render for all the blocks: what a view marks @once (the script
        // of a form) is printed once however many blocks ask for it.
        $this->views->incrementRender();

        try {
            $conditions = $this->conditions($sections, $record);
            $page = $this->blocks($sections, $conditions);
            $drawn = [];
            $sectionRules = ScreenRules::of($sections, ['padding', 'gap']);

            foreach ($sections as $s => $section) {
                $columns = [];
                $nodes = Layout::nodes($section['columns'] ?? null);
                $columnRules = ScreenRules::of($nodes, ['span', 'gap']);

                foreach ($nodes as $c => $column) {
                    $blocks = [];
                    $inside = Layout::nodes($column['blocks'] ?? null);
                    // A block that is left out keeps its place in the count.
                    $blockRules = ScreenRules::of($inside);

                    foreach ($inside as $b => $block) {
                        $shown = $conditions[$s][$c][$b] ?? true;
                        $one = match (true) {
                            $shown === true => $this->block($block, new BlockContext($this->id($block), $this->span($column), $page), $assets, $unknown),
                            $shown === false => null,
                            default => $this->broken($block, $shown, $assets),
                        };

                        if ($one !== null) {
                            $blocks[] = $one + $blockRules[$b];
                        }
                    }

                    $columns[] = $columnRules[$c] + [
                        'id' => $this->id($column),
                        'span' => $this->span($column),
                        'blocks' => $blocks,
                    ];
                }

                $drawn[] = $sectionRules[$s] + [
                    'id' => $this->id($section),
                    'width' => $this->choice($section, 'width', Layout::WIDTHS, 'default'),
                    'tone' => $this->choice($section, 'tone', Layout::TONES, 'plain'),
                    'columns' => $columns,
                ];
            }

            return new HtmlString($this->views->make('atrium-theme::builder.layout', [
                'sections' => $drawn,
                'styles' => implode("\n", $assets['styles']),
                'scripts' => $assets['scripts'],
            ])->render());
        } finally {
            $this->views->decrementRender();
            $this->views->flushStateIfDoneRendering();
        }
    }

    /**
     * What the conditions say, by the place of their block: whether it is
     * shown, or, in the editor's preview, what is wrong with the condition. A
     * block with no condition is not in the answer.
     *
     * @param  array<int,array<array-key,mixed>>  $sections
     * @return array<int,array<int,array<int,bool|array<int,Problem>>>>
     */
    private function conditions(array $sections, ?Model $record): array
    {
        $found = [];
        $context = null;

        foreach ($sections as $s => $section) {
            foreach (Layout::nodes($section['columns'] ?? null) as $c => $column) {
                foreach (Layout::nodes($column['blocks'] ?? null) as $b => $block) {
                    $source = $this->setting($block, Visibility::SETTING);

                    if (! Visibility::isSet($source)) {
                        continue;
                    }

                    try {
                        $context ??= $this->visibility->context($record);
                        $found[$s][$c][$b] = $this->visibility->holds($source, $context);
                    } catch (Throwable $error) {
                        $found[$s][$c][$b] = $this->failed($block, $error);
                    }
                }
            }
        }

        return $found;
    }

    /**
     * @param  array<array-key,mixed>  $block
     * @return false|array<int,Problem>
     */
    private function failed(array $block, Throwable $error): false|array
    {
        $preview = request()->routeIs('admin.*.builder.preview');

        // The editor reads what is wrong with a formula on the page; the rest is for the log.
        if (! $preview || ! $error instanceof FormulaError) {
            report(new RuntimeException("The condition of the block \"{$this->id($block)}\" could not be worked out.", previous: $error));
        }

        if (! $preview) {
            return false;
        }

        return $error instanceof FormulaError ? $error->problems : [];
    }

    /**
     * What the editor's preview shows in place of a block whose condition
     * cannot be worked out, in the language of the panel.
     *
     * @param  array<array-key,mixed>  $block
     * @param  array<int,Problem>  $problems
     * @param  array{styles:array<string,string>,scripts:array<string,string>}  $assets
     * @return array{id:string,type:string,html:string}
     */
    private function broken(array $block, array $problems, array &$assets): array
    {
        $user = auth()->guard(config('atrium.auth.guard', 'admin'))->user();
        $locale = $this->locales->resolve(request(), $user instanceof AdminUser ? $user : null);
        $assets['styles'] += $this->read([__DIR__.'/../../resources/css/builder/condition.css']);

        return [
            'id' => $this->id($block),
            'type' => is_string($block['type'] ?? null) ? $block['type'] : '',
            'html' => $this->views->make('atrium-theme::builder.condition', [
                'language' => str_replace('_', '-', $locale),
                'heading' => __('atrium-theme::builder.condition.broken', [], $locale),
                'messages' => array_map(static fn (Problem $problem): string => $problem->message($locale), $problems),
            ])->render(),
        ];
    }

    /**
     * Every block of the page, in its order, for the types that ask what else
     * is on it: a block its condition leaves out is not on it.
     *
     * @param  array<int,array<array-key,mixed>>  $sections
     * @param  array<int,array<int,array<int,bool|array<int,Problem>>>>  $conditions
     * @return array<int,array{id:string,type:string,settings:array<array-key,mixed>}>
     */
    private function blocks(array $sections, array $conditions): array
    {
        $blocks = [];

        foreach ($sections as $s => $section) {
            foreach (Layout::nodes($section['columns'] ?? null) as $c => $column) {
                foreach (Layout::nodes($column['blocks'] ?? null) as $b => $block) {
                    if (($conditions[$s][$c][$b] ?? true) !== true) {
                        continue;
                    }

                    $blocks[] = [
                        'id' => $this->id($block),
                        'type' => is_string($block['type'] ?? null) ? $block['type'] : '',
                        'settings' => is_array($block['settings'] ?? null) ? $block['settings'] : [],
                    ];
                }
            }
        }

        return $blocks;
    }

    /**
     * @param  array<array-key,mixed>  $block
     * @param  array{styles:array<string,string>,scripts:array<string,string>}  $assets
     * @param  array<string,string>  $unknown  type => the block it was reported for
     * @return array{id:string,type:string,html:string}|null
     */
    private function block(array $block, BlockContext $context, array &$assets, array &$unknown): ?array
    {
        $id = $context->id;
        $key = is_string($block['type'] ?? null) ? $block['type'] : '';
        $type = $this->types->get($key);

        if ($type === null) {
            if (! isset($unknown[$key])) {
                $unknown[$key] = $id;
                report(new RuntimeException("No block type \"{$key}\": the block \"{$id}\" is left out of the page."));
            }

            return null;
        }

        $this->views->markAsRenderedOnce(self::MARK);

        try {
            $data = $type->dataFor($this->settings($type, $block['settings'] ?? null), $context);

            if ($data === null) {
                return null;
            }

            $html = $this->views->make($type->view(), $data)->render();
            $styles = $this->read($type->styles());
            $scripts = $this->read($type->scripts());
            $assets['styles'] += $styles;
            $assets['scripts'] += $scripts;

            return ['id' => $id, 'type' => $key, 'html' => $html];
        } catch (Throwable $error) {
            report(new RuntimeException("The block \"{$id}\" of the type \"{$key}\" could not be drawn.", previous: $error));

            return null;
        } finally {
            // A view that failed made the factory reset itself: count anew.
            if (! $this->views->hasRenderedOnce(self::MARK)) {
                $this->views->incrementRender();
            }
        }
    }

    /**
     * @param  array<int,string>  $paths
     * @return array<string,string> path => contents
     */
    private function read(array $paths): array
    {
        $contents = [];

        foreach ($paths as $path) {
            $contents[$path] = $this->files->get($path);
        }

        return $contents;
    }

    /**
     * The stored settings, with the translatable ones in the visitor's
     * language, or in the default one where it is not written.
     *
     * @return array<array-key,mixed>
     */
    private function settings(BlockType $type, mixed $settings): array
    {
        $settings = is_array($settings) ? $settings : [];

        foreach ($type->translatable() as $name) {
            $settings[$name] = $this->translated($settings[$name] ?? null);
        }

        return $settings;
    }

    private function translated(mixed $values): mixed
    {
        if (! is_array($values)) {
            return null;
        }

        foreach ([app()->getLocale(), $this->languages->default()] as $language) {
            $value = $values[$language] ?? null;

            if ($value !== null && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param  array<array-key,mixed>  $node
     */
    private function id(array $node): string
    {
        return is_string($node['id'] ?? null) ? $node['id'] : '';
    }

    /**
     * @param  array<array-key,mixed>  $node
     */
    private function setting(array $node, string $name): mixed
    {
        return is_array($node['settings'] ?? null) ? ($node['settings'][$name] ?? null) : null;
    }

    /**
     * @param  array<array-key,mixed>  $node
     * @param  array<int,string>  $allowed
     */
    private function choice(array $node, string $name, array $allowed, string $default): string
    {
        $value = $this->setting($node, $name);

        return in_array($value, $allowed, true) ? $value : $default;
    }

    /**
     * @param  array<array-key,mixed>  $column
     */
    private function span(array $column): int
    {
        $span = $this->setting($column, 'span');

        return is_numeric($span) && in_array((int) $span, range(1, Layout::MAX_COLUMNS), true) ? (int) $span : Layout::MAX_COLUMNS;
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Seeders;

use Atrium\Admin\Builder\Layout;
use Atrium\Admin\Modules\Soft;
use Atrium\Solutions\SolutionSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * A made-up engineering and construction company in the installer's
 * country: services as pages, six people in two departments, finished
 * projects as albums of the gallery, news, two offices on the map, an
 * estimate request, questions about prices, clients' words and a privacy
 * page. The home page and the contacts are put together from the site
 * builder's blocks: a cost calculator, the projects, the team, the news,
 * the offices on a map and the request form. Texts in
 * solutions/company/content/{locale}.php.
 */
final class CompanySeeder extends SolutionSeeder
{
    /**
     * The people: their key in the texts, department, portrait and whether
     * the text speaks of a woman. The first two founded the company.
     */
    private const PEOPLE = [
        ['founder', 'management', 'company-founder.svg', true],
        ['director', 'management', 'company-director.svg', false],
        ['architect', 'engineers', 'company-architect.svg', true],
        ['engineer', 'engineers', 'company-engineer.svg', false],
        ['site', 'engineers', 'company-site.svg', false],
        ['estimator', 'engineers', 'company-estimator.svg', true],
    ];

    /** The news, newest first, with the picture each one shows. */
    private const STORIES = [
        'library' => ['2026-11-12 09:00:00', 'company-library-1.svg'],
        'heat-pumps' => ['2026-10-03 09:00:00', 'company-house-2.svg'],
        'safety' => ['2026-08-21 09:00:00', 'company-school-3.svg'],
        'apprentices' => ['2026-06-09 09:00:00', 'company-workshop-2.svg'],
    ];

    /** The three services the home page shows first. */
    private const FEATURED = ['design', 'construction', 'renovation'];

    protected function filled(): bool
    {
        return Soft::available(self::PAGE) && (self::PAGE)::query()->withoutGlobalScopes()->where('code', 'services')->exists();
    }

    protected function facts(): array
    {
        $prices = require $this->solution->file('prices.php');

        return [
            ...parent::facts(),
            ':founder' => $this->country->person(0, true),
            ':founder_first' => $this->country->firstName(0, true),
            ':partner' => $this->country->person(1, false),
            ':partner_first' => $this->country->firstName(1, false),
            ':founded' => '2009',
            // US dollars at US prices, in the country's currency and price list.
            ...array_map($this->country->money(...), $prices['fees']),
            ...array_map(fn (int $usd): string => (string) $this->country->amount($usd), $prices['rates']),
        ];
    }

    protected function fill(): void
    {
        $services = $this->page('services', $this->translated('services'), sort: 100, template: 'children');
        $kinds = [];

        foreach (array_keys($this->main()['kinds'] ?? []) as $index => $code) {
            $kinds[$code] = $this->page($code, array_map(
                static fn (array $kind): array => [$kind[0], '<p>'.$kind[1].'</p>'],
                $this->translated("kinds.{$code}"),
            ), $services, ($index + 1) * 10);
        }

        $this->page('about', $this->translated('about'), sort: 300);

        foreach (array_keys($this->main()['legal'] ?? []) as $code) {
            [$name, $content] = $this->mainText("legal.{$code}");
            $this->page($code, [$this->language() => [$name, $content]], sort: 900);
        }

        $this->team();
        $this->projects();

        foreach (self::STORIES as $code => [$date, $picture]) {
            $this->news($code, $date, $this->translated("news.{$code}"), $picture);
        }

        $company = $this->main()['company'] ?? 'company';

        foreach ([0, 1] as $index) {
            $this->office(
                $index === 0 ? 'main' : 'yard',
                (string) $this->mainText('office', [':district' => $this->country->district($index)]),
                $this->country->address($index),
                [$this->country->phone(40 + $index)],
                $this->country->email($index === 0 ? 'office' : 'yard', $company),
                $this->country->location($index),
                (string) $this->mainText('hours'),
            );
        }

        $form = $this->estimateForm();

        $codes = $this->translated('faq.code');
        $category = [];

        foreach ($this->translated('faq.name') as $language => $name) {
            $category[$language] = [$name, $codes[$language] ?? $language];
        }

        $this->questions($category, self::perItem($this->translated('faq.questions')));

        $reviewers = [$this->country->person(6, true), $this->country->person(7, false), $this->country->person(4, false)];

        foreach ($this->mainText('reviews') as $index => [$author, $text]) {
            $this->review(strtr($author, [':name' => $reviewers[$index]]), 5, $text, ['2026-11-20 10:00:00', '2026-10-14 10:00:00', '2026-08-30 10:00:00'][$index]);
        }

        $contacts = $this->page('contacts', $this->translated('contacts'), sort: 400, layout: $this->layout([
            $this->section('plain', [
                $this->column(6, [
                    $this->block('text', ['html' => $this->translated('home.offices')]),
                    ...$this->map(),
                ]),
                $this->column(6, $this->formBlock($form)),
            ]),
        ]));

        $names = $this->translated('home.name');
        $home = [];

        foreach ($this->translated('home.hero') as $language => $hero) {
            $home[$language] = [$names[$language], $hero];
        }

        $this->page('home', $home, sort: 10, layout: $this->home($services, $kinds, $contacts, $form));
    }

    private function team(): void
    {
        $departments = [
            'management' => $this->department($this->translated('departments.management'), 100),
            'engineers' => $this->department($this->translated('departments.engineers'), 200),
        ];

        $company = $this->main()['company'] ?? 'company';

        foreach (self::PEOPLE as $index => [$key, $department, $photo, $woman]) {
            $name = $this->country->person($index, $woman);
            $texts = array_map(static fn (array $text): array => [$name, ...$text], $this->translated("people.{$key}"));

            $this->member(Str::slug(Str::ascii($name)) ?: $key, $texts, $departments[$department], $photo, [
                'email' => $index < 2 ? $this->country->email(Str::slug(Str::ascii($this->country->firstName($index, $woman)), '.') ?: $key, $company) : null,
                'sort' => ($index + 1) * 10,
            ]);
        }
    }

    /**
     * Each finished project is an album of the gallery: three photos, the
     * building finished, inside, and under construction.
     */
    private function projects(): void
    {
        foreach (array_keys($this->main()['projects'] ?? []) as $index => $code) {
            $texts = $this->translated("projects.{$code}");

            $this->album(
                $code,
                array_map(static fn (array $text): array => [$text[0], $text[1]], $texts),
                ["company-{$code}-1.svg", "company-{$code}-2.svg", "company-{$code}-3.svg"],
                array_map(static fn (array $text): array => $text[2], $texts),
                ($index + 1) * 10,
            );
        }
    }

    private function estimateForm(): ?Model
    {
        $services = array_map(
            static fn (array $kinds): string => implode("\n", array_column($kinds, 0)),
            $this->translated('kinds'),
        );
        $label = fn (string $field): array => $this->translated("form.fields.{$field}");

        return $this->form('estimate', (string) $this->mainText('form.name'), $this->translated('form.button'), $this->translated('form.success'), [
            ['name', 'text', $label('name'), true],
            ['phone', 'tel', $label('phone'), true],
            ['email', 'email', $label('email')],
            ['service', 'select', $label('service'), false, $services],
            ['area', 'number', $label('area')],
            ['message', 'textarea', $label('message')],
            ['consent', 'checkbox', $label('consent'), true],
        ]);
    }

    /**
     * The home page: who the company is, its services, the projects, what
     * the work costs, the people and the news, and how to reach it.
     *
     * @param  array<string,Model|null>  $kinds  the services' pages by code
     * @return array<string,mixed>
     */
    private function home(?Model $services, array $kinds, ?Model $contacts, ?Model $form): array
    {
        $what = [];

        foreach (self::FEATURED as $code) {
            $kind = $this->translated("kinds.{$code}");

            $what[] = $this->column(4, [
                $this->block('text', ['html' => array_map(static fn (array $text): string => '<h3>'.e($text[0]).'</h3><p>'.e($text[1]).'</p>', $kind)]),
                ...$this->button($this->translated('home.more'), $kinds[$code] ?? null, 'secondary'),
            ], tablet: true);
        }

        return $this->layout([
            $this->section('plain', [
                $this->column(7, [
                    $this->block('text', ['html' => $this->translated('home.hero')]),
                    ...$this->button($this->translated('home.estimate'), $contacts, 'primary'),
                    ...$this->button($this->translated('home.services'), $services, 'secondary'),
                ]),
                $this->column(5, [
                    $this->block('picture', ['image' => $this->path('company-hero.svg'), 'alt' => $this->translated('home.picture')]),
                ]),
            ]),
            $this->section('tinted', [
                $this->column(12, [$this->block('text', ['html' => $this->translated('home.what')])]),
                ...$what,
            ]),
            $this->section('plain', [
                $this->column(12, [
                    $this->block('text', ['html' => $this->translated('home.projects')]),
                    ...$this->cards(self::ALBUM, ['@picture', '@text']),
                ]),
            ]),
            $this->section('tinted', [
                $this->column(6, [
                    $this->block('text', ['html' => $this->translated('home.calculator')]),
                    ...$this->button($this->translated('home.estimate'), $contacts, 'primary'),
                ]),
                $this->column(6, [$this->calculator()]),
            ]),
            $this->section('plain', [
                $this->column(6, [
                    $this->block('text', ['html' => $this->translated('home.team')]),
                    ...$this->cards(self::MEMBER, ['@picture', '@text']),
                ]),
                $this->column(6, [
                    $this->block('text', ['html' => $this->translated('home.news')]),
                    ...$this->cards(self::NEWS, ['@date', '@text']),
                ]),
            ]),
            $this->section('tinted', [
                $this->column(5, [
                    $this->block('text', ['html' => $this->translated('home.offices')]),
                    ...$this->map(),
                ]),
                $this->column(7, [
                    $this->block('text', ['html' => $this->translated('home.form')]),
                    ...$this->formBlock($form),
                ]),
            ]),
        ]);
    }

    /**
     * What the work costs: the floor area times the price of a square metre
     * of the kind of work chosen, in the country's currency.
     *
     * @return array<string,mixed>
     */
    private function calculator(): array
    {
        return $this->block('calculator', [
            'input1_name' => 'area',
            'input1_label' => $this->translated('home.area'),
            'input1_type' => 'number',
            'input1_default' => '100',
            'input1_min' => '1',
            'input1_max' => '100000',
            'input2_name' => 'work',
            'input2_label' => $this->translated('home.work'),
            'input2_type' => 'choice',
            'input2_options' => $this->translated('home.works'),
            'result1_label' => $this->translated('home.result'),
            'result1_formula' => 'area * work',
            'result1_suffix' => [$this->language() => $this->country->currency],
            'result1_decimals' => 0,
        ]);
    }

    /**
     * A button to a page of the site; none when the page is not there.
     *
     * @param  array<string,string>  $label
     * @return list<array<string,mixed>>
     */
    private function button(array $label, ?Model $page, string $style): array
    {
        return $page === null ? [] : [$this->block('button', [
            'label' => $label,
            'link' => ['type' => 'record', 'model' => $page::class, 'id' => $page->getKey()],
            'style' => $style,
            'new_tab' => false,
        ])];
    }

    /**
     * The three first records of a module as cards; nothing without it.
     *
     * @param  list<string>  $show
     * @return list<array<string,mixed>>
     */
    private function cards(string $model, array $show): array
    {
        return Soft::available($model) ? [$this->block('list', [
            'source' => $model::getAdminRoutePrefix(),
            'per_page' => 3,
            'pages' => false,
            'filtered' => false,
            'show' => $show,
        ])] : [];
    }

    /**
     * The offices on a map of the site's provider.
     *
     * @return list<array<string,mixed>>
     */
    private function map(): array
    {
        return Soft::available(self::STORE) ? [$this->block('map', ['source' => (self::STORE)::getAdminRoutePrefix(), 'zoom' => 13])] : [];
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function formBlock(?Model $form): array
    {
        return $form === null ? [] : [$this->block('form', ['form' => $form->getKey(), 'modal' => false])];
    }

    /**
     * The tree of a page, its nodes numbered from the top: s1, c2, b3, …
     *
     * @param  list<array<string,mixed>>  $sections
     * @return array<string,mixed>
     */
    private function layout(array $sections): array
    {
        $node = 0;

        foreach ($sections as $s => $section) {
            $sections[$s] = ['id' => 's'.++$node, ...$section];

            foreach ($section['columns'] as $c => $column) {
                $sections[$s]['columns'][$c] = ['id' => 'c'.++$node, ...$column];

                foreach ($column['blocks'] as $b => $block) {
                    $sections[$s]['columns'][$c]['blocks'][$b] = ['id' => 'b'.++$node, ...$block];
                }
            }
        }

        return ['version' => Layout::VERSION, 'sections' => $sections];
    }

    /**
     * @param  list<array<string,mixed>>  $columns
     * @return array<string,mixed>
     */
    private function section(string $tone, array $columns): array
    {
        return ['settings' => ['width' => 'default', 'tone' => $tone], 'columns' => $columns];
    }

    /**
     * A column of $span twelfths; on a tablet the whole width, unless it
     * keeps its width there too.
     *
     * @param  list<array<string,mixed>>  $blocks
     * @return array<string,mixed>
     */
    private function column(int $span, array $blocks, bool $tablet = false): array
    {
        $column = ['settings' => ['span' => $span], 'blocks' => $blocks];

        return $span === 12 || $tablet ? $column : [...$column, 'screens' => ['tablet' => ['span' => 12]]];
    }

    /**
     * @param  array<string,mixed>  $settings
     * @return array<string,mixed>
     */
    private function block(string $type, array $settings): array
    {
        return ['type' => $type, 'settings' => $settings];
    }
}

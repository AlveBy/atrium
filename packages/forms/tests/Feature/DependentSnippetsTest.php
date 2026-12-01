<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Forms\Models\Form;
use Atrium\Forms\Support\Snippets;
use Atrium\Forms\Tests\Fixtures\City;
use Atrium\Forms\Tests\Fixtures\Country;
use Atrium\Forms\Tests\ModulesTestCase;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;

/**
 * The markup a developer copies for a form whose lists change: it asks for
 * their choices each time the page is drawn.
 */
final class DependentSnippetsTest extends ModulesTestCase
{
    private Country $germany;

    private Country $france;

    protected function setUp(): void
    {
        parent::setUp();

        $this->germany = Country::query()->create(['name' => 'Germany', 'code' => 'de']);
        $this->france = Country::query()->create(['name' => 'France', 'code' => 'fr']);
    }

    private function dependentForm(): Form
    {
        return $this->formWith([
            ['name' => 'state', 'type' => 'select', 'source' => 'countries', 'required' => true],
            ['name' => 'city', 'type' => 'select', 'depends_on' => 'state', 'source' => 'cities', 'source_filter' => 'country_id', 'required' => true],
            ['name' => 'size', 'type' => 'radio', 'depends_on' => 'state', 'options' => ['en' => "[Germany]\nBig <one>\n[France]\nSmall"]],
            ['name' => 'kind', 'type' => 'radio', 'source' => '@target', 'required' => true],
        ], ['kind' => 'kind']);
    }

    public function test_lists_that_change_are_drawn_by_a_loop_and_say_what_they_depend_on(): void
    {
        $form = $this->dependentForm();
        // The admin in German: the site, and so the snippet, in English.
        app()->setLocale('de');
        $snippets = new Snippets($form);

        $this->assertTrue($snippets->dependent());
        $this->assertStringContainsString(<<<'HTML'
                <div data-field="state">
                    <label for="form-request-state">State</label>
                    <select id="form-request-state" name="fields[state]" required>
                        <option value="">— Choose —</option>
                        @foreach (\Atrium\Forms\Choices\Choices::options('request', 'state') as $choice)
                            <option value="{{ $choice->value }}">{{ $choice->label }}</option>
                        @endforeach
                    </select>
                </div>

                <div data-field="city" data-atrium-depends="state" data-atrium-required>
                    <label for="form-request-city">City</label>
                    <select id="form-request-city" name="fields[city]" data-atrium-first="— First choose: State —">
                        <option value="">— Choose —</option>
                        @foreach (\Atrium\Forms\Choices\Choices::options('request', 'city') as $choice)
                            <option value="{{ $choice->value }}" data-atrium-parent="{{ $choice->parent }}">{{ $choice->label }}</option>
                        @endforeach
                    </select>
                </div>

                <div data-field="size" data-atrium-depends="state">
                    <fieldset><legend>Size</legend>
                        <p data-atrium-first hidden>— First choose: State —</p>
                        @foreach (\Atrium\Forms\Choices\Choices::options('request', 'size') as $choice)
                            <label data-atrium-parent="{{ $choice->parent }}"><input type="radio" name="fields[size]" value="{{ $choice->value }}"> {{ $choice->label }}</label>
                        @endforeach
                    </fieldset>
                </div>

                <div data-field="kind">
                    <fieldset><legend>Kind</legend>
                        @foreach (\Atrium\Forms\Choices\Choices::options('request', 'kind') as $choice)
                            <label><input type="radio" name="fields[kind]" value="{{ $choice->value }}" required> {{ $choice->label }}</label>
                        @endforeach
                    </fieldset>
                </div>
            HTML, $snippets->markup());
    }

    public function test_the_markup_drawn_by_blade_offers_what_there_is_now(): void
    {
        $snippets = new Snippets($this->dependentForm());
        $markup = $snippets->markup();
        // Added after the snippet was copied.
        $berlin = City::query()->create(['name' => ['en' => 'Berlin'], 'active' => true, 'country_id' => $this->germany->id]);
        $this->startSession();

        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="utf-8"?>'.Blade::render($markup), LIBXML_NOERROR);
        $xpath = new DOMXPath($document);
        $read = static fn (string $query): array => array_map(static fn (\DOMNode $node): string => trim((string) $node->textContent), iterator_to_array($xpath->query($query) ?: []));

        $this->assertSame(['— Choose —', 'Germany', 'France'], $read('//select[@name="fields[state]"]/option'));
        $this->assertSame(['Berlin'], $read('//select[@name="fields[city]"]/option[@data-atrium-parent="'.$this->germany->id.'"]'));
        $this->assertSame([(string) $berlin->id], $read('//select[@name="fields[city]"]/option[@data-atrium-parent]/@value'));
        $this->assertSame(['Big <one>'], $read('//label[@data-atrium-parent="'.$this->germany->id.'"]'));
        $this->assertSame(['Small'], $read('//label[@data-atrium-parent="'.$this->france->id.'"]'));
        $this->assertSame(['order', 'delivery'], $read('//input[@name="fields[kind]"]/@value'));
    }

    public function test_a_list_of_records_on_its_own_changes_but_needs_no_script(): void
    {
        $snippets = new Snippets($this->formWith([['name' => 'state', 'type' => 'select', 'source' => 'countries']]));

        $this->assertFalse($snippets->dependent());
        $this->assertStringContainsString("Choices::options('request', 'state')", $snippets->markup());
        $this->assertStringNotContainsString('data-atrium-parent', $snippets->markup());
        $this->assertStringNotContainsString('Germany', $snippets->markup());
    }

    public function test_the_admin_says_a_dependent_list_needs_the_script(): void
    {
        $page = static fn (Form $form): string => view('atrium-forms::admin.snippets', ['snippets' => new Snippets($form)])->render();
        $note = 'data-snippet-depends';

        $this->assertStringContainsString($note, $page($this->dependentForm()));
        $this->assertStringContainsString(e(__('atrium-forms::forms.snippets.depends_note')), $page(Form::query()->sole()->load('fields')));

        Form::query()->sole()->fields()->update(['depends_on' => null]);

        $this->assertStringNotContainsString($note, $page(Form::query()->sole()->load('fields')));
    }
}

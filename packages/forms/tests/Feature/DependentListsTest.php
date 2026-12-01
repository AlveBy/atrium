<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Tests\Feature;

use Atrium\Forms\Http\Controllers\ScriptController;
use Atrium\Forms\Models\Form;
use Atrium\Forms\Models\FormField;
use Atrium\Forms\Models\FormSubmission;
use Atrium\Forms\Tests\ModulesTestCase;
use DOMDocument;
use DOMElement;
use DOMNodeList;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * A list that depends on another, as the site draws it and as it takes it:
 * readable and correct without the script, which narrows it on the page.
 */
final class DependentListsTest extends ModulesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['atrium-forms.per_minute' => 100]);
    }

    private function places(bool $required = true, array $attributes = []): Form
    {
        return $this->formWith([
            ['name' => 'country', 'type' => 'select', 'label' => 'Country', 'options' => "Germany\nFrance\nSpain", 'required' => true],
            ['name' => 'city', 'type' => 'select', 'label' => 'City', 'depends_on' => 'country', 'required' => $required, 'options' => "[France]\nParis\n[Germany]\nBerlin\nBonn"],
            ['name' => 'office', 'type' => 'radio', 'label' => 'Office', 'depends_on' => 'city', 'required' => $required, 'options' => "[Berlin]\nMitte\nSpandau\n[Paris]\nMarais"],
        ], attributes: $attributes);
    }

    private function page(string $tag = '<x-atrium-forms::form code="request" />'): DOMXPath
    {
        request()->setLaravelSession($this->app->make('session.store'));
        $document = new DOMDocument;
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">'.Blade::render($tag));
        libxml_clear_errors();

        return new DOMXPath($document);
    }

    private static function one(DOMXPath $page, string $query): DOMElement
    {
        $found = $page->query($query);
        self::assertInstanceOf(DOMNodeList::class, $found);
        self::assertSame(1, $found->length, $query);
        $element = $found->item(0);
        self::assertInstanceOf(DOMElement::class, $element);

        return $element;
    }

    /**
     * @return list<string>
     */
    private static function texts(DOMXPath $page, string $query): array
    {
        $texts = [];

        foreach ($page->query($query) ?: [] as $node) {
            $texts[] = trim((string) $node->textContent);
        }

        return $texts;
    }

    public function test_without_the_script_a_dependent_list_shows_everything_by_group(): void
    {
        $this->places();
        $page = $this->page();

        $box = self::one($page, '//div[@data-field="city"]');
        $this->assertSame('country', $box->getAttribute('data-atrium-depends'));
        $this->assertTrue($box->hasAttribute('data-atrium-required'));
        $select = self::one($page, '//select[@name="fields[city]"]');
        // The browser must not ask for it: the choices may not go together.
        $this->assertFalse($select->hasAttribute('required'));
        $this->assertSame('— First choose: Country —', $select->getAttribute('data-atrium-first'));
        // In the order of the list above.
        $this->assertSame(['Germany', 'France'], array_map(static fn (DOMElement $group): string => $group->getAttribute('label'), iterator_to_array($page->query('//select[@name="fields[city]"]/optgroup') ?: [])));
        $this->assertSame(['— Choose —', 'Berlin', 'Bonn', 'Paris'], self::texts($page, '//select[@name="fields[city]"]//option'));
        $this->assertSame('Germany', self::one($page, '//option[@value="Bonn"]')->getAttribute('data-atrium-parent'));

        // The list above stands on its own.
        $country = self::one($page, '//select[@name="fields[country]"]');
        $this->assertTrue($country->hasAttribute('required'));
        $this->assertFalse($country->hasAttribute('data-atrium-first'));
        $this->assertFalse(self::one($page, '//div[@data-field="country"]')->hasAttribute('data-atrium-depends'));
        $this->assertSame(0, $page->query('//select[@name="fields[country]"]/optgroup')?->length);
    }

    public function test_dependent_radio_buttons_are_groups_named_after_the_choice_above(): void
    {
        $this->places();
        $page = $this->page();

        $groups = iterator_to_array($page->query('//div[@data-field="office"]//div[@role="group"]') ?: []);
        $this->assertSame(['Paris', 'Berlin'], array_map(static fn (DOMElement $group): string => $group->getAttribute('data-atrium-parent'), $groups));

        foreach ($groups as $group) {
            $heading = self::one($page, '//*[@id="'.$group->getAttribute('aria-labelledby').'"]');
            $this->assertSame($group->getAttribute('data-atrium-parent'), trim($heading->textContent));
        }

        $this->assertSame(['Marais', 'Mitte', 'Spandau'], self::texts($page, '//div[@data-field="office"]//label'));
        $this->assertSame(0, $page->query('//input[@name="fields[office]"][@required]')?->length);
        $hint = self::one($page, '//div[@data-field="office"]//p[@data-atrium-first]');
        $this->assertTrue($hint->hasAttribute('hidden'));
        $this->assertSame('— First choose: City —', trim($hint->textContent));
    }

    public function test_an_optional_dependent_list_says_so(): void
    {
        $this->places(required: false);

        $this->assertFalse(self::one($this->page(), '//div[@data-field="city"]')->hasAttribute('data-atrium-required'));
    }

    /**
     * @return array<string,array{string,bool}>
     */
    public static function tags(): array
    {
        return [
            'plain' => ['<x-atrium-forms::form code="request" />', false],
            'without a reload' => ['<x-atrium-forms::form code="request" ajax />', true],
            'in a window' => ['<x-atrium-forms::form code="request" modal />', true],
        ];
    }

    #[DataProvider('tags')]
    public function test_a_form_with_dependent_lists_brings_the_script(string $tag, bool $sends): void
    {
        $this->places();
        $page = $this->page($tag);

        $this->assertSame(1, $page->query('//script[@src="'.route('atrium.forms.script', ['v' => ScriptController::version()]).'"]')?->length);
        // The script sends it only when asked to.
        $this->assertSame($sends, self::one($page, '//form')->hasAttribute('data-atrium-form'));
        $this->assertSame($sends, self::one($page, '//form')->hasAttribute('novalidate'));
    }

    public function test_a_form_without_dependent_lists_needs_no_script(): void
    {
        $this->formWith([['name' => 'one', 'type' => 'select', 'options' => 'A'], ['name' => 'name', 'type' => 'text']]);

        $this->assertSame(0, $this->page()->query('//script')?->length);
    }

    public function test_a_choice_sent_comes_back_under_its_own_parent_only(): void
    {
        $this->places();
        session()->flashInput(['_form' => 'request', 'fields' => ['country' => 'Germany', 'city' => 'Bonn', 'office' => 'Mitte']]);

        $page = $this->page();

        $this->assertSame('Germany', self::one($page, '//select[@name="fields[country]"]/option[@selected]')->getAttribute('value'));
        $this->assertSame('Bonn', self::one($page, '//select[@name="fields[city]"]//option[@selected]')->getAttribute('value'));
        // Mitte is under Berlin, and Bonn was sent.
        $this->assertSame(0, $page->query('//input[@name="fields[office]"][@checked]')?->length);
    }

    public function test_a_choice_under_another_parent_is_not_picked_again(): void
    {
        $this->places();
        session()->flashInput(['_form' => 'request', 'fields' => ['country' => 'France', 'city' => 'Berlin', 'office' => 'Mitte']]);

        $page = $this->page();

        $this->assertSame(0, $page->query('//select[@name="fields[city]"]//option[@selected]')?->length);
        $this->assertSame('Mitte', self::one($page, '//input[@name="fields[office]"][@checked]')->getAttribute('value'));
    }

    public function test_choices_that_go_together_are_taken(): void
    {
        $this->places();

        $this->post('/forms/request', $this->request_(['country' => 'Germany', 'city' => 'Berlin', 'office' => 'Spandau']))->assertSessionHasNoErrors();

        $this->assertSame(['Germany', 'Berlin', 'Spandau'], array_column(FormSubmission::query()->sole()->data, 'value'));
    }

    /**
     * @return array<string,array{array<string,string>,array<string,string>}>
     */
    public static function apart(): array
    {
        return [
            'a city of another country' => [['country' => 'France', 'city' => 'Berlin'], ['fields.city' => 'This choice does not go with what is chosen in "Country".']],
            'a city of no country' => [['city' => 'Berlin'], ['fields.city' => 'This choice does not go with what is chosen in "Country".']],
            'an office of another city' => [['country' => 'Germany', 'city' => 'Bonn', 'office' => 'Mitte'], ['fields.office' => 'This choice does not go with what is chosen in "City".']],
            'nothing where there is something to choose' => [['country' => 'Germany', 'city' => ''], ['fields.city' => 'The city field is required.']],
        ];
    }

    /**
     * @param  array<string,string>  $fields
     * @param  array<string,string>  $errors
     */
    #[DataProvider('apart')]
    public function test_choices_that_do_not_go_together_are_refused(array $fields, array $errors): void
    {
        $this->places();

        $response = $this->postJson('/forms/request', $this->request_($fields))->assertUnprocessable();

        foreach ($errors as $key => $message) {
            $this->assertContains($message, $response->json('errors')[$key] ?? []);
        }

        $this->assertSame(0, FormSubmission::query()->count());
    }

    public function test_a_list_with_nothing_under_the_choice_above_asks_for_nothing(): void
    {
        $this->places();

        $this->post('/forms/request', $this->request_(['country' => 'Spain']))->assertSessionHasNoErrors();

        $this->assertSame(['Spain', '', ''], array_map(strval(...), array_column(FormSubmission::query()->sole()->data, 'value')));
    }

    public function test_a_list_of_records_takes_only_what_it_offers(): void
    {
        $this->formWith([['name' => 'region', 'type' => 'select', 'source' => 'regions', 'required' => true]]);

        $this->post('/forms/request', $this->request_(['region' => '999']))->assertSessionHasErrorsIn('form-request', ['fields.region']);
        $this->assertSame(0, FormSubmission::query()->count());
    }

    public function test_the_plain_form_of_a_field_still_checks_its_typed_options(): void
    {
        $field = new FormField(['type' => 'select', 'required' => true, 'options' => "A\nB"]);

        $this->assertSame(['required', 'string'], array_slice($field->publicRules(), 0, 2));
        $this->assertSame('in:"A","B"', (string) $field->publicRules()[2]);
    }
}

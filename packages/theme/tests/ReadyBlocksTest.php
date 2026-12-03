<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Tests;

use Atrium\Admin\Builder\BlockType;
use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Builder\LayoutValidator;
use Atrium\Theme\Builder\Groups;
use Atrium\Theme\Builder\LayoutRenderer;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The blocks the ready sections are made of: steps of work, plans with
 * prices, and questions with answers. Each is a few numbered groups of
 * settings (Builder\Groups), folded under the group's name in the editor.
 */
final class ReadyBlocksTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('atrium.content_locales', ['en', 'de']);
    }

    private function type(string $key): BlockType
    {
        $type = $this->app->make(BlockTypes::class)->get($key);
        $this->assertNotNull($type);

        return $type;
    }

    /**
     * The settings of a type by name, as the editor gets them.
     *
     * @return array<string,array<string,mixed>>
     */
    private function fields(string $key): array
    {
        $fields = [];

        foreach ($this->type($key)->fieldsFor([]) as $field) {
            $fields[$field->getName()] = $field->toArray();
        }

        return $fields;
    }

    /**
     * A page with one block, as a visitor gets it.
     *
     * @param  array<string,mixed>  $settings  the words in English
     */
    private function draw(string $key, array $settings): string
    {
        // Stored as an editor saves them: the words of each language apart.
        foreach ($this->type($key)->translatable() as $name) {
            if (isset($settings[$name])) {
                $settings[$name] = ['en' => $settings[$name]];
            }
        }

        $page = [['id' => 's1', 'columns' => [['id' => 'c1', 'blocks' => [['id' => 'b1', 'type' => $key, 'settings' => $settings]]]]]];

        return $this->app->make(LayoutRenderer::class)->render($page)->toHtml();
    }

    /**
     * @param  array<string,mixed>  $settings
     */
    private function publishing(string $key, array $settings): ?string
    {
        $block = ['id' => 'b1', 'type' => $key, 'settings' => $settings, 'screens' => []];
        $layout = ['version' => 1, 'sections' => [['id' => 's1', 'settings' => [], 'screens' => [], 'columns' => [['id' => 'c1', 'settings' => [], 'screens' => [], 'blocks' => [$block]]]]]];

        return $this->app->make(LayoutValidator::class)->problem($layout, null, true);
    }

    /**
     * For each setting of a type: its kind, its group, whether it is needed,
     * its length and the height of its text box.
     *
     * @param  array<string,array<string,mixed>>  $fields
     * @return array<string,array{string,?string,bool,?int,?int}>
     */
    private static function shapes(array $fields): array
    {
        return array_map(static fn (array $field): array => [
            $field['type'], $field['attributes']['group'] ?? null, $field['required'], $field['maxLength'] ?? null, $field['rows'] ?? null,
        ], $fields);
    }

    public function test_the_types_have_names_styles_and_no_scripts(): void
    {
        $css = static fn (string $name): string => (string) realpath(__DIR__."/../resources/css/builder/{$name}.css");

        foreach (['steps' => ['Steps', ['steps']], 'pricing' => ['Plans and prices', ['button', 'pricing']], 'faq' => ['Questions and answers', ['faq']]] as $key => [$label, $styles]) {
            $this->assertSame($label, $this->type($key)->label());
            $this->assertSame(array_map($css, $styles), array_map(realpath(...), $this->type($key)->styles()), $key);
            $this->assertSame([], $this->type($key)->scripts(), $key);
            $this->assertSame("atrium-theme::builder.blocks.{$key}", $this->type($key)->view());
        }
    }

    public function test_the_steps_are_a_layout_and_six_steps_the_first_one_needed(): void
    {
        $fields = $this->fields('steps');
        $expected = ['layout' => ['select', null, false, null, null]];

        foreach (range(1, 6) as $number) {
            $expected["step{$number}_title"] = ['text', "Step {$number}", $number === 1, 255, null];
            $expected["step{$number}_text"] = ['textarea', "Step {$number}", false, 2000, 3];
        }

        $this->assertSame($expected, self::shapes($fields));
        $this->assertSame(['row' => 'In a row', 'column' => 'One under another, as a timeline'], array_column($fields['layout']['options'], 'label', 'value'));
        $this->assertSame('row', $fields['layout']['default']);
        $this->assertSame(['Layout', 'Title', 'Text'], [$fields['layout']['label'], $fields['step3_title']['label'], $fields['step3_text']['label']]);

        $translatable = [];

        foreach (range(1, 6) as $number) {
            array_push($translatable, "step{$number}_title", "step{$number}_text");
        }

        $this->assertSame($translatable, $this->type('steps')->translatable());
    }

    public function test_the_steps_that_have_a_title_are_shown_in_their_layout(): void
    {
        $type = $this->type('steps');

        $this->assertSame([
            'steps' => [1 => ['title' => 'Call', 'text' => 'We answer.'], 3 => ['title' => 'Plan', 'text' => '']],
            'layout' => 'column',
        ], $type->data([
            'layout' => ' column ', 'step1_title' => ' Call ', 'step1_text' => ' We answer. ',
            'step2_title' => '  ', 'step2_text' => 'No title', 'step3_title' => 'Plan', 'step3_text' => ['x'],
            'step0_title' => 'Before', 'step7_title' => 'After',
        ]));
        $this->assertSame('row', $type->data(['step1_title' => 'A', 'layout' => 'grid'])['layout'] ?? null);
        $this->assertSame('row', $type->data(['step1_title' => 'A', 'layout' => ['column']])['layout'] ?? null);
        $this->assertSame('row', $type->data(['step6_title' => 'A'])['layout'] ?? null);
        $this->assertNull($type->data(['step1_text' => 'No title', 'step1_title' => ['A']]));
    }

    public function test_a_visitor_reads_numbered_steps(): void
    {
        $html = $this->draw('steps', ['layout' => 'column', 'step1_title' => '<b>Call</b>', 'step1_text' => "Line one\n<i>two</i>", 'step2_title' => 'Plan']);

        $this->assertStringContainsString('<ol class="b-steps b-steps-column">', $html);
        $this->assertStringContainsString('<span class="b-step-number" aria-hidden="true">1</span>', $html);
        $this->assertStringContainsString('<span class="b-step-number" aria-hidden="true">2</span>', $html);
        $this->assertStringContainsString('<h3 class="b-step-title">&lt;b&gt;Call&lt;/b&gt;</h3>', $html);
        $this->assertStringContainsString('<p class="b-step-text">Line one<br />'."\n".'&lt;i&gt;two&lt;/i&gt;</p>', $html);
        $this->assertSame(1, substr_count($html, '<p class="b-step-text">'));
    }

    public function test_a_step_with_a_text_needs_a_title_in_the_main_language(): void
    {
        $type = $this->type('steps');

        $this->assertNull($type->settingsProblem([]));
        $this->assertNull($type->settingsProblem(['step1_title' => ['en' => 'A'], 'step2_title' => ['en' => 'B'], 'step2_text' => ['en' => 'b']]));
        // Only another language is missing: the page takes the main one there.
        $this->assertNull($type->settingsProblem(['step1_title' => ['en' => 'A'], 'step1_text' => ['de' => 'a']]));
        $this->assertNull($type->settingsProblem(['step0_text' => ['en' => 'a'], 'step7_text' => ['en' => 'a']]));
        $this->assertSame('Step 2 has a text but no title in the main language.', $type->settingsProblem(['step1_title' => ['en' => 'A'], 'step2_title' => ['de' => 'B'], 'step2_text' => ['en' => 'b'], 'step3_text' => ['en' => 'c']]));
        $this->assertSame('Step 6 has a text but no title in the main language.', $type->settingsProblem(['step6_title' => ['en' => ' '], 'step6_text' => ['en' => 'f']]));
        $this->assertSame('Step 1 has a text but no title in the main language.', $type->settingsProblem(['step1_text' => 'a']));
    }

    public function test_the_plans_are_four_each_with_its_texts_and_a_link(): void
    {
        $fields = $this->fields('pricing');
        $expected = [];

        foreach (range(1, 4) as $number) {
            $group = "Plan {$number}";
            $expected += [
                "plan{$number}_name" => ['text', $group, $number === 1, 255, null],
                "plan{$number}_price" => ['text', $group, false, 64, null],
                "plan{$number}_period" => ['text', $group, false, 64, null],
                "plan{$number}_features" => ['textarea', $group, false, 4000, 5],
                "plan{$number}_badge" => ['text', $group, false, 64, null],
                "plan{$number}_button" => ['text', $group, false, 255, null],
                "plan{$number}_link" => ['link', $group, false, null, null],
            ];
        }

        $this->assertSame($expected, self::shapes($fields));
        $this->assertSame(
            ['Name', 'Price', 'For what', 'What is included', 'Mark', 'Button text', 'Button link'],
            array_column(array_slice($fields, 0, 7), 'label'),
        );
        $this->assertSame(
            ['As it should be read, with the currency: $29, 1 500 ₽, from €90.', 'One line for each.', 'Words that make the plan stand out, for example “Chosen most often”. Empty: an ordinary plan.'],
            [$fields['plan2_price']['hint'], $fields['plan2_features']['hint'], $fields['plan2_badge']['hint']],
        );

        $translatable = [];

        foreach (range(1, 4) as $number) {
            foreach (['name', 'price', 'period', 'features', 'badge', 'button'] as $name) {
                $translatable[] = "plan{$number}_{$name}";
            }
        }

        $this->assertSame($translatable, $this->type('pricing')->translatable());
    }

    public function test_the_plans_that_have_a_name_are_shown_with_their_features(): void
    {
        $type = $this->type('pricing');
        $link = ['type' => 'url', 'url' => '/order'];

        $this->assertSame(['plans' => [
            ['name' => 'Start', 'price' => '$19', 'period' => 'a month', 'features' => ['One', 'Two'], 'badge' => '', 'button' => 'Choose', 'href' => '/order'],
            ['name' => 'Pro', 'price' => '', 'period' => '', 'features' => [], 'badge' => 'Best', 'button' => '', 'href' => null],
            ['name' => 'Odd', 'price' => '', 'period' => '', 'features' => [], 'badge' => '', 'button' => 'Go', 'href' => null],
        ]], $type->data([
            'plan1_name' => ' Start ', 'plan1_price' => '$19', 'plan1_period' => 'a month', 'plan1_features' => " One \n\n  \nTwo ", 'plan1_button' => 'Choose', 'plan1_link' => $link,
            // A link without the words of a button draws no button.
            'plan2_name' => 'Pro', 'plan2_badge' => 'Best', 'plan2_link' => $link,
            'plan3_price' => '$5',
            'plan4_name' => 'Odd', 'plan4_button' => 'Go', 'plan4_link' => ['type' => 'url', 'url' => 'javascript:alert(1)'],
            'plan0_name' => 'Before', 'plan5_name' => 'After',
        ]));
        $this->assertNull($type->data(['plan1_price' => '$5']));
        $this->assertNull($type->data([]));
    }

    public function test_a_visitor_sees_the_marked_plan_with_a_filled_button(): void
    {
        $link = ['type' => 'url', 'url' => '/order'];
        $html = $this->draw('pricing', [
            'plan1_name' => 'Start', 'plan1_price' => '$19', 'plan1_features' => "One\nTwo", 'plan1_button' => 'Choose', 'plan1_link' => $link,
            'plan2_name' => '<b>Pro</b>', 'plan2_price' => '$49', 'plan2_period' => 'a month', 'plan2_badge' => 'Best', 'plan2_button' => 'Take', 'plan2_link' => $link,
            'plan3_name' => 'Free',
        ]);

        $this->assertStringContainsString('<div class="b-pricing">', $html);
        $this->assertSame(1, substr_count($html, '<article class="b-plan b-plan-marked">'));
        $this->assertSame(2, substr_count($html, '<article class="b-plan">'));
        $this->assertStringContainsString('<p class="b-plan-badge">Best</p>', $html);
        $this->assertStringContainsString('<h3 class="b-plan-name">&lt;b&gt;Pro&lt;/b&gt;</h3>', $html);
        $this->assertStringContainsString('<p class="b-plan-price"><strong>$19</strong></p>', $html);
        $this->assertStringContainsString('<p class="b-plan-price"><strong>$49</strong> <span>a month</span></p>', $html);
        $this->assertStringContainsString('<li>One</li>', $html);
        $this->assertStringContainsString('<a class="b-button-link b-button-secondary" href="/order">Choose</a>', $html);
        $this->assertStringContainsString('<a class="b-button-link b-button-primary" href="/order">Take</a>', $html);
        $this->assertSame(2, substr_count($html, '<p class="b-plan-action">'));
        $this->assertSame(2, substr_count($html, '<p class="b-plan-price">'));
        $this->assertSame(1, substr_count($html, '<ul class="b-plan-features">'));
    }

    /**
     * @return array<string,array{array<string,mixed>,?string}>
     */
    public static function plans(): array
    {
        $link = ['type' => 'url', 'url' => '/order'];

        return [
            'nothing' => [[], null],
            'a whole plan' => [['plan1_name' => ['en' => 'A'], 'plan1_button' => ['en' => 'Go'], 'plan1_link' => $link], null],
            'a plan without a button' => [['plan1_name' => ['en' => 'A'], 'plan1_price' => ['en' => '$1']], null],
            'a name in another language only' => [['plan1_name' => ['en' => 'A'], 'plan2_name' => ['de' => 'B'], 'plan2_price' => ['en' => '$1']], 'Plan 2 has no name in the main language.'],
            'a period' => [['plan4_period' => ['en' => 'a month']], 'Plan 4 has no name in the main language.'],
            'features' => [['plan1_features' => ['en' => 'x']], 'Plan 1 has no name in the main language.'],
            'a mark' => [['plan1_badge' => ['en' => 'Best']], 'Plan 1 has no name in the main language.'],
            'a button' => [['plan1_button' => ['en' => 'Go']], 'Plan 1 has no name in the main language.'],
            'a nameless plan before a half button' => [['plan1_name' => ['en' => 'A'], 'plan1_button' => ['en' => 'Go'], 'plan2_price' => ['en' => '$1']], 'Plan 2 has no name in the main language.'],
            'words without a link' => [['plan1_name' => ['en' => 'A'], 'plan1_button' => ['en' => 'Go']], 'Plan 1: a button needs both its text in the main language and a link.'],
            'a link without words' => [['plan4_name' => ['en' => 'D'], 'plan4_link' => $link], 'Plan 4: a button needs both its text in the main language and a link.'],
            'words in another language only' => [['plan1_name' => ['en' => 'A'], 'plan1_button' => ['de' => 'Los'], 'plan1_link' => $link], 'Plan 1: a button needs both its text in the main language and a link.'],
            'an empty link' => [['plan1_name' => ['en' => 'A'], 'plan1_button' => ['en' => 'Go'], 'plan1_link' => []], 'Plan 1: a button needs both its text in the main language and a link.'],
            'a link that is text' => [['plan1_name' => ['en' => 'A'], 'plan1_button' => ['en' => 'Go'], 'plan1_link' => '/order'], 'Plan 1: a button needs both its text in the main language and a link.'],
            'plans under other numbers' => [['plan0_button' => ['en' => 'Go'], 'plan5_price' => ['en' => '$1']], null],
        ];
    }

    /**
     * @param  array<string,mixed>  $settings
     */
    #[DataProvider('plans')]
    public function test_a_plan_needs_a_name_and_a_button_both_words_and_link(array $settings, ?string $problem): void
    {
        $this->assertSame($problem, $this->type('pricing')->settingsProblem($settings));
    }

    public function test_the_questions_are_ten_the_first_one_needed(): void
    {
        $fields = $this->fields('faq');
        $expected = ['open' => ['checkbox', null, false, null, null]];

        foreach (range(1, 10) as $number) {
            $expected["item{$number}_question"] = ['text', "Question {$number}", $number === 1, 255, null];
            $expected["item{$number}_answer"] = ['textarea', "Question {$number}", $number === 1, 4000, 4];
        }

        $this->assertSame($expected, self::shapes($fields));
        $this->assertFalse($fields['open']['default']);
        $this->assertSame(['Show the first answer open', 'Question', 'Answer'], [$fields['open']['label'], $fields['item2_question']['label'], $fields['item2_answer']['label']]);

        $translatable = [];

        foreach (range(1, 10) as $number) {
            array_push($translatable, "item{$number}_question", "item{$number}_answer");
        }

        $this->assertSame($translatable, $this->type('faq')->translatable());
    }

    public function test_the_answered_questions_are_shown(): void
    {
        $type = $this->type('faq');

        $this->assertSame([
            'items' => [['question' => 'How?', 'answer' => 'So.'], ['question' => 'Why?', 'answer' => 'Because.']],
            'open' => true,
        ], $type->data([
            'open' => true, 'item1_question' => ' How? ', 'item1_answer' => ' So. ', 'item2_question' => 'When?',
            'item3_answer' => 'Unasked', 'item10_question' => 'Why?', 'item10_answer' => 'Because.', 'item0_question' => 'A', 'item0_answer' => 'B',
        ]));
        $this->assertFalse($type->data(['item1_question' => 'A', 'item1_answer' => 'B', 'open' => 'yes'])['open'] ?? null);
        $this->assertFalse($type->data(['item1_question' => 'A', 'item1_answer' => 'B'])['open'] ?? null);
        $this->assertNull($type->data(['item1_question' => 'A']));
    }

    public function test_a_visitor_opens_a_question_to_read_its_answer(): void
    {
        $settings = ['item1_question' => '<b>How?</b>', 'item1_answer' => "So.\n<i>Then</i>", 'item2_question' => 'Why?', 'item2_answer' => 'Because.'];
        $closed = $this->draw('faq', $settings);
        $open = $this->draw('faq', [...$settings, 'open' => true]);

        $this->assertStringContainsString('<div class="b-faq">', $closed);
        $this->assertStringContainsString('<summary class="b-faq-question">&lt;b&gt;How?&lt;/b&gt;</summary>', $closed);
        $this->assertStringContainsString('<div class="b-faq-answer"><p>So.<br />'."\n".'&lt;i&gt;Then&lt;/i&gt;</p></div>', $closed);
        $this->assertSame(2, substr_count($closed, '<details class="b-faq-item" >'));
        $this->assertSame(1, substr_count($open, '<details class="b-faq-item" >'));
        $this->assertSame(1, substr_count($open, '<details class="b-faq-item"  open >'));
    }

    /**
     * @return array<string,array{array<string,mixed>,?string}>
     */
    public static function questions(): array
    {
        return [
            'nothing' => [[], null],
            'a whole question' => [['item1_question' => ['en' => 'How?'], 'item1_answer' => ['en' => 'So.']], null],
            'an answer only in another language' => [['item1_question' => ['en' => 'How?'], 'item1_answer' => ['en' => 'So.'], 'item2_question' => ['de' => 'Wie?'], 'item2_answer' => ['en' => 'So.']], 'Question 2 has an answer but no question in the main language.'],
            'a question without an answer' => [['item10_question' => ['en' => 'How?']], 'Question 10 has no answer in the main language.'],
            'an answer is missed after a question is' => [['item1_question' => ['en' => 'How?'], 'item2_answer' => ['en' => 'So.']], 'Question 2 has an answer but no question in the main language.'],
            'under other numbers' => [['item0_question' => ['en' => 'A'], 'item11_answer' => ['en' => 'B']], null],
        ];
    }

    /**
     * @param  array<string,mixed>  $settings
     */
    #[DataProvider('questions')]
    public function test_a_question_needs_its_answer_and_an_answer_its_question(array $settings, ?string $problem): void
    {
        $this->assertSame($problem, $this->type('faq')->settingsProblem($settings));
    }

    public function test_a_block_with_a_missing_part_is_not_published_and_a_whole_one_is(): void
    {
        $this->assertNull($this->publishing('steps', ['step1_title' => ['en' => 'Call']]));
        $this->assertStringContainsString('Step 2 has a text but no title', (string) $this->publishing('steps', ['step1_title' => ['en' => 'Call'], 'step2_text' => ['en' => 'b']]));
        $this->assertNotNull($this->publishing('steps', []));
        $this->assertNotNull($this->publishing('faq', ['item1_question' => ['en' => 'How?']]));
        $this->assertNotNull($this->publishing('pricing', ['plan1_price' => ['en' => '$1']]));
        $this->assertNotNull($this->publishing('steps', ['step1_title' => ['en' => str_repeat('a', 256)]]));
    }

    public function test_a_group_is_read_by_its_number_as_text(): void
    {
        $this->assertSame(
            [2 => ['title' => 'B', 'text' => ''], 3 => ['title' => 'C', 'text' => 'c']],
            Groups::of(['x1_title' => ' ', 'x1_text' => 'a', 'x2_title' => 'B', 'x2_text' => 5, 'x3_title' => ' C ', 'x3_text' => 'c ', 'x4_title' => 'D'], 'x', 3, ['title', 'text']),
        );
        $this->assertSame([], Groups::of([], 'x', 2, ['title']));
    }

    public function test_a_group_is_missing_a_setting_only_where_another_is_written(): void
    {
        $settings = ['x1_a' => ['en' => 'A'], 'x2_b' => ['de' => 'b'], 'x3_b' => ['en' => 'b'], 'x3_c' => 'c'];

        $this->assertSame(3, Groups::missing($settings, 'x', 3, 'a', ['b', 'c'], 'en'));
        $this->assertSame(2, Groups::missing($settings, 'x', 3, 'a', ['b', 'c'], 'de'));
        $this->assertNull(Groups::missing($settings, 'x', 2, 'a', ['b', 'c'], 'en'));
        $this->assertNull(Groups::missing($settings, 'x', 3, 'a', [], 'en'));
    }

    public function test_a_setting_is_written_when_the_language_has_words(): void
    {
        $this->assertTrue(Groups::written(['en' => ' A '], 'en'));
        $this->assertTrue(Groups::written('A', 'de'));
        $this->assertFalse(Groups::written(['en' => 'A'], 'de'));
        $this->assertFalse(Groups::written(['en' => " \n "], 'en'));
        $this->assertFalse(Groups::written(['en' => ['A']], 'en'));
        $this->assertFalse(Groups::written(5, 'en'));
        $this->assertFalse(Groups::written(null, 'en'));
    }

    public function test_the_names_of_the_groups_settings_are_in_their_order(): void
    {
        $this->assertSame(['x1_a', 'x1_b', 'x2_a', 'x2_b'], Groups::names('x', 2, ['a', 'b']));
    }
}

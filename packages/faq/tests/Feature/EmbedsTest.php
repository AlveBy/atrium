<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Faq\Tests\Feature;

use Atrium\Admin\Embeds\Embeds;
use Atrium\Admin\Facades\Hook;
use Atrium\Admin\Models\Language;
use Atrium\Faq\Models\Category;
use Atrium\Faq\Tests\Fixtures\NoteEmbed;
use Atrium\Faq\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The forms and blocks an editor put into an answer are drawn in their
 * places wherever the answer is shown.
 */
final class EmbedsTest extends TestCase
{
    private NoteEmbed $notes;

    private Category $delivery;

    protected function setUp(): void
    {
        parent::setUp();

        $this->notes = new NoteEmbed;
        Hook::register(Embeds::REGISTRY, 'note', $this->notes);
        $this->delivery = $this->category('Delivery', 'delivery');
    }

    private function note(string $id, string $type = 'note'): string
    {
        return '<div data-atrium-embed="'.$type.'" data-id="'.$id.'"></div>';
    }

    /**
     * @return array<string,array{string}>
     */
    public static function pages(): array
    {
        return ['the FAQ page' => ['/faq'], 'a category page' => ['/faq/delivery']];
    }

    #[DataProvider('pages')]
    public function test_an_answer_shows_its_embed_in_the_place_of_the_placeholder(string $address): void
    {
        $this->question($this->delivery, 'Who do I ask?', '<p>Before</p>'.$this->note('7').'<p>After</p>');

        $this->get($address)
            ->assertOk()
            ->assertSee('<div class="content"><p>Before</p><style>.note {}</style><aside>NOTE 7</aside><p>After</p></div>', false)
            ->assertDontSee('data-atrium-embed', false);

        $this->assertSame(['7'], $this->notes->drawn);
    }

    #[DataProvider('pages')]
    public function test_what_an_embed_prints_once_is_printed_once_for_all_the_answers(string $address): void
    {
        $this->question($this->delivery, 'Who do I ask?', $this->note('1').$this->note('2'), ['sort' => 100]);
        $this->question($this->delivery, 'And who else?', $this->note('3'), ['sort' => 200]);

        $response = $this->get($address)->assertOk()->assertSeeInOrder(['NOTE 1', 'NOTE 2', 'NOTE 3']);

        $this->assertSame(1, substr_count((string) $response->getContent(), '<style>.note {}</style>'));
        $this->assertSame(['1', '2', '3'], $this->notes->drawn);
    }

    #[DataProvider('pages')]
    public function test_a_placeholder_that_points_at_nothing_leaves_nothing(string $address): void
    {
        $this->question($this->delivery, 'Who do I ask?', '<p>Before</p>'.$this->note('1', 'gone').'<p>After</p>');

        $this->get($address)
            ->assertOk()
            ->assertSee('<div class="content"><p>Before</p><p>After</p></div>', false);

        $this->assertSame([], $this->notes->drawn);
    }

    public function test_the_component_shows_the_embed_of_an_answer(): void
    {
        $this->question($this->delivery, 'Who do I ask?', '<p>Before</p>'.$this->note('7'));

        $html = Blade::render('<x-atrium-faq::questions />');

        $this->assertStringContainsString('<div class="content"><p>Before</p><style>.note {}</style><aside>NOTE 7</aside></div>', $html);
        $this->assertStringNotContainsString('data-atrium-embed', $html);
        $this->assertSame(['7'], $this->notes->drawn);
    }

    public function test_the_answer_of_the_language_of_the_page_gives_the_embeds(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch']);
        $this->question($this->delivery, 'Who do I ask?', $this->note('1'), [
            'question' => ['en' => 'Who do I ask?', 'de' => 'Wen frage ich?'],
            'answer' => ['en' => $this->note('1'), 'de' => $this->note('2')],
        ]);
        app()->setLocale('de');

        $html = Blade::render('<x-atrium-faq::questions />');

        $this->assertStringContainsString('<aside>NOTE 2</aside>', $html);
        $this->assertSame(['2'], $this->notes->drawn);
    }

    #[DataProvider('pages')]
    public function test_the_structured_data_has_the_written_text_without_the_embeds(string $address): void
    {
        $this->question($this->delivery, 'Who do I ask?', $this->note('1')."\n<p>Ask us.</p>\n".$this->note('2', 'gone'));

        $content = (string) $this->get($address)->assertOk()->getContent();

        $this->assertSame('<p>Ask us.</p>', $this->jsonLd($content)['mainEntity'][0]['acceptedAnswer']['text']);
        // The embeds are drawn once, in the answer: not for the search engines.
        $this->assertSame(['1'], $this->notes->drawn);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function answersWithNothingWritten(): array
    {
        $note = '<div data-atrium-embed="note" data-id="1"></div>';

        return [
            'an embed alone' => [$note],
            'with the empty paragraph the editor leaves' => [$note.'<p></p>'],
            'between empty paragraphs' => ['<p> </p>'.$note.'<p> </p>'],
        ];
    }

    #[DataProvider('answersWithNothingWritten')]
    public function test_a_question_answered_by_an_embed_alone_is_shown_but_left_out_of_the_structured_data(string $answer): void
    {
        $this->question($this->delivery, 'Who do I ask?', $answer, ['sort' => 100]);
        $this->question($this->delivery, 'Is it free?', '<p>Yes.</p>', ['sort' => 200]);

        $content = (string) $this->get('/faq')->assertOk()->assertSee('<summary>Who do I ask?</summary>', false)->assertSee('NOTE 1')->getContent();

        $this->assertSame(['Is it free?'], array_column($this->jsonLd($content)['mainEntity'], 'name'));
    }

    public function test_a_page_whose_answers_are_embeds_alone_has_no_structured_data(): void
    {
        $this->question($this->delivery, 'Who do I ask?', $this->note('1'));

        $this->get('/faq')->assertOk()->assertSee('NOTE 1')->assertDontSee('application/ld+json', false);
    }

    public function test_an_answer_without_embeds_keeps_its_place_in_the_structured_data_with_no_words_in_it(): void
    {
        $this->question($this->delivery, 'Where are you?', '<img src="/map.png" alt="">');

        $content = (string) $this->get('/faq')->assertOk()->getContent();

        $this->assertSame('<img src="/map.png" alt="">', $this->jsonLd($content)['mainEntity'][0]['acceptedAnswer']['text']);
    }
}

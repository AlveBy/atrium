<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Faq;

use Atrium\Admin\Cache\Card;
use Atrium\Admin\Embeds\Embeds;
use Atrium\Faq\Models\Category;
use Atrium\Faq\Models\Question;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

/**
 * The questions a visitor sees and their structured data for search
 * engines (schema.org FAQPage).
 */
final class Faq
{
    public function __construct(private readonly Embeds $embeds) {}

    /**
     * Active questions of active categories, in the editors' order: by
     * category, then by sort. Only those asked and answered in the current
     * language.
     *
     * @param  iterable<Category>|null  $categories  every category of the site when null
     * @return Collection<int,Question>
     */
    public function questions(?iterable $categories = null): Collection
    {
        $query = Category::query()->where('active', true)->orderBy('sort')->orderBy('id');

        if ($categories !== null) {
            $query->whereKey(collect($categories)->map(fn (Category $category): mixed => $category->getKey())->all());
        }

        // Ids from the record cache, the questions from their cards.
        $order = collect($query->cachedIds()->ids)->flip();

        return collect(Question::query()
            ->whereIn('category_id', $order->keys())
            ->where('active', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->cachedCards(dependsOn: [Category::class]))
            ->map(static fn (Card $card): Question => $card->model(Question::class))
            ->filter(fn (Question $question): bool => $question->translated('question') !== '' && $question->translated('answer') !== '')
            ->sortBy(fn (Question $question): int => $order[$question->category_id], SORT_NUMERIC)
            ->values();
    }

    /**
     * The structured data has the written text of an answer: the forms and
     * blocks put into it are left out, and so is a question whose answer is
     * nothing but them.
     *
     * @param  iterable<Question>  $questions
     * @return array<string,mixed>
     */
    public function schema(iterable $questions): array
    {
        $entities = [];

        foreach ($questions as $question) {
            $answer = $question->translated('answer');
            $text = trim($this->embeds->strip($answer));

            // An editor leaves an empty paragraph around what it inserts.
            if ($text !== $answer && trim(strip_tags($text)) === '') {
                continue;
            }

            $entities[] = [
                '@type' => 'Question',
                'name' => $question->translated('question'),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $text,
                ],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    /**
     * The FAQPage script tag, or nothing when there are no questions. The
     * JSON escapes "<", so an answer cannot close the tag.
     *
     * @param  iterable<Question>  $questions
     */
    public function jsonLd(iterable $questions): HtmlString
    {
        $schema = $this->schema($questions);

        if ($schema['mainEntity'] === []) {
            return new HtmlString('');
        }

        $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);

        return new HtmlString('<script type="application/ld+json">'.$json.'</script>');
    }
}

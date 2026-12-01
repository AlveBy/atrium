<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Language\Tests\Unit;

use Atrium\Language\RecordFields;
use Atrium\Language\Tests\TestCase;
use Atrium\Language\Types\Type;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;

final class RecordFieldsTest extends TestCase
{
    /**
     * @return array<string,array{string,string|null}>
     */
    public static function fields(): array
    {
        return [
            'text' => ['text', 'text'],
            'textarea' => ['textarea', 'text'],
            'slug' => ['slug', 'text'],
            'color' => ['color', 'text'],
            'content' => ['content', 'text'],
            'wysiwyg' => ['wysiwyg', 'text'],
            'select' => ['select', 'text'],
            'number' => ['number', 'number'],
            'date' => ['date', 'date'],
            'datetime' => ['datetime', 'date'],
            'checkbox' => ['checkbox', 'yes/no'],
            'multiSelect' => ['multiSelect', 'list of text'],
            'a password' => ['password', null],
            'a relation' => ['belongsTo', null],
            'a picture' => ['image', null],
            'no type' => ['', null],
        ];
    }

    #[DataProvider('fields')]
    public function test_a_field_of_a_form_has_a_type_when_a_formula_can_read_it(string $field, ?string $type): void
    {
        $this->assertSame($type, RecordFields::type($field)?->describe('en'));
    }

    /**
     * @return array<string,array{Type,mixed,mixed}>
     */
    public static function values(): array
    {
        $list = Type::listOf(Type::text());

        return [
            'text as it is' => [Type::text(), 'ten', 'ten'],
            'a whole number as text' => [Type::text(), 10, '10'],
            'a fraction as text' => [Type::text(), 1.5, '1.5'],
            'a flag is not text' => [Type::text(), true, true],
            'an empty text' => [Type::text(), null, null],
            'the value of an enum' => [Type::text(), Fixtures\Shade::Dark, 'dark'],
            'the number of an enum' => [Type::number(), Fixtures\Level::High, 2],
            'a number is left alone' => [Type::number(), '12.50', '12.50'],
            'a flag of zero' => [Type::boolean(), 0, false],
            'a flag of one' => [Type::boolean(), 1, true],
            'a flag of zero as text' => [Type::boolean(), '0', false],
            'a flag of one as text' => [Type::boolean(), '1', true],
            'a flag already' => [Type::boolean(), false, false],
            'another number is not a flag' => [Type::boolean(), 2, 2],
            'another text is not a flag' => [Type::boolean(), 'yes', 'yes'],
            'an empty flag' => [Type::boolean(), null, null],
            'a day' => [Type::date(), '2026-12-01', '2026-12-01'],
            'the day of a moment with a space' => [Type::date(), '2026-12-01 13:45:00', '2026-12-01'],
            'the day of a moment with a T' => [Type::date(), '2026-12-01T13:45:00.000000Z', '2026-12-01'],
            'text after a day is not a moment' => [Type::date(), '2026-12-01 soon', '2026-12-01 soon'],
            'text before a day' => [Type::date(), 'on 2026-12-01 13:45', 'on 2026-12-01 13:45'],
            'a number is not a day' => [Type::date(), 20261201, 20261201],
            'a list' => [$list, ['a', 'b'], ['a', 'b']],
            'a list with keys' => [$list, [3 => 'a', 7 => 'b'], ['a', 'b']],
            'a list kept as JSON' => [$list, '["a",5]', ['a', '5']],
            'a list kept as a JSON map' => [$list, '{"x":"a"}', ['a']],
            'nothing chosen' => [$list, '', null],
            'an empty list' => [$list, null, null],
            'broken JSON is left to the run' => [$list, '["a"', '["a"'],
            'the JSON of one text is not a list' => [$list, '"a"', 'a'],
            'a number is not a list' => [$list, 5, 5],
            'a list of flags' => [Type::listOf(Type::boolean()), [1, '0'], [true, false]],
        ];
    }

    #[DataProvider('values')]
    public function test_a_stored_value_is_given_as_the_language_takes_it(Type $type, mixed $stored, mixed $value): void
    {
        $this->assertSame($value, RecordFields::value($type, $stored));
    }

    /**
     * @return array<string,array{Type,mixed,mixed}>
     */
    public static function flags(): array
    {
        return [
            'on' => [Type::boolean(), 'Y', true],
            'off is nothing' => [Type::boolean(), null, false],
            'off is an empty text' => [Type::boolean(), '', false],
            'off is another text' => [Type::boolean(), 'N', false],
            'the letter in another case is off' => [Type::boolean(), 'y', false],
            'a text field has no use for it' => [Type::text(), 'N', 'N'],
        ];
    }

    #[DataProvider('flags')]
    public function test_a_flag_kept_as_a_text_is_on_when_it_holds_that_text(Type $type, mixed $stored, mixed $value): void
    {
        $this->assertSame($value, RecordFields::value($type, $stored, 'Y'));
    }

    public function test_a_moment_itself_is_left_to_the_run(): void
    {
        $moment = new DateTimeImmutable('2026-12-01 13:45:00');

        $this->assertSame($moment, RecordFields::value(Type::date(), $moment));
    }
}

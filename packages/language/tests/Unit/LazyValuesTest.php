<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Language\Tests\Unit;

use Atrium\Language\Context;
use Atrium\Language\Formula;
use Atrium\Language\LazyValues;
use Atrium\Language\Schema;
use Atrium\Language\Tests\TestCase;
use Closure;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;

final class LazyValuesTest extends TestCase
{
    public function test_a_value_is_read_only_when_a_formula_names_its_field(): void
    {
        $read = [];
        $value = static function (string $key, string $value) use (&$read): Closure {
            return static function () use ($key, $value, &$read): string {
                $read[] = $key;

                return $value;
            };
        };
        $values = new LazyValues(['first' => $value('first', 'a'), 'second' => $value('second', 'b')]);
        $context = Context::make(Schema::make()->text('first')->text('second')->text('third'), $values);

        $this->assertSame([], $read);
        $this->assertSame('b', Formula::parse('second')->evaluate($context)->value);
        $this->assertSame(['second'], $read);
        // A field with no value is empty.
        $this->assertNull(Formula::parse('third')->evaluate($context)->value);
        $this->assertSame(['second'], $read);
    }

    public function test_it_tells_which_values_it_has(): void
    {
        $values = new LazyValues(['first' => static fn (): string => 'a']);

        $this->assertTrue(isset($values['first']));
        $this->assertSame('a', $values['first']);
        $this->assertFalse(isset($values['second']));
        $this->assertNull($values->offsetGet('second'));
    }

    /**
     * @return array<string,array{Closure(LazyValues): void}>
     */
    public static function changes(): array
    {
        return [
            'writing' => [static function (LazyValues $values): void {
                $values['first'] = 'b';
            }],
            'removing' => [static function (LazyValues $values): void {
                unset($values['first']);
            }],
        ];
    }

    /**
     * @param  Closure(LazyValues): void  $change
     */
    #[DataProvider('changes')]
    public function test_the_values_cannot_be_changed(Closure $change): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The values of a context cannot be changed.');

        $change(new LazyValues(['first' => static fn (): string => 'a']));
    }
}

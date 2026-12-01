<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Unit;

use Atrium\Gallery\View\Schema;
use JsonException;
use PHPUnit\Framework\TestCase;

/**
 * The structured data as it is printed inside a script of the page.
 */
final class SchemaTest extends TestCase
{
    public function test_words_and_addresses_stay_readable_and_nothing_can_close_the_script(): void
    {
        $this->assertSame(
            '{"name":"Гавань \u003C/script\u003E \u0026","url":"https://example.com/гавань"}',
            Schema::script(['name' => 'Гавань </script> &', 'url' => 'https://example.com/гавань']),
        );
    }

    public function test_a_text_that_is_no_text_is_refused(): void
    {
        $this->expectException(JsonException::class);

        Schema::script(['name' => "\xB1\x31"]);
    }
}

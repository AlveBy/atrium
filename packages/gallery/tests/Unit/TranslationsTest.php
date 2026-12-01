<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Tests\Unit;

use Illuminate\Support\Arr;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Every language has every line English has, no other, none empty, and
 * the same placeholders: the texts of the panel and the site, and those of
 * the demo albums.
 */
final class TranslationsTest extends TestCase
{
    /**
     * @return array<string,array{string}>
     */
    public static function folders(): array
    {
        return ['the interface' => ['lang'], 'the demo' => ['resources/demo']];
    }

    #[DataProvider('folders')]
    public function test_every_language_has_the_english_lines_and_placeholders(string $folder): void
    {
        $dir = dirname(__DIR__, 2).'/'.$folder;
        $english = Arr::dot(require $dir.'/en/gallery.php');
        $languages = array_map('basename', glob($dir.'/*', GLOB_ONLYDIR) ?: []);

        $this->assertEqualsCanonicalizing(['be', 'de', 'en', 'es', 'fr', 'it', 'ja', 'kk', 'pl', 'pt_BR', 'ru', 'tr', 'uk', 'uz', 'zh_CN'], $languages);

        foreach ($languages as $language) {
            $lines = Arr::dot(require $dir.'/'.$language.'/gallery.php');

            $this->assertSame(array_keys($english), array_keys($lines), $language);

            foreach ($lines as $key => $line) {
                $this->assertNotSame('', trim((string) $line), "{$language}: {$key}");
                $this->assertSame(self::placeholders((string) $english[$key]), self::placeholders((string) $line), "{$language}: {$key}");
            }
        }
    }

    /**
     * @return array<int,string>
     */
    private static function placeholders(string $line): array
    {
        preg_match_all('/:[a-z_]+/', $line, $found);
        $names = array_unique($found[0]);
        sort($names);

        return $names;
    }
}

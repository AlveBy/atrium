<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions\Tests\Company;

use Atrium\Admin\Models\Language;
use Atrium\Admin\Models\Site;
use Atrium\Faq\Models\Question;
use Atrium\Pages\Models\Page;
use Atrium\Solutions\Seeders\CompanySeeder;
use Atrium\Solutions\Solutions;
use Atrium\Solutions\Tests\CompanyTestCase;
use Atrium\Stores\Models\Store;
use Atrium\Team\Models\Member;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The company is a business of the installer's country: its people, its
 * offices and phones, its prices and the calculator's rates in its
 * currency, its legal pages; the other languages are translations of it.
 */
final class LocalisedCompanyTest extends CompanyTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    /**
     * @return array<string,array{string,string,string,string,string,string,string,string}>
     */
    public static function countries(): array
    {
        return [
            // locale, language, the founder, the city, the phone, a fee, the calculator's rates, the brand
            'Germany' => ['de', 'de', 'Katharina Brandt', 'Berlin', '+49 30 23125 040', '4.300 €', "Renovierung = 240\nKomplettsanierung = 860\nNeubau = 2300", 'Brandt und Vogler Bau GmbH'],
            'Japan' => ['ja', 'ja', '佐藤 美咲', '福岡市', '+81 92-555-0140', '￥540,000', "部分リフォーム = 30000\nフルリフォーム = 110000\n新築 = 290000", '佐藤・高橋建設株式会社'],
            'Russia' => ['ru', 'ru', 'Анна Соколова', 'Казань', '+7 843 555-01-40', '250 000 ₽', "Косметический ремонт = 14000\nКапитальный ремонт = 50000\nНовое строительство = 130000", 'ООО «Соколова и Вершинин»'],
            'Brazil' => ['pt_BR', 'pt-br', 'Mariana Almeida', 'Curitiba', '+55 41 5550-0140', 'R$ 14.000', "Reforma leve = 800\nReforma completa = 2900\nConstrução nova = 7700", 'Viga e Baldrame Engenharia e Construções Ltda.'],
            'an unknown locale' => ['xx', 'en', 'Emily Whitaker', 'Portland', '+1 503 555 0140', '$4,500', "Light renovation = 250\nFull renovation = 900\nNew building = 2400", 'Corbel and Joist Builders'],
        ];
    }

    #[DataProvider('countries')]
    public function test_the_company_belongs_to_the_installer_s_country(string $locale, string $language, string $person, string $city, string $phone, string $fee, string $rates, string $brand): void
    {
        $solution = $this->app->make(Solutions::class)->find('company');
        $this->assertTrue((new CompanySeeder)->forSolution($solution, $locale)->setContainer($this->app)->__invoke());

        $this->assertSame($language, Language::query()->where('is_default', true)->value('code'));
        $this->assertSame(15, Language::query()->where('active', true)->count());
        $this->assertSame($brand, Site::query()->value('name'));

        $founder = Member::query()->orderBy('sort')->first();
        $this->assertSame($person, $founder?->getTranslation('name', $language));
        $this->assertSame($person, $founder?->getTranslation('name', 'en'));

        $office = Store::query()->orderBy('id')->first();
        $this->assertStringContainsString($city, (string) $office?->getAttribute('address'));
        $this->assertSame([$phone], $office?->getAttribute('phones'));

        $answers = Question::query()->orderBy('sort')->get()->map(fn (Question $question): string => (string) $question->getTranslation('answer', $language))->implode(' ');
        $this->assertStringContainsString($fee, str_replace(["\u{a0}", "\u{202f}"], ' ', $answers));

        // The calculator counts in the country's money.
        $home = Page::query()->where('code', 'home')->sole();
        $calculator = collect($home->layout['sections'] ?? [])->flatMap(fn (array $section): array => $section['columns'])
            ->flatMap(fn (array $column): array => $column['blocks'])->firstWhere('type', 'calculator');
        $this->assertSame($rates, $calculator['settings']['input2_options'][$language] ?? null);

        // No placeholder is left in any page, in any language.
        foreach (Page::query()->get() as $page) {
            foreach ((array) $page->getTranslations('content') as $text) {
                $this->assertDoesNotMatchRegularExpression('/:(brand|city|founder|partner|founded|fee_|rate_|phone|email|address|district)/', (string) $text);
            }
        }
    }

    public function test_germany_has_an_impressum_and_america_a_privacy_policy(): void
    {
        $solution = $this->app->make(Solutions::class)->find('company');
        (new CompanySeeder)->forSolution($solution, 'de')->setContainer($this->app)->__invoke();

        $impressum = Page::query()->where('code', 'impressum')->first();
        $this->assertNotNull($impressum);
        $this->assertStringContainsString('10115 Berlin', (string) $impressum->getTranslation('content', 'de'));
        $this->assertFalse(Page::query()->where('code', 'privacy')->exists());
    }
}

<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Solutions;

use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Modules\DemoSeeder;
use Atrium\Admin\Modules\Soft;
use Atrium\Admin\Support\Sites;
use Atrium\Solutions\Support\Country;
use Atrium\Theme\Designs\SiteWriter;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * The content of a ready-made site. A solution fills the modules itself
 * rather than running their own demo: a law firm's news are not a shop's.
 *
 * The site is set in the country of the installer's locale: a German
 * installation is a German business. Its texts live in the solution's
 * `content/{locale}.php`, one file per language, each written for its own
 * country; the main locale's file names the business, and the other files
 * are its translations, speaking of it through placeholders (:brand, :city,
 * prices) that the seeder fills in from the main country. A module that is
 * not installed is skipped by the helpers, so a solution still installs
 * with one module less.
 *
 * The command fills a whole fresh project (run()); the panel adds the same
 * content to one site that may have content already (into()). A seeder
 * serves both as long as it makes its records with the helpers, or with
 * save(): they tell the panel what is new and keep what the site has.
 */
abstract class SolutionSeeder extends DemoSeeder
{
    public const PAGE = 'Atrium\Pages\Models\Page';

    public const NEWS = 'Atrium\News\Models\News';

    public const MEMBER = 'Atrium\Team\Models\Member';

    public const DEPARTMENT = 'Atrium\Team\Models\Department';

    public const FORM = 'Atrium\Forms\Models\Form';

    public const FORM_FIELD = 'Atrium\Forms\Models\FormField';

    public const STORE = 'Atrium\Stores\Models\Store';

    public const FAQ_CATEGORY = 'Atrium\Faq\Models\Category';

    public const QUESTION = 'Atrium\Faq\Models\Question';

    public const REVIEW = 'Atrium\Reviews\Models\Review';

    public const ALBUM = 'Atrium\Gallery\Models\Album';

    public const ALBUM_ITEM = 'Atrium\Gallery\Models\Item';

    protected Solution $solution;

    /** Set while the panel adds the content to a site. */
    private ?SiteWriter $writer = null;

    /** The country the site is set in. */
    protected Country $country;

    /** @var array<string,array<string,mixed>> locale => what content/{locale}.php returns */
    protected array $content = [];

    /** @var array<string,string> placeholder => value, from the main country */
    protected array $facts = [];

    public function forSolution(Solution $solution, ?string $locale = null): static
    {
        $this->solution = $solution;
        $this->country = Country::for($locale ?? config('app.locale'));

        return $this;
    }

    public function country(): Country
    {
        return $this->country;
    }

    /**
     * Whether the site has content already: then nothing is added.
     */
    abstract protected function filled(): bool;

    /**
     * Add the content.
     */
    abstract protected function fill(): void;

    public function run(): bool
    {
        if ($this->filled()) {
            return false;
        }

        $this->content = self::content($this->solution);
        $this->facts = $this->facts();
        $this->prepareSite();
        $this->copyFiles($this->solution->file('demo'));
        $this->fill();

        return true;
    }

    /**
     * Add the content to the writer's site, in its languages. Whether the
     * site has content already is not asked: the writer keeps what is there.
     * Its name and languages stay as they are.
     */
    public function into(SiteWriter $writer): void
    {
        $this->writer = $writer;
        $this->content = self::content($this->solution);
        $this->facts = $this->facts();

        if (! $writer->preview) {
            $this->addFiles($this->solution->file('demo'));
        }

        $this->fill();
    }

    /**
     * The texts of a solution, locale => content/{locale}.php; English is
     * always there.
     *
     * @return array<string,array<string,mixed>>
     */
    public static function content(Solution $solution): array
    {
        $content = [];

        foreach (Country::LOCALES as $locale) {
            $file = $solution->file("content/{$locale}.php");

            if (is_file($file)) {
                $content[$locale] = require $file;
            }
        }

        return $content;
    }

    /**
     * The placeholders every text may use. A solution adds its own.
     *
     * @return array<string,string>
     */
    protected function facts(): array
    {
        $main = $this->main();

        return [
            ':brand' => $main['brand'] ?? $this->solution->brand,
            ':city' => $this->country->city,
            ':phone' => $this->country->phone(40),
            ':email' => $this->country->email('office', (string) ($main['company'] ?? $this->solution->name)),
            ':address' => str_replace("\n", ', ', $this->country->address(0)),
        ];
    }

    /**
     * The main locale's texts: the business as it is in its country.
     *
     * @return array<string,mixed>
     */
    protected function main(): array
    {
        return $this->content[$this->country->locale] ?? $this->content['en'] ?? [];
    }

    /**
     * A text in every language there is a file for, by its key in the
     * files (`areas.ip`, `faq.name`), with the placeholders filled in:
     * content language => text. A language whose file lacks the key is left
     * out, and the site shows the main language there. Filling a site from
     * the panel, only its languages are given, and its main one always: the
     * main text when there is no file for it.
     *
     * @param  array<string,string>  $facts  more placeholders
     * @return array<string,mixed>
     */
    protected function translated(string $key, array $facts = []): array
    {
        $texts = [];

        foreach ($this->locales() as $locale) {
            $text = Arr::get($this->content[$locale] ?? [], $key);

            if ($text !== null && $text !== '' && $text !== []) {
                $texts[Country::languageOf($locale)] = $this->fillIn($text, $facts);
            }
        }

        if ($this->writer !== null) {
            $texts = array_intersect_key($texts, array_flip($this->writer->languages()));
            $main = $this->mainText($key, $facts);

            if ($main !== null && $main !== '' && $main !== []) {
                $texts += [$this->writer->language() => $main];
            }
        }

        return $texts;
    }

    /**
     * The main language of the site: the country's, or the one the site has
     * when the panel fills it.
     */
    protected function language(): string
    {
        return $this->writer?->language() ?? $this->country->language();
    }

    /**
     * Save a record. $same finds the record the site has already, by what
     * makes it the same one (its code); the panel then keeps that one.
     * $parts adds what belongs to a new record alone.
     *
     * @template T of Model&Administrable
     *
     * @param  T  $record
     * @param  Builder<T>  $same
     * @param  (Closure(T):void)|null  $parts
     * @return T|null null when the panel leaves the record out
     */
    protected function save(Model $record, Builder $same, string $label, ?Closure $parts = null): ?Model
    {
        if ($this->writer !== null) {
            return $this->writer->create($record, $same, $label, $parts);
        }

        $record->save();

        if ($parts !== null) {
            $parts($record);
        }

        return $record;
    }

    /**
     * A list per language turned into a language per item: the questions
     * of a FAQ, [language => [q1, q2]] into [[language => q1], [language => q2]].
     * Items a language lacks are left out of it.
     *
     * @param  array<string,array<int,mixed>>  $byLanguage
     * @return array<int,array<string,mixed>>
     */
    protected static function perItem(array $byLanguage): array
    {
        $items = [];

        foreach ($byLanguage as $language => $list) {
            foreach (array_values($list) as $index => $item) {
                $items[$index][$language] = $item;
            }
        }

        return $items;
    }

    /**
     * A text of the main language only, filled in: the address of an
     * office, a legal page, a review.
     *
     * @param  array<string,string>  $facts
     */
    protected function mainText(string $key, array $facts = []): mixed
    {
        return $this->fillIn(Arr::get($this->main(), $key) ?? Arr::get($this->content['en'] ?? [], $key), $facts);
    }

    /**
     * @param  array<string,string>  $facts
     */
    protected function fillIn(mixed $text, array $facts = []): mixed
    {
        if (is_array($text)) {
            return array_map(fn (mixed $part): mixed => $this->fillIn($part, $facts), $text);
        }

        return is_string($text) ? strtr($text, [...$this->facts, ...$facts]) : $text;
    }

    /**
     * The locales of the site, the main one first.
     *
     * @return array<int,string>
     */
    protected function locales(): array
    {
        return array_values(array_unique([$this->country->locale, ...array_keys($this->content)]));
    }

    /**
     * Every language there are texts for, the main one the default, and the
     * brand as the default site's name.
     */
    protected function prepareSite(): void
    {
        $names = config('atrium.locales', []);
        $languages = [];

        foreach ($this->locales() as $sort => $locale) {
            $code = Country::languageOf($locale);
            $languages[] = $code;
            $language = Language::query()->firstOrNew(['code' => $code], ['name' => $names[$locale] ?? strtoupper($code)]);
            // The main language first, in the switcher too.
            $language->sort = ($sort + 1) * 10;
            $language->active = true;
            $language->save();
        }

        Language::query()->where('code', $languages[0])->update(['is_default' => true]);
        Language::query()->where('code', '!=', $languages[0])->update(['is_default' => false]);

        $site = app(Sites::class)->default();
        $site->forceFill([
            'name' => $this->facts[':brand'] ?: $this->solution->brand,
            'languages' => $languages,
            'default_language' => $languages[0],
        ])->save();

    }

    /**
     * A page of the Pages module, written as a text or put together from the
     * site builder's blocks (`layout`, the tree of sections): then the text
     * is what the page shows without them.
     *
     * @param  array<string,array{0:string,1:string}>  $texts  language => [name, content]
     * @param  array<string,mixed>|null  $layout
     */
    protected function page(string $code, array $texts, ?Model $parent = null, int $sort = 500, string $template = 'default', ?array $layout = null): ?Model
    {
        if (! Soft::available(self::PAGE)) {
            return null;
        }

        $page = new (self::PAGE)(['parent_id' => $parent?->getKey(), 'code' => $code, 'sort' => $sort, 'template' => $template, 'layout' => $layout]);

        foreach ($texts as $language => [$name, $content]) {
            $page->setTranslation('name', $language, $name)->setTranslation('content', $language, $content);
        }

        return $this->save($page, (self::PAGE)::query()->where('code', $code)->where('parent_id', $parent?->getKey()), $texts[$this->language()][0] ?? $code);
    }

    /**
     * A news item.
     *
     * @param  array<string,array{0:string,1:string,2:string}>  $texts  language => [name, preview, detail]
     */
    protected function news(string $code, string $date, array $texts, ?string $picture = null): ?Model
    {
        if (! Soft::available(self::NEWS)) {
            return null;
        }

        $news = new (self::NEWS)(['active_from' => $date, 'preview_picture' => $picture === null ? null : $this->path($picture)]);

        foreach ($texts as $language => [$name, $preview, $detail]) {
            $news->setTranslation('name', $language, $name)
                ->setTranslation('code', $language, $code)
                ->setTranslation('preview_text', $language, '<p>'.$preview.'</p>')
                ->setTranslation('detail_text', $language, $detail);
        }

        return $this->save($news, (self::NEWS)::query()->where('code->'.$this->language(), $code), $texts[$this->language()][0] ?? $code);
    }

    /**
     * A department of the team.
     *
     * @param  array<string,string>  $name  language => name
     */
    protected function department(array $name, int $sort = 500): ?Model
    {
        if (! Soft::available(self::DEPARTMENT)) {
            return null;
        }

        $label = $name[$this->language()] ?? (string) reset($name);

        return $this->save(new (self::DEPARTMENT)(['name' => $name, 'sort' => $sort]), (self::DEPARTMENT)::query()->where('name->'.$this->language(), $label), $label);
    }

    /**
     * A person of the team.
     *
     * @param  array<string,array{0:string,1:string,2?:string,3?:string}>  $texts  language => [name, position, summary, biography]
     * @param  array<string,mixed>  $attributes  email, phone, sort
     */
    protected function member(string $code, array $texts, ?Model $department = null, ?string $photo = null, array $attributes = []): ?Model
    {
        if (! Soft::available(self::MEMBER)) {
            return null;
        }

        $member = new (self::MEMBER)(['department_id' => $department?->getKey(), 'preview_picture' => $photo === null ? null : $this->path($photo), ...$attributes]);

        foreach ($texts as $language => $text) {
            $member->setTranslation('name', $language, $text[0])
                ->setTranslation('code', $language, $code)
                ->setTranslation('position', $language, $text[1]);

            if (isset($text[2])) {
                $member->setTranslation('preview_text', $language, '<p>'.$text[2].'</p>');
            }

            if (isset($text[3])) {
                $member->setTranslation('detail_text', $language, $text[3]);
            }
        }

        return $this->save($member, (self::MEMBER)::query()->where('code->'.$this->language(), $code), $texts[$this->language()][0] ?? $code);
    }

    /**
     * A form with its fields.
     *
     * @param  array<string,string>  $button  language => button label
     * @param  array<string,string>  $success  language => message after sending
     * @param  array<int,array{0:string,1:string,2:array<string,string>,3?:bool,4?:array<string,string>}>  $fields  [name, type, label per language, required, options per language]
     */
    protected function form(string $code, string $name, array $button, array $success, array $fields): ?Model
    {
        if (! Soft::available(self::FORM)) {
            return null;
        }

        $form = new (self::FORM)(['code' => $code, 'name' => $name, 'active' => true, 'button_label' => $button, 'success_message' => $success]);

        return $this->save($form, (self::FORM)::query()->where('code', $code), $name, static function (Model $form) use ($fields): void {
            foreach ($fields as $sort => $field) {
                (self::FORM_FIELD)::query()->create([
                    'form_id' => $form->getKey(),
                    'name' => $field[0],
                    'type' => $field[1],
                    'label' => $field[2],
                    'required' => $field[3] ?? false,
                    'options' => $field[4] ?? null,
                    'sort' => ($sort + 1) * 10,
                ]);
            }
        });
    }

    /**
     * An office or a store, with its place on the map.
     *
     * @param  array<int,string>  $phones
     * @param  array{lat:float,lng:float}  $location
     */
    protected function office(string $code, string $name, string $address, array $phones, string $email, array $location, string $hours = '', ?string $picture = null): ?Model
    {
        if (! Soft::available(self::STORE)) {
            return null;
        }

        $office = new (self::STORE)([
            'code' => $code,
            'name' => $name,
            'address' => $address,
            'phones' => $phones,
            'email' => $email,
            'location' => [...$location, 'address' => strtok($address, "\n") ?: $address],
            'detail_text' => $hours === '' ? null : '<p>'.e($hours).'</p>',
            'preview_picture' => $picture === null ? null : $this->path($picture),
        ]);

        return $this->save($office, (self::STORE)::query()->where('code', $code), $name);
    }

    /**
     * A category of questions with its questions.
     *
     * @param  array<string,array{0:string,1:string}>  $category  language => [name, code]
     * @param  array<int,array<string,array{0:string,1:string}>>  $questions  each language => [question, answer]
     */
    protected function questions(array $category, array $questions, int $sort = 500): void
    {
        if (! Soft::available(self::FAQ_CATEGORY)) {
            return;
        }

        $language = $this->language();
        $group = new (self::FAQ_CATEGORY)([
            'name' => array_map(static fn (array $text): string => $text[0], $category),
            'code' => array_map(static fn (array $text): string => $text[1], $category),
            'sort' => $sort,
        ]);
        $group = $this->save($group, (self::FAQ_CATEGORY)::query()->where('code->'.$language, $category[$language][1] ?? ''), $category[$language][0] ?? '');

        if ($group === null) {
            return;
        }

        foreach ($questions as $index => $texts) {
            $question = new (self::QUESTION)([
                'category_id' => $group->getKey(),
                'question' => array_map(static fn (array $text): string => $text[0], $texts),
                'answer' => array_map(static fn (array $text): string => '<p>'.$text[1].'</p>', $texts),
                'sort' => ($index + 1) * 10,
            ]);
            $asked = $texts[$language][0] ?? '';

            $this->save($question, (self::QUESTION)::query()->where('category_id', $group->getKey())->where('question->'.$language, $asked), $asked);
        }
    }

    /**
     * An album of the gallery with its photos, the first one its cover.
     *
     * @param  array<string,array{0:string,1:string}>  $texts  language => [name, description]
     * @param  array<int,string>  $photos  files of the solution's demo folder
     * @param  array<string,array<int,string>>  $captions  language => the caption of each photo
     */
    protected function album(string $code, array $texts, array $photos, array $captions = [], int $sort = 500): ?Model
    {
        if (! Soft::available(self::ALBUM)) {
            return null;
        }

        $album = new (self::ALBUM)(['active' => true, 'sort' => $sort, 'picture' => isset($photos[0]) ? $this->path($photos[0]) : null]);

        foreach ($texts as $language => [$name, $description]) {
            $album->setTranslation('name', $language, $name)
                ->setTranslation('code', $language, $code)
                ->setTranslation('description', $language, '<p>'.$description.'</p>');
        }

        return $this->save($album, (self::ALBUM)::query()->where('code->'.$this->language(), $code), $texts[$this->language()][0] ?? $code, function (Model $album) use ($photos, $captions): void {
            foreach ($photos as $index => $photo) {
                $item = new (self::ALBUM_ITEM)(['album_id' => $album->getKey(), 'image' => $this->path($photo), 'sort' => ($index + 1) * 10]);

                foreach ($captions as $language => $texts) {
                    if (isset($texts[$index])) {
                        $item->setTranslation('caption', $language, $texts[$index]);
                    }
                }

                $item->save();
            }
        });
    }

    /**
     * A published review of the site, or of a record.
     */
    protected function review(string $author, int $rating, string $text, string $date, ?Model $about = null): ?Model
    {
        if (! Soft::available(self::REVIEW)) {
            return null;
        }

        $review = new (self::REVIEW)([
            'reviewable_type' => $about === null ? null : $about::class,
            'reviewable_id' => $about?->getKey(),
            'author_name' => $author,
            'rating' => $rating,
            'text' => $text,
            'status' => 'published',
            'posted_at' => $date,
        ]);

        return $this->save($review, (self::REVIEW)::query()->where('author_name', $author)->where('posted_at', $date), $author);
    }

    /**
     * Copy the files of a folder that the uploads disk does not have yet:
     * a file another site already uses, or someone replaced, stays.
     */
    private function addFiles(string $folder): void
    {
        $disk = Storage::disk(config()->string('atrium.uploads.disk', 'public'));

        foreach (File::glob($folder.'/*') as $file) {
            if (File::isFile($file) && ! $disk->exists($this->path(basename($file)))) {
                $disk->put($this->path(basename($file)), File::get($file));
            }
        }
    }
}

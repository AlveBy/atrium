<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Database;

use Atrium\Admin\Modules\DemoSeeder;
use Atrium\Admin\Support\Sites;
use Atrium\Gallery\Models\Album;
use Atrium\Gallery\Models\Item;
use Illuminate\Support\Facades\DB;

/**
 * Three albums on the default site: landscapes drawn for the package (no
 * photo is shipped) and an open film of the Blender Foundation linked on
 * YouTube. The film's preview is drawn too, so nothing is fetched. The texts
 * are in the installer's language and in the languages of the demo shop
 * (`resources/demo/{locale}`, English for a locale without them).
 */
final class GalleryDemoSeeder extends DemoSeeder
{
    private const FILM = 'https://www.youtube.com/watch?v=aqz-KE-bpKQ';

    /** The licence of the film asks for its author to be named. */
    private const CREDIT = 'Big Buck Bunny, © 2008 Blender Foundation, CC BY 3.0';

    /** Languages the demo turns on. */
    private const LANGUAGES = ['en', 'de', 'ru'];

    /** The pictures of each album, as the files and the captions are named. */
    private const ALBUMS = [
        'mountains' => ['dawn', 'noon', 'forest', 'dusk'],
        'seaside' => ['sea', 'sunrise', 'dunes'],
        'films' => ['poster'],
    ];

    public function run(): bool
    {
        if (Album::query()->withoutGlobalScopes()->exists()) {
            return false;
        }

        $this->copyFiles(dirname(__DIR__, 2).'/resources/demo');

        $texts = [];

        foreach ([app()->getLocale(), ...self::LANGUAGES] as $language) {
            $texts[$language] = $this->texts($language);
        }

        $site = app(Sites::class)->default()->id;

        DB::transaction(function () use ($texts, $site): void {
            $sort = 0;

            foreach (self::ALBUMS as $code => $pictures) {
                $this->album($site, $code, $sort += 100, $pictures, $texts);
            }
        }, attempts: 3);

        return true;
    }

    /**
     * @param  array<int,string>  $pictures
     * @param  array<string,array{albums:array<string,array{name:string,description:string}>,captions:array<string,string>}>  $texts  by language
     */
    private function album(int $site, string $code, int $sort, array $pictures, array $texts): void
    {
        $album = new Album(['site_id' => $site, 'active' => true, 'sort' => $sort]);

        foreach ($texts as $language => $written) {
            $album->setTranslation('name', $language, $written['albums'][$code]['name'])
                ->setTranslation('code', $language, $code)
                ->setTranslation('description', $language, '<p>'.$written['albums'][$code]['description'].'</p>');
        }

        $album->save();

        foreach ($pictures as $at => $picture) {
            $film = $picture === 'poster';
            $item = new Item([
                'album_id' => $album->id,
                'sort' => $at + 1,
                'image' => $this->path("gallery-{$picture}.svg"),
                'video_url' => $film ? self::FILM : null,
            ]);

            foreach ($texts as $language => $written) {
                $item->setTranslation('caption', $language, $film ? self::CREDIT : $written['captions'][$picture]);
            }

            $item->save();
        }
    }

    /**
     * @return array{albums:array<string,array{name:string,description:string}>,captions:array<string,string>}
     */
    private function texts(string $locale): array
    {
        $file = dirname(__DIR__, 2)."/resources/demo/{$locale}/gallery.php";

        return require is_file($file) ? $file : dirname(__DIR__, 2).'/resources/demo/en/gallery.php';
    }
}

# Gallery

[English](gallery.md) · [Русский](gallery.ru.md)

The gallery module (`alveby/atrium-gallery`) keeps photos and videos in albums: a list of albums and a page for each one on the site, with a viewer that works with a mouse, a keyboard and a finger. A video is a link to YouTube, VK Video or Rutube, or a file of your own. The [page builder](site-builder.md) can show an album on any page.

- [Install](#install)
- [In the admin](#in-the-admin)
- [Videos](#videos)
- [Upload limits](#upload-limits)
- [On the site](#on-the-site)
- [Pictures at the size they are shown](#pictures-at-the-size-they-are-shown)
- [In the page builder](#in-the-page-builder)
- [API and AI assistants](#api-and-ai-assistants)
- [Moving galleries from 1C-Bitrix and WordPress](#moving-galleries-from-1c-bitrix-and-wordpress)
- [Change the look](#change-the-look)

## Install

```bash
composer require alveby/atrium-gallery
php artisan atrium:module:install alveby/atrium-gallery
```

The module needs PHP's GD extension, with WebP support for the lighter copies of pictures. With `ext-exif` the copies of phone photos stand the right way up. The public pages and the builder block need the theme (`alveby/atrium-theme`); without it the albums are managed in the admin and read through the API.

Add `--demo` for three albums: two of drawn landscapes and one with an open film of the Blender Foundation linked on YouTube. Their texts are written in English, German, Russian and the language of the installer. No photo is shipped and nothing is fetched from the network.

`atrium:module:remove alveby/atrium-gallery` turns the module off and asks whether to keep the albums.

## In the admin

**Albums** lists the albums with their cover, name and number of items. The form has:

- **Name** and **Description**, in every content language; only the default language is required;
- **Code**, the album's part of the page address, filled in from the name;
- **Cover**, optional: without one the first picture of the album is shown;
- **Active**, **Sort**, and an **SEO** tab.

Albums belong to a site: each site has its own, and two sites may use the same address.

The **Photos and videos** tab holds the album's items:

- **Add photos** picks any number of files at once; they can also be dropped onto the tab. They upload one after another, with a count of those done. A file that does not pass gets a message of its own, and the others carry on.
- **Upload a video** takes mp4 and webm files.
- Paste a video link and press **Add the link**.
- Drag a picture to change the order. **Move earlier** and **Move later** do the same from the keyboard.
- Each item has a **caption** in every content language: the language switcher of the form picks the one being written. The caption is also the picture's text for those who cannot see it. Without one the site writes "Summer trip — photo 3".

The tab is part of the album's form: what you add, move or remove is kept when you press **Save**, and an [earlier version](history.md#versions) of the album brings its items back. An album holds up to 1000 photos and videos. Removing an item does not delete its files, which other records may use.

Editors need the rights of the module (`gallery_albums`) in their [role](modules.md#permissions).

## Videos

| Where the video is | What to paste or upload | Preview |
|---|---|---|
| YouTube | `youtube.com/watch?v=…`, `youtu.be/…` (with `?t=1m30s`), `/shorts/…`, `/live/…`, `/embed/…` | fetched when saved |
| Rutube | `rutube.ru/video/…`, private links with `?p=…`, `/shorts/…`, `/play/embed/…` | fetched when saved |
| VK Video | `vk.com/video-1_2`, `vkvideo.ru/video-1_2`, `vk.com/clip-1_2`, a video opened over a list, a `video_ext.php` player address with its `hash` | upload one with **Upload a preview** |
| Your own file | an mp4 or webm file | upload one with **Upload a preview** |

Any other address is refused on saving, with the number of the item.

No API key is needed. The server asks YouTube and Rutube for the preview once, after the album is saved, and keeps it on your site; if the service does not answer within 5 seconds, the video is saved without one, and saving the item again asks anew. VK gives previews only to registered applications. A video without a preview is shown as a tile with its caption. A preview you upload is never replaced.

**Privacy.** A page of the gallery asks nothing of a video service: the tiles show the previews kept on your site, and the service's player loads in the viewer only after a click (YouTube from its no-cookie domain). Mention the services in your privacy policy all the same: once a video plays, the service sees the visitor.

## Upload limits

A photo may weigh up to `atrium.uploads.max_size` in `config/atrium.php` (in kilobytes, 5 MB as shipped), as any upload of the admin. A video file has a limit of its own, in kilobytes:

```dotenv
ATRIUM_GALLERY_VIDEO_MAX_SIZE=102400   # 100 MB, the default
```

PHP and the web server have limits too, and each must be at least as high, or a large file breaks off before the gallery sees it:

| Where | Setting | For 100 MB videos |
|---|---|---|
| `php.ini` | `upload_max_filesize` | `110M` |
| `php.ini` | `post_max_size` | `120M` |
| nginx | `client_max_body_size` | `120m` |
| Apache | `LimitRequestBody` (bytes, 0 for no limit) | `125829120` |

Long videos are better kept on a video service and added as links: your server then does not send them to every visitor.

Files go to the uploads disk (`atrium.uploads.disk`, `public` by default): photos where the admin keeps uploads, videos under `gallery/videos/`, fetched previews under `gallery/previews/`.

## On the site

With the theme installed the gallery has pages of its own, and a **Gallery** item in the site menu:

| Address | Page |
|---|---|
| `/gallery` | the albums: cover, name, number of photos and videos |
| `/gallery/summer-trip` | one album: its description, then its photos and videos |
| `/de/gallery/sommerreise` | the same in another content language |

Only active albums of the current site are shown, by sort. The album pages go into `sitemap.xml`. The pages carry structured data for search engines (schema.org): an `ItemList` of the albums, and on an album an `ImageGallery` of its `ImageObject`s and `VideoObject`s. The picture shared in social networks is the one of the SEO tab, else the cover, else the first picture.

**The viewer.** A click on a tile opens it over the page, with its caption and "3 / 12":

- the arrows on the screen and on the keyboard go to the neighbours (mirrored on right-to-left pages), Home and End to the first and the last;
- on a touch screen, swipe left or right;
- Esc, **Close** or a click beside the picture shut it, and the focus returns to the tile;
- a video plays in the viewer and stops when you move on.

Without JavaScript each tile is a plain link to the picture, the video file or the video's page on its service.

To move the pages, list the model in `config/atrium.php` → `public_urls` yourself (the site's rule wins over the module's); `false` leaves the gallery without pages:

```php
'public_urls' => [
    Atrium\Gallery\Models\Album::class => ['prefix' => 'photos'],
],
```

## Pictures at the size they are shown

When an item or a cover is saved, lighter WebP copies of its picture are made, 320, 640, 1280 and 1920 pixels wide, under `gallery/copies/`. The browser picks the one that fits (`srcset`), and the pictures below the screen load as the visitor reaches them. The original is not changed.

- A picture is never enlarged: a photo 900 pixels wide gets the 320 and 640 copies.
- Copies are made for JPEG, PNG and WebP files on the uploads disk of up to 40 megapixels. Any other picture (another server's, a file outside the disk, an SVG) is shown as it is.
- With a [CDN that resizes pictures](cdn.md#resized-images-and-webpavif) its addresses are used instead.

## In the page builder

The **Gallery** block has a field **Album**. Choose an album and the block shows its photos and videos with the viewer; add to the album later and every page that shows it follows. Leave the field empty and the block shows the pictures added to the block itself, so pages saved before the module was installed look as they did.

A block whose album is switched off, deleted, empty or of another site shows nothing. Editors find albums in the block if their role may view the gallery.

## API and AI assistants

Albums are in the admin's API and MCP like any other module (see [API tokens](configuration.md#api-tokens)): `/api/v1/gallery_albums`. The items are the field `album_items`, the whole list in order. Upload a picture to `POST /api/v1/files`, then send its path:

```bash
curl -X POST https://example.com/api/v1/gallery_albums \
  -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json" \
  -d '{"name": {"en": "Open films"}, "code": {"en": "films"}, "album_items": [
        {"video_url": "https://youtu.be/aqz-KE-bpKQ", "caption": {"en": "Big Buck Bunny"}}
      ]}'
```

To change the items of an existing album, send the list with the `id` of each item that stays: an item left out is removed.

## Moving galleries from 1C-Bitrix and WordPress

The importers ([1C-Bitrix](bitrix.md), [WordPress](wordpress.md)) do not fill the gallery by themselves. There are two ways to do it today.

**By hand**, for a few albums: download the folder of photos from the old site, create an album, pick all the files with **Add photos**, drag them into order and save.

**With a command**, after the importer has run. It moves these into modules of their own:

| In the old site | After the import |
|---|---|
| A Bitrix multiple file property (`MORE_PHOTO`) | a gallery field of the module made from the iblock |
| A Bitrix photo gallery iblock: sections are albums, elements are photos | the module's section model and element model (`section_id`, `detail_picture`) |
| An ACF gallery field of WordPress | a gallery field of the generated module |
| `[gallery]` inside the text of a post | pictures in the text; they stay there |

Copy the records into albums with a command in `routes/console.php`. This one makes an album of every record with a gallery field; put your model and field in place of `Report` and `photos`:

```php
use App\Models\Report;
use Atrium\Gallery\Models\Album;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

Artisan::command('gallery:take-over', function () {
    foreach (Report::query()->lazyById() as $report) {
        DB::transaction(function () use ($report) {
            $album = Album::create([
                'name' => $report->name,
                'code' => Str::slug($report->name).'-'.$report->id,
                'sort' => $report->sort ?? 500,
                'active' => $report->active ?? true,
            ]);

            foreach (array_values((array) $report->photos) as $at => $path) {
                $album->items()->create(['image' => $path, 'sort' => $at + 1]);
            }
        });
    }
});
```

For a Bitrix photo gallery iblock the command walks the sections and takes the elements of each. Put your two models in place of `PhotoSection` and `Photo`:

```php
use App\Models\Photo;
use App\Models\PhotoSection;
use Atrium\Gallery\Models\Album;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

Artisan::command('gallery:take-over', function () {
    foreach (PhotoSection::query()->orderBy('sort')->lazy() as $section) {
        DB::transaction(function () use ($section) {
            $album = Album::create(['name' => $section->name, 'code' => Str::slug($section->name).'-'.$section->id, 'sort' => $section->sort]);

            foreach (Photo::query()->where('section_id', $section->id)->orderBy('sort')->get() as $at => $photo) {
                $album->items()->create([
                    'image' => $photo->detail_picture ?: $photo->preview_picture,
                    'caption' => $photo->name,
                    'sort' => $at + 1,
                ]);
            }
        });
    }
});
```

```bash
php artisan gallery:take-over
```

- The command adds albums every time it runs: run it once.
- Texts are written in the application's language (`APP_LOCALE`). For several languages pass an array: `['ru' => …, 'en' => …]`.
- New albums belong to the default site; set `site_id` for another one.
- A video goes in as `'video_url' => 'https://rutube.ru/video/…'`.
- Pictures that stay in `public/upload` or `public/wp-content/uploads` are shown as they are. For the lighter copies, move the files to the uploads disk (`storage/app/public`) and write their new addresses (`/storage/…`). The copies are made when the command has finished.

## Change the look

```bash
php artisan vendor:publish --tag=atrium-gallery-config
php artisan vendor:publish --tag=atrium-gallery-views
php artisan vendor:publish --tag=atrium-gallery-lang
```

The views land in `resources/views/vendor/atrium-gallery`: `index` (the list of albums), `album`, `partials/tiles` (the grid and the viewer) and `builder/gallery` (the block). The admin labels are in 15 languages; English and Russian are written by hand, the others are machine translations.

The grid takes the theme's colours, in light and in dark. The viewer keeps dark colours of its own in both, so a photo is seen against the same background. The pairs pass WCAG 2.1 AA and are checked by `packages/gallery/tests/Unit/ContrastTest.php`:

| Pair | Contrast | Needed |
|---|---|---|
| viewer text `#f2f3f5` on `#0b0c0e` | 17.6:1 | 4.5:1 |
| counter and caption `#c3c8d0` on `#0b0c0e` | 11.6:1 | 4.5:1 |
| button text `#f2f3f5` on `#23262d` (under the pointer `#31353e`) | 13.6:1 (11.1:1) | 4.5:1 |
| button border `#9aa1ac` on `#0b0c0e` | 7.5:1 | 3:1 |
| focus ring `#8db4ff` on `#0b0c0e` | 9.4:1 | 3:1 |
| the word on a video, white on `#0b0c0e` | 19.6:1 | 4.5:1 |

A video is told apart by a ▶ sign and the word **Video**, never by colour alone.

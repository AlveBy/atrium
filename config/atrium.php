<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

use App\Models\Article;
use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Models\PageTiming;

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Panel Route Prefix
    |--------------------------------------------------------------------------
    |
    | The URL prefix for admin panel routes.
    |
    */
    'prefix' => 'admin',

    /*
    |--------------------------------------------------------------------------
    | Modules
    |--------------------------------------------------------------------------
    |
    | Eloquent models managed by the panel. Each must implement
    | Atrium\Admin\Contracts\Administrable. Listing a model here is all it
    | takes: routes, list, form, menu entry and API appear by themselves.
    |
    */
    'resources' => [
        Article::class,
        // App\Models\Article::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Installed module packages
    |--------------------------------------------------------------------------
    |
    | Composer packages of type "atrium-module" that are installed, in menu
    | order. `php artisan atrium:module:install vendor/name` adds one here
    | and runs its migrations, `atrium:module:remove` takes it out. A module
    | that is required but not listed stays out of the panel.
    |
    */
    'modules' => [
        'alveby/atrium-catalog',
        'alveby/atrium-brands',
        'alveby/atrium-news',
        'alveby/atrium-stores',
        'alveby/atrium-faq',
        'alveby/atrium-forms',
        'alveby/atrium-chat',
        'alveby/atrium-integrations',
        'alveby/atrium-notifications',
        'alveby/atrium-bitrix24',
        'alveby/atrium-tracker',
        'alveby/atrium-1c',
        'alveby/atrium-pages',
        'alveby/atrium-reviews',
        'alveby/atrium-menus',
        'alveby/atrium-search',
        'alveby/atrium-ai',
        'alveby/atrium-custom-fields',
        'alveby/atrium-team',
        'alveby/atrium-gallery',
        'alveby/atrium-backup',
        'alveby/atrium-2fa',
        'alveby/atrium-social-login',
        'alveby/atrium-seo',
        'alveby/atrium-errors',
        'alveby/atrium-monitoring',
        'alveby/atrium-blocks',
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Middleware
    |--------------------------------------------------------------------------
    |
    | Middleware to apply to admin panel routes.
    |
    */
    'middleware' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Authentication Settings
    |--------------------------------------------------------------------------
    |
    | Settings for admin authentication.
    |
    */
    'auth' => [
        'guard' => 'admin',
        'model' => AdminUser::class,
        'login_route' => 'admin.login',
        'redirect_after_login' => 'admin.dashboard',
        'redirect_after_logout' => 'admin.login',

        /*
        | The second sign-in step: a code sent by email, an authenticator app,
        | a passkey or an SMS. It lives in alveby/atrium-2fa (see its
        | config/atrium-2fa.php); without that package the password is enough.
        |
        | `enabled` false switches the e-mailed code off for administrators —
        | in browser tests, for example, where there is no mail. ttl — how
        | many minutes the code is valid, resend_after — after how many
        | seconds a new email may be requested.
        */
        'two_factor' => [
            'enabled' => (bool) env('ATRIUM_2FA_ENABLED', true),
            'ttl' => (int) env('ATRIUM_2FA_TTL', 10),
            'resend_after' => (int) env('ATRIUM_2FA_RESEND_AFTER', 60),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Interface languages
    |--------------------------------------------------------------------------
    |
    | Languages of the panel itself (not of the site content). Each admin picks
    | one in the header; guests get the browser's language if it is listed,
    | otherwise `locale`. Remove entries to hide them from the switcher.
    | Translations live in lang/{code}/*.php of this package and can be
    | overridden with `php artisan vendor:publish --tag=atrium-lang`.
    |
    */
    'locale' => env('ATRIUM_LOCALE', 'en'),

    'locales' => [
        'en' => 'English',
        'ru' => 'Русский',
        'uk' => 'Українська',
        'be' => 'Беларуская',
        'kk' => 'Қазақша',
        'uz' => 'Oʻzbekcha',
        'de' => 'Deutsch',
        'fr' => 'Français',
        'es' => 'Español',
        'pt_BR' => 'Português (Brasil)',
        'it' => 'Italiano',
        'pl' => 'Polski',
        'tr' => 'Türkçe',
        'zh_CN' => '简体中文',
        'ja' => '日本語',
    ],

    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    |
    | Admin panel branding settings.
    |
    */
    'branding' => [
        'name' => env('ATRIUM_NAME', 'Atrium'),
        'logo' => env('ATRIUM_LOGO'),
        'favicon' => env('ATRIUM_FAVICON'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Developer credit
    |--------------------------------------------------------------------------
    |
    | A small "Made by AlveSoft Solutions" link with the AlveSoft logo at the
    | bottom of the sidebar and under the sign-in form. Atrium is MIT
    | licensed and nothing requires it: set false to hide it.
    |
    */
    'credit' => (bool) env('ATRIUM_CREDIT', true),

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Fixed entries of the sidebar. Modules from `resources` that are not
    | listed here are added automatically right after the first entry.
    | A label may be a translation key (`atrium::menu.dashboard`, or one of
    | your own in lang/) or plain text.
    |
    */
    'menu' => [
        [
            'label' => 'atrium::menu.dashboard',
            'route' => 'admin.dashboard',
            'icon' => 'home',
        ],
        [
            'label' => 'atrium::menu.administrators',
            'route' => 'admin.users.index',
            'icon' => 'users',
        ],
        [
            'label' => 'atrium::menu.roles',
            'route' => 'admin.roles.index',
            'icon' => 'shield',
        ],
        [
            'label' => 'atrium::menu.sites',
            'route' => 'admin.sites.index',
            'icon' => 'window',
        ],
        [
            'label' => 'atrium::menu.languages',
            'route' => 'admin.languages.index',
            'icon' => 'translate',
        ],
        [
            'label' => 'atrium::menu.api_tokens',
            'route' => 'admin.api-tokens.index',
            'icon' => 'key',
        ],
        [
            'label' => 'atrium::menu.cache',
            'route' => 'admin.cache.index',
            'icon' => 'bolt',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Settings
    |--------------------------------------------------------------------------
    |
    | Settings for file uploads in admin panel.
    |
    */
    'uploads' => [
        'disk' => 'public',
        'directory' => 'uploads',
        'max_size' => 5120, // KB
        'image_max_size' => 2048, // KB
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx'],

        // Whether to put a lighter webp copy next to an uploaded image.
        // The web server serves it by the Accept header — see public/.htaccess.
        // Turn it off only where there is no such rule: the copies would take
        // disk space and never reach visitors.
        'webp' => env('ATRIUM_UPLOADS_WEBP', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Slug Settings
    |--------------------------------------------------------------------------
    |
    | Settings for URL slugs and caching.
    |
    */
    'slug' => [
        'cache_prefix' => 'slug',
        'cache_ttl' => 86400, // 24 hours
        'auto_redirect' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO Settings
    |--------------------------------------------------------------------------
    |
    | Default SEO settings and templates.
    |
    */
    'seo' => [
        'title_suffix' => ' | '.env('APP_NAME', 'Laravel'),
        'default_description' => '',
        'templates' => [
            // 'App\Models\Product' => [
            //     'title' => '{name} - buy online',
            //     'description' => '{name}. {preview_text}',
            // ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Public addresses of the modules
    |--------------------------------------------------------------------------
    |
    | Which modules have pages on the site and where. The slug field shows
    | the address under the code, the API returns it as `public_url`, and the
    | theme (alveby/atrium-theme) draws the pages themselves.
    |
    |   prefix         the first part of the address: /news/…
    |   tree           the section model, for addresses with the section path
    |   parent         the column holding the section (the parent section for
    |                  the section model itself)
    |   parent_column  the section model's own parent column, parent_id
    |
    |   App\Models\News::class => ['prefix' => 'news'],
    |   App\Models\Product::class => ['prefix' => 'catalog', 'tree' => App\Models\ProductSection::class, 'parent' => 'section_id'],
    |   App\Models\ProductSection::class => ['prefix' => 'catalog', 'tree' => App\Models\ProductSection::class, 'parent' => 'parent_id'],
    |
    | gives /news/{code}, /catalog/{section}/{subsection}/{code} and
    | /catalog/{section}/{subsection}. A module missing here has no page.
    |
    */
    'public_urls' => [
        Article::class => ['prefix' => 'articles'],
    ],

    /*
    |--------------------------------------------------------------------------
    | robots.txt, sitemap.xml and counters
    |--------------------------------------------------------------------------
    |
    | robots — the core answers /robots.txt of every site with the text set
    | in the admin (Sites → robots.txt). Off production it always says
    | "Disallow: /". Set to false to serve your own public/robots.txt; while
    | it is on, that file must not exist: the web server would return it
    | before Laravel is asked.
    |
    | sitemap — /sitemap.xml of every site: the `paths` below plus the public
    | records of modules that implement Atrium\Admin\Contracts\Sitemapable,
    | in all the site's languages. Past `per_file` addresses it becomes an
    | index of /sitemap-1.xml, /sitemap-2.xml, …
    |
    | counters.consent — Google Tag and Yandex Metrica start only after the
    | visitor agrees: the site's cookie banner calls window.atriumConsent().
    |
    */
    'robots' => (bool) env('ATRIUM_ROBOTS', true),

    'sitemap' => [
        'enabled' => (bool) env('ATRIUM_SITEMAP', true),
        'paths' => ['/'],
        'per_file' => 50000,
    ],

    'counters' => [
        'consent' => (bool) env('ATRIUM_COUNTERS_CONSENT', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Captcha
    |--------------------------------------------------------------------------
    |
    | One captcha for the public forms of every module (reviews, forms, ...):
    | a form draws <x-atrium::captcha /> and validates with
    | app(CaptchaManager::class)->rules().
    |
    | driver — none (off), image (built in: a sum drawn as a picture, no keys,
    | no outside service) or recaptcha (Google reCAPTCHA v2, keys from
    | https://www.google.com/recaptcha/admin; without them the image one is
    | used). Other kinds: CaptchaManager::extend().
    | image.ttl — minutes a question of the image captcha can be answered.
    |
    */
    'captcha' => [
        'driver' => env('ATRIUM_CAPTCHA', 'none'),
        'recaptcha' => [
            'site_key' => env('RECAPTCHA_SITE_KEY'),
            'secret_key' => env('RECAPTCHA_SECRET_KEY'),
        ],
        'image' => [
            'ttl' => 10,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Map Settings
    |--------------------------------------------------------------------------
    |
    | The provider and the keys are set per site on the "Maps" screen of the
    | panel; the keys here serve the sites that left them empty. The addresses
    | say where the browser takes maps from: change them for a tile server or
    | an address search of your own (docs/maps.md).
    |
    */
    'maps' => [
        'yandex_api_key' => env('YANDEX_MAPS_API_KEY'),
        'google_api_key' => env('GOOGLE_MAPS_API_KEY'),
        'osm_tiles' => env('ATRIUM_MAPS_TILES'),
        'osm_attribution' => env('ATRIUM_MAPS_ATTRIBUTION'),
        'osm_search' => env('ATRIUM_MAPS_SEARCH'),
        'yandex_script' => env('ATRIUM_MAPS_YANDEX_SCRIPT'),
        'google_script' => env('ATRIUM_MAPS_GOOGLE_SCRIPT'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    |
    | Default pagination settings for admin lists.
    |
    */
    'pagination' => [
        'per_page' => 20,
        'per_page_options' => [10, 20, 50, 100],
    ],

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    |
    | Dashboard gadgets (tiles). The panel and its modules register theirs by
    | key in `atrium.ui.gadgets` ('first-steps', 'recent-changes',
    | 'site-speed', 'performance', 'recent', 'errors', 'monitoring');
    | `gadgets` is the layout. Each entry is a key,
    | a class name or an array with a `gadget` key plus instance options
    | ('title', 'width', 'model', 'count', 'enabled'). A registered tile the
    | layout does not name comes after the rest; switch one off with
    | ['gadget' => 'errors', 'enabled' => false].
    |
    | "Recent items" ('recent') needs a model, so it is named in the
    | application config, where those models exist.
    |
    | `timings` — recording of public page generation time; both speed
    | gadgets live on it. Turning it off disables the middleware as well.
    |
    */
    'dashboard' => [
        'timings' => [
            'enabled' => env('ATRIUM_TIMINGS', true),
            'sample_rate' => (float) env('ATRIUM_TIMINGS_SAMPLE_RATE', 1.0),
            'keep_days' => 30,
        ],

        'gadgets' => [
            'first-steps',
            'recent-changes',
            'site-speed',
            'performance',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | API
    |--------------------------------------------------------------------------
    |
    | Admin modules over an API — for external programs and AI agents. Tokens
    | are issued in the "API tokens" section; the documentation is open at
    | `prefix` (Markdown) and `prefix/openapi.json`.
    |
    | Every module registered in the panel is exposed automatically.
    | `except` — module keys that must never be in the API: administrators
    | are not created with a token.
    |
    */
    'api' => [
        'prefix' => 'api/v1',
        'except' => ['users'],
    ],

    /*
    |--------------------------------------------------------------------------
    | MCP
    |--------------------------------------------------------------------------
    |
    | The API's modules for AI assistants (Claude, ChatGPT, Cursor…) at
    | `path`, with the same tokens: an assistant may do exactly what its token
    | allows. Every tool call goes through the API, so the rules are the same.
    |
    */
    'mcp' => [
        'enabled' => (bool) env('ATRIUM_MCP_ENABLED', true),
        'path' => 'mcp',
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    |
    | The record cache (docs/cache.md): lists answer with ids, records come
    | from cards built once per language, and saving a record in the admin
    | drops what showed it. Works on every Laravel store; Redis is the one to
    | use in production (one MGET per list, tags free memory at once).
    |
    | store     a store of config/cache.php, the default one when null
    | strategy  auto: tags where the store has them (Redis, Memcached),
    |           version keys elsewhere; versions: version keys everywhere
    | ttl       seconds: cards, lists of ids, full pages
    | time_step lists that compare with "now" (active from/to) see time in
    |           steps of this many seconds, so their keys stay the same
    | ignore    models whose saves never touch the cache
    | pages     full-page cache for visitors who are not logged in to the
    |           admin; off by default (see docs/cache.md before turning on)
    | debug     a line under public pages with queries and cache hits, in
    |           the local environment with APP_DEBUG on
    |
    */
    'cache' => [
        'enabled' => (bool) env('ATRIUM_CACHE_ENABLED', true),
        'store' => env('ATRIUM_CACHE_STORE'),
        'strategy' => env('ATRIUM_CACHE_STRATEGY', 'auto'),
        'ttl' => [
            'cards' => (int) env('ATRIUM_CACHE_TTL_CARDS', 86400),
            'lists' => (int) env('ATRIUM_CACHE_TTL_LISTS', 3600),
            'pages' => (int) env('ATRIUM_CACHE_TTL_PAGES', 600),
        ],
        'time_step' => 60,
        'stats' => true,
        'ignore' => [
            PageTiming::class,
        ],
        'pages' => [
            'enabled' => (bool) env('ATRIUM_PAGE_CACHE', false),
            // Seconds a CDN may keep a page without the session's form token.
            'shared_max_age' => (int) env('ATRIUM_PAGE_CACHE_SHARED_MAX_AGE', 60),
            // Paths never cached, as Request::is() patterns.
            'except' => [],
        ],
        'debug' => (bool) env('ATRIUM_CACHE_DEBUG', true),
    ],
];

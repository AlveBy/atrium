# Built-in help of a module

[English](module-help.md) · [Русский](module-help.ru.md)

Every page of the panel can say what it is for, without the administrator leaving it:

- **a line under the title** of the page: what the section holds, in one sentence;
- **the "Help" button** in the header, which opens a panel at the side: what the section is for, the sections it works with (as links), the first steps and a link to the full guide;
- **a hint on an empty list**: instead of a bare table, what will be here and a "Create the first one" button;
- **a line for a menu group**: what the module, whose pages the group holds, is for.

A module adds all of it with one translation file and no code. A page without help simply has none of it: no button, no line, no error.

## The help file

Put `lang/{language}/help.php` next to the module's other translation files. A package that registers its translations (`$this->loadTranslationsFrom(__DIR__.'/../lang', 'shop')`) is read by itself; an application module writes the same file into the application's own `lang/` folder.

```php
<?php

return [
    // The full guide of the module's pages.
    'guide' => 'https://example.com/docs/shop',

    // The line of the module's menu group, by the module's key
    // (the package name without the vendor and "atrium-": "shop").
    'groups' => [
        'shop' => 'Orders and products of the online shop.',
    ],

    'pages' => [
        // The key of the page: its routes are admin.shop_orders.index, .create, .edit…
        'shop_orders' => [
            'summary' => 'Orders placed on the site, with their status and payment.',
            'about' => 'An order is created when a visitor pays at checkout. Its status moves from "New" to "Shipped"; the customer gets an email at each step.',
            'steps' => [
                'Open a new order and check the address.',
                'Set the status to "Shipped" once the parcel is sent.',
            ],
            'empty' => 'Orders appear here as soon as a visitor buys something.',
            'related' => ['shop_products', 'users'],
            // Optional: a guide of the page's own instead of the file's.
            'guide' => 'https://example.com/docs/shop#orders',
        ],
    ],
];
```

| Line | Where it shows | Required |
|---|---|---|
| `summary` | under the title of every page of the section, and at the top of the help panel | yes: without it the page has no help at all |
| `about` | "What it is for" in the help panel | no |
| `steps` | "First steps", a numbered list in the help panel | no |
| `empty` | the hint of an empty list; without it the list says "Nothing here yet." | no |
| `related` | "Linked sections", by the keys of their pages | no |
| `guide` | "Read the full guide", opened in a new tab; the page's own, else the file's | no |

**The key of a page** is the second part of its route names: a module whose `getAdminRoutePrefix()` is `shop_orders` has the routes `admin.shop_orders.index` and so on. A page of its own, such as `admin.shop-report` or `admin.shop-report.show`, has the key `shop-report`.

**Linked sections** are shown by their names in the menu and lead to their lists. A section the administrator may not open, or one whose module is off, is left out, so link freely to the core's pages (`sites`, `languages`, `users`, `roles`, `trash`, `activity`…) and to other modules.

## Languages

Write the file in every language of the panel you support: `lang/en/help.php`, `lang/ru/help.php` and so on. A line missing in the administrator's language is taken from English, like any other translation, so a module may start with English alone. Keep the same keys and the same `related` lists in every language.

The help is ordinary text for people who are not developers: short sentences, the names of buttons and tabs as the panel shows them, nothing the section cannot do. Two characters are special in Laravel's translation files and do not belong in it: `|` (a plural rule) and a colon right before a word, such as `:name` (a placeholder).

## Who wins

The application's own `lang/{language}/help.php` is read first, then the files of the packages. A site can therefore rewrite the help of any page (`'pages' => ['news' => [...]]`) or of any menu group in its own file, without touching the package.

## Tests

`app(\Atrium\Admin\Support\Help::class)->page('shop_orders')` returns the help of a page (or `null`), `->group('shop')` the line of a group. The page itself receives it as the `help` property of Inertia:

```php
$this->actingAs($admin, 'admin')
    ->get('/admin/shop_orders')
    ->assertInertia(fn ($page) => $page->where('help.summary', __('shop::help.pages.shop_orders.summary')));
```

A page of your own (not the panel's standard list) shows the line under its title with the `HelpSummary` component: `<HelpSummary />` from `@atrium/Components/Admin/UI/HelpSummary.vue`. The "Help" button in the header needs nothing.

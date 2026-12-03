# Shared snippets: write once, show anywhere

[Русский](blocks.ru.md)

The shared snippets module (`alveby/atrium-blocks`) keeps small pieces of text or HTML in one place: the phone number that is in the header, the footer and the contacts page, a line about delivery, a banner. Change it in **Shared snippets** and it changes everywhere.

A shared snippet is not a block of the [page editor](site-builder.md): those are the sections a page is built from (a heading, a gallery, a form), each set up on its own page. A snippet is one text that many pages and templates show. The page editor has a block that shows a snippet, "Shared snippet".

Up to and including version 0.5.0, the module was called "Blocks" in the panel. Only the name changed: the package, its table, `@block()`, `atrium_block()`, the codes and the addresses are the same, so templates and texts that use them need no change.

## Install

```bash
composer require alveby/atrium-blocks
php artisan atrium:module:install alveby/atrium-blocks
```

## In the admin

**Shared snippets** has one record per snippet:

| Field | What it is |
|---|---|
| Active | A snippet that is off shows nothing, wherever it is put. |
| Name | For the editors: what the list and the editor's picker show. |
| Code | Short, in Latin letters, unique within a site (`phone`). A template asks for the snippet by it. |
| Content | The text, with the same three modes as any text: plain, HTML, visual editor. Written per content language; a language without a text shows the default one. |

A snippet belongs to a site: each site has its own `phone`.

## In a text

In any visual editor, click **+**, choose **Shared snippet**, pick the snippet by name. The editor shows a chip `Shared snippet: Phone number` and the site draws the snippet in its place ([how embeds work](embeds.md)). The placeholder holds the snippet's id, so changing its code later breaks nothing. A snippet may hold a form or another snippet.

## In a template

```blade
<a href="tel:+100">@block('phone')</a>
```

or, in PHP and in a template that prints raw HTML:

```blade
{!! atrium_block('phone') !!}
```

The snippet is the text as it was written: HTML goes out as HTML, so give editors this module only if they may write HTML. When the site has no such snippet, it is off or the module is not installed, the place stays empty. The site's language is used; a snippet of another site is never shown.

## Speed

A snippet is read once per site, language and code and kept in the cache for an hour; saving or deleting any snippet makes the next page read afresh, on every cache store. A change made behind the model's back (a raw SQL update) waits for the hour to pass or for `php artisan cache:clear`. A form or snippet inside a snippet is put in its place on every request, after the cache.

## A snippet that holds itself

A snippet that holds itself, directly or through other snippets, is cut where it would repeat: `A` holding `B` holding `A` shows `A`'s text, `B`'s text and then nothing.

## Files

The English and Russian labels are written by hand, the other 13 languages are machine translations; override `atrium-blocks::blocks` in your own `lang/vendor/atrium-blocks` to change a word (`php artisan vendor:publish --tag=atrium-blocks-lang`).

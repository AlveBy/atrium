# Custom fields

[English](custom-fields.md) · [Русский](custom-fields.ru.md)

`alveby/atrium-custom-fields` lets editors add fields to any module from the admin, without a migration or a line of code: a colour and sizes for products, a "Season" for tours, a subtitle for news. The fields appear in the module's form, list, API and MCP tools, and the ones marked "Filterable" can drive a shop's filter panel with counts on 100 000 products.

- [Install](#install)
- [Adding a field](#adding-a-field)
- [Types](#types)
- [Formula fields](#formula-fields)
- [Where the values live](#where-the-values-live)
- [Reading and writing in code](#reading-and-writing-in-code)
- [Filters, sorting and facets](#filters-sorting-and-facets)
- [Hot fields: a real column](#hot-fields-a-real-column)
- [Languages and sites](#languages-and-sites)
- [API and MCP](#api-and-mcp)
- [Speed](#speed)
- [Full-text search with Scout](#full-text-search-with-scout)

## Install

```bash
composer require alveby/atrium-custom-fields
php artisan atrium:module:install alveby/atrium-custom-fields
```

This creates two tables, `custom_fields` (the definitions) and `custom_field_index` (the filter index), and adds a **Fields** button to the list of every module.

With `--demo` (or `atrium:install --demo`) and the catalog installed, the demo products get five filterable fields: weight, battery life, waterproof, connectivity and warranty. Their names and options are written for every interface language (`resources/demo/{locale}/fields.php`), and the shop's main language (`APP_LOCALE`) picks the units: pounds for English, a US shop, kilograms for every other language. A language without demo texts gets the English ones.

## Adding a field

Open a module's list, press **Fields** and **Add a field**. A field has:

| | |
|---|---|
| Name | The label in the form and the list, per content language |
| Code | Latin letters, digits and `_`: the name in the API, in filters and in templates. It may not be a column of the module's table or one of its own fields |
| Type | See [Types](#types). The module, the code and the type are fixed once the field exists |
| Linked module | For a link: the module whose records it picks |
| Hint | A line under the field in the form |
| Options | For a list: one option per line, `value = Label` or just the label |
| Formula | For a computed field: see [Formula fields](#formula-fields) |
| Tab | The tab of the module's form it goes on: one the form has, or one you added (see [Tabs](#tabs)) |
| Required, Show in the list | |
| Filterable | The values are copied into the filter index: filters, facet counts, ranges |
| Sortable | The list and the API can be sorted by it |
| Searchable | The list search looks into it (lines and texts) |
| Translatable | A value per content language (lines and texts) |
| Per site | A value per site: a price or a stock that differs between sites |
| Site | Show the field on one site only |

The module's table gets a JSON column `custom` with its first field. A module may add it in its own migration instead:

```php
$table->json('custom')->nullable();
```

## Tabs

A module's own tabs are not always the place you want a group of fields. Open the module's list, press **Tabs** and **Add a tab**:

| | |
|---|---|
| Name | The tab's title, per content language |
| Code | Latin letters, digits and `_`: a field names its tab by it. It may not be the code of a tab the form has already (`seo`, `params`…). The module and the code are fixed once the tab exists |
| Sort | Where the tab stands among the form's tabs, the smaller the nearer the start. A form whose tabs have no numbers of their own is numbered 0, 10, 20 … in the order it lists them, so 15 puts the tab after the second one; the default 500 puts it last |
| Site | Show the tab on one site only |

Then choose the tab in the **Tab** of a field. The rest follows by itself:

- the tab is drawn in the module's record form at its place, and only while it has fields: a tab nobody put a field on is not shown;
- **renaming** a tab (or changing its sort) is just editing it, the fields stay on it;
- **deleting** a tab moves its fields to the default tab (`params`), nothing is lost, the values stay in the records; a tab of another module with the same code is not touched;
- a field on a tab that the form does not have on this site (a tab of another site) is shown on the form's first tab;
- a module whose form has **no tabs at all** gets them with its first added tab: its own fields stay together on a first tab, "General", and the added tabs follow. Without an added tab with a field the form stays as it was, flat. This works for any module: another module may add tabs the same way through the `atrium.module.tabs` hook.

Seeders and code may create tabs as rows, as they do with fields: `CustomFieldTab::query()->create(['module' => (new Product)->getMorphClass(), 'code' => 'delivery', 'label' => ['en' => 'Delivery', 'ru' => 'Доставка'], 'sort' => 15])`. Who may open the screen is set by the role: `custom_field_tabs.view`, `.create`, `.update`, `.delete`, apart from the fields' `custom_fields.*`.

## Types

| Type | Value | Filter index |
|---|---|---|
| `string` | A line, up to 255 characters | text |
| `text` | Several lines | — |
| `number` | An integer | number |
| `decimal` | A number with a fraction | number |
| `boolean` | Yes or no | number (0/1) |
| `date` | `YYYY-MM-DD` | date |
| `select` | One option | text |
| `multiselect` | Several options | text, a row per option |
| `link` | The id of a record of another module | number |
| `file`, `image` | A file URL | — |
| `formula` | [Worked out from the other fields](#formula-fields): a number, a text, a date or yes / no | as the result |

## Formula fields

A field of the type **Formula** is computed: its value is a [formula](language.md) over the other fields of the record, and nobody types it.

| Formula | The field holds |
|---|---|
| `price * quantity` | A number |
| `IF(in_stock; "In stock"; "To order")` | A text |
| `EDATE(bought; 24)` | The date a warranty ends |
| `AND(price > 1000; in_stock)` | Yes or no |

### What a formula can name

- A custom field of the module, by its **code**.
- A field of the module's own form, by its **name**: a text, a number, a date, yes or no, one or several choices. A date with a time is its day. SEO fields, links to other records, files and pictures of the form, hidden attributes and what looks like a secret (`atrium.history.secrets`) cannot be read. Should a custom field and a field of the module ever share a name, the module's is meant.
- Of a custom field: a link is the number of its record, a file or a picture its address, several choices a list.
- Not another formula field, and not a field that differs between sites: there is one result for all of them.
- A translated field is read in the default content language.

All the [functions of the language](language.md#functions) work, and the ones modules [add](language.md#adding-a-function), unless they ask for a permission.

Saving the field checks the formula and says the line and column of what is wrong. What it comes to (a number, a text, a date, yes or no) is the type of the field from then on: the list, the filters and the sorting treat it as a field of that type. A formula that comes to a list or a record, or to a type that cannot be told before it runs, is refused.

### When it is worked out

- **Every save of a record**, however it is saved: the admin, the API, MCP, an import, a seeder, your code.
- **After the formula is written or changed**, every record of the module is worked out again by a queued job. Only the values change: no model events, no new "updated at", no entry in the history.
- **On demand**, with `php artisan atrium:custom-fields:reindex` (name the module and add `--field=total` for one field). A formula over `TODAY()` holds the day the record was last worked out: schedule the command daily if that matters. Do the same after writing records past the model, with the query builder.

A record that was read without a column its formula names (a partial `select`) keeps the value it has.

### The value

- In the form the field is disabled. A value sent by the form, the API or an import is ignored, and one set by code is replaced when the record is saved.
- It is empty when the formula cannot be worked out for the record (a field it needs is empty, a division by zero, a [limit](language.md#limits)), and for a number of 100 000 000 000 000 (10¹⁴) or more, either side of zero. A text is cut to 255 characters. A number with a fraction is kept as the `decimal` type keeps it.
- It can be shown in the list, filtered, sorted and used by the [data blocks](site-builder.md#data-blocks-list-card-and-filter), and [conditions of blocks](site-builder.md#conditions) name it by its code. `$product->custom('total')` reads it.
- It cannot be required, translatable, per site or searchable, and it cannot be [moved to a column](#hot-fields-a-real-column).

An existing site gets formula fields with `php artisan migrate`.

## Where the values live

A record keeps its values in its `custom` column:

```json
{"color": "red", "sizes": ["s", "m"], "subtitle": {"en": "Crunchy", "de": "Knackig"}, "stock": {"1": 5, "2": 0}}
```

A translatable value is an object by language, a per-site value an object by site id. Reading the column needs no join, and a module without fields pays nothing.

For filters and sorting the values of "Filterable" and "Sortable" fields are also kept in `custom_field_index`, one row per value: `entity_type`, `entity_id`, `field_id`, `site_id`, `locale` and one of `value_num`, `value_str`, `value_date`, with indexes on `(field_id, site_id, locale, value, entity_id)`. The index is updated whenever a record is saved or deleted, however it is saved (the admin, the API, a seeder, an import job), and rebuilt with:

```bash
php artisan atrium:custom-fields:reindex
php artisan atrium:custom-fields:reindex "Atrium\Catalog\Models\Product" --field=color
```

The command also works the [formula fields](#formula-fields) out again, before it reads them.

Ticking "Filterable" on an existing field fills its index rows by a queued job.

## Reading and writing in code

```php
use Atrium\CustomFields\CustomFields;

$fields = app(CustomFields::class);

$fields->get($product, 'color');              // in the current site and language
$fields->get($product, 'subtitle', 'de');     // a missing translation falls back to the default language
$fields->set($product, 'color', 'blue');
$product->save();
```

Or with the trait on the model:

```php
use Atrium\CustomFields\Concerns\HasCustomFields;

class Product extends Model
{
    use HasCustomFields;
}

$product->custom('color');
$product->setCustom('color', 'blue')->save();
```

In a Blade template: `{{ $product->custom('color') }}`, or `app(CustomFields::class)->get($product, 'color')` for a model without the trait.

## Filters, sorting and facets

```php
Product::query()
    ->where('active', true)
    ->whereCustom('color', 'red')                    // =, or any of a list
    ->whereCustom('weight', '<=', 5)                 // =, !=, <, <=, >, >=, like
    ->whereCustomBetween('price', 10, 50)
    ->orderByCustom('rating', 'desc')                // records without a value go last
    ->paginate(24);
```

A filter panel sends everything at once, in one shape:

```php
$filters = $request->input('filter', []);
// ['color' => ['red', 'blue'], 'sizes' => ['m'], 'price' => ['min' => 10, 'max' => 50]]

$products = Product::query()->where('active', true)->whereCustomFilters($filters)->paginate(24);

$facets = CustomFacets::for(Product::class, Product::query()->where('active', true))->filters($filters);

$facets->counts(['color', 'sizes']);
// ['color' => ['red' => 120, 'blue' => 75, ...], 'sizes' => ['m' => 80, ...]]
$facets->ranges(['price']);
// ['price' => ['min' => 9.9, 'max' => 120.0]]
```

Each field is counted with every filter but its own, so "Blue" keeps its count while "Red" is ticked. A filter is `id IN (SELECT entity_id FROM custom_field_index WHERE …)`, a count is one `GROUP BY` on the index, whatever the database.

Filtering by a field that is neither "Filterable" nor promoted throws a `LogicException` that says so: scanning JSON on every request is what the index is there to avoid.

## Hot fields: a real column

The fields read on every page of a big catalogue (a price, a stock) can move into a real indexed column of the module's table:

```bash
php artisan atrium:custom-fields:promote "Atrium\Catalog\Models\Product" price
```

The command adds the column with an index, moves the values out of the JSON and drops the field's index rows. `whereCustom()`, `orderByCustom()`, the facets, the form, the list and the API keep working with the column, and it can be used as a plain column too (`->where('price', '<', 50)`). A translatable, per-site or multiple field stays in the JSON.

## Languages and sites

A translatable field is edited with the form's language switch, like the module's own fields. The index has a row per content language; a language without a translation gets the default language's text, so a filter in German finds what the German page shows.

A per-site field has a value per site, and filters and facets look at the current site's. A field limited to one site appears only in that site's forms and lists.

## On the site

The [data blocks](site-builder.md#data-blocks-list-card-and-filter) of the site builder (list, card and filter) offer a module's custom fields with its own: any of them can be shown on a card, visitors filter by the "Filterable" ones (lines of text excepted), and a list is ordered by the "Sortable" ones.

## API and MCP

Custom fields are fields of the module: `POST /api/v1/catalog_products` and `PATCH` take them, the responses return them, `GET /api/v1/catalog_products?filter[color]=red,blue&filter[price][min]=10&sort=rating&direction=desc` filters and sorts by them, `search=` looks into the searchable ones. They are listed in the API documentation (`/api/v1`, `openapi.json`) and in the MCP tool `describe_module`, so an AI assistant fills them like any other field.

## Speed

A filter panel on 100 000 products (four fields: a colour of ten, one or two sizes of five, a weight and a rating), the median of seven runs on a laptop (Apple M-series, PHP 8.4, databases in Docker):

| | Products found | Filtered list, a page of 24 sorted by rating | Facets: 2 counts and 1 range | Rebuilding the index |
|---|---|---|---|---|
| MySQL 8.4 | 2 565 | 185 ms | 374 ms | 13.2 s |
| PostgreSQL 17 | 2 565 | 98 ms | 210 ms | 10.4 s |
| SQLite | 2 565 | 54 ms | 76 ms | 4.3 s |

Run it yourself:

```bash
CUSTOM_FIELDS_BENCHMARK=100000 vendor/bin/phpunit packages/custom-fields/tests/Benchmark
```

with `DB_CONNECTION=mysql` or `pgsql` and the `DB_*` settings of that database.

The benchmark runs `ANALYZE` on the index after rebuilding it, as the database does by itself a few seconds after a bulk change. Right after `atrium:custom-fields:reindex` of a large module, MySQL may need those seconds (or `ANALYZE TABLE custom_field_index`) before the filters are this fast. SQLite keeps no statistics, and needs none here.

## Full-text search with Scout

The index is for exact filters, ranges and counts. For typo-tolerant search over many fields, add [Laravel Scout](https://laravel.com/docs/scout) with Meilisearch or Typesense and put the values into the search document:

```php
use Atrium\CustomFields\CustomFields;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use Searchable;

    public function toSearchableArray(): array
    {
        $fields = app(CustomFields::class);

        return [
            'id' => $this->id,
            'name' => $this->name,
            ...collect($fields->fields($this))
                ->mapWithKeys(fn ($field) => [$field->code => $fields->value($this, $field)])
                ->all(),
        ];
    }
}
```

Declare the filterable codes as filterable attributes in the engine's index settings and use `Product::search('crunchy')->where('color', 'red')`. Scout re-indexes a record on save, so custom values follow it.

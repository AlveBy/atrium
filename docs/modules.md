# Your own module

[English](modules.md) · [Русский](modules.ru.md)

A module is an Eloquent model that describes its admin form and list. Listed in `config/atrium.php` → `resources`, it gets everything else by itself: routes, a list with search and sorting, a form, a menu entry, permissions in the role form, the API and the MCP tools.

- [Start](#start)
- [Fields](#fields)
- [List columns](#list-columns)
- [The record form](#the-record-form)
- [Tabs](#tabs)
- [Validation and hooks](#validation-and-hooks)
- [Permissions](#permissions)
- [Content languages and sites](#content-languages-and-sites)
- [Pages on the site](#pages-on-the-site)
- [Interface translations](#interface-translations)
- [Built-in help](#built-in-help)
- [Tests](#tests)
- [A module as a package](#a-module-as-a-package)
- [Links to other modules](#links-to-other-modules)

## Start

```bash
php artisan atrium:make-module Article
php artisan migrate
```

This writes `app/Models/Article.php`, a migration for `articles` and a line in `config/atrium.php`. "Articles" appears in the menu at `/admin/articles`. `--label="News"` names it in the menu, `--no-migration` skips the migration. The name is written to `lang/en/articles.php` (the fallback language) and the model reads it with `__('articles.module')`: add `lang/ru/articles.php` with `'module' => 'Статьи'` and the menu speaks Russian to a Russian-speaking admin. The labels of the standard fields come from the panel's own language files, in all 15 languages.

The generated model is a starting point; everything in it can be changed:

```php
class Article extends Model implements Administrable
{
    use InteractsWithAdmin, Translatable;

    protected array $translatable = ['name', 'code', 'preview_text', 'detail_text'];

    protected $fillable = ['name', 'code', 'active', 'sort', 'preview_text', 'detail_text'];

    public static function getAdminLabel(): string
    {
        return __('articles.module');
    }

    public static function getAdministrationFields(): array
    {
        return [
            TextField::make('name')->label(__('atrium::fields.standard.name'))->required(),
            SlugField::make('code')->label(__('atrium::fields.standard.code'))->from('name')->unique('articles', 'code'),
            CheckboxField::make('active')->label(__('atrium::fields.standard.active'))->default(true),
            NumberField::make('sort')->label(__('atrium::fields.standard.sort'))->default(500),
            ContentField::make('preview_text')->label(__('atrium::fields.standard.preview_text')),
            ContentField::make('detail_text')->label(__('atrium::fields.standard.detail_text')),
        ];
    }

    public static function getAdministrationListColumns(): array
    {
        return [
            TextColumn::make('id')->label(__('atrium::fields.standard.id'))->sortable(),
            TextColumn::make('name')->label(__('atrium::fields.standard.name'))->sortable()->searchable(),
            BooleanColumn::make('active')->label(__('atrium::fields.standard.active')),
            DateColumn::make('updated_at')->label(__('atrium::fields.standard.updated_at'))->sortable(),
        ];
    }
}
```

A field writes the column of the same name, so every field needs a column in the migration and a place in `$fillable`.

## Fields

Every field is made with `::make('column')` and takes `label()`, `required()`, `hint()`, `default()`, `placeholder()`, `rules([...])`, `unique('table', 'column')`, `readonly()`, `tab()` and `hideOnCreate()` / `hideOnEdit()`.

| Field | For | Typical settings |
|---|---|---|
| `TextField`, `TextareaField` | Text | `minLength()` |
| `NumberField` | Numbers | `min()`, `max()`, `step()`, `decimals()`, `money()`, `suffix('kg')` |
| `CheckboxField` | Yes / no | `checkedValue('Y')` when the column keeps a code instead of a boolean |
| `SelectField` | One value from a list | `options([...])`, `fromEnum(Status::class)`, `fromModel(Brand::class)` |
| `MultiSelectField` | Several values from a list, kept as a JSON array | `options([...])` |
| `DateField`, `DateTimeField` | Dates | `minDate()`, `maxDate()` |
| `ColorField` | A colour | |
| `SlugField` | The page address | `from('name')`, `unique('table', 'code')` |
| `ContentField` | Text with a switch: plain text, HTML, visual editor | `modes(['text', 'html'])`, `defaultMode('html')` |
| `WysiwygField` | Visual editor only | |
| `ImageField`, `FileField` | One file | `directory('articles')`, `maxSize(2048)`, `acceptedTypes([...])` |
| `GalleryField` | Several pictures | `maxFiles(20)`, `sortable()` |
| `RepeatableField` | A list of values: dates, phones, links | `itemType('date')`, `maxItems(20)`, `addLabel('Add a date')` |
| `BelongsToField` | A link to a record of another module (`brand_id`) | `model(Brand::class)` |
| `BelongsToManyField` | Links to several records; the model needs the `belongsToMany` relation of the same name | `model(Tag::class)`, `sortable()` |
| `TreeSelectField` | A section from a tree | `model(Section::class)`, `parentColumn('parent_id')`, `multiple()` |
| `TreeField` | A tree of items with fields of their own, edited by dragging (the menus module's items). The value is a nested array with `children`: a JSON column, or the model writes it in `afterAdminSave()` | `fields([...])`, `titleField('title')`, `maxDepth(4)`, `maxItems(500)` |
| `FormBuilderField` | The fields of a form that visitors fill in, built on the record's own page (the forms module): added from a row of types, dragged into order, each with a label, code, type, required, options, placeholder, hint, least and most, and a width of 1 to 12 columns, beside a preview for a computer and a phone. The value is a list of fields; the model gives it as an attribute and writes it in `afterAdminSave()` | `types([...])`, `choiceTypes(['select', 'radio'])`, `maxItems(100)`, `dynamicOptions(fn () => [...])`: choice fields that depend on one above and take their options from elsewhere ([forms](forms.md#lists-that-depend-on-one-another)) |
| `LinkField` | A link: an address, or a record of any module with pages chosen by name. The value is `{"type": "url", "url": …}` or `{"type": "record", "model": …, "id": …}` | `urlsOnly()` |
| `MapField` | A point on a map, put with the mouse or found by its address, and an area around it ([maps](maps.md)). Keeps `"lat,lng"`; with an area, an object in a JSON column | `area()`, `osm()`, `yandex()` or `google()`, `searchEnabled(false)`, `defaultCenter()`, `defaultZoom()` |
| `DisplayField` | Read-only HTML drawn from the record on the edit form: order lines, a summary, a link | `html(fn (Model $record): string => view('…')->render())`; not on the create form, never submitted |
| `SeoPreviewField` | How the record's page will look in search results and as a shared link, drawn in the browser from the form: `model(Page::class)` (whose templates apply), `text('content')` (stands in for a missing description), `address('code', 'parent_id', fn (): array => $pathsById)`. Warns in words about a long title or description, noindex, an inactive record and another canonical address; never submitted | `tab('seo')`, `tabOrder(-1)` |

The demo shop's product (`packages/catalog/src/Models/Product.php`) uses nearly all of them.

### Relation fields with many records

`BelongsToField` and `BelongsToManyField` put every record of the linked model in the form, as a dropdown or a list of checkboxes (with a filter box past ten records). Past 50 records the form searches instead: the chosen records are chips, and new ones are found by a part of their name or by their id in a search box, twenty at a time, more on scrolling, with the arrow keys, Enter and Escape. The limit is per field:

```php
BelongsToManyField::make('related')->model(Product::class)->searchThreshold(100),
```

The records come from `GET /admin/{module}/fields/{field}/options?q=…&page=…`, which answers `{"data": [{"value": 7, "label": "Quiet One"}], "more": true}`. It searches the `displayColumn()` (a translatable one in every content language) and the id, keeps the field's `query()` and the linked module's `scopeAdminList()`, the current site and the records that site may see, and is open to whoever may open the module and see the linked one. Saving, validation, `maxItems()` / `minItems()`, the API, MCP and import read and write these fields as before. `searchRoute('name or address')` sends the search elsewhere whatever the number of records, on `BelongsToManyField` too; that route must answer the same shape and take `q` and `page`.

### Fields with rows of their own

A field whose value is not a column of the record (its places in the menus, the redirects that lead to it) implements `Atrium\Admin\Contracts\KeepsOwnValue`:

| Method | What it does |
|---|---|
| `readValue($record)` | The value as the form shows it, in a stable order: the activity log compares two readings |
| `writeValue($record, $value)` | Writes what was sent, inside the save's transaction, the record already saved. Throw a `ValidationException` to refuse the whole save. The value may be an old version being restored: skip what can no longer be put back, and ignore what this administrator may not change |
| `valueSchema()` | The schema and a note for the API documentation |

The panel does the rest as for any field: validation, the API and MCP, the activity log, versions and **Restore**. A save that does not send the field leaves its rows as they are, the form sends it only when it was changed there, and an import cannot fill it. For a field on another module's data, `app(Permissions::class)->currentMay('menus', 'update')` says whether whoever the request acts for (an administrator, or an API token's owner within the token's abilities) may; `null` means nobody is signed in.

## List columns

`TextColumn`, `BooleanColumn`, `DateColumn` and `ImageColumn`, each with `label()`, `sortable()`, `searchable()`, `width()` and `alignRight()`. The search box looks in every `searchable()` column.

How the list reads:

- **The name opens the record.** The first text column after `id` is the name of the row and a link to its form; the number is written under it (No. 118) instead of a column of its own. Put the column that names a record first after `id`.
- **One menu per row.** The **⋯** button at the end of a row holds Edit, the module's [record buttons](#buttons-on-a-record-and-over-selected-records) and, last and apart, **Delete…**. ↑ and ↓ move in it, Esc closes it and returns to the button.
- **Numbers on the right.** A column whose every value on the page is a number (a price, a sort, a count) lines up on the right in figures of one width and is written in the panel's language: 12 990 in Russian, 12,990 in English, with the cents on the whole column when one value has them. `alignRight()` does the same for a column of any kind.
- **Search as you type.** The list follows the search box a moment after the typing stops, Enter at once; the cross or Esc clears it. A search or a filter that leaves nothing says **Nothing found** with what was looked for and one button that resets the search and the filters; a module with no records at all still shows its own empty text and **Create the first one**.
- **"More" for the rare buttons.** Import, export to Excel and CSV and the links that packages add (custom fields) wait under **More** next to the one primary button, which says what the module adds: its `getAdminCreateLabel()` ("Add product"), **Create** without one.
- **The delete question names the record** ("Delete “Coat”?") and says where it goes: to the [trash](history.md#trash) for `atrium.trash.days` days, to the trash until it is emptied when that is `0`, or for good in a module without a trash (`isContentModule()` false).

The default order:

```php
public static function getDefaultSortColumn(): string
{
    return 'sort';
}

public static function getDefaultSortDirection(): string
{
    return 'asc';
}
```

To narrow the list or load relations, override `scopeAdminList(Builder $query)`.

A column may show an attribute of a related record: `TextColumn::make('brand.name')` loads the `brand` relation for the page and shows the brand's name. Such a column is neither sorted nor searched by.

A column may bring its own value, and be shown only to those with a permission. That is how another module adds a column to your list without touching it:

```php
Hook::filter('atrium.module.columns', fn (array $columns, string $model) => $model === Customer::class ? [
    ...$columns,
    TextColumn::make('orders.count')->label(__('shop::orders.count'))
        ->value(fn (Customer $customer) => $customer->orders()->count())
        ->permission('orders.view'),
] : $columns);
```

`value()` gets the record and returns what the cell shows; a column with it is neither sorted nor searched by. `permission()` takes a bare action of the module (`view`) or a full name (`orders.view`); without it the column is dropped from the list, and from its export too.

A button on a record, in its list row and on its form, opens the create form filled from it. A subpage gets the page as its parent:

```php
use Atrium\Admin\Actions\CreateFromRecord;

public static function getAdministrationActions(): array
{
    return [
        CreateFromRecord::make('subpage')->label('Subpage')->fill(['parent_id' => 'id']),
    ];
}
```

`fill()` maps form fields to attributes of the record: the button opens `/admin/pages/create?parent_id=12`, and only the fields it names are taken from the address. Administrators who may not create records here do not see it.

### Buttons on a record and over selected records

The same list takes two more kinds of record buttons. A **link** leads anywhere, another site included; a **server action** runs a class on the record:

```php
use Atrium\Admin\Actions\ActionResult;
use Atrium\Admin\Actions\LinkAction;
use Atrium\Admin\Actions\RecordAction;
use Illuminate\Database\Eloquent\Model;

public static function getAdministrationActions(): array
{
    return [
        LinkAction::make('preview')->label('On the site')->url(fn (Article $article) => $article->getPublicUrl())->newTab(),
        Publish::make('publish')->label('Publish')->confirm('Publish it now?'),
    ];
}

final class Publish extends RecordAction
{
    public function handle(Model $record): ActionResult
    {
        if ($record->published_at !== null) {
            return ActionResult::error('Already published.');
        }

        $record->update(['published_at' => now()]);

        return ActionResult::success('Published.'); // or ActionResult::redirect($url)
    }
}
```

A list gets checkboxes, with one in the header for the whole page, once it has a bulk action. Checking rows shows a bar above the list with their number and the buttons. **Delete** is always there for those who may delete; a module adds its own:

```php
use Atrium\Admin\Actions\BulkAction;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;

public static function getAdministrationBulkActions(): array
{
    return [Archive::make('archive')->label('Archive')->confirm()];
}

final class Archive extends BulkAction implements ShouldQueue
{
    public function handle(Collection $records): ActionResult
    {
        $records->each->update(['archived' => true]);

        return ActionResult::success();
    }
}
```

`handle()` gets only the checked records the administrator may see in the current site (the module's `scopeAdminList()` and site applied), at most 1000. An action that implements `ShouldQueue` goes to the queue and the administrator is told it has started; the job runs in the same site. `confirm()` asks first, with your question or "Are you sure?".

Each button needs a permission: links `view`, the others `update`, Delete `delete`. `permission('publish')` makes it `{module}.publish` (declare it in the manifest, see "Permissions"), and `permission('menus.update')` names one of another module. An administrator without it does not see the button, and the server answers 403. The panel finds the button by its name, so it runs only what the module lists.

Other modules add buttons with the `atrium.module.actions` and `atrium.module.bulk_actions` hooks (see "Hooks"). Register them in the service provider only while the module is installed: switched off, its buttons are gone. The menus module puts **Add to header menu** on every record that has a page on the site this way:

```php
Hook::filter('atrium.module.actions', fn (array $actions, string $model) => app(RecordUrls::class)->hasPages($model)
    ? [...$actions, AddToHeaderMenu::make('add-to-header-menu')->label(__('...'))->permission('menus.update')]
    : $actions);
```

The same server actions are in the API and MCP: `GET /api/v1/{module}/actions`, `POST /api/v1/{module}/{id}/actions/{name}`, `POST /api/v1/{module}/bulk/{name}` with `{"ids": [...]}`; the tools `list_actions`, `run_record_action`, `run_bulk_action`. An action whose permission is a `view` needs a reading token, any other a writing one. Links and filled create forms are the panel's own and are not there.

### Filters above the list

A module returns its filters from `getAdministrationFilters()`; each is drawn above the list, next to the search, and the list, its export, the API's `filter[name]=` and MCP's `list_records` narrow by it alike:

```php
use Atrium\Admin\Filters\BooleanFilter;
use Atrium\Admin\Filters\SelectFilter;

public static function getAdministrationFilters(): array
{
    return [
        BooleanFilter::make('active')->label('Active'),
        SelectFilter::make('brand_id')->label('Brand')
            ->options(fn () => Brand::query()->orderBy('name')->pluck('name', 'id')->all()),
    ];
}
```

The name is the filter's key in the address (`/admin/products?brand_id=4`). A value that is not one of the filter's own (`?active=maybe`, a brand that is not in the options) is no filter at all. Without `query()` a filter is a condition on the column of its name, and `atrium.query.filter` may take it over as before; with it, the filter narrows its own way:

```php
SelectFilter::make('stock')->label('Stock')
    ->options(['out' => 'Out of stock', 'low' => 'Fewer than 5'])
    ->query(fn (Builder $query, string $value) => $value === 'out' ? $query->where('stock', 0) : $query->whereBetween('stock', [1, 4])),
```

Other modules add theirs through `atrium.module.filters`. A filter with `permission()` is not drawn, applied or described to someone without it, in the API and MCP by the token owner's rights. A bare name in the list (`'module'`) is still a filter of the address that is kept but not drawn.

### Kanban board

A module may offer its list as a board, cards in columns, besides the table. Return the view from `getAdministrationViews()`, one line:

```php
use Atrium\Admin\Views\KanbanView;

public static function getAdministrationViews(): array
{
    return [
        KanbanView::make('status')->title('author_name')->cards('rating', 'posted_at'),
    ];
}
```

The columns are the options of the field: a `SelectField` or a `BelongsToField` (its first 40 records). Records that have no value, or a value the options no longer have, go to a "No value" column that exists only while it has cards. A card shows the title (the `title()` field, else the record's `getAdminTitle()`) and up to three fields under it (`cards()` throws on a fourth); it opens the record on a click.

Dragging a card to another column saves the new value **the way the form does**: `PATCH {module}/{id}/move` runs the module's own validation rules, `atrium.record.data` (a hook may refuse with `Refused`), `atrium.record.saved` and the site and permission checks, so a move can do nothing the form could not. It validates and writes only the fields the view owns: the column field and, with `order()`, the order field. The table, the form and `/api/v1` are not changed. Without the `update` permission the cards are not draggable and the server answers 403.

```php
KanbanView::make('category_id')->title('question')->order('sort')->perColumn(10)
```

With `order('sort')` (a `NumberField`) the order of the cards inside a column is saved too: a card gets a value halfway between its new neighbours, and a column that has no room left is numbered 10, 20, 30… in the same transaction. Without it a column is in the order of the module's list and dropping a card inside its own column changes nothing.

A column loads `perColumn()` cards (20) and a **Show more** button loads the next ones (`GET {module}/cards?column=draft&page=2`, the `view` permission). The board is narrowed by the same search and filters as the table, in the same site. The list's **Table / Kanban** switch appears only for a module that declared a view; the choice is remembered per administrator and module (`admin_users.list_views`). Every card also has a **Move to column** select, for the keyboard and touch screens, and a column is told apart by its name and its dashed border, never by colour alone.

Other modules add a view with the `atrium.module.views` filter. A view built on a field the form does not have, or of the wrong type, throws a clear error when the list opens. The drag library (SortableJS) is loaded in a separate file, only on a list that shows a board.

### Calendar

A module with a date field may offer its list as a calendar. Return a `CalendarView` from `getAdministrationViews()` (next to a `KanbanView` if you like, a module may have both):

```php
use Atrium\Admin\Views\CalendarView;

public static function getAdministrationViews(): array
{
    return [
        CalendarView::make('active_from')->title('name'),
    ];
}

// A record that lasts from one date to another:
CalendarView::make('starts_at')->until('ends_at')->title('title')
```

The field is a `DateField` or a `DateTimeField` of the form (`until()` too). A record stands on the day its field says. The days are plain dates with no time zone, so a clock change never moves a record. With `until()` a record is drawn on every day it lasts, the days after the first dashed and with an arrow (not by colour alone). A record with no date is not on the calendar. News use it by the date they go live.

The calendar has three modes, chosen with `?mode=` and kept when the day changes: **Month** (six weeks from the Monday before the 1st), **Week** and **List** (the records of the month, day by day). `?date=2026-12-15` picks the day, today by default; the buttons turn the page and go back to today. A range shows at most 500 records, and the page says when there are more: narrow the list with the search or a filter, which narrow the calendar exactly as they narrow the table, and so does the site chosen at the top of the sidebar.

Dragging a record to another day saves **the way the form does**: `PATCH {module}/{id}/move` with `{"view": "calendar", "day": "2026-12-20"}` runs the module's own validation rules, `atrium.record.data` (a hook may refuse with `Refused`), `atrium.record.saved`, and the site and permission checks. The record keeps its time of day and its length: the start moves to the day and the end by the same number of days. Only the fields of the view are validated and written; the table, the form and `/api/v1` are unchanged. Without the `update` permission nothing is draggable and the server answers 403; a record with no date answers 422. In the list every record also has a date input (**Move to day**) for the keyboard and touch screens.

A click on a day opens the create form of the module with the day already in the field (`?active_from=2026-12-20`; a field with a time gets 09:00). Only the field of a calendar view of the module is filled from the address, and only with a real day. Without the `create` permission the days are not links.

## The record form

Every module gets the same form for a record, built from its fields:

- **Saving keeps the form open.** "Save" writes the record and stays on it, with a message that it is saved; a new record opens on its own form once created. "Back to list" leads to the list.
- **The bar at the foot stays in sight** while the form scrolls. It says, in words and with an icon, whether there are unsaved changes, everything is saved, or the last save did not pass. ⌘S (Ctrl+S) saves from anywhere on the page.
- **Unsaved changes ask before they are lost.** Leaving the form by a link of the panel, or closing the tab, asks first while something is not saved.
- **A save that does not pass says what to fix.** Above the form, "Not saved: fix 2 fields." lists the fields, each a link that opens its tab, switches to the language of the error and puts the cursor in the field. The error under a field, and the number on a tab with such fields, carry a warning sign as well as their colour.
- **The server checks the fields**, not the browser: no browser bubble stops a save, and every field that does not pass is listed above the form in the language of the panel.
- **A field of your own that shapes its value when it opens** (keys to drag items by, an empty list of children) does it when it mounts, and again when its value comes back without that shape after a save: the form takes what it holds once its fields are set up as saved, so opening a record is not an edit.
- **Beside the form**, on a wide screen, a card shows the record's number and when it was created and last changed, above the panels other modules put there ([Panels on a record](#panels-on-a-record)).

## Tabs

Add `HasAdminTabs`, list the tabs and put each field on one with `tab()`:

```php
use HasAdminTabs;

public static function getAdminTabs(): array
{
    return [
        ['name' => 'params', 'label' => 'Main'],
        ['name' => 'detail', 'label' => 'Detail'],
        ['name' => 'seo', 'label' => 'SEO'],
    ];
}

// in getAdministrationFields():
TextField::make('name')->label('Name')->required()->tab('params'),
ContentField::make('detail_text')->label('Detail text')->tab('detail'),
```

A field without `tab()` goes to `params`. `HasAdminSeo` adds the meta title, description and keywords to the `seo` tab by itself.

Another module puts its fields on a tab of its own: it adds the fields through `atrium.module.fields` with `tab('shop')`, and the tab through `atrium.module.tabs`. A tab with no fields is not shown, so the tab goes away with the module's fields:

```php
use Atrium\Admin\Tabs\Tab;

Hook::filter('atrium.module.tabs', fn (array $tabs, string $model) => $model === Product::class
    ? [...$tabs, Tab::make('shop')->label(__('shop::tabs.shop'))->order(50)]
    : $tabs);
```

A module whose form has no tabs (it lacks `HasAdminTabs`, or `usesTabs()` is `false`) is drawn flat. Once another module adds a tab for it through `atrium.module.tabs`, and a field sits on that tab, the form gets tabs: the module's own fields, and every field on a tab the form does not have, stay together on a first tab, "General", and the added tabs follow. The custom fields package does exactly this with the tabs an administrator adds ([Custom fields](custom-fields.md#tabs)).

## Panels on a record

Another module can show a block on a record's page: the time logged on a task, the orders of a customer, a preview. A panel is drawn by a Blade view and registered in `atrium.ui.panels`, for one module (`for()`) or for every module:

```php
use Atrium\Admin\Extensions\Panel;

Hook::register('atrium.ui.panels', 'time.task', Panel::make('time.task')
    ->for(Task::class)
    ->label('acme-time::panels.time')
    ->html('acme-time::panels.task')
    ->side()
    ->permission('time.view'));
```

- **Where**: `below()` the form (the default), `side()` in a column beside it on a wide screen, or `tab()` after the form's own tabs (under the form when it has none).
- **Who**: `permission()` shows it only to administrators with that permission; `when(fn (Model $record, ?AdminUser $user): bool => …)` decides by the record. Only `true` shows it.
- **What**: the view gets the record as `$record` and the administrator as `$user`. The page shows the HTML as it is, so print values with `{{ }}`, which escapes them.

Panels come in the order they were registered (lower priority first), and the registry hears the record, so `Hook::filter('atrium.ui.panels', fn (array $panels, Model $record) => …)` may drop one for some records. A panel whose view fails is reported and left out: the record stays editable. Panels are shown on the edit page, not on the create form, where there is no record yet.

## Validation and hooks

Rules come from the fields (`required()`, `unique()`, `rules()`). To replace them as a whole, return your own from `getCreateValidationRules()` and `getUpdateValidationRules()`.

`InteractsWithAdmin` has methods to override where the defaults do not fit:

| Method | When |
|---|---|
| `transformAdminData(array $data): array` | Before saving: change what the form sent |
| `afterAdminSave(array $data): void` | After saving, in the same transaction: related records, cache |
| `beforeAdminDelete(): bool` | Before deleting, in the same transaction; `false` cancels |
| `canEdit(): bool`, `canDelete(): bool` | Whether this record may be edited or deleted |
| `isCreatableInAdmin(): bool`, `isEditableInAdmin(): bool` (static) | `false` for records that come from elsewhere, such as form submissions: no "Add" or "Save", the routes and the API answer 403 |
| `isContentModule(): bool` (static) | `false` for a service module: logs, audit results, form submissions, languages. It gets no custom fields and is not offered as the target of a link in a menu or of a review; it keeps its menu entry, search, API and export. Default `true` |
| `isImportableInAdmin(): bool`, `isExportableInAdmin(): bool` (static) | `false` to take the module out of the CSV and Excel import or export; by default every module can be exported, and imported when its records can be created and edited. `getImportKeys(): array` lists the columns that find a record again. See [Import and export](import-export.md#for-module-authors) |

## Permissions

Every module gets four permissions by its key: `articles.view`, `articles.create`, `articles.update`, `articles.delete`, and `articles.import` and `articles.export` when the module can be imported and exported. They appear in the role form by themselves; the menu, the buttons, the API and the MCP tools follow them. Superadmins have them all.

A module package that checks more than that declares its own permissions in the manifest:

```json
"extra": {
    "atrium": {
        "permissions": {
            "refund": "atrium-shop::permissions.refund",
            "orders.export": {"label": "atrium-shop::permissions.export", "with": "orders.view"}
        }
    }
}
```

A name is `{section}.{action}`; a bare action belongs to the module's key (`refund` → `shop.refund`). The label is text or a translation key. While the module is installed, each permission is a checkbox in its section's row of the role form (in the "Other" column, or a row of its own), and the module checks it with `$user->hasAdminPermission('shop.refund')`. `with` names a permission it comes with: when the module is installed, every role that has `orders.view` gets `orders.export` too. `atrium:module:remove` takes them out of the roles.

### Roles on one site

With more than one site, a superadmin also gives an administrator roles on single sites, under **Roles on one site** on the administrator's form. Such a role counts only while its site is the one the panel works with, on top of the roles on every site: an editor of one site who only reads another has the role "Editor" on the first and "Reader" on the second. Switching the site at the top of the sidebar changes the menu, the buttons and what is allowed with it. An API call gets a site's roles when it names the site (`?site=de`); without it only the roles on every site count. A module needs nothing for this: `$user->hasAdminPermission()` already answers for the site the request works with.

## Content languages and sites

**Languages.** With `Translatable` and the columns listed in `$translatable`, the form gets a language switch and each value is kept per language. The columns must be JSON (`$table->json('name')`). Only the default language is required; the others fall back to it.

**Sites.** With `BelongsToSite` and a `site_id` column, the module becomes per-site: the list, the form, search and the public pages see only the current site's records, and a new record gets the current site. Without it the module is shared by all sites.

```php
$table->foreignId('site_id')->nullable()->index();
```

## Pages on the site

```php
'public_urls' => [
    App\Models\Article::class => ['prefix' => 'articles'],
],
```

gives each article the address `/articles/{code}`: the slug field shows it under the code, the API returns it as `public_url`, and the public theme (`alveby/atrium-theme`) draws the page from the module's form. Records in sections and the section pages themselves are in the comment above `public_urls` in `config/atrium.php`.

To put the module's pages into `sitemap.xml`, implement `Atrium\Admin\Contracts\Sitemapable`: `sitemapQuery()` returns the records that belong there, `sitemapUrl($language)` the address of one.

With the SEO module installed, the module's pages also get titles from templates, hreflang and schema.org markup. A module adds its own markup (an `Event`, a `JobPosting`) with a `SchemaProvider`; see [SEO: markup for your own module](seo.md#markup-for-your-own-module).

## Page templates

A module that has a page on the site can offer its editors a choice of how a record looks, as WordPress does with page templates. Put a Blade file in the site's views:

```
resources/views/templates/articles/wide-photo.blade.php   only for the module with the key `articles`
resources/views/templates/all/full-width.blade.php        for every module
```

Its first line is its name in the form:

```blade
{{-- Template: Wide photo --}}
@extends($defaultView)

@section('main-class', 'wrap-full')
```

That is all: the record form of the module now has a **Template** list, **Default** first and then the files found, and the record is drawn with the one picked. The list is not there while the module has no template besides the default one, and only for modules in `public_urls`.

- **The name** is the comment `{{-- Template: … --}}` at the top of the file. A comment before it (a copyright header, say) is fine. The name may be a translation key (`{{-- Template: shop::templates.wide --}}`) or a text of the site's JSON translations. Without the comment the name is the file's, as a heading (`wide-photo` → "Wide Photo").
- **The folder** is `templates/{module}/` by the key of the module (the folder of a module package, `labels` for `acme/atrium-labels`; the table of a model of the application itself, `articles`) and `templates/all/` for all. A file of the module's folder wins over one of the same name in `all`. File names have letters, digits, `-` and `_` only; `default` is taken, it is the page's own view.
- **Where else:** a theme or a skin has the same folder in its own views. The public theme looks in the site's views first, then in the skin's (`skins/{skin}/templates/…`), then its own: **Full width** (`templates/all/full-width`), which draws any record or section with no side margins, comes from there. The `atrium.templates` config adds, replaces or hides:

```php
// config/atrium.php
'templates' => [
    'articles' => [
        'wide-photo' => 'shop::articles.wide',   // key => Blade view
        'full-width' => null,                    // this one is not offered for articles
    ],
],
```

- **What it gets:** the template is drawn instead of the default view with the same variables (`$page`, `$title`, `$canonical`, `$breadcrumbs` …), and `$defaultView` is the name of the view the record would be drawn with. `@extends($defaultView)` keeps all of its markup and only changes the places you name; `@include($defaultView)` is another way. A template may also be a page of its own, with `@extends('atrium-theme::layout')`.
- **Gone files:** a record whose template is deleted or turned off is drawn with the default view, no error. The choice is kept, and works again when the file is back.
- **Where it is kept:** in `admin_record_templates` (a model and an id, the same way SEO data is kept), so a module needs no column and no migration. A model that has a column of its own for it (the pages module has `template`) says so by implementing `Atrium\Admin\Templates\OwnsTemplateColumn` (`public static function templateColumn(): string`) and gets the same list and the same drawing, with no second field.
- **History:** the choice is saved in the same transaction as the record, so the activity log shows a change of it and every version of the record holds it: restoring a version puts its template back.
- **Packages:** `app(Atrium\Admin\Templates\Templates::class)->source(Article::class, fn () => ['wide' => 'shop::articles.wide'])` adds templates in code, and `->roots(fn () => ['shop::'])` names another place with a `templates/` folder.

New files are found on the next request; with a cached `config` or view cache run `php artisan view:clear`. The record's page costs no extra query once the module's cache is warm.

## Captcha in a public form

A form on the site asks the site's captcha (`ATRIUM_CAPTCHA`, see [Configuring Atrium](configuration.md#captcha)) with a component and a rule; while the captcha is off both are empty:

```blade
<form method="post" action="...">
    @csrf
    ...
    <x-atrium::captcha />
    @error('captcha') <p>{{ $message }}</p> @enderror
</form>
```

```php
use Atrium\Admin\Captcha\CaptchaManager;

$request->validate([
    'text' => ['required', 'string'],
    ...app(CaptchaManager::class)->rules(),
]);
```

Leave the captcha's fields out of what goes back into the form: `->withInput($request->except(CaptchaManager::INPUTS))`. A captcha of another kind (Cloudflare Turnstile, hCaptcha, your own) is a class with `widget()` and `verify($request)` (`Atrium\Admin\Captcha\CaptchaDriver`), added with `app(CaptchaManager::class)->extend('turnstile', fn () => new Turnstile(...))` and chosen with `ATRIUM_CAPTCHA=turnstile`. With the [Captcha](captcha.md) module installed, the site's choice on its **Captcha** screen comes first, and a captcha of your own is registered there as a provider; the form and the rule stay the same.

## Cache

Public pages draw records from the record cache. Add `implements Cacheable` and `use CachesRecords` to the model, and read lists through `->cachedIds()` / `->cachedPaginate()` / `->cachedCards()` instead of `->get()`: a list then asks the database only for IDs, and each record comes from its card, one multi-get for a whole page. Saves through Eloquent drop what they touch; code that writes with `DB::table()` calls `app(RecordCache::class)->flushClass(Article::class)`, and an import runs inside `bulk()`. Everything else, step by step: [cache.md](cache.md).

## Interface translations

Labels may be plain text or translation keys. For a module that is used in more than one language, keep them in `lang/{language}/admin.php` and write `->label(__('admin.articles.name'))`.

## Built-in help

A line under the title of each page, a "Help" panel with what the section is for, its linked sections and first steps, and a hint on an empty list: one translation file, `lang/{language}/help.php`, and no code. How to write it: [module-help.md](module-help.md).

## The frame of the panel

Sidebar, header, the message of the last action and the AI helper are the layout of every admin page (`Layouts/AdminShell.vue`, set once as the default `layout` of the app). Inertia builds it once and keeps it between visits, so the menu keeps its scroll and its open groups, the helper its open chat, the header its site and language. A page is only its own content and its title:

```vue
<script setup>
import { Head } from '@inertiajs/vue3'
</script>

<template>
    <Head :title="title" />
    <h1>{{ title }}</h1>
</template>
```

A controller answers an action with `->with('success', …)` or `->with('error', …)`, and the frame shows the words in a card at the bottom of the screen, with an icon and a close button. A success goes away after six seconds, but not while the pointer or the keyboard is on it; an error stays until it is closed.

The pages under `Pages/Admin/Auth/` (signing in) have no frame. Any other page can choose its own with `defineOptions({ layout: … })`, or none with `layout: false`.

**Upgrading.** A page that still wraps itself in `<AdminLayout :title="…">…</AdminLayout>` needs no change: inside the frame `AdminLayout` only sets the title, so there is one frame, not two. Nothing is rebuilt around it; only the thin wrapper itself is. Move the title into `<Head>` and drop the wrapper when you next touch the page. `AdminLayout` stays for compatibility; a page that opted out of the default layout and wraps itself still gets a whole frame from it.

### Go to anything: ⌘K

⌘K on a Mac, Ctrl+K elsewhere, or the **Go to…** button at the top of the menu opens one field to get anywhere. Empty, it lists every section of the menu the administrator may open, a group's entries named with their group; a few letters narrow the list. With the [search module](search.md#in-the-admin) installed, two letters or more also find records of every module, under **Records**. ↑ and ↓ choose a line, Enter opens it, Esc or a click beside the field closes it. The chosen line is marked with an arrow as well as its colour. The keys are matched by the K key itself, so they work on any keyboard layout: on a Russian one the key says «л».

## Dashboard tiles

The start page of the panel is a set of tiles. Each one is a class extending `Atrium\Admin\Dashboard\Gadget`, registered by key in `atrium.ui.gadgets`: the panel registers its own there (`first-steps`, `recent-changes`, `site-speed`, `performance`, `recent`), and so do the errors and monitoring modules (`errors`, `monitoring`). A module adds its tile the same way, in `boot()`:

```php
Hook::register('atrium.ui.gadgets', 'time.week', WeekGadget::class);
```

A tile a package draws itself extends `Atrium\Admin\Dashboard\HtmlGadget`: a Blade view on the server, no Vue to build. The panel gives it the frame and the title and shows the HTML as it is, so print values with `{{ }}`, which escapes them. The view gets what `viewData()` returns and the tile's options as `$options`:

```php
final class WeekGadget extends HtmlGadget
{
    public function title(): string
    {
        return __('acme-time::gadget.week');
    }

    protected function view(): string
    {
        return 'acme-time::gadget';
    }

    protected function viewData(): array
    {
        return ['hours' => Hours::thisWeek()];
    }
}
```

`atrium.dashboard.gadgets` in `config/atrium.php` is the layout: the order, the options, and the tiles switched off. An entry is a key, a class name or an array with `gadget` and the options (`title`, `width` — `half` or `full`, `enabled`, and whatever the tile reads itself). A registered tile the layout does not name comes after the ones it does, so a new module's tile shows up without editing the config; to hide it, name it switched off:

```php
'gadgets' => [
    'site-speed',
    ['gadget' => 'recent', 'model' => App\Models\Article::class, 'count' => 5],
    ['gadget' => 'performance', 'width' => 'half'],
    ['gadget' => 'errors', 'enabled' => false],
],
```

A tile decides itself whether it is shown (`isVisible()`: the errors tile only to those who may see errors), and one that fails while building its data is reported and left out instead of taking the page down.

Above the tiles the page greets the administrator by first name ("Good morning, Ada") and shows the site and today's date.

### First steps

The `first-steps` tile lists what a new site still needs, each step with the section where it is done and a **Do it** button that opens it. The panel's own steps:

| Key | Done when |
|-----|-----------|
| `site-domain` | one of the site's domains is its own: not `localhost`, not an IP address, and not a name kept for tests (`.test`, `.local`, `.localhost`, `.example`, `.invalid`) |
| `site-statistics` | the site has a Google tag or a Yandex Metrica counter |
| `search-engines` | the site is confirmed in Google, Yandex or Bing |
| `second-admin` | there is more than one administrator |

A done step says **Done** in words and is ticked, not only coloured. An administrator sees the steps whose screens their roles open; once all of them are done the tile is gone, and **Hide tips** puts it away sooner, in this browser and for this site. A module adds its own step: a class extending `Atrium\Admin\Dashboard\FirstStep`, registered in `atrium.ui.first-steps`:

```php
Hook::register('atrium.ui.first-steps', 'shop.payment', PaymentStep::class);

final class PaymentStep extends FirstStep
{
    public function label(): string { return __('shop::steps.payment'); }   // "Connect a payment method"
    public function where(): string { return __('shop::menu.settings'); }   // the menu section
    public function url(): ?string { return $this->routeIfAllowed('admin.modules.settings', 'shop'); }
    public function isDone(): bool { return PaymentMethod::query()->exists(); }
}
```

`routeIfAllowed()` gives null when the route is missing or the administrator's roles do not open it, and a step without an address is left out of their list. A step that throws is reported and left out; the others stay.

### Recently edited

The `recent-changes` tile shows the records last changed in any module, from the [activity log](history.md#the-activity-log): each record once, with its module, what happened (in words and with an icon), who did it ("you" for the administrator's own changes) and how long ago. A record that is still there links to its form; **Activity log** opens the whole log. It shows the modules the administrator may open, six records by default (`count`, 1 to 20), and is not shown when the log is switched off.

## Tests

The admin's routes are named after the module key (`admin.articles.index`, `admin.articles.store`, …), so a feature test signs an administrator in and posts the form:

```php
use Atrium\Admin\Models\AdminUser;

public function test_an_editor_creates_an_article(): void
{
    $admin = AdminUser::query()->create([
        'name' => 'Editor',
        'email' => 'editor@example.com',
        'password' => 'a long password',
        'is_active' => true,
    ]);
    $admin->forceFill(['is_superadmin' => true])->save();

    $this->actingAs($admin, 'admin')
        ->post(route('admin.articles.store'), ['name' => 'Hello', 'code' => 'hello', 'active' => true])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('articles', ['code' => 'hello']);
}
```

Atrium's own tests (`packages/admin/tests`) show more: permissions, the API, browser tests with Dusk.

## A module as a package

A module for other sites is a Composer package of type `atrium-module`. To start one, run:

```bash
php artisan atrium:make-package acme/atrium-reviews
```

This creates `packages/reviews` from the template in `vendor/alveby/atrium/stubs/module`. It holds the manifest, a translatable model with its admin form and list that already uses the [record cache](cache.md), its migration, a demo seeder, English labels, Testbench tests that install the module in a bare Atrium, a GitHub Actions workflow for PHP 8.3 and 8.4, a README and an MIT licence. The tests pass as generated. `--model=Review`, `--namespace=Acme\\Reviews`, `--title=Reviews` and `--path=` change the defaults. The command prints the three commands that try the package in the current project: a Composer path repository, `composer require acme/atrium-reviews:@dev`, and `atrium:module:install --demo`. To publish the package, give it a repository of its own and submit it to Packagist; it then shows up in every site's catalogue (see [The Modules screen](#the-modules-screen)). Your files are yours: unlike Atrium's own, they need no Atrium copyright header.

The `composer.json` says what the module brings, in `extra.atrium`:

```json
{
    "name": "vendor/atrium-reviews",
    "type": "atrium-module",
    "require": {
        "php": "^8.3",
        "alveby/atrium": "^0.6"
    },
    "suggest": {
        "alveby/atrium-catalog": "Reviews of products"
    },
    "extra": {
        "atrium": {
            "resources": ["Vendor\\Reviews\\Review"],
            "public_urls": {
                "Vendor\\Reviews\\Review": {"prefix": "reviews"}
            },
            "migrations": "database/migrations",
            "demo": "Vendor\\Reviews\\Database\\ReviewsDemoSeeder"
        },
        "laravel": {
            "providers": ["Vendor\\Reviews\\ReviewsServiceProvider"]
        }
    }
}
```

| Key | What it is |
|---|---|
| `resources` | The module's models, in menu order (the main one first, reference lists after it): the same as lines in `atrium.resources` |
| `public_urls` | Their pages on the site, as in `atrium.public_urls`; a rule the site sets for the same model wins |
| `migrations` | A folder (or a list of them) relative to the package |
| `search` | What the search module (`alveby/atrium-search`) reads in the models: `{"Vendor\\Reviews\\Review": {"title": "name", "content": ["text"]}}`, or `false` to leave a model out. Without it, a model with pages is found by `name` and the text fields of its form |
| `demo` | A seeder for `atrium:install --demo` and `atrium:module:install --demo`, best extending `Atrium\Admin\Modules\DemoSeeder` (it copies the package's pictures to the uploads disk). Its `run()` returns `false` when the module has content already and adds nothing then |
| `key`, `title` | The module's key in permissions and settings, and its name in the panel (see "Module settings") |
| `settings` | Its settings class (see "Module settings") |
| `permissions` | Its own permissions beyond view, create, update and delete (see "Permissions") |
| `submodules`, `parent` | The submodules it lists, or the module it is a submodule of (see "Submodules") |
| `menu` | `{"icon": "check-square"}`: the icon of its group or entry in the menu; `false` leaves its entries apart (see "The menu") |

Every key is optional. A record's page, whichever module draws it, is `app(Atrium\Admin\Support\RecordUrls::class)->url($record, 'de')` (`null` if it has none); the theme answers for `public_urls`, and a module that draws pages of its own adds an answer with `RecordUrls::extend()`. Menus and search link to records through it. `suggest` lists the modules this one links to softly (see below); their demo content is filled in first.

Two commands, after `composer require` and before `composer remove`:

```bash
composer require vendor/atrium-reviews
php artisan atrium:module:install vendor/atrium-reviews

php artisan atrium:module:remove vendor/atrium-reviews
composer remove vendor/atrium-reviews
```

`atrium:module:install` runs the module's migrations and adds it to the `modules` list in `config/atrium.php`; from then on its models are in the menu, the role form, the API and MCP, its migrations run with `php artisan migrate`, its pages are on the site. Composer is not run: the package must be required already. `--demo` fills it with its demo content.

`atrium:module:remove` asks whether to keep the data. If not, the module's migrations are rolled back and its tables dropped; either way its permissions leave the roles and it leaves the list. `--keep-data` and `--delete-data` answer the question in scripts. Installed again, a module with kept data has its records back.

A module that is required but not installed is nowhere in the panel, even if its service provider pushes its models to `atrium.resources`. So the provider needs only what the manifest does not cover:

```php
public function boot(): void
{
    $this->loadTranslationsFrom(__DIR__.'/../lang', 'reviews');
}
```

Leave the migrations to the manifest: loaded with `loadMigrationsFrom()`, they would run for a module that is not installed and bring back the tables of a removed one. Cached config and routes are rebuilt by both commands.

Test it with Orchestra Testbench, as the modules in `packages/` do: list the module in `atrium.modules` in `defineEnvironment()`, and its models, migrations and pages are there as on a site.

### The menu

A module package with more than one model is one group of the sidebar, named by its `title`: "Tracker" holds the projects, the tasks, the statuses, the task types and the priorities. Its entries follow the order of `resources`, so list the main model first and the reference lists after it. The group sits where its first model would be; a package with one model is a plain entry. `menu.icon` is the icon of the group or of that entry, one of `home`, `users`, `settings`, `folder`, `document`, `file-text`, `chart`, `package`, `help-circle`, `briefcase`, `star`, `tool`, `info`, `image`, `inbox`, `shopping-cart`, `globe`, `shield`, `clock`, `trash`, `search`, `check-square`, `newspaper`, `tag`, `map-pin`, `layout`, `exchange`, `refresh`, `cloud`, `store`, `menu`, `window`, `translate`, `key`, `bolt`, `puzzle`, `swatch`, `lock`, `chat`; without it, a folder. Pick one no other entry of the menu uses: the picture is what the eye finds an entry by.

```json
"extra": {"atrium": {
    "title": "atrium-tracker::tracker.title",
    "menu": {"icon": "check-square"},
    "resources": ["Atrium\\Tracker\\Models\\Project", "Atrium\\Tracker\\Models\\Task", "Atrium\\Tracker\\Models\\Status"]
}}
```

A model listed in `atrium.menu` stays where the config puts it, and the group keeps the others. `"menu": false` leaves the entries apart, for a module that places them itself with the `atrium.admin.menu` hook: the monitoring module puts its lists into "Site health".

In the panel a group opens by itself on a page inside it, and otherwise stays open or closed as the administrator left it, in that browser. In the narrow sidebar (icons only) its button opens the entries beside it; Escape, a click elsewhere or a visit closes them. The button says whether the group is open (`aria-expanded`), and the group of the current page is marked by weight and the bar on the left, not by colour alone. A line under the open group says what its module is for; it comes from the `groups` of the module's help file (see [Built-in help](#built-in-help)).

### Submodules

A module may have submodules: a shop with its delivery and payment methods. Each is a package of its own, with its own manifest, models, migrations, settings and permissions. The parent lists the ones it knows; a submodule from someone else names its parent:

```json
"extra": {"atrium": {"submodules": ["vendor/atrium-shop-delivery", "vendor/atrium-shop-payment"]}}
```

```json
"extra": {"atrium": {"parent": "vendor/atrium-shop"}}
```

`atrium:module:install vendor/atrium-shop` installs every submodule of it that Composer has, after it. A submodule can be installed on its own once its parent is. `atrium:module:remove vendor/atrium-shop` removes its submodules first, with the same answer about the data; a submodule removed on its own leaves its parent. The **Modules** screen lists the submodules under their parent, and their demo content is filled in after the parent's.

### The Modules screen

**Modules** in the menu lists the installed modules, with a button to the settings of each one that has any. A superadmin sees more there:

- **Switch off** and **Switch on**. A module that is switched off keeps its tables, records and settings, but everything else treats it as not installed: its models leave the menu, the role form and the API, and its pages leave the site. `Modules::isInstalled()` is false for it, so a service provider that checks it needs no change. Switching a module off switches off its submodules too, and switching it on brings them back. A submodule can't be switched on while its parent is off. Switching on runs any migrations the module got while it was off. The list is kept in `atrium.disabled_modules` in config/atrium.php. `atrium:module:install` switches a module back on, and `atrium:module:remove` also removes a module that is off.
- **Required, not installed**: the packages Composer has but `atrium.modules` doesn't list, each shown with the command that installs it.
- **Catalogue**: the Atrium modules published on Packagist, with packages of type `atrium-module` or the keyword `atrium-module`. alveby's come first, then the most downloaded. Each shows whether it is installed, off, required or available, and the commands that add it (`composer require` and `atrium:module:install`). Packagist is asked at most every six hours, after the page has loaded. When it doesn't answer, the screen says so.

Publishing a module of your own: set `"type": "atrium-module"` in its composer.json, or add `atrium-module` to `keywords`, and submit it to Packagist. It shows up in the catalogue of every site.

## Module settings

A module that needs something set by the site's owner — a currency, the number of products on a page, an address for notices — names a settings class in its manifest:

```json
"extra": {
    "atrium": {
        "key": "shop",
        "title": "atrium-shop::shop.title",
        "settings": "Vendor\\Shop\\ShopSettings"
    }
}
```

The class extends `Atrium\Admin\Modules\ModuleSettings` and lists its fields with the admin's own field types, rules and defaults included:

```php
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\SelectField;
use Atrium\Admin\Modules\ModuleSettings;

final class ShopSettings extends ModuleSettings
{
    public bool $perSite = true;

    public function fields(): array
    {
        return [
            SelectField::make('currency')->label(__('atrium-shop::settings.currency'))
                ->options(['EUR' => 'EUR', 'USD' => 'USD'])->default('EUR')->required(),
            NumberField::make('free_delivery_from')->label(__('atrium-shop::settings.free_delivery_from'))
                ->rules(['nullable', 'integer', 'min:0']),
        ];
    }
}
```

Read a value anywhere with the `Setting` facade:

```php
use Atrium\Admin\Facades\Setting;

Setting::get('shop.currency');              // the current site's value, or the field's default
Setting::get('shop.free_delivery_from', 0); // 0 when nobody set it and the field has no default
Setting::get('shop.currency', null, $site); // another site (a Site or its id)
Setting::all('shop');                       // every field by name
```

A field nobody filled in gives its `default()`, then the second argument. A module that is not installed has no settings: `get()` gives the second argument. The values are kept in the `admin_module_settings` table and read once per request.

`$perSite = true` keeps a set of values for every site, set on the screen of the site chosen at the top of the panel's sidebar; `false` (the default) is one set for all sites. `description()` returns a line shown under the screen's title.

The panel lists the installed modules under **Modules** in the menu, with a **Settings** button for those that have them. Settings need the `{key}.settings` permission (`shop.settings`), which the role form shows in the module's row; superadmins have it. `atrium:module:remove` takes it out of the roles and, when the data is dropped, drops the settings too.

`key` in the manifest is the module's key in permissions and in `Setting::get()`; without it, the package name without `atrium-` (`vendor/atrium-shop` → `shop`). `title` is its name in the panel (a translation key or text).

The catalog has one: `per_page`, products on a page of a section, per site (`packages/catalog/src/CatalogSettings.php`); the theme reads it with `Setting::get('catalog.per_page')`.

## Hooks

Modules meet at hooks, named points where one module tells the others what happened or lets them change a value. They never call each other directly, so either one may be missing.

An **action** says that something happened. Every listener is called with the arguments, and nothing comes back:

```php
use Atrium\Admin\Facades\Hook;

// The shop, when an order is paid:
Hook::fire('atrium.order.paid', $order);

// Any module, in its service provider's boot():
Hook::on('atrium.order.paid', fn (Order $order) => $order->customer->notify(new OrderPaid($order)));
Hook::on('atrium.order.paid', SendReceipt::class); // a class with handle(), may implement ShouldQueue
```

Actions are Laravel events named by a string, so `Event::listen('atrium.order.paid', ...)` is the same as `Hook::on()`, and a queued listener runs on the queue.

A **filter** lets modules change a value. Each callback gets what the one before returned and the hook's other arguments, and returns the value:

```php
// The search module asks which sources there are:
$sources = Hook::apply('atrium.search.sources', [], $site);

// A module adds its own:
Hook::filter('atrium.search.sources', fn (array $sources) => [...$sources, ProductSource::class]);
Hook::filter('atrium.search.sources', DropDrafts::class, 20); // an invokable class, later than the default 10
```

Lower priority runs first; the default is 10. `Hook::has('atrium.order.paid')` says whether anything listens. A hook nobody listens to costs one array lookup, so fire freely.

A **registry** is a list of items that modules add to by key: the shop's payment methods, the delivery services, the formats of an export. The module that owns it reads the items; the others register theirs and never touch its code:

```php
// The payment module, in its service provider's boot(), while it is installed:
Hook::register('atrium.shop.payment_methods', 'card', CardPayment::class);
Hook::register('atrium.shop.payment_methods', 'invoice', InvoicePayment::class, 20); // later than the default 10

// The shop, at the checkout:
foreach (Hook::registered('atrium.shop.payment_methods', $site) as $key => $class) {
    $methods[$key] = app($class);
}

// And when the order is paid:
$method = Hook::resolve('atrium.shop.payment_methods', $order->payment_method, $site)
    ?? throw new RuntimeException('This payment method is switched off.');
```

The items come in the order they were registered, lower priority first, and the same key registered again replaces the item: the one that runs later wins, so a module may put its own card payment over the shop's. An item may be anything: a class name, an object, a closure. A registry is a filter of the items by key, so `Hook::filter()` on its name may drop or reorder them; the arguments of `registered()` and `resolve()` go to those filters (here the site, to offer cash only on some sites). `resolve()` gives null when nothing is registered under the key, as when the module that registered it has been switched off.

Name a hook `atrium.{module}.{what}`: actions in the past tense (`atrium.order.paid`), filters by the value they filter (`atrium.menu.items`), registries by what they hold (`atrium.shop.payment_methods`). Register listeners only when your module is installed (`app(Modules::class)->isInstalled('vendor/atrium-shop')`), and list the hooks your module fires in its README, with their arguments.

The core fires these:

| Hook | Kind | Arguments | When |
|---|---|---|---|
| `atrium.record.data` | filter | `array $data`, `Model $record`, `string $context` (`create` or `edit`) | A record is saved in the panel, through the API or MCP, after `transformAdminData()` and before `fill()`; throw `Refused` to keep it unsaved |
| `atrium.record.saved` | action | `Model $record`, `string $context` | After it is saved, its relations synced and `afterAdminSave()` run, once the transaction is committed |
| `atrium.record.deleting` | action | `Model $record` | Before a record is deleted in the panel, through the API, MCP or the bulk **Delete**, inside the transaction and before `beforeAdminDelete()`; throw `Refused` to keep it |
| `atrium.record.deleted` | action | `Model $record` | After a record is deleted in the panel or through the API, once the transaction is committed |
| `atrium.admin.menu` | filter | `array $items`, `?AdminUser $user` | The panel's menu is built; an item is `['label' => ..., 'route' => ..., 'icon' => ...]`, a group `['key' => ..., 'label' => ..., 'icon' => ..., 'children' => [...]]` (a module package's group has its key), and items the user may not open are dropped afterwards |
| `atrium.record.present` | filter | `array $data`, `Model $record`, `string $context` (`form` or `list`) | A record is handed to the edit form or to a list row, the API's included |
| `atrium.module.fields` | filter | `array $fields`, `string $model` | A module's form fields are read: the form, validation, the API and its documentation, MCP |
| `atrium.seo.preview` | filter | `array $preview`, `?string $model` | A `SeoPreviewField` is drawn: change the title and description patterns (`titlePattern`, or `patterns` per language), `titleSuffix`, the default `image` and the limits |
| `atrium.module.columns` | filter | `array $columns`, `string $model` | A module's list columns are read, in the panel and for the API's `search=`; a `Column` may carry `value()` and `permission()` (see "List columns") |
| `atrium.module.filters` | filter | `array $filters`, `string $model` | A module's list filters are read: the list, its export, the API's `filter[]=` and MCP; `SelectFilter`, `BooleanFilter` or a bare name (see "Filters above the list") |
| `atrium.module.views` | filter | `array $views`, `string $model` | A module's other looks of its list are read (`KanbanView`, `CalendarView`; see "Kanban board" and "Calendar"); of two views of one type the first wins |
| `atrium.module.tabs` | filter | `array $tabs`, `string $model` | A module's form tabs are read; add a `Tab` for the fields you add with `tab()` (see "Tabs") |
| `atrium.module.translatable` | filter | `array $names`, `string $model` | The names of a module's fields that hold a value per content language |
| `atrium.module.links` | filter | `array $links`, `string $model` | Buttons above a module's list: `['name' => ..., 'label' => ..., 'href' => ...]` |
| `atrium.module.actions` | filter | `array $actions`, `string $model` | Buttons on a record of a module, in its list row and on its form: `CreateFromRecord`, `LinkAction`, `RecordAction` (see "List columns") |
| `atrium.module.bulk_actions` | filter | `array $actions`, `string $model` | Buttons over the records checked in a module's list, and in the API: `BulkAction`; the built-in Delete comes first |
| `atrium.query.filter` | filter | `bool $handled`, `Builder $query`, `string $name`, `mixed $value` | A list or the API filters by a name; return `true` once you have added the condition yourself |
| `atrium.query.sort` | filter | `bool $handled`, `Builder $query`, `string $name`, `string $direction` | The same for sorting |
| `atrium.query.search` | filter | `bool $handled`, `Builder $query`, `string $name`, `string $search` | The same for one searchable column, inside the search's `or` group |
| `atrium.module.installed` | action | `Module $module` | `atrium:module:install` has run its migrations and listed it |
| `atrium.module.removed` | action | `string $package`, `bool $dataDropped` | `atrium:module:remove` has taken it out |
| `atrium.module.enabled` | action | `Module $module` | a superadmin has switched it on |
| `atrium.module.disabled` | action | `Module $module` | a superadmin has switched it off |

The theme's [data blocks](site-builder.md#data-blocks-list-card-and-filter) ask two more, while a page is drawn or edited:

| Hook | Kind | Arguments | What it is for |
|---|---|---|---|
| `atrium.site.data` | registry | the key, an `Atrium\Theme\Data\Source` | Where the list, card and filter blocks get records from. Every module with public pages is there already, under its key; register your own for records of another kind ([A data source of your own](site-builder.md#a-data-source-of-your-own)) |
| `atrium.site.data.fields` | filter | `array $fields`, `string $model` | A package that adds fields with `atrium.module.fields` says what the database can do with them: `[name => ['filter' => bool, 'sort' => bool, 'value' => Closure(Model): mixed]]`. `value` reads a record's stored value for a card |

A field named in `atrium.site.data.fields` is filtered through `atrium.query.filter` and sorted through `atrium.query.sort`, so answer both for it. The filter value is `['min' => ?string, 'max' => ?string]` for a number or a date, `'1'` or `'0'` for yes or no, and a list of option values otherwise. A package that only adds to these hooks needs no dependency on the theme: the hook names are strings.

### Saying no before a save or a delete

`atrium.record.data` and `atrium.record.deleting` run before anything is written, so a module may refuse there: throw `Atrium\Admin\Hooks\Refused` with a message for the person who pressed the button.

```php
use Atrium\Admin\Hooks\Refused;

// Nothing is saved: the form shows the message under the field, the API answers 422.
Hook::filter('atrium.record.data', function (array $data, Model $record, string $context): array {
    if ($record instanceof Product && $context === 'create' && Product::query()->where('sku', $data['sku'] ?? null)->exists()) {
        throw new Refused(__('shop::products.sku_taken'), 'sku');
    }

    return $data;
});

// The record stays: the list shows the message, the API answers 409.
Hook::on('atrium.record.deleting', function (Model $record): void {
    if ($record instanceof Customer && $record->orders()->open()->exists()) {
        throw new Refused(__('shop::customers.has_open_orders'));
    }
});
```

Without a field the panel shows the message above the form. MCP returns the message to the assistant as the API does, and the bulk **Delete** keeps the refused records and adds each reason once to its message. `atrium.record.deleting` runs inside the delete's transaction, so what its listener writes is rolled back with a refusal. Any other exception is an error, not a refusal.

The record hooks see only what the panel and the API save; a seeder or an import that writes with Eloquent does not fire them (listen to Eloquent's own events for that).

### Slots in the site's templates

A slot is a place in the public theme where modules add their HTML: a banner over the header, a chat button before `</body>`, a subscription form under every page. The theme's frame (`atrium-theme::layout`) has these, in the order of the page, with every skin:

| Slot | Where |
|---|---|
| `body.start` | right after `<body>` and the site's counters, before the skip link |
| `header.start` / `header.end` | inside the header, before the site's name / after the language and theme switches |
| `content.before` / `content.after` | inside `<main>`, around the page's content, under the breadcrumbs |
| `footer.start` / `footer.end` | inside the footer, before / after the theme's or the skin's footer |
| `body.end` | before `</body>`, after the site's code for the end of the page |

`<head>` is the `atrium.head` filter (see the table above).

```php
// In the service provider's boot(), only while the module is installed:
Hook::slot('footer.end', 'shop::partials.cart-button');            // a view
Hook::slot('body.start', fn (array $page): string => '<div class="promo">…</div>', 5); // or a closure
```

The view, or the closure, gets the page's variables: `$siteName`, `$homeUrl`, `$skin`, `$breadcrumbs`, and on a record's page `$page` with its `record`. Lower priority comes first, the default is 10. A slot is the filter `atrium.slot.{name}` of an HTML string, so `Hook::filter('atrium.slot.footer.end', ...)` may change or drop what others put there. A theme of your own marks its places with `@atriumSlot('footer.end')`: name new ones the same way, `{area}.{start|end|before|after}`.

### The event catalogue

An action is a name only its module knows. To let automation rules, webhooks and outside apps hear it, declare it in the catalogue: a key people and programs see, a label, the record it is about and the data it tells. Keep firing the hook as before.

```php
use Atrium\Admin\Extensions\Event;

// In the service provider's boot(), while the module is installed:
Hook::register('atrium.events', 'shop.order.paid', Event::make('atrium.order.paid')
    ->label('shop::events.order_paid')                      // text or a translation key
    ->subject(Order::class)                                  // the hook's first argument is the record
    ->payload(fn (Order $order): array => ['total' => $order->total, 'currency' => $order->currency]));
```

- The **key** (`shop.order.paid`) is public: name it `{module}.{what}.{happened}` and change it only as you would change an API.
- The **subject** is the hook's first argument, a model of that class; a firing with anything else is not the event. Who may hear an event will be decided by the subject's module.
- The **payload** gets the hook's arguments and returns plain data, sent as JSON: no secrets, no models. Anything but an array counts as no data.
- `->when(fn (...$args): bool => …)` makes one hook mean several events; only `true` counts.

Every module of the panel has three events without a line of its own: `{module}.created`, `{module}.updated` and `{module}.deleted` (`posts.created`), heard from `atrium.record.saved` and `atrium.record.deleted`, so from the panel, the API and MCP.

When a declared hook fires, the catalogue fires one action, `atrium.event.occurred`, with an `Atrium\Admin\Extensions\Occurrence` for every event the firing means; nothing is built while nothing listens to it:

```php
Hook::on('atrium.event.occurred', function (Occurrence $occurrence): void {
    $occurrence->event;    // 'shop.order.paid'
    $occurrence->subject;  // the Order
    $occurrence->module;   // 'orders', or null when the subject is not a module of the panel
    $occurrence->data;     // ['total' => 120, 'currency' => 'EUR']
    $occurrence->actor;    // the administrator who did it, null in the console or the queue
    $occurrence->toArray(); // id, event, occurred_at, site, actor, subject, data: what a webhook will send
});
```

The catalogue starts listening once every module has booted, so declare events in `boot()`. One declared later (in a test) is heard after `app(Events::class)->listen()`. `php artisan atrium:events` lists the catalogue: key, label, hook and the subject's module. It is the first part of the [extension platform](extensions.md).

## Links to other modules

Modules link to each other softly: products work without brands, and the "Brand" field and column appear only when the Brands module is installed. Nothing in Composer's `require` makes one module install another. The demo shop is built this way: `alveby/atrium-catalog` links to `alveby/atrium-brands` and `alveby/atrium-stores` (`packages/catalog/src/Models/Product.php`).

**Fields, columns, tabs.** `Atrium\Admin\Modules\Soft::when()` returns the items when the model is available — its class is there and its module installed — and an empty list otherwise. Spread it into the list:

```php
use Atrium\Admin\Modules\Soft;
use Atrium\Brands\Models\Brand;

public static function getAdministrationFields(): array
{
    return [
        TextField::make('name')->label('Name')->required(),
        ...Soft::when(Brand::class, fn () => [
            BelongsToField::make('brand_id')->label('Brand')->model(Brand::class),
        ]),
    ];
}

public static function getAdministrationListColumns(): array
{
    return [
        TextColumn::make('name')->label('Name')->sortable()->searchable(),
        ...Soft::when(Brand::class, fn () => [
            TextColumn::make('brand.name')->label('Brand'),
        ]),
    ];
}
```

`Brand::class` is only a string: the class is not loaded, so the package may be missing altogether. `Soft::when([A::class, B::class], …)` wants both, `Soft::available(Brand::class)` answers the question itself.

**Relations.** `Atrium\Admin\Traits\HasSoftRelations` gives `softBelongsTo()`, `softBelongsToMany()` and `softHasMany()`, with the arguments of Laravel's own (the pivot table of `softBelongsToMany()` must be named). With the module installed they are Laravel's relations. Without it they find nothing: `$product->brand` is null, `$product->stores` is empty, `with()` and `whereHas()` work and no table of the missing module is queried.

```php
use HasSoftRelations;

/** @return BelongsTo<covariant Model,$this> */
public function brand(): BelongsTo
{
    return $this->softBelongsTo(Brand::class, 'brand_id');
}

/** @return BelongsToMany<covariant Model,$this> */
public function stores(): BelongsToMany
{
    return $this->softBelongsToMany(Store::class, 'catalog_product_store', 'product_id', 'store_id');
}
```

The link column (`brand_id`) and the pivot table belong to the module that declares the relation and are there with or without the other one. Make no foreign keys to the other module's tables: they may be dropped.

**Attached to a record of any module.** Reviews, comments and the like keep `{name}_type` (the model class) and `{name}_id` and use `softMorphTo()`:

```php
/** @return MorphTo<covariant Model,$this> */
public function reviewable(): MorphTo
{
    return $this->softMorphTo();
}
```

A review of a product reads as the product; once the catalog is removed, it reads as null instead of failing, also with `with('reviewable')`. `Soft::targets()` lists what a record can be attached to — model class => label of every content module in the panel — for a select of the type column; `TextColumn::make('reviewable.name')` shows the record in the list.

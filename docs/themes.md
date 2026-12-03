**English** · [Русский](themes.ru.md)

# Themes and site templates

A **theme** changes how the public site looks. A **site template** adds ready content to it: pages, menus, forms, records of other modules and settings, and the theme it opens with. Installed packages offer both, and **Themes and templates** in the admin menu installs them in one click. The screen comes with the theme (`alveby/atrium-theme`) and is open to superadmins only, as a template writes into many modules at once.

After an update of the package, run the migrations once:

```bash
php artisan migrate
```

## What the screen shows

- **Themes**: every [skin](skins.md) a package offers, and **Neutral**, the plain look. A card has a picture, the name, a description and what the theme brings: light or dark colours, its fonts, a home page or list and record pages of its own. The one the site wears is marked **✓ In use**.
- **Site templates**: with a picture, the name, a description, the modules the template fills (a missing one says **not installed**) and its theme. A template already on the site is marked **✓ Added to this site**.
- **Installed on this site**: what was installed from this screen, when and by whom, each with **Undo**.

With [several sites](modules.md#content-languages-and-sites), everything on the screen is about the site chosen at the top of the sidebar, and nothing else is touched. If another site was chosen in another tab after the preview was opened, the install is refused and asks to look at the preview again.

## Installing

**Preview and install** shows, before anything is saved, what the install would do:

- how the look changes;
- every record the template has, and what happens to it:

| Outcome | When |
|---|---|
| Will be created | the site does not have it |
| Will come back from the trash | an undone install put it there |
| Already there, stays as it is | the site has a record with the same code, or whatever makes it the same one |
| In the trash, stays there | somebody deleted it |
| Skipped: it would show on every site | there are several sites, and the module's records belong to all of them (stores, for instance) |
| Skipped: its module is not installed | a menu without the menus module, say |

- every setting, and whether it will be set, is set already, applies to every site, or its module is missing.

**Nothing the site has is overwritten**: no record is changed, and a setting saved before keeps its value. An install is made whole or not at all. **Install** is off when a module the template needs is not installed, or when the site has all of it already.

## Undoing

**Undo** shows first what will happen to each thing the install made:

| Outcome | When |
|---|---|
| Moves to the trash | the module has a [trash](history.md#trash), changed records included: they are marked **changed since the install** and can be restored |
| Will be deleted | the module has no trash, and nobody changed the record |
| Stays on the site | the module has no trash and the record was changed, or the module is gone |
| Already removed | somebody deleted it |

- A setting goes back to its default, unless it was changed since.
- The look goes back to the one before, unless another theme was chosen since. Undoing an earlier of two theme installs keeps the later theme, and undoing that one afterwards goes back past both.
- A record a module refuses to delete (`beforeAdminDelete()`, `atrium.record.deleting`) stays, and the message says how many records stayed.
- Pictures a template copied to the uploads disk stay.
- Records the site had before the install are not touched.

Installing the same template again brings back from the trash what the undo put there.

## Themes

Installing a theme sets it for the chosen site. `ATRIUM_THEME_SKIN` in `.env` is still the theme of every site that has none picked. `atrium:solution:install` removes the theme picked for the default site, so the skin it sets is the one shown. [Skins](skins.md) describes each of them.

## Site templates

The [solutions](../packages/solutions/README.md) of `alveby/atrium-solutions` are site templates. From the screen a solution adds its content, in the content languages of the site (the main one always), and its menu to the chosen site. It does not do what `atrium:solution:install` does to a whole fresh project: modules are not installed or switched off, their names and addresses stay (`/team`, not `/lawyers`), and the site's name and languages stay as they are. A menu needs the menus module; where a header menu exists already, it stays.

A solution whose skin is not installed leaves the look as it is, and the preview says so.

## A theme of your own

A package offers a theme by registering a `Skin` ([how to make one](skins.md#a-skin-of-your-own-package)):

```php
use Atrium\Admin\Facades\Hook;
use Atrium\Theme\Skins\Skin;
use Atrium\Theme\Skins\Skins;

Hook::register(Skins::REGISTRY, 'nordic', new Skin('nordic', ['inter'], 'light', __DIR__.'/../resources', 'nordic'));
```

The screen takes the name and the description from the texts `nordic.label` and `nordic.description` of the package's `skins.php` (without them: the headlined name and no description), and the picture from `resources/skins/nordic/preview.svg`. The name is made of letters, digits, dots, dashes and underscores; `neutral` is taken.

## A site template of your own

A template implements `Atrium\Theme\Designs\SiteTemplate` and is registered under a name made of the same characters:

```php
use Atrium\Admin\Facades\Hook;
use Atrium\Pages\Models\Page;
use Atrium\Theme\Designs\SiteTemplate;
use Atrium\Theme\Designs\SiteWriter;

final class BakeryTemplate implements SiteTemplate
{
    public function label(): string
    {
        return __('bakery::template.label');
    }

    public function description(): string
    {
        return __('bakery::template.description');
    }

    public function picture(): ?string
    {
        return __DIR__.'/../resources/preview.svg';
    }

    public function modules(): array
    {
        return ['alveby/atrium-pages', 'alveby/atrium-catalog'];
    }

    public function theme(): ?string
    {
        return 'nordic';
    }

    public function write(SiteWriter $writer): void
    {
        $language = $writer->language();
        $page = new Page(['code' => 'bread', 'active' => true]);
        $page->setTranslation('name', $language, 'Our bread');

        $writer->create($page, Page::query()->where('code', 'bread'), 'Our bread');
        $writer->settings('catalog', ['market_name' => 'Corner Bakery']);
    }
}

Hook::register(SiteTemplate::REGISTRY, 'bakery', new BakeryTemplate);
```

`picture()` is an svg, png, jpg or webp file of the package, or null.

`write()` serves the preview and the install alike, so it does everything through the writer:

- `create($record, $same, $label, $parts)` creates a record, unless the query `$same` finds it (the trash is looked into as well). It returns the new record or the one the site has, and null for a record it leaves out. `$parts` adds what belongs to a new record alone: the fields of a form, the items of a menu.
- `settings($module, $values)` sets the values the site does not have yet.
- `unavailable($type, $label)` lists something this site cannot take.
- `site()`, `languages()` and `language()` say which site is filled and in which languages.

While `$writer->preview` is true nothing may be saved or copied. Database writes of a preview are rolled back, files are not. A record created without the writer is not listed in the preview and is not removed by the undo.

A solution seeder gets all of this when it makes its records with the helpers of `SolutionSeeder` or with its `save()`.

A package that registers a template under the name of a solution replaces it.

## Where the extension catalogue will plug in

Today the registries `atrium.site.themes` and `atrium.site.templates` are filled by packages installed with Composer. The [extension catalogue](extensions.md#themes-and-templates-packages-now-archives-later) with signed archives is the next source of the same two registries: it adds the themes and templates it has unpacked with `Hook::filter()` on them. The screen, the preview, the install and its undo (`Atrium\Theme\Designs\Installer`) ask the registries alone, so they do not change. Downloading, signatures, permissions, updates and removal of an archive belong to the catalogue.

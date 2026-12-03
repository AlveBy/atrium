# Maps

[Русский](maps.ru.md)

A map field in a module's form, a map of one record or of many on the site, and a map block in the [site builder](site-builder.md#the-map-block). The maps are those of **OpenStreetMap**, **Yandex Maps** or **Google Maps**. OpenStreetMap needs no key and is what a new installation shows.

## The provider and the keys

A superadmin opens **Maps** in the menu of the panel and chooses the provider. The screen is per site: choose another site at the top of the sidebar to give it a map and keys of its own.

| Provider | What the key is | Where to get it |
|---|---|---|
| OpenStreetMap | none | |
| Yandex Maps | a key of "JavaScript API and HTTP Geocoder" | the Yandex developer console |
| Google Maps | a key with the Maps JavaScript API and the Geocoding API enabled | the Google Cloud console |

A key is kept encrypted in the database. Once saved it is never shown again: an empty field keeps it. It is not in the API documentation, and the [error log](errors.md) masks it in addresses.

A browser draws these maps with the key, so whoever opens a page with a map can read it: that is how both companies' APIs work. **Limit the key to the addresses of your sites** in the provider's console. Only the key of the provider in use is sent to the browser.

A site whose fields on the screen are empty takes the keys of `.env`:

```dotenv
YANDEX_MAPS_API_KEY=
GOOGLE_MAPS_API_KEY=
```

A provider chosen without a key gives way to OpenStreetMap, and the form of the panel says so.

## The field

```php
use Atrium\Admin\Fields\MapField;

MapField::make('location')->label('On the map'),
```

The editor clicks the map or drags the marker to put the point, or finds it by its address. The coordinates can be typed or pasted as `55.7558,37.6173` too, and stay editable when the map cannot be loaded.

| Method | What it does |
|---|---|
| `osm()`, `yandex()`, `google()` | The map of this field, in place of the site's |
| `defaultCenter(55.75, 37.61)` | Where an empty field's map is centred |
| `defaultZoom(10)` | How close it starts |
| `searchEnabled(false)` | No search by address |
| `area()` | Lets a polygon be drawn around the place: a delivery zone, the bounds of a plot |

### What is kept

A point alone is the text `"55.7558,37.6173"`. With an area the value is an object, so give the column a `json` type and cast the attribute to `array`:

```php
$table->json('location')->nullable();

protected function casts(): array
{
    return ['location' => 'array'];
}
```

```json
{"lat": 55.7558, "lng": 37.6173, "area": [[55.76, 37.61], [55.76, 37.63], [55.74, 37.62]], "address": "Red Square"}
```

`area` is the corners of the polygon as latitude and longitude, at least three. `address` is kept when the value had one. Read any of these shapes, the coordinates [moved from 1C-Bitrix](bitrix.md) too, with `Location`:

```php
use Atrium\Admin\Maps\Location;

$location = Location::from($store->location); // null when there is no point

$location?->latitude;
$location?->longitude;
$location?->area;
$location?->address;
```

## A map on the site

```blade
{{-- one record --}}
<x-atrium::map :record="$store" />

{{-- many records, on Yandex Maps --}}
<x-atrium::map :records="$stores" provider="yandex" :zoom="12" :height="480" label="Our stores" />
```

Every place gets a marker. Its balloon has the record's name, the address kept with the point and a link to the record's page on the site. A record without a point is left out, and with none left nothing is drawn. The component draws the records it is given: pass the ones a visitor may see.

| Attribute | Default | What it is |
|---|---|---|
| `record` | | One model, or a `Pin` |
| `records` | | A list or a collection of models and pins |
| `field` | the model's first `MapField` | The attribute that holds the point |
| `provider` | the site's | `osm`, `yandex` or `google` |
| `zoom` | `15` | 0 to 19. Several places are shown all at once, no closer than this |
| `height` | `384` | In pixels |
| `label` | "Map" | The name of the map for screen readers |

A place that is not a record is a `Pin`:

```php
use Atrium\Admin\Maps\Location;
use Atrium\Admin\Maps\Pin;

$pin = new Pin(Location::from('48.8584,2.2945'), 'Meeting point', 'https://example.com/tour');
```

The script is on the pages that have a map only, once however many they have. The provider's code and the tiles are asked for when a map comes near the screen; the mouse wheel scrolls the page, not the map. The page also lists the places as links: screen readers read the list, and it is what a visitor sees when the map does not load.

The script is part of the panel's assets, which `atrium:install` publishes. Mention the provider in your privacy policy if that matters to you: the visitor's browser asks it for the map.

## Servers of your own

OpenStreetMap's public tiles and its address search (Nominatim) are run by volunteers and have [usage](https://operations.osmfoundation.org/policies/tiles/) [policies](https://operations.osmfoundation.org/policies/nominatim/): a busy site should use a tile service of its own or a paid one.

| `.env` | Default | What it is |
|---|---|---|
| `ATRIUM_MAPS_TILES` | `https://tile.openstreetmap.org/{z}/{x}/{y}.png` | The tiles of the OpenStreetMap map |
| `ATRIUM_MAPS_ATTRIBUTION` | a link to OpenStreetMap | The credit in the corner of that map; HTML |
| `ATRIUM_MAPS_SEARCH` | `https://nominatim.openstreetmap.org/search` | The address search: the API of Nominatim |
| `ATRIUM_MAPS_YANDEX_SCRIPT` | `https://api-maps.yandex.ru/2.1/` | The script of Yandex Maps |
| `ATRIUM_MAPS_GOOGLE_SCRIPT` | `https://maps.googleapis.com/maps/api/js` | The script of Google Maps |

A Content-Security-Policy of your own has to allow the addresses of the provider you use.

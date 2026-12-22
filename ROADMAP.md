# Atrium roadmap

**English** · [Русский](ROADMAP.ru.md)

Atrium is an admin panel for Laravel that installs with one command, runs any number of sites and speaks 15 languages from day one. This page is where the project goes after the first release. There are no dates, only an order, and sites come first: what every site needs → a page builder → data and logic without code, with Atrium's own language → the canvas, a site chat and notifications → the visual editor as in Tilda → importers from other CMSs, AI agents in the chat and the panel on a phone → shop → 1C and Bitrix24. The Tracker, CRM and ERP come after the site releases. Each version builds on the one before it: the builder, importers, the shop and integrations are modules themselves.

## Focus now

**Sites first.** Most people who come to Atrium need a site, so the next releases are for sites only: what every site needs, a page builder in which anyone can assemble a landing page without knowing a programming language, and Atrium's own language for formulas, conditions and, later, plugins. The Tracker, CRM, ERP and the other business modules wait until then; what is already done stays and is maintained. A module someone asks for in Issues still comes first.

## Principles

- **Free and open.** The core and every official module are free, under MIT.
- **Everything beyond the core is a module.** The shop, the gallery, the WordPress importer, the 1C connector are separate packages. The core stays small; you install only what you use.
- **A module is installed, not wired in.** `composer require` plus one command: the module shows up in the menu, its tables exist, demo data is there. No code changes in your project.
- **Every module can do what the core does:** 15 interface languages, translatable content, multiple sites, PHPUnit and Dusk tests.
- **Moving in is a feature.** Each popular CMS gets an importer with a before/after report and a 301 redirect map, so the site keeps its search traffic.

## 0.1 — first release (in progress)

The admin core is ported and covered by tests. Still to do:

- ~~interface languages~~ done: 15 of them, each admin picks one in the header;
- ~~API keys~~ already there: an "API tokens" screen issues a key limited to chosen modules and actions, and `/api/v1` describes itself;
- ~~roles and permissions~~ done: a role says which modules an administrator may view, create, edit and delete, the panel's own sites, languages and administrators included; the menu, the buttons and the API follow it, and a token never has more rights than its owner today. Superadmins need no role and are the only ones who manage roles;
- ~~an MCP server on top of the same API and keys~~ done: an AI assistant (Claude, ChatGPT, Cursor) connects to `/mcp` with an API token and reads and edits the modules — "add three news items", "raise prices in this category by 5%" — with exactly the rights of its key;
- ~~content languages~~ done: add a language in the admin, list a model's columns in `$translatable`, each language gets its own addresses (`/de/…`) and `hreflang`;
- ~~multiple sites~~ done: sites are added in the admin, picked by domain or by a folder on it (`example.com/site2/`), each with its own languages; a module becomes per-site with one trait;
- ~~counters and verification codes~~ done: per site in the admin — Google Tag, Yandex Metrica, Search Console / Webmaster / Bing meta tags, any snippet in `<head>` or `<body>`; nobody has to touch the templates;
- ~~`sitemap.xml` and `robots.txt`~~ done: built by the core for every site, every language, with `hreflang`; off production robots.txt always says `Disallow: /`;
- ~~the 1C-Bitrix migrator~~ done (`alveby/atrium-bitrix`): models, migrations and admin forms are built from the Bitrix database (tabs, field order and list columns as the editors had them in Bitrix); data, files, SEO and the media library move over; `atrium:bitrix:parity` checks before against after, `atrium:bitrix:sync` catches up with edits while the old site is still live; tested on MySQL, PostgreSQL and SQLite. Static pages move with the Pages module in 0.2;
- ~~a neutral public theme~~ done (`alveby/atrium-theme`): draws every module and migrated iblock from its admin form, light and dark, with a language switcher; contrast is checked by a test;
- ~~own tabs for custom fields~~ done: the **Tabs** button of a module's list adds a tab to its form, a field picks it, the tab appears at its sort number and goes away with its last field, and a form with no tabs gets them with the first one;
- record history in every module, with no code of the module's own: ~~an activity log~~ done ([docs](docs/history.md)): who created, changed or deleted a record, when, from the panel, the API, an import or a module's button, the changed fields from what to what, never a password; a journal narrowed by module, administrator and days, and a **History** button on every form. ~~versions~~ done: a version on every save, two compared field by field and an older one put back from the panel, the API and MCP. ~~a trash~~ done: a deleted record waits there to be restored or deleted for good, by hand, through the API and MCP, or by the scheduler after `ATRIUM_TRASH_DAYS`. ~~publishing and unpublishing on a schedule~~ done: **Publish at** and **Unpublish at** next to **Active** in every content module, applied every minute by the scheduler through the form, from the panel, the API, MCP and an import;
- ~~demo data~~ done: `php artisan atrium:install --demo` adds a small shop with every field type, news in three languages and a second site;
- ~~the README in 15 languages~~ done: English and Russian by hand, the rest machine-translated, with screenshots; a test keeps the commands and links of every translation in step with English.

Docs for the release (Markdown in the repo, `docs/`, in English and Russian), ~~all four~~ done:

- [**Installation:**](docs/installation.md) on your own server, on shared hosting with a control panel (cPanel, ISPmanager: no Docker, no Node on the server), in Docker.
- [**Configuration:**](docs/configuration.md) config, mail, two-factor sign-in, API tokens, files.
- [**Writing a module:**](docs/modules.md) from `atrium:make-module` to a package on Packagist: fields, columns, tabs, permissions, translations, tests.
- [**Moving from Bitrix:**](docs/bitrix.md) step by step, checked with `atrium:bitrix:parity`.

## 0.2 — modules that just install

The base for everything after it: the shop, the importers and the integrations are modules themselves.

**Mechanics**
- ~~A module is a Composer package with `"type": "atrium-module"` and a description in `extra.atrium`~~ done: resources, public pages, migrations, demo seeder ([docs](docs/modules.md#a-module-as-a-package)); settings come with module settings below.
- ~~`php artisan atrium:module:install {name}` / `atrium:module:remove {name}`~~ done: migrations, permissions, menu entry; removal asks whether to keep the data. Modules link to each other softly ([docs](docs/modules.md#links-to-other-modules)). Assets of a module's own come with the first module that needs them.
- ~~A "Modules" screen in the admin~~ done: installed modules (enable, disable, configure), required but not installed ones, and a catalogue read from Packagist by the `atrium-module` type, with the install commands ([docs](docs/modules.md#the-modules-screen)).
- A module template repository: structure, tests, CI, translations — press "Use this template" and start writing.
- ~~**Submodules.**~~ done ([docs](docs/modules.md#submodules)). A module can extend another one without touching its code: add fields and tabs to its form, columns to its list, its own screens inside the parent's menu section, its own settings on the parent's settings screen. A submodule installs only next to its parent and goes away with it. Payment methods, carriers and discounts are submodules of the shop; "Ratings" can be a submodule of "Reviews".

**What modules need from the core**
- ~~Permissions for installed modules~~ done: a module declares its own actions beyond view, create, edit and delete ("publish", "export"), and they appear in the role form ([docs](docs/modules.md#permissions)). ~~Roles per site~~ done: the same administrator edits one site and only reads another ([docs](docs/modules.md#roles-on-one-site)).
- ~~Module settings~~ done: a settings screen the module describes with fields, the same way it describes a record form ([docs](docs/modules.md#module-settings)).
- ~~Hooks, as in WordPress but built on Laravel events~~ done ([docs](docs/modules.md#hooks)), so modules and the site itself change behaviour without editing anyone's code:
  - **actions** — react to something: `Atrium::on('articles.saved', …)`, "form submitted", "order paid", "site switched";
  - **filters** — change something on its way: the fields and tabs of a form, the columns and query of a list, the data of a record before it is saved (mutators) and after it is read, an API response, the menu, the sitemap, the page `<head>`;
  - every hook point is listed in the docs, generated from the code, so the list never goes stale.
- ~~Embeds in the editor~~ done: an editor puts a form into any text with the **+** button of the visual editor, and a module registers more types (`Hook::register(Embeds::REGISTRY, …)`); the site swaps each placeholder for the current item, so a cached text is never stale. Reusable blocks are in `alveby/atrium-blocks`. See [docs/embeds.md](docs/embeds.md);
- ~~Map fields that are maps~~ done: a point is put with the mouse or found by its address, an area drawn around it, on OpenStreetMap (no key), Yandex Maps or Google Maps; keys are set per site in the admin. On the site, `<x-atrium::map>` and the map block show one record or many (offices, shops, properties) on the chosen map ([docs](docs/maps.md)).
- Queues and a log: background jobs for modules, with retries and an error screen.
- Other looks of a list besides the table: ~~kanban~~ done (`KanbanView` in `getAdministrationViews()`, cards dragged between columns are saved like the form saves them, [docs](docs/modules.md#kanban-board)); ~~calendar~~ done (`CalendarView`: month, week and list, a record dragged to another day is saved like the form saves it, [docs](docs/modules.md#calendar)).

**Official modules**
| Module | What it does |
|---|---|
| Pages | Static pages with a tree and templates; imports Bitrix static pages |
| News / Blog | Feed, categories, tags, ~~RSS~~ (done: `/news.xml` per site and language, see [docs/feeds.md](docs/feeds.md)) |
| ~~Gallery~~ | done (`alveby/atrium-gallery`): photo and video albums on the site with a viewer, many photos at once, videos from YouTube, VK Video, Rutube or your own files, and an album in the page builder ([docs](docs/gallery.md)) |
| Forms and leads | Form builder, submissions in the admin, e-mails, spam protection |
| Menus | Site menus by drag and drop, per site and language. An item can be dynamic: point it at a module (shop categories, news sections) and it unfolds into that module's tree on the site, always up to date, with a depth limit and a starting section |
| ~~Blocks~~ | done (`alveby/atrium-blocks`): a phone number, an address or a banner written once, in the editor with **+** and in templates with `@block('phone')`, per language and site, cached |
| Banners and sliders | Placements on pages, display schedule |
| Reviews | With moderation and ratings |
| Classifieds | A board of ads posted by visitors: categories, photos, moderation, the author's account, expiry; paid placement later as a submodule |
| Analytics | Beyond the counters of 0.1: visits and sources from Yandex Metrica and Google Analytics on the dashboard, goals sent by themselves when a form is submitted or an order is placed |
| FAQ | With structured data for search engines |
| Tracker | ~~Projects, tasks with comments and history, mail on assignment~~ done in `alveby/atrium-tracker` ([docs](docs/tracker.md)); the board, time tracking and reports follow |
| SEO | Redirects, meta tag templates, broken link report (sitemap.xml and robots.txt are in the core) |
| Search | Across all modules of a site, language-aware |
| Media library | A shared file library with folders (part of the core today) |

## Ready-made sites

A ready-made site is a set of modules, theme settings and demo content installed with one command: `php artisan atrium:install --preset=realty`. Each appears as soon as the modules it needs are there.

| Site | What is in it |
|---|---|
| Real estate | Properties (sale, rent, new builds) with a filter by type, rooms, area, price and district, every property on a map, agents, viewing requests; export feeds for property portals |
| Catalogue site | Products or services with sections and a filter, no cart: "request a price" and "order" buttons go to Forms. The shop's catalogue (0.9) without the rest of the shop |
| Classifieds | The Classifieds module with a theme for it: rubrics, search, the author's account |
| Company site | ~~Pages, news, services, team, contacts with a map, forms~~ done: the `company` solution of `alveby/atrium-solutions` ([docs](packages/solutions/README.md)), an engineering and construction company with a home page from the site builder, a cost calculator, projects in the gallery and offices on the map |

## 0.3 — what every site needs, released

What is already in the main branch, out as a release: page templates, reusable blocks and embeds, versions of every record, roles on one site, own tabs for custom fields, RSS and the Yandex Market feed, the kanban view. With it come the parts of record history still in progress: a trash with restore, and publishing and unpublishing on a schedule.

## 0.4 — the page builder, released

A landing page without knowing a programming language. The builder is the site plugin's own track (S2–S4, S7 in [Extensions: the site builder](docs/extensions.md#the-site-builder)):

- **A page is made of blocks**: sections, columns and blocks (text, picture, gallery, button, form, map, menu, a reusable block), stored as data with versions and drawn by Blade on the server.
- **The editor**: blocks dragged with the mouse, settings beside the page, a draft, a preview, publishing and going back to an earlier version.
- **Phone, tablet and desktop**: settings per width, so a page looks right on a phone.
- **Menus and SEO** from the same screen.
- **Ready landing templates**: take one, change the texts and the pictures, publish ([the guide](docs/site-builder.md#landing-templates)).
- **Fast by construction**: a page loads the styles and scripts of the blocks it has, pictures in webp at the size they are shown.

## 0.5 — data and logic without code, released

- **Your own data on the page**: a list, a card and a filter from any module or entity, set up in the builder (S5). **Built for modules** ([the guide](docs/site-builder.md#data-blocks-list-card-and-filter)); entities follow when the builder has them.
- **Forms into your own tables**, with dependent lists, and a rule started by a submission (S6). **Built for modules** ([the guide](docs/forms.md#writing-into-a-module)): a submission also becomes a record, and is an event of the catalogue; rules plug into that event once they exist, and entities once the builder has them.
- **Atrium's own language, first steps**: formulas as in Excel, with Russian and English names, for conditions ("show this block if…"), calculators on a landing page and computed fields. One small language whose compiler is the security boundary, so it runs on any hosting ([Extensions: one language](docs/extensions.md#level-2-one-language-formulas-rules-and-plugins)). **Built**: [conditions of blocks](docs/site-builder.md#conditions), the [calculator block](docs/site-builder.md#calculator) and [formula fields](docs/custom-fields.md#formula-fields) of custom fields, on [the language](docs/language.md). The text plugin language comes after it.
- **Themes and site templates** in the extension catalogue, installed in one click (S8). **Built for installed packages** ([the guide](docs/themes.md)); signed archives follow with the extension catalogue.

## 0.6 — the canvas, a site chat and notifications, released

The builder of 0.4 and 0.5 moves towards an editor in which the page is changed as it looks, and the site learns to talk to its visitors.

- **The canvas**: the page editor opens on the page as the site draws it, a click selects a section or a block, and a text is written where it stands, with a bar of formats ([the guide](docs/site-builder.md#canvas)).
- **66 ready sections** in 12 categories: covers, services, prices, team, reviews, questions, contacts, footers. A section is copied into the page as ordinary blocks, in the colours and fonts of the site and in 15 languages ([the guide](docs/site-builder.md#ready-sections)).
- **A site chat** (`alveby/atrium-chat`): operators answer in the panel or from Telegram and Slack; it polls on shared hosting and uses WebSockets on your own server or with Pusher ([docs](docs/chat.md)).
- **Notifications** to Telegram, Slack and WhatsApp (`alveby/atrium-notifications`): rules send events of the catalogue to channels with your own text ([docs](docs/notifications.md)).
- **A captcha** for every form (`alveby/atrium-captcha`): a built-in check with no keys, or Turnstile, reCAPTCHA, hCaptcha or SmartCaptcha per site ([docs](docs/captcha.md)).
- **A new look for the panel**: the light Day theme, lists and forms that read faster, ⌘K to get anywhere, built-in help in every section and a dashboard with first steps.

## 0.7 — the visual editor as in Tilda (in progress)

A landing page put together on the page itself. The structure view stays for those who prefer it.

- **Pictures on the canvas**: a picture is replaced where it stands.
- **Sections and blocks on the canvas**: added from the library, moved and deleted on the page, with their settings beside it.
- **Forms on the canvas**: a form is edited as visitors see it, in **Forms** and on the page it stands on. Labels, hints and the button are written in place, fields are added, dragged and made wider or narrower on the form itself, with the settings of the chosen field beside it. A form used on several pages says so before it is changed. The list of fields stays for those who prefer it.

## 0.8 — moving from other CMSs, AI agents and the panel on a phone

One pipeline, many sources. Each importer starts as a package of its own (`alveby/atrium-bitrix`, `alveby/atrium-wordpress`); what they really share moves to `alveby/atrium-import` once a third one shows it.

**One pipeline for every source**
1. Analyse: what the old database holds — content types, fields, categories, languages, sites.
2. Modules: models and admin forms are generated from what was found.
3. Data: records, files, SEO, users.
4. Check: a before/after report per table and field; an empty report means nothing was lost.
5. URLs: a 301 redirect map from old addresses to new ones.
6. Catch-up sync: while the old site is still live, only changes are moved.

**Sources**
| CMS | What moves |
|---|---|
| 1C-Bitrix | already there: iblocks, sections, properties, form layouts, media library, SEO |
| ~~WordPress~~ | done (`alveby/atrium-wordpress`, [Moving from WordPress](docs/wordpress.md)): straight from the database — posts to News, pages to Pages, custom post types to generated modules, categories, tags, authors, attachments, ACF, Yoast/Rank Math, WPML/Polylang languages; `atrium:wordpress:parity` checks before against after, `atrium:wordpress:redirects` writes the 301 map, `atrium:wordpress:sync` catches up; tested on MySQL, PostgreSQL and SQLite. From a WXR export: later |
| Drupal | 7 (end of life, so the most people want out) and 10/11: nodes, taxonomy, fields, path aliases |
| Joomla | articles, categories, menus |
| MODX | resources, template variables |
| Tilda | from the export: pages and images |

After WordPress the order follows requests in Issues.

**Also in 0.8**
- **AI agents in the site chat**: an assistant answers first from the site's own data and passes the conversation to a person when asked ([the plan](docs/chat.md#ai-agents-for-visitors)).
- **The panel on a phone**: the menu, the lists and the forms laid out for a narrow screen.

## 0.9 — online shop

`alveby/atrium-shop` and its submodules. Each installs on its own: if you only need a catalogue with enquiries, install only the catalogue. Everything below except the core is a submodule of the shop, so a third party can add a payment method or a discount rule the same way.

**Core**
- Catalogue: products, categories, properties, filters, variants (size, colour), stock per warehouse.
- Prices: several price types, currencies with rates, taxes.
- Cart and checkout, customer account, order history.
- Orders in the admin: statuses, an e-mail to the customer on each status, printing.

**Payment and delivery** (each method is a module)
- Payment: Stripe, YooKassa, bePaid, CloudPayments; others on request or from the community.
- Delivery: pickup, courier, zones and rates; carriers as modules.

**Marketing**
| Module | What it does |
|---|---|
| Discounts | Rules per product, category, cart, order total, customer group |
| Coupons | Single and multi-use codes, limits, dates |
| Bonuses | Points per order, paying part of an order with points, loyalty tiers |
| Promotions | A promotion page with products, dates and a countdown |
| Gift cards | Selling and redeeming |
| Wishlist and compare | |
| Product reviews | Ratings, photos, only buyers can review |
| Abandoned carts | Reminder e-mails |
| Feeds | ~~Yandex Market (YML)~~ (done: `/catalog.xml`, see [docs/feeds.md](docs/feeds.md)), Google Merchant |

**Running the shop**
| Submodule | What it does |
|---|---|
| ~~Import and export~~ | Done: every module of the admin imports from and exports to CSV and Excel (columns guessed, a check before writing, a report by row, the console and a schedule; the catalog adds articles, sections and photos on top) — [docs/import-export.md](docs/import-export.md). Still to do: stock by warehouse |
| Notifications | New orders and status changes to Telegram and e-mail for the staff |
| Documents | Invoices, receipts and delivery notes for orders, from the Documents module (below) |
| E-commerce analytics | Views, cart and purchases sent to Yandex Metrica and Google Analytics as e-commerce events |

**Documents** (`alveby/atrium-documents`) installs without the shop too: people who sell services need invoices and contracts as well.
- Templates: built in the admin with the same visual editor, or uploaded as a ready DOCX with fields like `{{ client.name }}`. Data comes from any record — an order, a client, a lead, a deal. Output is PDF and DOCX.
- Contracts: from a template for a client, with their own numbering, statuses (draft, sent, signed), a term and a renewal reminder, amendments and annexes, a scan of the signed copy.
- Invoices: for an order or by hand — lines, taxes, currency, the amount in words in the document's language, a payment link through the payment modules; marked paid by itself when the money arrives.
- Counterparties: companies and sole traders with their details, each with their contracts and invoices.
- National forms come as per-country submodules so they stay out of everyone else's way: the Russian VAT invoice (счёт-фактура), UPD and acceptance act, the Belarusian act and waybill, EU VAT invoices. E-invoicing networks later, on request.

**Moving a shop** from Bitrix (its e-commerce module), WooCommerce and OpenCart: products, variants, prices, stock, customers, orders.

## 0.10 — 1C and Bitrix24

**1C**
- ~~Exchange over the standard CommerceML 2 protocol, the same one Bitrix uses. Stock 1C configurations connect to Atrium without changes on the 1C side: only the site address in the exchange settings changes.~~ done (`alveby/atrium-1c`, [docs](docs/1c.md)): login and password in the module's settings, files in chunks and in zip, the old `/bitrix/admin/1c_exchange.php` address too.
- ~~From 1C: catalogue, properties, images, prices, stock.~~ done: sections, products, features, pictures, prices and in stock / not in stock, matched by the 1C identifier so a repeat updates; a big file is imported in steps. To 1C: orders and their statuses: wait for the shop (1C is answered that there are no orders).
- ~~An exchange screen in the admin: when it last ran, what came in, errors.~~ done: **Modules → 1C exchange** and the exchange log.

**Bitrix24**
- Form submissions and orders become leads or deals, customers become contacts. ~~Form submissions → a lead, or a contact with a deal~~ done (`alveby/atrium-bitrix24`, [docs](docs/bitrix24.md)), with a per-form choice of the field mapping; orders and customers wait for the shop.
- Deal stages come back to the site (order paid, shipped): waits for the shop.
- ~~The Bitrix24 open channels / live chat widget on the site.~~ done: paste the widget code in the module's settings.
- ~~Connected with an inbound webhook: paste the URL and it works.~~ done: stored encrypted, with a **Check connection** button.

**Shared by all integrations:** ~~a queue with retries, an exchange log, an alert to the admin on failure~~ done (`alveby/atrium-integrations`, [docs](docs/integrations.md)): five attempts with growing pauses, a log screen with secrets hidden, one letter per integration per hour. Other connectors (amoCRM and the like) can be built on the same base on request.

## Later: the Tracker, CRM and ERP

After the site releases. What is done stays and is maintained: the Tracker's projects and tasks ([docs](docs/tracker.md)), the event catalogue, the integrations base, 1C and Bitrix24. The Tracker with Jira and Tempo parity, CRM, the steps towards an ERP and the other business modules ([Extensions](docs/extensions.md)) continue once the builder and the language are out.

## Project website and documentation

The address is **atrium.alve-soft.com**. Alongside 0.2, as soon as the Pages, Menus and Search modules exist.

- The site runs on Atrium itself: the best demo, and proof that it all works.
- 15 languages, like the admin.
- The docs are the same Markdown files from the repo's `docs/`; the site renders them with a Docs module, versioned per release. Fixing a typo is a pull request.
- A live admin demo: no sign-up, touch anything, the database resets every hour.
- A module catalogue: official and community modules, with languages, versions and the install command.
- "Order a module": describe what you need, and the Atrium team builds it as a module.
- Until the site is up, the docs live on GitHub.

## 1.0 — stable

- The core's public API is frozen: modules written for 1.x work on every 1.x.
- An upgrade guide from 0.x.
- A security audit.
- A support policy: which Laravel and PHP versions, how long each Atrium version lives.

## How packages reach Packagist

Development happens in one repository (a monorepo). On release each package is pushed automatically to its own read-only repository (`AlveBy/atrium-shop` and so on), which Packagist reads. Users install only what they need.

Ideas and votes are welcome in [Issues](https://github.com/AlveBy/atrium/issues).

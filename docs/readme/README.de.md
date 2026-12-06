# Atrium

[English](../../README.md) · [Русский](README.ru.md) · [Українська](README.uk.md) · [Беларуская](README.be.md) · [Қазақша](README.kk.md) · [Oʻzbekcha](README.uz.md) · **Deutsch** · [Français](README.fr.md) · [Español](README.es.md) · [Português (Brasil)](README.pt-BR.md) · [Italiano](README.it.md) · [Polski](README.pl.md) · [Türkçe](README.tr.md) · [简体中文](README.zh-CN.md) · [日本語](README.ja.md)

[![tests](https://github.com/AlveBy/atrium/actions/workflows/tests.yml/badge.svg)](https://github.com/AlveBy/atrium/actions/workflows/tests.yml) [![coverage 100%](https://img.shields.io/badge/coverage-100%25-brightgreen)](../testing.md)

_Diese Seite wurde maschinell aus dem Englischen übersetzt. Korrekturen sind willkommen, siehe [CONTRIBUTING.md](../../CONTRIBUTING.md)._

Ein Admin-Bereich für beliebig viele mehrsprachige Websites auf Basis von Laravel 13, dazu ein Migrator, der eine bestehende 1C-Bitrix-Website übernimmt.

Ein Modul beschreiben Sie nur einmal: als Modell mit seinen Feldern und Listenspalten. Atrium macht daraus eine Liste mit Suche und Sortierung, ein Formular mit Tabs, einen Menüeintrag, eine API und, zusammen mit dem Theme, öffentliche Seiten.

![Die Produktliste des Demo-Shops](../images/admin-list.webp)

> **Vor dem ersten Release.** Atrium funktioniert und ist durch Tests abgedeckt, aber Version 0.1 ist noch nicht erschienen, und die Pakete sind noch nicht auf Packagist. Ausprobieren können Sie es direkt aus diesem Repository.

## Was es kann

- **Mehrere Websites.** Ein Admin-Bereich und eine Datenbank für viele Websites; jede wird an ihrer Domain oder an einem Ordner darauf (`example.com/site2/`) erkannt und hat ihre eigenen Sprachen.
- **Mehrsprachig.** Der Admin-Bereich spricht 15 Sprachen, und jeder Administrator wählt seine eigene. Inhaltssprachen werden im Admin-Bereich hinzugefügt, jede Spalte eines Moduls kann übersetzbar sein, und jede Sprache bekommt eigene URLs (`/de/…`) und `hreflang`.
- **20 Feldtypen.** Text, Zahlen, Datumsangaben, Listen, Verknüpfungen mit anderen Modulen, Bilder, Galerien, Dateien, ein visueller Editor, Karten, wiederholbare Werte. Formulare haben Tabs wie in 1C-Bitrix.
- **Rollen und Rechte.** Wer welches Modul sieht und was er darin darf: ansehen, anlegen, bearbeiten, löschen.
- **SEO ohne Code.** Titel und Beschreibungen für jeden Eintrag, sprechende URLs mit Weiterleitungen von den alten, `sitemap.xml` und `robots.txt` für jede Website. Google Tag, Yandex Metrica und Verifizierungscodes werden pro Website im Admin-Bereich eingetragen.
- **API.** Tokens, die auf ausgewählte Module und Aktionen beschränkt sind; `/api/v1` beschreibt sich selbst. KI-Assistenten (Claude, ChatGPT, Cursor) verbinden sich mit `/mcp` über denselben Token und genau mit dessen Rechten.
- **Anmeldecode per E-Mail.** Die Zwei-Faktor-Anmeldung ist standardmäßig aktiv.
- **1C-Bitrix-Migrator.** Infoblöcke, Eigenschaften, Bereiche, Formulare, Listenlayouts, SEO und die Medienbibliothek werden zu Laravel-Modellen, Migrationen und Daten, und ein Bericht vergleicht die alte Website mit der neuen.
- **Öffentliches Theme.** Eine neutrale Website, die jedes Modul anhand seines Formulars im Admin-Bereich darstellt, hell und dunkel, lesbar bei jeder Form des Farbsehens.
- **Getestet.** PHPUnit auf SQLite, MySQL und PostgreSQL, Browsertests mit Laravel Dusk.

| Das Formular eines Datensatzes | Suche in der Verwaltung |
|---|---|
| ![Das Formular eines Datensatzes](../images/admin-form.webp) | ![Suche in der Verwaltung](../images/admin-search.webp) |

| Menüs | Dashboard |
|---|---|
| ![Menüs](../images/admin-menus.webp) | ![Dashboard](../images/admin-dashboard.webp) |

| Die Website, helles Design | Die Website, dunkles Design |
|---|---|
| ![Die Website, helles Design](../images/site-light.webp) | ![Die Website, dunkles Design](../images/site-dark.webp) |

## Qualität

- Mehr als 6.500 PHPUnit-Tests und mehr als 80 Browsertests mit Laravel Dusk laufen bei jedem Pull Request.
- Auf SQLite, MySQL und PostgreSQL, unter PHP 8.3 und 8.4.
- Jedes Paket ist zu 100 % der Zeilen abgedeckt, und die CI lehnt eine Änderung ab, die eine Zeile ohne Test lässt.
- Geänderter Code braucht einen Mutation Score von 100 %: Infection verändert jede geänderte Zeile, und für jede Veränderung muss ein Test fehlschlagen.
- Von diesen Prüfungen ist nichts ausgenommen: keine Ignore-Annotationen, keine abgeschalteten Mutatoren.
- Jeder Push wird auf Abhängigkeiten mit bekannten Schwachstellen und auf Geheimnisse in der Git-Historie geprüft.

[Wie die Tests und Prüfungen funktionieren](../testing.md).

## Ausprobieren

Mit Docker brauchen Sie nichts weiter:

```bash
git clone -b stable https://github.com/AlveBy/atrium.git
cd atrium
docker compose up
```

Der erste Start dauert ein paar Minuten. Öffnen Sie dann http://localhost:8000/admin und melden Sie sich als `admin@example.com` mit dem Passwort `password` an (nur für lokale Tests). Die Website läuft unter http://localhost:8000.

Ohne Docker brauchen Sie PHP 8.3 oder neuer und Composer. Als Datenbank dient standardmäßig SQLite, und der Admin-Bereich ist bereits gebaut, sodass weder MySQL noch Node nötig sind:

```bash
git clone -b stable https://github.com/AlveBy/atrium.git
cd atrium
composer install
cp .env.example .env
php artisan key:generate
php artisan atrium:install --demo
php artisan serve
```

Das Installationsprogramm fragt nach Name, E-Mail-Adresse und Passwort des ersten Administrators. Der Anmeldecode kommt per E-Mail; auf einem lokalen Rechner ohne Mailversand steht er am Ende von `storage/logs/laravel.log`, oder Sie schalten ihn mit `ATRIUM_2FA_ENABLED=false` in der `.env` ab.

`--demo` legt einen kleinen Shop an: Produkte mit allen Feldtypen, Marken, Filialen, Neuigkeiten in drei Sprachen und eine zweite Website. Um neu anzufangen, löschen Sie `database/database.sqlite` und installieren erneut.

## Ihr erstes Modul

```bash
php artisan atrium:make-module Article
php artisan migrate
```

Das erzeugt ein Modell, eine Migration und eine Zeile in `config/atrium.php`, und im Menü erscheint „Articles“. Das Modell beschreibt sein Formular und seine Liste:

```php
class Article extends Model implements Administrable
{
    use InteractsWithAdmin, Translatable;

    protected array $translatable = ['name', 'code', 'preview_text', 'detail_text'];

    public static function getAdministrationFields(): array
    {
        return [
            TextField::make('name')->label(__('atrium::fields.standard.name'))->required(),
            SlugField::make('code')->label(__('atrium::fields.standard.code'))->from('name')->unique('articles', 'code'),
            CheckboxField::make('active')->label(__('atrium::fields.standard.active'))->default(true),
            ContentField::make('detail_text')->label(__('atrium::fields.standard.detail_text')),
        ];
    }

    public static function getAdministrationListColumns(): array
    {
        return [
            TextColumn::make('name')->label(__('atrium::fields.standard.name'))->sortable()->searchable(),
            BooleanColumn::make('active')->label(__('atrium::fields.standard.active')),
        ];
    }
}
```

Damit das Modul Seiten auf der Website bekommt, tragen Sie es unter `public_urls` in `config/atrium.php` ein:

```php
'public_urls' => [
    App\Models\Article::class => ['prefix' => 'articles'],
],
```

## Umzug von 1C-Bitrix

```bash
composer require alveby/atrium-bitrix --dev
php artisan atrium:bitrix:migrate
php artisan atrium:bitrix:parity
```

Die Bitrix-Datenbank wird nur gelesen. Tabs, Feldreihenfolge und Listenspalten kommen so heraus, wie die Redakteure sie in Bitrix eingerichtet hatten. `atrium:bitrix:sync` holt Änderungen nach, die auf der alten Website noch gemacht werden, solange sie läuft. Schritt für Schritt: [packages/bitrix/README.md](../../packages/bitrix/README.md) (auf Englisch).

## Dokumentation

- [Installation: eigener Server, Hosting mit ISPmanager oder cPanel, Docker](../installation.md)
- [Öffentliche Demo: Docker, Zurücksetzen jede Stunde, was ein Besucher darf, wo sie läuft](../demo.md)
- [Konfiguration: E-Mail und Anmeldecode, Dateien, API-Tokens, KI-Assistenten über MCP](../configuration.md)
- [KI-Schreibhilfe: kostenlose und bezahlte Anbieter, Beschreibungen, SEO, Alt-Texte, Übersetzungen](../ai.md)
- [SEO: Titel, hreflang, Sitemaps, schema.org, Weiterleitungen, die SEO-Prüfung](../seo.md)
- [Menüs: Kopf- und Fußzeile, ein Linkbaum, Einträge, die ein Modul aufklappen](../menus.md)
- [Formulare: ein Baukasten in Spalten, Senden ohne Neuladen, im Fenster, eigenes Markup und fetch](../forms.md)
- [Website-Chat: eine Schaltfläche auf jeder Seite, Mitarbeiter antworten im Panel, ohne externen Dienst, läuft auf Shared Hosting](../chat.md)
- [Captcha: eine eingebaute Prüfung ohne Schlüssel, Turnstile, reCAPTCHA, hCaptcha, SmartCaptcha, je Website gewählt](../captcha.md)
- [Website-Baukasten: Seiten aus Blöcken, das Datenformat, ein eigener Blocktyp](../site-builder.md)
- [Galerie: Foto- und Videoalben, ein Betrachter auf der Website, ein Block im Seitenbaukasten](../gallery.md)
- [Themes und Website-Vorlagen: Installation mit einem Klick, mit Vorschau und Rückgängig, eigene Themes und Vorlagen](../themes.md)
- [Karten: OpenStreetMap, Yandex oder Google, Punkt und Gebiet im Formular, eine Karte der Einträge auf der Website](../maps.md)
- [Einbettungen: ein Formular oder Block im Text und wie ein Modul einen eigenen Typ registriert](../embeds.md)
- [Gemeinsame Textbausteine: eine Telefonnummer oder ein Banner, einmal geschrieben und in Vorlagen und Texten gezeigt](../blocks.md)
- [Suche: die Ergebnisseite, das Suchfeld im Admin-Bereich, was und wie gesucht wird](../search.md)
- [Eigenes Modul: Felder, Spalten, Tabs, Rechte, Sprachen, Tests, als Paket](../modules.md)
- [Erweiterungen: Entwurf der Plattform — Baukasten ohne Code, Formeln, Plugins, externe Apps, der Plan](../extensions.md)
- [Formeln: geschrieben wie in einer Tabellenkalkulation, Namen auf Englisch und Russisch, Grenzen, Fehler mit Zeile und Spalte](../language.md)
- [Eigene Felder: Felder für jedes Modul im Admin-Bereich anlegen, Filter und Facetten bei 100 000 Einträgen](../custom-fields.md)
- [Import und Export: CSV und Excel für jedes Modul, Spalten, eine Prüfung vor dem Schreiben, Konsole und Zeitplan](../import-export.md)
- [Verlauf der Datensätze: das Änderungsprotokoll aller Module, wer was wann geändert hat, ohne Passwörter](../history.md)
- [Cache: schnelle Seiten mit Dutzenden Eigenschaften, Redis, Seiten-Cache, CDN-Header](../cache.md)
- [Umzug von 1C-Bitrix, Schritt für Schritt](../bitrix.md)
- [Umzug von WordPress: Datenbank verbinden, übertragen, prüfen, die 301-Karte](../wordpress.md)
- [Backups: Datenbanken und Dateien an mehrere Orte, Zeitpläne, Prüfungen, Wiederherstellung](../backup.md)
- [Fehler: PHP-, Warteschlangen- und JavaScript-Fehler in der Datenbank der Website, Benachrichtigungen, Sentry und eigene Treiber](../errors.md)
- [Geschwindigkeit und Erreichbarkeit: Server-Timings, Web Vitals der Besucher, Erreichbarkeitsprüfungen mit Benachrichtigungen](../monitoring.md)
- [Integrationen: Basis der Konnektoren für 1C und Bitrix24, Warteschlange mit Wiederholungen, Austauschprotokoll, Benachrichtigungen an Administratoren](../integrations.md)
- [Benachrichtigungen: Nachrichten an Telegram, Slack und WhatsApp zu Formularen, Ausfällen und fehlgeschlagenen Austauschen, nach Regeln](../notifications.md)
- [Bitrix24: Formularanfragen werden zu Leads oder Deals, das Chat-Widget auf der Website, ein einziger eingefügter Webhook](../bitrix24.md)
- [1C: der Katalog aus 1C:Enterprise über den Standardaustausch CommerceML, ein Austauschbildschirm](../1c.md)
- [CDN: Bilder, verkleinerte Kopien und WebP/AVIF, Cache leeren, Uploads zu S3](../cdn.md)
- [Zwei-Faktor-Anmeldung: Authenticator-Apps, Passkeys, Codes, das Anmeldeprotokoll](../two-factor.md)
- [Anmeldung über soziale Netzwerke: Anbieter, App-Registrierung, Weiterleitungs-URLs](../social-login.md)

## Pakete

| Paket | Was es ist |
|---|---|
| [`alveby/atrium`](../../packages/admin) | Der Admin-Bereich |
| [`alveby/atrium-theme`](../../packages/theme/README.md) | Das öffentliche Theme |
| [`alveby/atrium-bitrix`](../../packages/bitrix/README.md) | Der 1C-Bitrix-Migrator |
| [`alveby/atrium-ai`](../../packages/ai/README.md) | KI-Schreibhilfe im Admin-Bereich |
| [`alveby/atrium-custom-fields`](../../packages/custom-fields/README.md) | Felder für jedes Modul, im Admin-Bereich angelegt, mit Filtern und Facetten |
| [`alveby/atrium-language`](../../packages/language/README.md) | Formeln im Code: gelesen, geprüft und mit Grenzen ausgeführt, nie in PHP verwandelt |
| [`alveby/atrium-seo`](../../packages/seo/README.md) | Meta-Vorlagen, hreflang, Sitemaps, schema.org, Weiterleitungen und eine SEO-Prüfung |
| [`alveby/atrium-docs`](../../packages/docs/README.md) | Dokumentation aus Markdown, mit Versionen und Suche |
| [`alveby/atrium-backup`](../../packages/backup/README.md) | Backups der Datenbanken und Dateien, Wiederherstellung im Admin-Bereich |
| [`alveby/atrium-errors`](../../packages/errors/README.md) | Fehlererfassung in der Datenbank der Website, Benachrichtigungen, Sentry |
| [`alveby/atrium-monitoring`](../../packages/monitoring/README.md) | Geschwindigkeit von Server und Besuchern, Erreichbarkeit und Benachrichtigungen, ohne externe Dienste |
| [`alveby/atrium-integrations`](../../packages/integrations/README.md) | Basis der Konnektoren: Warteschlange mit Wiederholungen, Austauschprotokoll, Benachrichtigung bei Fehlern |
| [`alveby/atrium-notifications`](../../packages/notifications/README.md) | Nachrichten an Telegram, Slack und WhatsApp zu Ereignissen der Website, nach Regeln |
| [`alveby/atrium-bitrix24`](../../packages/bitrix24/README.md) | Formularanfragen als Leads oder Deals in Bitrix24, das Chat-Widget |
| [`alveby/atrium-1c`](../../packages/onec/README.md) | Produkte, Preise und Bestände aus 1C über CommerceML |
| [`alveby/atrium-news`](../../packages/news/README.md) | Neuigkeiten |
| [`alveby/atrium-pages`](../../packages/pages/README.md) | Statische Seiten, mit Import von 1C-Bitrix-Seiten |
| [`alveby/atrium-catalog`](../../packages/catalog/README.md) | Produktkatalog mit verschachtelten Rubriken |
| [`alveby/atrium-brands`](../../packages/brands/README.md) | Marken mit Logos |
| [`alveby/atrium-stores`](../../packages/stores/README.md) | Filialen und Büros auf einer Karte |
| [`alveby/atrium-team`](../../packages/team/README.md) | Personen, Abteilungen und Kontakte |
| [`alveby/atrium-faq`](../../packages/faq/README.md) | Fragen und Antworten |
| [`alveby/atrium-gallery`](../../packages/gallery/README.md) | Foto- und Videoalben |
| [`alveby/atrium-tracker`](../../packages/tracker/README.md) | Aufgaben und Projekte für alle, die im Admin arbeiten |
| [`alveby/atrium-forms`](../../packages/forms/README.md) | Formularbaukasten und Einsendungen |
| [`alveby/atrium-chat`](../../packages/chat/README.md) | Website-Chat: ein Widget auf jeder Seite und der Bildschirm der Mitarbeiter, auf jedem Hosting |
| [`alveby/atrium-captcha`](../../packages/captcha/README.md) | Ein Captcha für die öffentlichen Formulare, je Website gewählt |
| [`alveby/atrium-blocks`](../../packages/blocks/README.md) | Wiederverwendbare Blöcke: eine Telefonnummer oder ein Banner, einmal geschrieben und überall gezeigt |
| [`alveby/atrium-reviews`](../../packages/reviews/README.md) | Bewertungen und Rezensionen mit Moderation |
| [`alveby/atrium-2fa`](../../packages/two-factor/README.md) | Zwei-Faktor- und passwortlose Anmeldung |
| [`alveby/atrium-social-login`](../../packages/social-login/README.md) | Anmeldung mit Google, Microsoft, Apple, GitHub, Telegram und anderen |
| [`alveby/atrium-solutions`](../../packages/solutions/README.md) | Fertige Websites, mit einem Befehl installiert |
| [`alveby/atrium-menus`](../../packages/menus/README.md) | Menüs, im Admin-Bereich gebaut |
| [`alveby/atrium-search`](../../packages/search/README.md) | Suche über alle Module der Website |
| [`alveby/atrium-wordpress`](../../packages/wordpress/README.md) | Der WordPress-Importer: Beiträge, Seiten, eigene Beitragstypen, SEO und Übersetzungen, mit Prüfung und 301-Karte |

Die Pakete liegen auf Packagist, bis zum Tag 0.1 aber nur als Entwicklungsversion; sie muss deshalb ausdrücklich genannt werden:

```bash
composer require alveby/atrium:^0.6
php artisan atrium:install
```

## Voraussetzungen

- PHP 8.3 oder neuer
- Laravel 13
- SQLite, MySQL 8 oder PostgreSQL

## Sprachen

Der Admin-Bereich spricht Englisch, Russisch, Ukrainisch, Belarussisch, Kasachisch, Usbekisch, Deutsch, Französisch, Spanisch, Portugiesisch (Brasilien), Italienisch, Polnisch, Türkisch, Chinesisch (vereinfacht) und Japanisch. Englisch und Russisch wurden von Hand geschrieben; die übrigen Sprachen begannen als maschinelle Übersetzung, und diese README ebenso. Korrekturen von Muttersprachlern gehören zu den besten ersten Beiträgen: siehe [CONTRIBUTING.md](../../CONTRIBUTING.md) (auf Englisch).

## Wie alles begann

Atrium entstand im Dezember 2025 bei [AlveSoft](https://alve.by) als unser eigener Admin-Bereich, um auf der Website eines Kunden, [arkaim.by](https://arkaim.by), 1C-Bitrix abzulösen. Wir wollten einen Admin-Bereich, der Redakteuren so vertraut ist wie Bitrix, aber auf reinem Laravel läuft, und einen Migrator, der die Inhalte ohne Verluste hinüberbringt. Seit dem Sommer 2026 läuft er auf dieser Website im Produktivbetrieb: Die Redakteure pflegen darin täglich die Inhalte, und der Migrator hat den gesamten Katalog, die Seiten und die Formulare übertragen.

Im November 2026 haben wir beschlossen, Atrium allen zu geben. Wir haben alles entfernt, was zu dieser einen Website gehörte, und den Rest unter der MIT-Lizenz veröffentlicht, damit jeder es kostenlos nutzen, verändern und eigene Websites darauf aufbauen kann.

## Wie es weitergeht

Die [Roadmap](../../ROADMAP.md) (auf Englisch): Module, die sich mit einem Befehl installieren lassen, fertige Websites, Importer für WordPress und Drupal, ein Onlineshop, 1C und Bitrix24.

## Mitwirken

[CONTRIBUTING.md](../../CONTRIBUTING.md) erklärt, wie Sie das Projekt einrichten, die Tests ausführen und übersetzen. Sicherheitslücken melden Sie wie in [SECURITY.md](../../SECURITY.md) beschrieben.

## Lizenz

MIT, siehe [LICENSE](../../LICENSE).

Wenn Atrium Ihnen geholfen hat, lassen Sie bitte den Link „Erstellt mit Atrium“ in der Fußzeile Ihrer Website stehen. Das ist eine Bitte, keine Lizenzbedingung: MIT verlangt nur, dass der Urheberrechtsvermerk in Kopien des Codes erhalten bleibt.

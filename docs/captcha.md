# Captcha

[Русский](captcha.ru.md)

The `alveby/atrium-captcha` module guards the public forms of a site: the forms of the [Forms](forms.md) module, the reviews form, and any form of your own. Each site chooses its captcha on the **Captcha** screen of the panel. Out of the box it is a built-in check that needs no keys, no outside service and no JavaScript; Cloudflare Turnstile, Google reCAPTCHA, hCaptcha and Yandex SmartCaptcha are one choice and two keys away.

## Install

```bash
composer require alveby/atrium-captcha
php artisan atrium:module:install alveby/atrium-captcha
```

From then on every form that asks the site's captcha gets the built-in check, until a superadmin chooses another. Without the module the captcha is the one of `ATRIUM_CAPTCHA` in `config/atrium.php` ([Configuration](configuration.md#captcha)); once it is installed, that setting is no longer read.

## Choosing the captcha

A superadmin opens **Captcha** in the menu of the panel, under **Maps**. The screen is per site: choose another site in the header to give it a captcha of its own.

| Choice | What the visitor sees | Keys |
|---|---|---|
| Built-in (the default) | nothing | none |
| A sum in a picture | a sum such as "7 + 4" to work out | none |
| Cloudflare Turnstile | usually nothing, sometimes a box to tick | [dash.cloudflare.com](https://dash.cloudflare.com) → Turnstile → Add widget |
| Google reCAPTCHA v3 | nothing: Google gives each visitor a score | [google.com/recaptcha/admin](https://www.google.com/recaptcha/admin), keys of type v3 |
| Google reCAPTCHA v2 | the "I'm not a robot" box | the same, keys of type v2 "I'm not a robot" |
| hCaptcha | a box to tick, sometimes pictures | [dashboard.hcaptcha.com](https://dashboard.hcaptcha.com) → Sites; the secret key is in the account settings |
| Yandex SmartCaptcha | a box to tick, sometimes a task | [console.yandex.cloud](https://console.yandex.cloud) → SmartCaptcha: the client key and the server key |
| Off | nothing | none |

Every service gives two keys: the site key, which goes into the page, and the secret key, with which the server asks whether an answer is good. Register the addresses of your sites with the service.

**The keys are kept encrypted** in the database, with the application key. Once saved they are never shown again, on the screen or in an answer of the API: an empty field keeps the saved key. Only letters, digits, `-` and `_` are taken, up to 200 characters. They are not written to the log.

**A service without both keys gives way to the built-in check**: choose Turnstile before the keys arrive, and the forms stay protected meanwhile.

## On the forms

**Forms module.** Every form asks the site's captcha. A form has a **Captcha** box, on by default: untick it for a form that must not have one. `'captcha' => false` in `config/atrium-forms.php` keeps the captcha off every form. A form without a captcha keeps its honeypot, its time check and its limit of submissions a minute ([Forms](forms.md#spam-and-limits)).

The form draws the widget itself, under its fields, and checks the answer on the server before the submission is stored. A failed check stores nothing: the visitor sees the error under the captcha, in the language of the page, and the form keeps what was typed. A form sent without reloading the page gets a new captcha after every answer: the widget of a service resets itself, the built-in one is replaced by the fresh one in the answer.

**Reviews.** The reviews form asks the captcha too, unless `captcha` is `false` in `config/atrium-reviews.php`.

**Your own form**, in a theme or a module:

```blade
<form method="post" action="{{ route('order') }}">
    @csrf
    …
    <x-atrium::captcha />
    @error('captcha') <p>{{ $message }}</p> @enderror
    <button>Send</button>
</form>
```

and on the route, the `atrium.captcha` middleware:

```php
Route::post('/order', OrderController::class)->middleware('atrium.captcha')->name('order');
```

A failed check goes back to the form with the error of the `captcha` field (a request that wants JSON gets `422` with the errors). Or check it in your own validation:

```php
use Atrium\Admin\Captcha\CaptchaManager;

$request->validate([...$rules, ...app(CaptchaManager::class)->rules()]);
```

`<x-atrium::captcha />` draws nothing and `rules()` is empty when the site's captcha is off. A form of yours sent with `fetch` asks for a new widget by firing an event on the captcha's box: a service's widget resets itself and cancels the event, so when the event is not cancelled, put the new HTML in:

```js
const box = form.querySelector('.atrium-captcha');

if (box.dispatchEvent(new CustomEvent('atrium-captcha:reset', { cancelable: true }))) {
    box.innerHTML = newCaptchaHtml; // Blade::render('<x-atrium::captcha />') sent by your controller
}
```

## The built-in check

The form gets a hidden field with the time it was drawn, encrypted with the application key, and a text field that people do not see (it is moved off the screen, skipped by the keyboard and hidden from screen readers) and bots fill in. A submission is refused when:

- the hidden field is filled in;
- the time is missing or is not one the site encrypted;
- it comes sooner than `ATRIUM_CAPTCHA_MIN_SECONDS` (3) after the form was drawn: a person takes longer to fill a form in;
- it comes more than 12 hours after: the page was left open, the visitor reloads it and sends again;
- the same drawn form was already accepted once.

It needs no JavaScript and no outside service, so nothing has to be added to the privacy policy. A page that shows it is not kept by the [page cache](cache.md): each drawn form is accepted once.

## When the service does not answer

The services check the visitor's answer on their own servers. When one does not answer in `ATRIUM_CAPTCHA_TIMEOUT` seconds, or answers with an error, the form is refused and the visitor is asked to try again in a minute: a bot must not get in by waiting for an outage. The log gets a warning, without the keys.

`ATRIUM_CAPTCHA_FAIL_OPEN=true` lets such forms through instead, and writes the same warning: for a site that would rather take some spam than lose a request. A "no" from the service is a "no" either way.

## Settings

| Setting | Default | What it does |
|---|---|---|
| `ATRIUM_CAPTCHA_FAIL_OPEN` | `false` | `true`: a form is let through when the service does not answer |
| `ATRIUM_CAPTCHA_TIMEOUT` | `5` | Seconds to wait for the service |
| `ATRIUM_CAPTCHA_MIN_SECONDS` | `3` | The built-in check: a form sent sooner after it was drawn is refused |
| `ATRIUM_CAPTCHA_RECAPTCHA_SCORE` | `0.5` | reCAPTCHA v3: the least score of a person, from 0 (a bot) to 1 |
| `builtin.max_minutes` | `720` | The built-in check: minutes a drawn form may be sent in |

`php artisan vendor:publish --tag=atrium-captcha-config` copies `config/atrium-captcha.php` to change `max_minutes`; the rest work without it.

## Privacy and the page's scripts

With a service chosen, the visitor's browser loads the service's script from its servers (challenges.cloudflare.com, www.google.com, js.hcaptcha.com, smartcaptcha.yandexcloud.net), so mention it in the site's privacy policy. The script is loaded once however many forms the page has. The small script that draws the widget is inline and carries the page's CSP nonce when the site sets one (`Vite::useCspNonce()`); a Content Security Policy must allow the service's addresses.

## A captcha of your own

Another package adds a choice to the screen by registering a provider, in its service provider's `boot()`:

```php
use Atrium\Captcha\Provider;
use Atrium\Captcha\Providers;

app(Providers::class)->register(new Provider(
    name: 'friendly',
    label: 'my-package::captcha.friendly',          // a translation key or the text
    keyed: true,                                     // the screen asks for two keys
    make: fn (string $siteKey, string $secretKey) => new FriendlyCaptcha($siteKey, $secretKey),
    hint: 'my-package::captcha.friendly_keys',       // where to get the keys
));
```

`FriendlyCaptcha` implements `Atrium\Admin\Captcha\CaptchaDriver`: `widget()` gives the HTML put into the form, `verify($request)` says whether the answer is good. Implement `Atrium\Admin\Captcha\ExplainsFailure` too to give the message of a failed check (`failure()`, a translation key). A class of your own can implement `Atrium\Captcha\Contracts\CaptchaProvider` instead of using `Provider`. A provider registered under a name that is taken replaces the one before it.

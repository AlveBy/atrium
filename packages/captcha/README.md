# Atrium captcha

A captcha for the public forms of [Atrium](https://github.com/AlveBy/atrium): the forms of the Forms module, the reviews form and forms of your own. Each site chooses its captcha in the panel.

- A built-in check, on from the start: no keys, no outside service, no JavaScript. A field hidden from people that bots fill in, and the time the form was drawn, encrypted.
- Cloudflare Turnstile, Google reCAPTCHA v3 and v2, hCaptcha, Yandex SmartCaptcha: one choice and two keys on the **Captcha** screen.
- The keys are kept encrypted per site and never shown again; a service without its keys gives way to the built-in check.
- Checked on the server before anything is stored; the error in the language of the page, in 15 languages.
- A service that does not answer refuses the form, or lets it through with `ATRIUM_CAPTCHA_FAIL_OPEN=true`.
- `<x-atrium::captcha />` and the `atrium.captcha` middleware for forms of your own; other packages add captchas of their own.

## Install

```bash
composer require alveby/atrium-captcha
php artisan atrium:module:install alveby/atrium-captcha
```

Then **Captcha** in the menu of the panel, for superadmins. Everything is described in [docs/captcha.md](https://github.com/AlveBy/atrium/blob/main/docs/captcha.md) ([по-русски](https://github.com/AlveBy/atrium/blob/main/docs/captcha.ru.md)).

## License

MIT. This package is split from the [Atrium monorepo](https://github.com/AlveBy/atrium); issues and pull requests go there.

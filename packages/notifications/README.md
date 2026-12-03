# Atrium Notifications

Messages from the [Atrium](https://github.com/AlveBy/atrium) admin to **Telegram**, **Slack** and **WhatsApp** when something happens on the site: a form is sent, a record is changed, an address stops answering, a connector gives up. No outside service in between: the site talks to the messengers' own APIs.

- **Channels**: a Telegram bot and its chats, a Slack webhook or bot, a WhatsApp Cloud API number with an approved template. Tokens are stored encrypted and never shown again. A button sends a test message.
- **Rules**: which events of the catalogue (`php artisan atrium:events`) go to which channels, with your own text if you like: `New lead {fields.email}`. A rule speaks with the rights of the administrator who made it.
- **Sending** after the page has been answered, so shared hosting needs no queue worker; with `ATRIUM_NOTIFICATIONS_QUEUE` set, through the queue with five attempts. Every message is in **Integrations → Exchange log**.

## Install

```bash
composer require alveby/atrium-notifications
php artisan atrium:module:install alveby/atrium-notifications
```

Then **Notifications → Channels** and **Rules** in the admin. Everything else, with another messenger of your own, is in [docs/notifications.md](https://github.com/AlveBy/atrium/blob/main/docs/notifications.md).

## License

MIT

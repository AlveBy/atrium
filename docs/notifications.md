# Notifications to messengers

[English](notifications.md) · [Русский](notifications.ru.md)

> **Status: design.** This page is the plan of `alveby/atrium-notifications` and of how it works with the [site chat](chat.md) and the AI agents for visitors. Each part is marked **built** with its pull request when it lands; until then the page says what will be built, not what works.

Atrium already knows when something happens on a site: a form is sent, a record is created, an uptime check fails, an integration gives up. Each of these is an event in the [event catalogue](modules.md#the-event-catalogue). This package sends the events the owner picks to **Telegram**, **Slack** and **WhatsApp**, on the site's own server, with no outside service between the site and the messenger.

- [What it does](#what-it-does)
- [Three packages and how they fit](#three-packages-and-how-they-fit)
- [Channels](#channels)
- [Rules: which event goes where](#rules-which-event-goes-where)
- [The message](#the-message)
- [Sending](#sending)
- [Replies from a messenger](#replies-from-a-messenger)
- [Data model](#data-model)
- [Secrets](#secrets)
- [Permissions](#permissions)
- [Events it brings to the catalogue](#events-it-brings-to-the-catalogue)
- [What it does not do](#what-it-does-not-do)
- [Stages and pull requests](#stages-and-pull-requests)

## What it does

- The owner adds **channels** in the panel: a Telegram bot and a chat, a Slack channel, WhatsApp numbers.
- The owner adds **rules**: «a form sent on the site → the Sales chat in Telegram», «an uptime incident → Slack #ops and WhatsApp of the admin on duty».
- When such an event happens, a short message goes to every channel of the rule, with a link to the record in the panel.
- Every send is in the [exchange log](integrations.md#the-exchange-log), failures are retried, and a channel that keeps failing tells the administrators by e-mail.
- A **Send a test message** button on a channel shows at once whether the token and the chat are right.

## Three packages and how they fit

| Package | Holds | Needs |
|---|---|---|
| `alveby/atrium-notifications` | Channels, rules, the drivers of Telegram, Slack and WhatsApp, the inbound webhooks of Telegram and Slack | `alveby/atrium-integrations` (retries, the log, alerts) |
| `alveby/atrium-chat` | The site chat: conversations, messages, the widget, the operators' screen, the transports ([chat.md](chat.md)) | Nothing but the core. Uses notifications and AI when they are installed |
| `alveby/atrium-ai` (existing) | The AI agents for visitors, next to the providers, keys and usage log it already has ([chat.md](chat.md#ai-agents-for-visitors)) | Nothing new. Answers in the chat when the chat is installed |

They meet only at hooks named by strings, so each works without the others:

```
 event catalogue ──atrium.event.occurred──► notifications ──► Telegram / Slack / WhatsApp
       ▲                                         │   ▲
       │ chat.message.received,                  │   │ a reply in a thread
       │ chat.handoff.requested                  │   │ (Telegram, Slack webhooks)
       │                                         ▼   │
      chat ◄────────── atrium.notifications.replied ─┘
       │  ▲
       │  │ registry atrium.chat.responders
       ▼  │
      ai: the visitor agent (reads public data, hands over to a person)
```

- The chat **fires events** like any module; notifications send them like any other event. No chat code in notifications.
- A reply written in a Telegram or Slack thread comes back to notifications (it owns the bot) and is fired as `atrium.notifications.replied` with the reference the message was sent with. The chat hears replies whose reference is a conversation of its own.
- The AI package registers its agent in the chat's registry of responders. The chat asks the responder; the agent never writes to the database itself, it returns text or «hand over to a person».

## Channels

A channel is one place messages go to. **Modules → Notifications → Channels**, per site (a channel may also be for all sites).

| Driver | What the owner fills in | How it sends |
|---|---|---|
| Telegram | Bot token (from @BotFather), chat id (`-1001234567890`, `@channel` or a person's id) | `sendMessage` of the Bot API, HTML parse mode, the text escaped |
| Slack | Either an **incoming webhook** address (send only), or a **bot token** with the channel id and the **signing secret** (needed for replies in threads) | `POST` to the webhook, or `chat.postMessage`; mrkdwn, `&`, `<`, `>` escaped |
| WhatsApp | WhatsApp Cloud API: phone number id, access token, the recipients' numbers, the name and language of an approved message template | `POST /{phone-number-id}/messages`, a template message with the text as its parameter |

WhatsApp lets a business start a conversation only with an approved template, so the owner creates one template once in Meta's manager (a body like `{{1}}`) and names it here. Free text is allowed only within 24 hours of the recipient's last message; the channel says so in its hint, and the design does not rely on it.

The drivers are a registry, `atrium.notifications.drivers`, so another messenger (Viber, VK, Mattermost, Matrix, e-mail) is a class of a package, not a change of this one:

```php
Hook::register('atrium.notifications.drivers', 'mattermost', Mattermost::class);
```

A driver says which fields it needs (the panel's own field classes, as module settings do), which of them are secrets, how it sends a `Message`, and whether it takes replies.

The monitoring and error-log modules keep their own Telegram alerts as they are today, so nobody's alerts stop on an upgrade. Their docs will suggest a rule instead, which also reaches Slack and WhatsApp and keeps the token encrypted (their own settings keep it in plain text today, a fix of its own).

## Rules: which event goes where

**Modules → Notifications → Rules**. A rule has:

- **events**: one or more keys of the catalogue, picked from the list `atrium:events` prints, by label (`Form sent on the site`, `Record created in News`, `Uptime incident opened`);
- **channels**: one or more;
- **a template**, optional: the text with placeholders of the event's data (`New request from {fields.name}, {fields.phone}`); empty means the default text (below);
- **active**, and the site it works on.

A condition on the event's data (`form = "callback"`, `total > 1000`) comes after the first release of the package, in the [formula language](language.md) the rest of Atrium uses, not in a new one: it needs a typed schema of each event's data, which the catalogue does not describe yet.

The list of events offered is the catalogue, so a module that declares its events (the shop's `shop.order.created`, the chat's events, a builder entity's `deals.created`) can be sent without a line of code in this package.

## The message

A `Message` is plain data that every driver turns into its own format:

- the **title**: the event's label in the site's main language («Form sent on the site»);
- the **lines**: the template, or by default the event's data as «name: value» lines, nested data flattened (`fields.phone`), long values cut at 500 characters, at most 30 lines;
- the **link**: the record in the panel, when the subject is a module record and the panel's address is known;
- the **reference**: an opaque string the sender may set (`chat:conversation:42`) so that a reply can be matched back.

Messages never carry a model, a password or a token: only the event's payload, which the catalogue already requires to be free of secrets.

## Sending

- A listener of `atrium.event.occurred` finds the active rules of the event's site and key (cached until a rule changes) and for every channel dispatches a `SendNotification` job, after the transaction commits.
- `SendNotification` is an `IntegrationJob` of `alveby/atrium-integrations`: five attempts with growing pauses, a line in the exchange log for each, the secrets masked there, and an e-mail to the administrators when it gives up. The integration's name in the log is the driver (`telegram`, `slack`, `whatsapp`).
- **No worker needed.** Atrium promises a site that runs on shared hosting with no daemon. By default the job runs in the same PHP process after the answer has gone to the browser (as the AI module does), so the visitor never waits for Telegram; it then has one attempt, and a failure is logged and alerted. With `ATRIUM_NOTIFICATIONS_QUEUE=database` (or redis) and a worker or cron running `queue:work`, the five attempts apply.
- A messenger's own limits are respected: Telegram's 429 answer carries `retry_after`, which becomes the pause of the next attempt; Slack's `Retry-After` the same.
- One event never sends the same message twice to one channel: the job's key is the occurrence id and the channel id.

## Replies from a messenger

Only for drivers that take replies: Telegram and Slack (bot token mode). This is what lets operators answer the site chat from their phone.

- **Telegram.** The channel's **Connect replies** button calls `setWebhook` with the site's address `POST /atrium/notifications/telegram/{channel}` and a random `secret_token`; Telegram sends it back in `X-Telegram-Bot-Api-Secret-Token`, and a request without it is refused. A reply is a message that answers (`reply_to_message`) a message the bot sent.
- **Slack.** The Events API sends to `POST /atrium/notifications/slack/{channel}`; every request is checked against the signing secret and a timestamp no older than five minutes. A reply is a message in the thread (`thread_ts`) of a message the bot posted.
- What the bot sends with a reference is remembered (`notification_threads`: channel, the messenger's message id, the reference) for 30 days. A reply to anything else is ignored.
- **Who may reply.** Only people linked to an administrator of the panel. In **Profile → Messengers** an administrator gets a one-time code and sends `/link CODE` to the bot (Telegram) or links their Slack user. A reply from someone not linked is answered by the bot with «link your account in the panel first» and goes nowhere. The panel's permissions then apply to the linked administrator, so the chat takes a reply only from someone who may answer chats.
- A reply that passes all this fires `atrium.notifications.replied` with a `Reply`: the reference, the text, the administrator, the driver. Notifications itself does nothing else with it.

Both webhooks are plain HTTPS requests to the site, so they work on shared hosting too.

## Data model

| Table | Columns |
|---|---|
| `notification_channels` | `id`, `site_id` (null: every site), `name`, `driver`, `settings` (JSON, secrets encrypted inside it), `webhook_secret` (encrypted), `active`, `last_error_at`, timestamps |
| `notification_rules` | `id`, `site_id`, `name`, `events` (JSON list of keys), `template` (text, nullable), `active`, timestamps |
| `notification_rule_channel` | `notification_rule_id`, `notification_channel_id` |
| `notification_threads` | `id`, `notification_channel_id`, `external_id`, `reference`, `created_at`; pruned after 30 days |
| `notification_identities` | `id`, `admin_user_id`, `driver`, `external_id` (the Telegram or Slack user), `created_at`; unique per driver and external id |

Channels and rules are ordinary modules of the panel (`Administrable`), so they get the list, the form, permissions, history, the API and MCP, per site, without screens of their own.

## Secrets

- Bot tokens, webhook addresses, access tokens and signing secrets are kept **encrypted** with the application key, in the channel's `settings`; the form never sends them back (an empty field keeps what is saved, a mask is shown), the same as [module settings](modules.md#module-settings).
- They are hidden from the API's and MCP's answers and from the record history.
- They are named as secrets of the job, so the exchange log replaces them by `***` in every error a messenger returns (Telegram puts the token in the URL).
- A token is never written to the application log. Tests use `Http::fake()` only; no real token is ever needed to run them.

## Permissions

- `notifications.view`, `create`, `update`, `delete` on channels and rules, as for any module; superadmins have them.
- A rule sends an event only if the person who saved it may view the event's module (the subject's module): an editor of news cannot route the CRM's deals to their own chat. Checked when the rule is saved and again when it sends, against the rule's author.
- `notifications.reply`: may link a messenger account. The chat adds its own check (may answer chats) on top.

## Events it brings to the catalogue

The package also declares the events that exist as hooks today but are not yet in the catalogue, in their own packages, so they can be routed:

| Key | Hook | Package |
|---|---|---|
| `monitoring.incident.opened` | `atrium.monitoring.incident.opened` | monitoring |
| `monitoring.incident.resolved` | `atrium.monitoring.incident.resolved` | monitoring |
| `integrations.exchange.failed` | `atrium.integrations.failed` | integrations |

`forms.submitted` and every module's `{module}.created`, `updated`, `deleted` are there already. The shop's `shop.order.created` comes with the shop.

## What it does not do

- No notifications inside the panel (a bell): that is the rules of the builder ([extensions.md](extensions.md#rules-when--if--do)), which will use these channels as one of their «notify» steps.
- No messages to visitors or customers: this is for the site's staff. Messages to customers need consent and unsubscribe handling, and are a separate design.
- No WhatsApp replies: the Cloud API's inbound webhook needs a verified business app; it may come later as a driver feature.
- No outgoing webhooks to any address: that is PR 9 of the platform, signed and through the same integrations queue.

## Stages and pull requests

| # | Pull request | Useful at once because |
|---|---|---|
| 1 | This design, with [chat.md](chat.md) | Everyone builds against one plan |
| 2 | `alveby/atrium-notifications`: channels, rules, Telegram, Slack and WhatsApp drivers, sending through integrations, the test button, the monitoring and integrations events in the catalogue | Form submissions and incidents reach the team's messenger |
| 3 | `alveby/atrium-chat` with replies from Telegram and Slack ([chat.md](chat.md#stages-and-pull-requests)) | Visitors talk to the team from the site |
| 4 | The AI agent for visitors in `alveby/atrium-ai` | The site answers at night and hands over to a person in the morning |

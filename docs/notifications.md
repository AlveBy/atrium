# Notifications to messengers

[English](notifications.md) · [Русский](notifications.ru.md)

> **Status: channels, rules, the three drivers, sending and replies from Telegram and Slack are built.** This page is `alveby/atrium-notifications` and how it works with the [site chat](chat.md) and the AI agents for visitors. Each part is marked **built** or **plan**; a plan says what will be built, not what works.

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

**Built.** A channel is one place messages go to. **Modules → Notifications → Channels**, each site has its own.

| Driver | What the owner fills in | How it sends |
|---|---|---|
| Telegram | **Token**: the bot token from @BotFather. **Recipients**: chat ids (`-1001234567890`, `@channel` or a person's id), one per line | `sendMessage` of the Bot API, HTML parse mode, the text escaped, cut at 3800 characters |
| Slack | **Token**: either an **incoming webhook** address (recipients left empty), or a **bot token** (`xoxb-…`) with the channel ids as recipients | `POST` to the webhook, or `chat.postMessage` per channel; mrkdwn, `&`, `<`, `>` escaped; an answer without `ok` is a failure |
| WhatsApp | **Token**: the access token of the Cloud API. **Sender**: the phone number id. **Recipients**: phone numbers. **Template**: an approved template as `name` or `name:language` (`alert:ru`; `en_US` when no language is given) | `POST /v21.0/{phone-number-id}/messages`, a template message per number with the text as its one parameter, cut at 1000 characters |

The form checks what it can without calling the messenger: the shape of a Telegram token, a webhook address or a bot token for Slack, digits for WhatsApp's sender and numbers, the template's name. A channel that is switched off sends nothing.

WhatsApp lets a business start a conversation only with an approved template, so the owner creates one template once in Meta's manager (a body like `{{1}}`) and names it here. Free text is allowed only within 24 hours of the recipient's last message; the channel says so in its hint, and the design does not rely on it.

The drivers are a registry, `atrium.notifications.drivers`, so another messenger (Viber, VK, Mattermost, Matrix, e-mail) is a class of a package, not a change of this one:

```php
Hook::register('atrium.notifications.drivers', 'mattermost', Mattermost::class);
```

A driver (`Atrium\Notifications\Drivers\Driver`) has a label, checks the channel's fields (`check()` returns the errors by column), and sends a `Message`, returning a line for the exchange log. The fields are the same for every driver: token, recipients, sender, template; each driver uses the ones it needs.

The monitoring and error-log modules keep their own Telegram alerts as they are today, so nobody's alerts stop on an upgrade. Their docs will suggest a rule instead, which also reaches Slack and WhatsApp and keeps the token encrypted (their own settings keep it in plain text today, a fix of its own).

## Rules: which event goes where

**Built.** **Modules → Notifications → Rules**. A rule has:

- **events**: one or more keys of the catalogue, picked from the list `atrium:events` prints, by label (`Form sent on the site`, `Record created in News`, `Uptime incident opened`);
- **channels**: one or more;
- **a template**, optional: the text with placeholders of the event's data (`New request from {fields.name}, {fields.phone}`); empty means the default text (below);
- **active**, and the site it works on (the site picked in the panel's header when it is saved). Only channels of that site may be picked.

An event of a site goes to the rules of that site; an event with no site (an integration of the whole installation) goes to the rules of every site.

A condition on the event's data (`form = "callback"`, `total > 1000`) comes after the first release of the package, in the [formula language](language.md) the rest of Atrium uses, not in a new one: it needs a typed schema of each event's data, which the catalogue does not describe yet.

The list of events offered is the catalogue, so a module that declares its events (the shop's `shop.order.created`, the chat's events, a builder entity's `deals.created`) can be sent without a line of code in this package.

## The message

**Built.** A `Message` is plain data that every driver turns into its own format:

- the **title**: the event's label in the site's main language («Form sent on the site»);
- the **lines**: the template, or by default the event's data as «name: value» lines, nested data flattened (`fields.phone`), long values cut at 500 characters, at most 30 lines;
- the **link**: the record's form in the panel, when the subject is a record of a module whose screens are registered;
- the **reference**: an opaque string a module gives its events with the `atrium.notifications.reference` filter (the chat gives `chat:{uuid}` to its conversations' events), so that a reply can be matched back.

In a template, `{path}` takes a value of the event's data by its dotted path (`{fields.name}`), and `{event}` the event's key; a line left empty after filling is dropped. The limits are `atrium-notifications.value_length` and `atrium-notifications.lines` in the config.

Messages never carry a model, a password or a token: only the event's payload, which the catalogue already requires to be free of secrets.

## Sending

**Built.**

- A listener of `atrium.event.occurred` finds the active rules of the event's site whose events include its key and whose author may see it (below), and for every active channel of those rules dispatches a `SendNotification` job. A record's events of the panel fire after its transaction commits, so a message never tells of a save that was rolled back.
- `SendNotification` is an `IntegrationJob` of `alveby/atrium-integrations`: five attempts with growing pauses, a line in the exchange log for each, the secrets masked there, and an e-mail to the administrators when it gives up. In the log the integration is `notifications`, the action is the driver (`telegram`, `slack`, `whatsapp`), and the subject names the channel and the event.
- A failure of the job is itself the event `integrations.exchange.failed`; the router never sends a failure of `notifications` on, so a broken channel cannot loop.
- **No worker needed.** Atrium promises a site that runs on shared hosting with no daemon. By default the job runs in the same PHP process after the answer has gone to the browser (as the AI module does), so the visitor never waits for Telegram; it then has one attempt, and a failure is logged and alerted. With `ATRIUM_NOTIFICATIONS_QUEUE=database` (or redis) and a worker or cron running `queue:work`, the five attempts apply.
- A messenger's 429 answer is a failed attempt like any other: the next one waits the integrations' growing pause. Following Telegram's `retry_after` exactly is a plan.
- One event never sends twice to one channel: when several rules of the event share a channel, it gets one message, with the text of the first rule (by id).
- Without a worker, the send runs with errors kept out of the application log (the exchange log has them, masked), so a messenger's error that quotes the token never reaches `laravel.log`.

## Replies from a messenger

**Built.** Only for drivers that take replies (`Replies`): Telegram and Slack (bot token mode). This is what lets operators answer the site chat from their phone.

- **Telegram.** The channel's **Connect replies** button calls `setWebhook` with the site's address `POST /atrium/notifications/telegram/{channel}` and a random 64-character `secret_token`, kept encrypted in the channel; Telegram sends it back in `X-Telegram-Bot-Api-Secret-Token`, and a request without it is refused. A reply is a message that answers (`reply_to_message`) a message the bot sent. The site must be reachable over HTTPS: Telegram refuses any other webhook, and the button shows its answer.
- **Slack.** The owner enters the app's **Signing Secret** in the channel; **Connect replies** then gives the address to enter as the Request URL of the app's Event Subscriptions (`POST /atrium/notifications/slack/{channel}`, events `message.channels`, `message.groups`, `message.im`). Every request is checked against the signing secret and a timestamp no more than five minutes off; Slack's retries, the bot's own messages and edits are taken and ignored. A reply is a message in the thread (`thread_ts`) of a message the bot posted.
- What the bot sends with a reference is remembered (`notification_threads`: channel, the messenger's message id, the reference) for 30 days. A reply to anything else is ignored.
- **Who may reply.** Only people linked to an active administrator of the panel. On **Notifications → My messengers** an administrator gets a one-time code (eight characters, ten minutes, once) and sends `/link CODE` to the bot in Telegram or to the app in Slack; the bot says to whom the account is now linked. The same page lists the administrator's own linked accounts and unlinks them. A reply from someone not linked is answered by the bot with «link your account first» and goes nowhere. The request makes the channel's site the current one, so the linked administrator's roles of that site apply, and the chat takes a reply only from someone who may answer chats.
- A reply that passes all this fires `atrium.notifications.replied` with a `Reply`: the channel, the thread, the reference, the text, the administrator. Notifications itself does nothing else with it; `Reply::answer()` lets the module that takes it answer in the thread (the chat says so when a conversation is closed or the administrator may not answer it).

Both webhooks are plain HTTPS requests to the site, so they work on shared hosting too.

## Data model

| Table | Columns |
|---|---|
| `notification_channels` | `id`, `site_id`, `name`, `driver`, `token` (encrypted), `reply_secret` (encrypted: Slack's signing secret or Telegram's webhook secret), `recipient`, `sender`, `template`, `active`, timestamps |
| `notification_rules` | `id`, `site_id`, `name`, `events` (JSON list of keys), `template` (text, nullable), `active`, `created_by` (the author, null when the administrator is deleted), timestamps |
| `notification_rule_channel` | `notification_rule_id`, `notification_channel_id` |
| `notification_threads` | `id`, `notification_channel_id`, `external_id`, `reference`, `created_at`; pruned after 30 days |
| `notification_identities` | `id`, `admin_user_id`, `driver`, `external_id` (the Telegram or Slack user), `created_at`; unique per driver and external id |

Channels and rules are ordinary modules of the panel (`Administrable`), so they get the list, the form, permissions, history, the API and MCP, per site, without screens of their own.

## Secrets

- Bot tokens, webhook addresses and access tokens are kept **encrypted** with the application key, in the channel's `token`; the form never sends them back (an empty field keeps what is saved), the same as [module settings](modules.md#module-settings).
- They are hidden from the record's answers in the panel, the API and MCP.
- The **Send a test message** button sends at once, even when the channel is switched off, and shows the messenger's error with the token replaced by `***`.
- They are named as secrets of the job, so the exchange log replaces them by `***` in every error a messenger returns (Telegram puts the token in the URL).
- A token is never written to the application log. Tests use `Http::fake()` only; no real token is ever needed to run them.

## Permissions

- `notifications.view`, `create`, `update`, `delete` on channels and rules, as for any module; superadmins have them.
- A rule sends an event only if the person who saved it may view the event's module (the subject's module): an editor of news cannot route the CRM's deals to their own chat. Checked when it sends, against the rule's author (who created it; editing it later does not change the author), so a rule stops the day its author loses the right or is switched off or deleted. An event of no module goes only by rules of a superadmin.
- `notifications.reply`: may link a messenger account (**My messengers**). The chat adds its own check (may answer chats) on top.

## Events it brings to the catalogue

**Built.** The package also declares the events that exist as hooks today but are not yet in the catalogue, in their own packages, so they can be routed:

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
| 2 | **Built.** `alveby/atrium-notifications`: channels, rules, Telegram, Slack and WhatsApp drivers, sending through integrations, the test button, the monitoring and integrations events in the catalogue | Form submissions and incidents reach the team's messenger |
| 3 | **Built.** `alveby/atrium-chat`, then replies from Telegram and Slack ([chat.md](chat.md#stages-and-pull-requests)) | Visitors talk to the team from the site |
| 4 | The AI agent for visitors in `alveby/atrium-ai` | The site answers at night and hands over to a person in the morning |

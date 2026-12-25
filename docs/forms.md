# Forms

[English](forms.md) · [Русский](forms.ru.md)

The forms module (`alveby/atrium-forms`) lets editors build forms in the admin and keeps what visitors send: a contact form, a call-back request, a booking. Each submission is stored and mailed to the addresses set on the form, and can be [added to a module](#writing-into-a-module) as a record of your own: a request, an application, a review. One list of a form can [depend on another](#lists-that-depend-on-one-another). Spam is stopped without an outside service.

## Install

```bash
composer require alveby/atrium-forms
php artisan atrium:module:install alveby/atrium-forms
```

## Building a form

**Forms** has one record per form: its name, its code (what a page asks for), the addresses submissions go to, the button text and the message after sending (both per content language), and the fields.

The fields are built on the same page. Pick a type to add one (text, e-mail, phone, number, date, long text, list, radio buttons, checkbox), drag it into place or move it with the arrows, and open it to set the label, the code, whether it is required, the options of a list, the text in an empty field, a hint, the least and the most, and its width: from the whole row down to 1 of 12 columns. Fields that fit side by side share a row where the form has room for it. Where the place of the form is 30rem (480 pixels) wide or narrower, such as a third of a page, a side column or a phone, every field takes the whole row, and in a skin the button does too; the preview beside the builder shows both.

**Submissions** lists what was sent, with the form, the page, the language, the IP address and the browser.

## Writing into a module

A form can add what visitors send to the table of any module of the panel: a "Requests" module of your own, or Reviews. Under **Also write into a module** pick the module, then say which form field fills which field of the module. The submission itself is stored and mailed either way.

Offered are the content modules in which records can be created, without Sites and Forms. For each, the fields of its create form are listed, [custom fields](custom-fields.md) included:

| Module field | Form fields that can fill it |
|---|---|
| Text, long text | text, e-mail, phone, number, date, long text, list, radio buttons |
| Number | number, list, radio buttons |
| Date, date and time | date |
| Checkbox | checkbox |
| Choice from a list, several choices | list, radio buttons |
| A record of another module (one, several or in a tree) | list, radio buttons |

Never offered, because a visitor must not decide them: publication (active, its period, publish and unpublish dates), the order, the site, SEO fields, read-only fields, passwords and anything named like a secret. Pictures, files and formatted text cannot be filled from a form, nor a relation to something that is not a module.

- **A field the module requires** (and that has no default) must be filled from a form field that is required. Saving the form says which one is missing.
- **A list that fills a list of the module** must offer the same values: type them, or choose *The module field this list fills* under **Options come from**. A list that fills a relation offers the records of that module ([below](#lists-that-depend-on-one-another)). A record chosen for a text field is written by its name.
- **What the form does not fill** gets the field's default. An empty address (slug) is made from the name, with six random characters at the end.
- **Records from the site arrive unpublished**: nothing a visitor sends appears on a page until someone publishes it.
- **The same checks as in the admin.** The record is saved as the module's own form saves it: its validation, custom fields, history, hooks and the `{module}.created` event. A value the module refuses (a number too large, a unique value already taken, a [hook](modules.md) that refuses that field) comes back to the visitor under the form field that sent it, and nothing is kept. A module whose model has `getCreateValidationRules()` is checked by those rules.
- **When the visitor cannot put it right** (the module was removed, a field the form does not fill is refused, a hook declined the record as a whole, the database failed), the visitor is told the message was sent, the submission is stored and mailed, and its **Record** says why there is no record. The reason is reported to the log.

**Record** on a submission otherwise names what was made, for example "Requests #12". Choosing a module for a form needs the permission to create records in it.

To make a module of your own fit, give it the fields a visitor fills and keep them plain: see [Writing modules](modules.md). A custom field added to the module is offered like any other.

## On a page

```blade
<x-atrium-forms::form code="contact" />
```

draws the form in the page's language, or nothing when there is no such form or it is off. The form posts to `/forms/{code}` and comes back to the page with the message or the errors.

Two attributes change how it works:

| Attribute | What it does |
|---|---|
| `ajax` | Sent without reloading the page: the errors appear under their fields, the message after sending is read out to screen readers, a double click sends once. |
| `modal` | A button that opens the form in a window. `trigger` is the button's text, `title` the window's heading; both are the form's name by default. The focus stays inside the window; Escape and the close button shut it and give the focus back to the button. Without JavaScript the button is a link to the form's own page, `/forms/{code}`, kept out of search engines. |

```blade
<x-atrium-forms::form code="contact" ajax />
<x-atrium-forms::form code="contact" modal trigger="Write to us" title="Ask a question" />
```

The same in one line:

```blade
@atriumForm('contact')
@atriumForm('contact', ['modal' => true, 'trigger' => 'Write to us', 'class' => 'wide'])
```

`ajax`, `modal`, `trigger` and `title` are options; everything else goes to the `<form>` tag as attributes.

Both bring the module's script, `/forms/script.js`: no dependencies, 12 KB (under 4 KB compressed), cached for a year by its version, added once however many forms a page has. A form with a [dependent list](#lists-that-depend-on-one-another) brings it without either attribute.

## Lists that depend on one another

A list or radio buttons can offer what goes with a choice above: the cities of the chosen country, the products of the chosen brand. Open the field in the builder and set **Depends on the list** (only a list above it can be chosen) and **Options come from**:

- **Typed below**: one option per line, in each language. In a dependent list each group of options stands under a heading in square brackets that names an option of the list above, by the name shown there:

  ```text
  [Germany]
  Berlin
  Bonn
  [France]
  Paris
  ```

- **The module field this list fills**: the options of that field, for a form that [writes into a module](#writing-into-a-module). Such a list stands on its own.
- **Records: …** : the records of a module. In a dependent list also choose the **field of the records that matches the list above**: a relation to the module the list above offers, or a list, text or number field whose value is the chosen option or its name. A custom field works too.

What visitors see of a module's records: those of the current site, active and inside their active period where the module has these, in the module's order, at most 1,000. A translated name must exist in the page's language, otherwise the record is left out. A record is named by its translatable `name`, else by `getAdminTitle()`; a module with neither `name` nor `title` shows numbers (`#12`), so give its model a `getAdminTitle()`. The names are public, so offering the records of a module needs the permission to view it.

On the page a dependent list is empty until the choice above is made and says "First choose: …"; changing the choice above clears what no longer goes with it. A required dependent list with nothing to offer under the choice made is not required. The server checks the same: an option that does not go with the choice above is refused.

**Without JavaScript** all the options are shown, grouped under the options above, and the server's check applies. Each group is labelled for screen readers.

## Your own markup

The form's page in the admin, at the bottom, has the snippets below already filled in with that form's code and fields, in the site's default language. These are for a `contact` form with a name and an e-mail.

Markup for a Blade template of the site, the look left to you:

```blade
<form id="form-contact" method="post" action="{{ route('atrium.forms.submit', 'contact') }}">
    @csrf
    <input type="hidden" name="_t" value="{{ \Atrium\Forms\Support\SpamGuard::token() }}">
    <div hidden><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
    <p role="status" data-atrium-sent></p>
    <p role="alert" data-atrium-alert></p>

    <div data-field="name">
        <label for="form-contact-name">Your name</label>
        <input type="text" id="form-contact-name" name="fields[name]" required>
    </div>

    <div data-field="email">
        <label for="form-contact-email">E-mail</label>
        <input type="email" id="form-contact-email" name="fields[email]" required>
    </div>

    <button type="submit">Send</button>
</form>
```

The hidden fields carry the CSRF token, the time the form was drawn (a form sent sooner than `min_seconds` after it is refused) and the trap field bots fill in. Keep them; the site's captcha, when one is on, adds `<x-atrium::captcha data-error-for="captcha" />` before the button.

To send it without reloading the page, add `data-atrium-form` to the `<form>` and put the script on the page once:

```blade
<script src="{{ route('atrium.forms.script', ['v' => \Atrium\Forms\Http\Controllers\ScriptController::version()]) }}" defer></script>
```

The script puts each error under the field whose `data-field` it names, the captcha's under `data-error-for="captcha"`, the message after sending in `[data-atrium-sent]` and other errors in `[data-atrium-alert]`.

### Dependent lists in your own markup

A list that depends on another, or offers records, is not copied into the markup: the snippet asks for its options each time the page is drawn.

```blade
<div data-field="city" data-atrium-depends="country" data-atrium-required>
    <label for="form-contact-city">City</label>
    <select id="form-contact-city" name="fields[city]" data-atrium-first="— First choose: Country —">
        <option value="">— Choose —</option>
        @foreach (\Atrium\Forms\Choices\Choices::options('contact', 'city') as $choice)
            <option value="{{ $choice->value }}" data-atrium-parent="{{ $choice->parent }}">{{ $choice->label }}</option>
        @endforeach
    </select>
</div>
```

Put the script on the page even if the form is sent the usual way: it does the narrowing.

| Attribute | On | What it says |
|---|---|---|
| `data-atrium-depends` | the field's box (`data-field`) | the code of the list above |
| `data-atrium-required` | the same box | require the field once there is something to choose; do not put `required` on the control itself |
| `data-atrium-parent` | each `<option>`; for radio buttons an element around the buttons that go with one value | the value above it goes with |
| `data-atrium-first` | the `<select>`, or a hidden element among the radio buttons | what to say before the choice above is made |

## Sending it from your own script

The same markup, without `data-atrium-form`, sent with `fetch`:

```js
const form = document.getElementById('form-contact');

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const body = new FormData(form);
    const xsrf = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);

    // A page kept in a cache has an old token: the cookie has the fresh one.
    if (xsrf) {
        body.delete('_token');
    }

    const response = await fetch(form.action, {
        method: 'POST',
        headers: { Accept: 'application/json', ...(xsrf && { 'X-XSRF-TOKEN': decodeURIComponent(xsrf[1]) }) },
        body,
    });
    const data = await response.json();
    const errors = Object.values(data.errors ?? {}).flat();

    form.querySelector('[data-atrium-sent]').textContent = response.ok ? data.message : '';
    form.querySelector('[data-atrium-alert]').textContent = response.ok ? '' : errors.join(' ') || data.message;

    if (response.ok) {
        form.reset();
    }
});
```

With a captcha on, every answer uses it up and brings a new one; the snippet on the form's page then adds

```js
const captcha = form.querySelector('.atrium-captcha');

if (captcha.dispatchEvent(new CustomEvent('atrium-captcha:reset', { cancelable: true }))) {
    captcha.innerHTML = data.captcha;
}
```

The widget of a captcha service ([Captcha](captcha.md)) resets itself on that event and cancels it; the others are replaced by the new one.

## The answers

A request with `Accept: application/json` gets JSON:

```text
200 OK
{
    "message": "Thank you! Your message has been sent."
}

422 Unprocessable Content
{
    "message": "The your name field is required.",
    "errors": {
        "fields.name": [
            "The your name field is required."
        ]
    }
}

429 Too Many Requests
{
    "message": "Too many attempts. Please try again in a minute."
}
```

- `errors` is keyed by `fields.{code}` for a field, `captcha` for the captcha and `form` for the form as a whole ("sent too quickly").
- `message` of a 422 is the first error.
- With a captcha on, `200` and `422` also carry `"captcha"`: the HTML of a new one, to put in place of the used one.
- A filled-in trap field gets the same `200` as a real submission, and nothing is stored.

## The form editor

A form opens in its own editor: on the form's page, **Open the form editor** (the bar above the fields). The editor shows the form as visitors see it, in the site's theme, as wide as it is on the site (a phone's width on a phone) and without the site's header and footer, and the words are written where they stand.

- Click a field, the button or the message after sending to select it; its name is written inside its frame, not only marked by a colour. The panel on the right holds the settings of what is selected and nothing else: for a field, every setting the fields list has (code, type, required, width, placeholder, options, the least and the most, and the rest) with the buttons to move it up or down and to delete it; for the button, its text; for the message, its text. With nothing selected the panel says what to press. **Add a field** in the panel is a menu of the field types: the new field is selected at once.
- Click a selected label, hint, button or the message after sending to write in it. What is typed is in the form at once; **Enter** or **Esc** ends the writing. A hint that is empty shows "Add a hint" while its field is selected. The text in an empty field (the placeholder) is written on the field itself in the same way: a click on a selected text or long-text field starts it, an empty one shows "Add a placeholder" while its field is selected, and what is typed is kept as the placeholder, never as the field's value. A date, a checkbox, a radio list and a dropdown have no such text.
- The choices of a dropdown or a radio list are edited on the form: the selected field lists them, each to be written where it stands, with **↑** and **↓** to move it and **✕** to remove it, and **+ Add a choice** under them. While writing in a choice, **Enter** adds one after it, **Backspace** in an empty one removes it, **Alt+↑** and **Alt+↓** move it; a choice left empty is not kept. A list that depends on another has them under the answer they are offered for (**When “Topic” is “Sales”**), and adding the first choice of an answer writes its heading; a choice moves among those of its answer only. Lines that no answer offers are listed under a warning that visitors do not see them. Choices taken from a module are not edited here: the field says where to change them.
- The texts are per content language: the switcher above the form chooses which language is written.
- Everything is kept as a draft by itself, with **Undo** and **Redo**, **Discard changes** and the versions, as in the page editor; **Publish** saves it with the form's own checks. Nothing changes on the site before that.
- **Form** and **Fields** switch between the form and the plain list of fields, the second view of the same draft: the list has every row, the add buttons and the texts of the button and the message.
- When the form stands on pages (a **Form** block, or an embed in a text), the editor says so above the form, with links, before the first change: it is changed on all of them at once.
- The layout is done on the form. The **+** at the top right of each field, and under the last one, says where the next field goes: a small menu of the field types opens right at it (on a phone, a sheet from the bottom), with the focus in it; **↑** and **↓** walk it, **Esc** or a click outside closes it and the focus goes back to the **+**. The name of the selected field (**✥ Selected: Field 2: Phone**) is also its handle, one chip on the frame's top edge, named "Drag to move" for a screen reader and as a tooltip, as big as a finger on a touch screen; it covers no text and selecting a field moves no other field: drag it to another place of the form, a bar marked "Drop here" shows where it lands and **Esc** cancels. A selected field also has a grip on its right edge: drag it to make the field narrower or wider by whole columns of the form's 12, and it says "N of 12 columns" while it moves. On a phone, and where the form stands in a narrow place, every field takes the whole row, so there is no grip there; the fields are moved and added the same way, and the width is set in the panel.
- On a phone, the editor has the bar of the page editor at the bottom: **Add** and **Settings**. A tap on a field opens its settings in a sheet over the lower part of the screen while the form is kept above it, so the field tapped stays in sight however long the form is; the sheet closes with its button or **Esc**, and the tab of the bar has the focus again. **Add** opens the types in a sheet, after the selected field.
- **Desktop** and **Phone** above the form switch the screen it is shown on (from a tablet's width up; a phone is a phone's width already). The phone screen is 375 pixels wide: every field takes the whole row there and no field has a grip, and a line says so; fields are moved and added the same way, and widths are set on the desktop screen or in the panel. **Alt+←** and **Alt+→** do nothing there, because the width is the desktop's and hidden on that screen, and the line above the form says so. The screen chosen is the one the editor opens on next time.
- On a page of the site builder, the **Form** block has **Edit the form** above the canvas, which opens this editor over the page, with the heading **Form editor: <name>** and **Back to the page**; the page under it keeps its selection, its place, its draft and its undo ([a form on the canvas](site-builder.md#a-form-on-the-canvas)). The form is then as wide as the block that was opened draws it, so it wraps as a visitor of that page sees it: with the same form at several places, the one opened counts. Where that block is narrow (30rem or less), the fields stand one under another here too: there is no grip, **Alt+←** and **Alt+→** change no width, a line above the form says so, and the widths are kept for the places where the form is wider. Opened from **Forms**, where there is no page, it keeps its own width, and the phone screen is a phone's in both.
- Keyboard: **↑** and **↓** pick the next field, then the button, then the message, **Enter** writes in the label (or the text of the button or the message), **Tab** and **Shift+Tab** while writing go to the next or previous text of the same field (label, placeholder, choices, hint), **Esc** leaves it, **Ctrl/Cmd+Z** and **Ctrl/Cmd+Shift+Z** undo and redo. **Alt+↑** and **Alt+↓** move the selected field one place, **Alt+←** and **Alt+→** make it a column narrower or wider, **+** adds a field after the selected one. **Keys** in the header lists them.

## Changing the fields of a form that is in use

The fields of a form, with the button text and the message after sending, can be kept as a **draft** before they are published, the way a page's blocks are ([draft, publishing and versions](site-builder.md#draft-publishing-and-earlier-versions)). The draft does not change the form on the site; **Publish** saves it like the form's own page does (the same checks, the [activity log](history.md), a version). The steps are the routes `admin.forms.builder.draft`, `.discard`, `.publish`, `.version`, `.preview` and `.usage`, at `/admin/forms/{id}/builder/builder/…`, and they need the right to change forms. A draft may hold unfinished fields (no name yet, say); publishing does not accept them.

- `POST …/preview` with the fields and the language draws the form as visitors would see it with the site's theme, without saving anything and without running a script. The captcha is replaced by a note saying where it is.
- `GET …/usage` says where the form stands: the pages whose layout has a **Form** block with it, and the texts it is inserted into as an [embed](embeds.md). Only the modules the administrator may view are looked through. A form on several pages is changed on all of them at once.

### Answers already received

An answer is kept with the names and labels the form had when it was sent. Renaming a field, changing its label or taking it away does not change the answers received: they read as they did, and the form's count stays. Answers sent later are kept with the field as it is. A field that a [module's field](forms.md#writing-into-a-module) takes its value from cannot be taken away or renamed until the module's field is set up again: publishing says so.

## Events

The module's script tells the page how it went, on the form, bubbling:

```js
document.addEventListener('atrium-form:sent', (event) => {
    // event.target is the form, event.detail.message the message shown
});

document.addEventListener('atrium-form:failed', (event) => {
    // event.detail.status: 422, 429 or 0 without a connection; event.detail.errors
});
```

`window.AtriumForms.open('contact')` opens a form's window from your own code, `window.AtriumForms.submit(form)` sends a form.

## Spam and limits

- A trap field people never see. A submission with it filled is answered as sent and dropped.
- The time the form was drawn, encrypted with the app key. Sooner than `min_seconds` (3), or without it: refused.
- At most `per_minute` (5) submissions of one form from one IP address a minute; then `429`.
- The site's captcha, on every form whose **Captcha** box is ticked (it is by default), unless `captcha => false` in `config/atrium-forms.php`. With the [Captcha](captcha.md) module each site chooses it on the **Captcha** screen; without it, `ATRIUM_CAPTCHA` (`image` built in, `recaptcha`).

`php artisan vendor:publish --tag=atrium-forms-config` copies the config; `ATRIUM_FORMS_MIN_SECONDS` and `ATRIUM_FORMS_PER_MINUTE` work without it. To change the component's markup, `php artisan vendor:publish --tag=atrium-forms-views`.

## After a submission

In order:

1. The values are checked by the form's rules.
2. The record is added to the form's module, when it [has one](#writing-into-a-module).
3. The submission is stored.
4. It is mailed to every address of its form through Laravel's mail (`MAIL_*` in `.env`). A mail server that is down does not lose a submission: it is stored first.
5. The [event catalogue](modules.md#the-event-catalogue) is told: `forms.submitted`. A listener that fails is reported to the log and does not turn the visitor's answer into an error.

### Events for rules and other systems

| Event | When | Subject | Data |
|---|---|---|---|
| `forms.submitted` | a submission is stored | the `FormSubmission` | `id`, `form` (code), `form_name`, `fields` (code => value, a chosen option by its name), `record` (`{"module", "id"}`, `{"module", "error"}` or null), `locale`, `page_url` |
| `{module}.created` | a record is added to the module | the record | as for any record of the module |

This is where the automation rules and outgoing webhooks of the [extension platform](extensions.md#forms-modules-now-entities-later) will plug in; there is no webhook address on the form itself. Until then, listen in your application. With [Integrations](integrations.md) the call is queued, retried and logged:

```php
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Facades\Hook;

// In a service provider's boot():
Hook::on('atrium.event.occurred', function (Occurrence $occurrence): void {
    if ($occurrence->event === 'forms.submitted' && $occurrence->data['form'] === 'contact') {
        SendRequest::dispatch($occurrence->data)->afterCommit(); // your IntegrationJob
    }
});
```

The data holds what the visitor typed: send it only where it may go.

The model's own event works too:

```php
use Atrium\Forms\Models\FormSubmission;

FormSubmission::created(function (FormSubmission $submission) {
    // $submission->form_name, $submission->data: [['name' => 'email', 'type' => 'email', 'label' => 'E-mail', 'value' => '…'], …]
});
```

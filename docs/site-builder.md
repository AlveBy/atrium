# Site builder: pages made of blocks

[Русский](site-builder.ru.md)

A page of the [pages module](../packages/pages/README.md) can be put together from blocks instead of written as one text: **sections** one under another, **columns** in a section, **blocks** in a column. The page is stored as data and drawn by Blade on the server. This guide describes what an editor does, the data format, and how a module adds a block type of its own.

An existing site gets the new column with `php artisan migrate`. Pages without blocks look exactly as before.

## What an editor does

A saved page has **Sections and blocks** under the text, with a line saying what the page holds and the button **Open the page editor**. The editor needs the right to change the page (`pages.update`). While a page is being created, the same blocks are put together right on the form, without a preview. An empty page may [start from a landing template](#landing-templates), and any page takes [ready sections](#ready-sections).

The editor opens on the **Canvas**: the page as the site draws it, wide, with the **settings** of what is selected on the right. Point at a part of the page to see what it is, click it to select it; **Add section** and **Ready section** stand above it. [More about the canvas](#canvas).

**Structure**, next to **Canvas** at the top, shows the editor in three parts: the blocks there are and the **page structure** on the left, the **preview** in the middle, the **settings** on the right (on a narrower screen, under the structure). The steps below are done there. The view chosen last opens next time. A record without a [preview](#how-a-page-is-drawn) has the structure only.

1. **Add section**. It comes with one column over the whole width. Or **Ready section**: one already filled in, from [the library](#ready-sections).
2. **Add column** if you want two or three side by side: they share the row equally. The width of a column is a number of twelfths (6 is a half) and can be changed.
3. Drag a block from the list into a column, or press it: it goes after the selected block, into the selected column, or to the end of the page, in a new section when the page has no column.
4. Select a block, a column or a section, in the structure or by clicking it in the preview, and fill in its settings.
5. Drag blocks between columns and sections. The arrow buttons move a section, a column or a block one step; **Move to column** under the settings of a block puts it at the end of any column; the cross deletes. Deleting a column deletes its blocks.
6. Choose **Tablet** and **Phone** above the preview and look: [set up what should differ](#desktop-tablet-and-phone).
7. **Publish**.

A block can be [shown only on a condition](#conditions), say in one language or on a page with a discount.

Everything the mouse does has a button, so the editor works from the keyboard alone: **Tab** reaches every control, **Enter** or **Space** presses it. After a move the keyboard stays on what moved, after a deletion it goes to the neighbour, and screen readers are told what was added, moved or removed and where it is now. The selected node, the place a dragged block will land and a node with an error are marked with a frame, a sign or words, never with a colour alone. Dragging works on touch screens too.

### Preview

The preview is the page itself, drawn on the server by the theme and the template of the page, with what is in the editor now, saved or not. It is drawn again a moment after each change, in the language chosen in the language switch. A click in it selects the block, column or section under the pointer; links and forms do nothing there, and the scripts of the page do not run. It is as wide as the [screen chosen](#desktop-tablet-and-phone): a desktop page is at least 1100 pixels wide, a tablet 768, a phone 375, and a frame narrower than that shows the page scaled down. A block that the page does not show yet (nothing to show in it, or its module is gone) is marked **Not shown on the page yet** in the structure.

### Canvas

The canvas is the same page as the preview, larger, with the structure and the list of blocks put away. The part under the pointer gets a dashed frame and its name above it: **Section 2 · Fresh bread every morning** for a section (its number and the start of its first heading), the type for a block (**Text**, **Button**), the place for a column. A click selects it: the frame turns solid and the name reads **✓ Selected: Text**; when a block or a column is selected, the section around it gets a dotted frame with its name. The names of blocks and columns stand above them on the left, those of sections on the right, so they cover neither the page nor each other. Where a name would lie on a line of the page (a text packed close above a block, say), it stands on the other side of the same edge, under the block, or inside it: a name hides no word of the page, and nothing moves for it. Each frame has a white ring on both sides, so it is seen on a white page, a dark section and a button of the site's own blue alike, and every mark says in words what it is: none is told by colour alone.

A page with no sections says so above the canvas. **Add section** puts a section at the end of the page and selects it; **Ready section** opens [the library](#ready-sections).

### Text on the canvas

A text is written where it stands. Click a text that is selected, or press **Edit text** above the canvas, and it becomes writable: its frame turns double, its name reads **✎ Editing: Text**, and a bar of formats appears above the canvas: **Bold**, **Italic**, **Heading**, **Subheading**, **Paragraph**, **List**, **Numbered list** and **Link**. **Link** asks where the selected words lead (an empty answer takes their link away). A format that holds at the caret has a tick and a thick border, so it is not told by colour alone.

What is typed is in the page at once, in the language shown, and it is the same text as in the settings of the block. It is kept like any other change: the [draft](#draft-publishing-and-earlier-versions) saves itself. **Esc** or **Done** ends the writing, and the page is drawn again as the site draws it. Pasting takes the words only, with no styles of the page they came from.

A text that holds an inserted form or block is not written on the canvas, since the canvas shows what those draw, not what the text holds: it says so above the canvas, and the text is edited in the settings.

### Pictures on the canvas

A picture is changed where it stands. Select a picture and a bar appears above the canvas: **Change image**, **Image description** and **Caption**. Click the selected picture, or press **Change image**, and the library of files opens; pick a file (or upload a new one there) and press **Insert**, and it takes the place of the picture. **Esc** or **Cancel** leaves the picture as it was.

The description is what screen readers read and what is shown when the image does not load; the caption stands under the picture. Both are written in the language shown, and they are the same texts as in the settings of the block; an empty one is taken from the default language, as the site does. All of it is kept like any other change: the [draft](#draft-publishing-and-earlier-versions) saves itself.

A picture with no image yet is not on the page, so the canvas cannot show it: select it in the structure, and the bar says so and offers **Choose image**.

### A form on the canvas

Select a **Form** block and a button **Edit the form: <name>** stands above the canvas, beside the arrows. It opens that form's [form editor](forms.md#the-form-editor) as a layer over the page, with the heading **Form editor: <name>**. The page stays as it was under it: the same block selected, the same place, its draft and its undo history; nothing under the layer can be reached, the focus stays inside it, and **Tab** goes round. The form is drawn there as wide as in the block you opened it from, and wraps as on the page (on the editor's phone screen, as wide as a phone). **Back to the page** closes it, and so does **Esc** when no text is being written; the form's changes are kept as its draft first (if they cannot be kept, it asks), and the focus goes back to **Edit the form**. The form's own address, in **Forms**, is the same editor on a page of its own. It is there for those who may change forms (`forms.update`). The page shows the form as it is published. When the form has changes in a draft, the bar says **The form has changes that are not published. The page shows it as published.** and offers **Publish the form's changes**: the form goes to the site as its own editor's **Publish** does, and the canvas shows it at once. A form that is switched off is not on the page, so its block is picked in the structure; the bar says so: **The form is switched off, so the page does not show it. Switch it on in the form itself.**

### Blocks on the canvas

**Add a block** above the page opens the library of block types. Drag a type onto the page: a bar and the words **Drop here** show where it will land, and the column it goes to is framed in a thick line. Let go and the block is there, selected. Pressing a type instead, with no dragging, puts it after the block that is selected (at the end of the first column when nothing is). **Esc** while dragging lets go and adds nothing.

The name of a selected block (**✥ Selected: Text**) is also its handle, one chip, named "Drag to move" for a screen reader and as a tooltip and as big as a finger on a touch screen: drag it to another place of the column, or to another column or section. The block being moved fades and keeps a dashed line until it is let go. Near the top or bottom edge of the page the page scrolls by itself. **Move up** and **Move down** above the canvas do the same one step at a time, for the keyboard; the one that has nowhere to go is off. A column that already holds as many blocks as it may says **No room for one more block here.** and takes none.

Nothing here is told by colour alone: the places a block can land and the block being moved have words or a dashed line besides colour, and what was done is read out to screen readers (**Added: …**, **Moved, now at: …**).

### Settings beside the canvas

The panel to the right of the page holds the settings of what is selected, and stays in sight as you scroll; long settings scroll inside it. Above its title, for a column or a block, the path says what is around it: press **Section 1** or **Column 2** to select that instead.

The settings of the layout are switches, each choice in sight: **Width** and **Background** of a section, **Visibility** and the spacing of the chosen screen. The chosen one is framed and ticked. **Not set: …** is a choice of its own: the screen then follows the wider one ([Desktop, tablet and phone](#desktop-tablet-and-phone)).

**Columns** of a selected section makes it one column, two or three equal ones, a wide and a narrow one or the other way round. Columns that stay keep their blocks and settings; the blocks of a column that goes move to the last one that stays. An arrangement that would put more blocks into a column than it may hold is off.

At the bottom of the panel a section has **Move up**, **Move down**, **Copy** and **Delete**, a block **Copy** and **Delete** (its moves are above the page). A copy stands right after the original, with everything in it.

### Undo and keys

**Undo** and **Redo** above the page take changes back and do them again, up to a hundred steps, for as long as the editor is open; words typed in one go are one step. Discarding the draft and opening an earlier version are changes like any other, so they can be undone too.

The keys work in the editor and in the page of the canvas; **Keys** lists them. On a Mac, **⌘** is used in place of **Ctrl**.

| Key | What it does |
|---|---|
| **Ctrl+Z**, **Ctrl+Shift+Z** | Undo, redo |
| **Ctrl+D** | A copy of the selected block or section, right after it |
| **Delete**, **Backspace** | Deletes what is selected |
| **↑**, **↓** | Selects the previous or next block or section |
| **←**, **→** | Selects the column to the left or right |
| **Alt+↑**, **Alt+↓** | Moves what is selected up or down |
| **Enter** | Writes in the selected text; in a section or a column, selects its first block |
| **Esc** | Ends the writing; then selects the section; then nothing |
| **Ctrl+B**, **Ctrl+I**, **Ctrl+K** | Bold, italic and a link, while writing |

Where words are written, in a field or in the text on the page, the keys are the words': **Delete** and the arrows edit the text, and **Ctrl+Z** takes back what was typed there.

### The editor on a phone

On a screen narrower than 1024 pixels (a phone, a small tablet) the canvas has a bar at the bottom with four tabs. Each opens a panel over the lower part of the window; the page above it stays in reach, and only one panel is open at a time.

| Tab | The panel |
|---|---|
| **Add** | **Add section**, **Ready section** and the blocks: pressing a block puts it after what is selected, and the panel closes |
| **Structure** | The structure of the page, as in the structure view |
| **Settings** | The settings of what is selected on the page: columns, spacing, the buttons to move, copy and delete |
| **Screen** | **Desktop**, **Tablet** or **Phone**: the width the page is drawn at and the settings are written for |

A tab in use has a tick and a thick border. **Close** or **Esc** puts the panel away, and the keyboard goes back to its tab. A window up to 767 pixels wide starts on the phone width, so the page is drawn as a phone shows it, and what is set in the settings is then set for the phone. Buttons are 44 pixels high at least, and on a screen up to 640 pixels wide the header keeps to what is needed: **Undo**, **Redo** and **Publish**. Blocks are dragged by their handle as with a mouse, and each move also has a button.

### Desktop, tablet and phone

**Desktop**, **Tablet** and **Phone** stand above the preview (on the form of a new page, above the settings). The preview takes the width of the one chosen, and the settings of the selected section, column or block that depend on the width are written for it:

| Setting | Of | Choices |
|---|---|---|
| Width in columns of 12 | a column | 1 to 12 |
| Visibility | all three | **Shown**, **Hidden** |
| Place on this screen | all three | Its place among its neighbours: 1 is first |
| Space above and below | a section | **None**, **Small**, **Medium** (as without a choice), **Large** |
| Space between columns | a section | The same four |
| Space between blocks | a column | The same four |

- **The desktop is the base.** A tablet (a screen up to 1024 pixels wide) follows the desktop, a phone (up to 640) follows the tablet, in everything not set for it. An empty setting says what that gives: **Not set: Large**.
- **Columns on a phone** stand one under another: each takes the whole width unless it has a width set for the phone itself.
- **Place** moves a node on the screen only, say a picture above its text on a phone. The keyboard, screen readers and search engines keep the order of the structure, so keep that order the one a reader should follow. A place after the last means last; of two nodes asking for one place the earlier in the structure gets it.
- **Hidden** nodes are marked **Hidden on this screen** in the structure. They are hidden by the stylesheet and stay in the HTML of the page: do not use it to keep something secret.
- Everything else, such as the texts of a block or the background of a section, is the same on every screen; on a tablet and a phone the panel shows it under **On every screen**.

### Draft, publishing and earlier versions

What is in the editor saves itself as a draft a moment after each change, without changing the site. The blocks of a draft may be unfinished. The editor opens with the draft next time, for anyone who may change the page. The site changes only with **Publish**.

| Button | What it does |
|---|---|
| **Publish** | Saves the blocks to the page: checked like the form, written to the [activity log](history.md), kept as a version. The draft is done with. The first problem is shown with its place and the node is selected |
| **Discard changes** | Removes the draft and the unsaved changes: back to the published page |
| **Versions** | The earlier versions of the page in which the blocks changed. **Open in the editor** puts one into the editor; the site changes when you publish it. The newest one is marked **published now** while the page still holds it. Needs [versions](history.md#versions) to be kept |

The sign and words next to the title say where you are: the draft being saved, a draft that is saved and not published, or published. When the draft cannot be saved (no connection, say) they say so, with a **Try again** button; what you changed stays in the window. Leaving before it is saved asks first.

A page has one draft of its blocks, shared by those who edit it. When someone else saved or discarded it after you opened the page, or the published page changed since your editing started (a restored version, the [API](configuration.md)), the editor asks before it replaces anything: load the newer page, or continue anyway.

The form of a page keeps saving every other field, the **Active** switch too, and leaves the blocks to the editor. Publishing from the editor does not switch a page on.

A page with at least one section is shown from its blocks; the **Text** field is kept but not shown. Delete every section and the text is shown again. On a phone the columns stand one under another, unless [set up otherwise](#desktop-tablet-and-phone).

With several content languages the language switch also switches the texts of the blocks. A text that is not written in a language is shown in the default one.

## Landing templates

A landing template is a ready page: take one, change the texts and the pictures, publish.

While a page has no sections, **Start the page** stands above the blocks, in the page editor and on the form of a new page. It offers **Empty** and the templates, each with a picture, a name and a line about it.

| Template | What is on the page | Comes with |
|---|---|---|
| **Product or service** | A heading with a picture and a button, three benefits, how it works, a closing button | theme |
| **Event** | Date and place, the programme, three speakers, a map and a button to register | theme |
| **Business card** | Who you are, buttons to call and to write, services, examples of work, opening hours and a map | theme |
| **Request form** | An offer beside a form and what happens next | theme, with `alveby/atrium-forms` |

- Choosing a template **copies** it into the page. The copy is the page's own: edit, reorder and delete as in any page. A later change of the template, for example by an update, changes no page.
- In the page editor the copy is saved as the page's [draft](#draft-publishing-and-earlier-versions) at once: the site does not change until you publish. On the form of a new page it is saved with the page, so the page is on the site after **Create** when **Active** is on.
- **Empty** hides the choice: add sections yourself. A page without sections offers it again the next time it is opened.
- The texts are written in every [content language](#the-data-format) of the site that the template has them in; the others show the default language. The templates of the theme have the 15 languages of the admin.
- The pictures are drawings of the project, free to keep. They are copied to the uploads disk (the folder `landing`), so your page does not depend on the package. Replace them in the settings of their blocks.
- Replace the sample address of the buttons (`hello@example.com`, `+1 555 0100`), the contacts in the texts and the point of the map with your own.
- **Request form**: choose your [form](forms.md) in the **Form** block. A draft may stay without it; publishing, or saving the form of a new page, asks for it.
- A template brings its own main heading. Pick the page template **Full width, no heading** so that the page does not show its name above it.

Choosing a template needs a role that may change something, as uploading a file does.

### Adding your own template

A template is data: the [tree](#the-data-format) without ids, a name and a picture. A module or the application registers it when it boots:

```php
use Atrium\Admin\Builder\LandingTemplate;
use Atrium\Admin\Builder\LandingTemplates;
use Atrium\Admin\Hooks\Hooks;

$this->app->make(Hooks::class)->register(LandingTemplates::REGISTRY, 'course', new LandingTemplate(
    name: 'acme-course::templates.course.name',
    picture: __DIR__.'/../resources/templates/course.svg',
    sections: [
        [
            'settings' => ['width' => 'default', 'tone' => 'tinted'],
            'columns' => [
                [
                    'settings' => ['span' => 6],
                    'screens' => ['tablet' => ['span' => 12]],
                    'blocks' => [
                        ['type' => 'text', 'settings' => ['html' => 'acme-course::templates.course.hero']],
                    ],
                ],
                [
                    'settings' => ['span' => 6],
                    'screens' => ['tablet' => ['span' => 12]],
                    'blocks' => [
                        ['type' => 'picture', 'settings' => [
                            'image' => 'picture:teacher',
                            'alt' => 'acme-course::templates.course.teacher_alt',
                        ]],
                    ],
                ],
            ],
        ],
    ],
    description: 'acme-course::templates.course.description',
    files: ['picture:teacher' => __DIR__.'/../resources/templates/teacher.svg'],
), 50);
```

There is nothing to migrate or configure.

| Argument | What it holds |
|---|---|
| `name` | The name on the card: a translation key, or the text itself |
| `picture` | The file of the card's picture, 4:3. It is put into the editor's page as it is, so keep it small |
| `sections` | The sections of the [tree](#the-data-format), without `id`: `settings`, `screens`, `columns` and their `blocks` |
| `description` | A line under the name, optional |
| `files` | Pictures of the page: name ⇒ file. A setting of a block that holds the name (also inside a list, as in a gallery) gets the address of the copy. Give a name that no other value of the template can have |

- **Texts.** A [translatable](#registering-your-own-block-type) setting takes a translation key (or the text itself): the copy writes it in every content language that has the line, the default language always. A map `['en' => …, 'de' => …]` is taken as it is. Other settings are copied unchanged.
- **Values** have the shape the block's fields keep on a record: a link is `['type' => 'url', 'url' => 'https://…']`.
- **Blocks.** A template is offered only while all its block types work: one with a `form` block is not offered without the forms module, and appears when it is installed.
- **The key** (`course`) is what the editor asks for. The theme's templates are `product`, `event`, `business` and `lead`; registering one of these keys with the same priority from the application, or with a higher one, replaces it and keeps its place.
- **The priority** (the last argument of `register`) orders the cards: the theme's take 10 to 40, lower first.
- Give pictures and texts that you may share: whoever uses the template publishes them. Keep the contrast of text to its background at 4.5:1 or more, and say nothing with a colour alone.
- Test it the way the theme tests its own: make the copy with `app(LandingTemplateCopy::class)->of($template)` and check it with `app(LayoutValidator::class)->problem($tree)`, which returns `null` for a tree that can be published.

## Ready sections

A ready section is a part of a page that is already filled in: a cover, prices, a team, questions, a footer. Take one, put it where you need it, change the texts and the pictures.

**Ready section** stands under the page structure, beside **Add section**. It opens the library:

- the **categories** on the left, each with the number of its sections; **All** shows every one;
- a card for each section: a picture of it, its name, its category and a line about it;
- **Search** finds a section by the words of its name, its line and its category; capitals and accents do not matter;
- **Put it** says where it goes: at the top of the page, after a section or at the end. It starts after the section of what is selected, at the end when nothing is.

Press a card (or reach it with **Tab** and press **Enter**). The section is **copied** into the page as ordinary sections and blocks, selected, and screen readers are told what was added. From here it is an ordinary change of the page: edit it, move it, delete it, undo it or publish. The library closes with **Esc** and changes nothing.

| Category | Sections |
|---|---|
| **Cover** | Heading beside a picture; Heading in the middle; Wide picture and a heading; Picture on the left; Heading, three pluses and two buttons; Event: date and place; Offer with a price; Heading and three pictures |
| **About** | Story with a picture; Story and numbers; What you believe in; Our story by years; Mission and values; Story and photos |
| **Services** | Three services with signs; Heading and a list; Cards with pictures; Services with prices; Services in two columns; Pictures left and right |
| **Advantages** | Four reasons with signs; Picture and a list; Two by two; Numbered reasons; Us and the usual way |
| **Steps of work** | Steps in a row; Timeline; Steps and a button; Heading beside the steps; Five steps and a button |
| **Prices** | Three plans; Two plans; Price list; Menu with prices; Four plans; One offer |
| **Team** | Four people; Three people and a word about each; A word from the founder; People in a list; One specialist |
| **Reviews** | Three reviews; One review; Reviews with portraits; Rating and reviews; Four reviews; A client’s story |
| **Questions** | Questions in one column; Heading beside the questions; Questions and a button; Questions in two columns |
| **Call to action** | Request form (with `alveby/atrium-forms`); Heading and a button; Call or write; Picture, heading and a button; For people and for companies |
| **Contacts** | Address and map; Map across the page; Call, write or come; Several addresses; Contacts and a form (with `alveby/atrium-forms`) |
| **Footer** | Footer in four columns; One line; Footer with a last word; Footer with social networks; Footer with a map |

- **The look comes from the site.** A section sets only its width, its tone (plain or tinted), its spacing and where things stand. It has no colours or fonts of its own: it takes those of the [theme](themes.md) and its light or dark mode.
- **Every screen is set up.** Each section says how its columns stand on a tablet and on a phone: four cards go two by two, a picture and its text one under the other, a small sign stays beside its words. Check it with **Tablet** and **Phone** above the preview.
- **Texts** are written in every [content language](#the-data-format) of the site among the 15 of the admin; the others show the default language. The prices, names, numbers, addresses (`hello@example.com`, `+1 555 0100`) and the point of a map are samples: replace them with your own.
- **Pictures** are drawings of the project, free to keep. They are copied to the uploads disk (the folder `landing`) when the section is taken.
- **Request form**: choose your [form](forms.md) in its **Form** block; publishing asks for it.
- A cover brings a main heading: on a page that shows its name above the blocks, pick the page template **Full width, no heading**, or change the cover's heading to a smaller one.
- A page takes as many sections as its [limit](#the-data-format); when it is full the library says so and adds nothing.

Taking a section needs a role that may change something, as uploading a file does.

### Adding your own sections and categories

A ready section is data, as a [landing template](#adding-your-own-template) is: the sections of the [tree](#the-data-format) without ids, a name, a picture and its category. A module or the application registers it when it boots, with a category of its own or one of the theme's:

```php
use Atrium\Admin\Builder\SectionLibrary;
use Atrium\Admin\Builder\SectionTemplate;
use Atrium\Admin\Hooks\Hooks;

$hooks = $this->app->make(Hooks::class);

$hooks->register(SectionLibrary::CATEGORIES, 'courses', 'acme-course::sections.courses', 130);

$hooks->register(SectionLibrary::REGISTRY, 'courses-schedule', new SectionTemplate(
    category: 'courses',
    name: 'acme-course::sections.schedule.name',
    picture: __DIR__.'/../resources/sections/schedule.svg',
    sections: [
        [
            'settings' => ['width' => 'default', 'tone' => 'plain'],
            'screens' => ['phone' => ['padding' => 'medium']],
            'columns' => [
                ['settings' => ['span' => 12], 'blocks' => [
                    ['type' => 'text', 'settings' => ['html' => 'acme-course::sections.schedule.text']],
                    ['type' => 'steps', 'settings' => [
                        'layout' => 'column',
                        'step1_title' => 'acme-course::sections.schedule.first',
                    ]],
                ]],
            ],
        ],
    ],
    description: 'acme-course::sections.schedule.description',
    files: [],
), 130);
```

| Argument | What it holds |
|---|---|
| `category` | The key of a category registered in `SectionLibrary::CATEGORIES`. A section of a category that is not registered is not offered |
| `name`, `picture`, `sections`, `description`, `files` | As in [a landing template](#adding-your-own-template): the picture is 4:3; `sections` may hold several sections, all put in one after another |

- **A category** is a key and a name (a translation key, or the text itself). The library shows the categories that have a section on offer, in the order of their priority. The theme's take 10 to 120, in steps of 10: `hero`, `about`, `services`, `advantages`, `steps`, `prices`, `team`, `reviews`, `faq`, `cta`, `contacts`, `footer`.
- **The key** of a section (`courses-schedule`) is what the editor asks for. The theme's begin with their category (`prices-three`). Registering one of them with the same priority from the application, or a higher one, replaces it and keeps its place.
- **The priority** orders the cards: the theme gives each section the priority of its category, so the cards follow the categories.
- **Blocks.** A section is offered only while all its block types work, as a template is.
- The rules of templates hold here too: texts as translation keys, values in the shape the fields keep, pictures that you may share, contrast of 4.5:1 or more, nothing said with a colour alone, and the same test: `app(LandingTemplateCopy::class)->sections($section->sections, $section->files)` makes the copy.

## Menus and SEO on the page's screen

A landing page is made and put on the site from its own form. Besides **General** it has the tabs **Menus** and **SEO**, and one **Save** writes everything together: when one value is refused, nothing is saved.

### Place in the menus

The **Menus** tab appears with the [menus module](menus.md).

- **Add to a menu**: choose the menu, the item to put the page under, and the order among its neighbours. The title follows the page's name until you type another one.
- A page may stand in several menus, or in one more than once.
- Change a place to move or rename it. **Remove from the menu** takes the item away; the items below it move up into its place.
- These are the menu's own items that link to the page: the **Menus** screen shows the same ones, and nothing is kept twice. As any [link to a record](menus.md#in-the-admin), an item is left off the site while the page is switched off.
- The menus' permissions count. Without `menus.view` the tab is not shown, and without `menus.update` it is read only.

### In search results and when shared

At the top of the **SEO** tab the form shows the page as a search result and as a shared link, drawn from what is typed, before anything is saved. It follows the page's language, address and parent, and fills an empty title or description the way the site does. It is an approximation: search engines and social networks may show a page differently.

Under it, in words and with a sign, it says when:

- the page is hidden from search engines (noindex);
- the page is not active;
- another address is named as the main one (canonical);
- the title is over 60 characters (`atrium-seo.check.title_max` with the SEO module);
- the description is over 160 characters.

The title, the description and the picture for sharing are fields of the same tab. The [SEO module](seo.md) adds **Search engines** (noindex) and **Canonical address**: a full address or a path of the site, one for all languages.

### Old addresses

With the SEO module the **SEO** tab ends with **Old addresses**: the [redirects](seo.md#redirects) that lead to this page.

- Add the addresses the page had before (`/promo-2025`, `/old-section/*`), each with the type of redirect (301, 302, 307, 308) and the language of the page it opens. A redirect can be switched off or removed.
- An address is refused when it is the home page, this page's own address, another page that visitors open, already redirected elsewhere, or when the redirect would go in a circle.
- The redirects' permissions count: without `seo_redirects.view` the list is not shown, and adding, changing and removing need `seo_redirects.create`, `update` and `delete`.

**A published page that moves keeps its old address by itself.** Change the code or the parent, and the old address answers with a 301 to the new one:

- pages below it come along (`/old/*` → `/new/*`);
- redirects that led to the old address lead to the new one;
- a redirect standing at an address a page takes, which would hide the page, is removed when it leads back to where the page came from, and switched off otherwise.

This needs no permission on redirects, and works for a page saved through the API too. A page nobody could open (switched off, or without a name in that language) leaves no redirect behind. A page restored from the [trash](history.md#trash) takes its address back: a redirect made there meanwhile is switched off.

### History and the API

Menu places and old addresses are part of the page like any field: the [activity log](history.md) shows what changed, and restoring a version puts them back. A menu that is gone is left out; an old address that has been taken since makes the restore refuse and say why. The form sends them only when they were changed on it, so it does not overwrite what someone changed meanwhile on the **Menus** or **Redirects** screen. Changes without the permission for them are ignored.

The [API](configuration.md) reads and writes them as `menu_places` and `old_addresses` of `/api/v1/pages`; send the whole list, or leave the field out to keep it. A token also needs the right to the module behind the field (`menus`, `seo_redirects`). An import does not fill them.

## Built-in blocks

| Block | Key | Settings (`*` required, `⇄` per language) | Comes with |
|---|---|---|---|
| Text | `text` | `html` *⇄: visual editor or HTML. [Embeds](embeds.md) in it are drawn | theme |
| Picture | `picture` | `image` *, `alt` ⇄, `caption` ⇄, `link` | theme |
| Gallery | `gallery` | `images` *; with the [gallery module](gallery.md#in-the-page-builder), an `album` can be shown instead | theme |
| Button | `button` | `label` *⇄, `link` *, `style` (`primary`, `secondary`), `align` (`start`, `center`), `new_tab` | theme |
| Map | `map` | `source` or `point` * (`"48.8584, 2.2945"`) with `address` ⇄; `provider`, `zoom` (0–19, 15 by default): [the map block](#the-map-block) | theme |
| List | `list` | `source` *, how many, in what order, what a card shows: [data blocks](#data-blocks-list-card-and-filter) | theme |
| Card | `card` | `source` *, `record` *, `show` | theme |
| Filter | `filter` | `source` *, `facets` * | theme |
| Steps | `steps` | `layout` (`row`, `column`: a row of numbered steps or a timeline); up to 6 steps, each `stepN_title` ⇄ (the first *) and `stepN_text` ⇄ | theme |
| Plans and prices | `pricing` | up to 4 plans, each `planN_name` ⇄ (the first *), `planN_price` ⇄ as it is read (`$29`, `from €90`), `planN_period` ⇄, `planN_features` ⇄ one per line, `planN_badge` ⇄ (a plan with one is marked by a frame and its words), `planN_button` ⇄ with `planN_link`: both or neither | theme |
| Questions and answers | `faq` | `open` (the first answer shown open); up to 10 items, each `itemN_question` ⇄ and `itemN_answer` ⇄ (the first two *; a question needs its answer and an answer its question). Each is the browser's own `<details>`: it opens and closes without scripts, from the keyboard too | theme |
| Calculator | `calculator` | numbers and choices of a visitor, and results counted by formulas: [calculator](#calculator) | theme |
| Shared snippet | `block` | `block` *: the id of a [shared snippet](blocks.md) | `alveby/atrium-blocks` |
| Form | `form` | `form` *: the id of a [form](forms.md); `modal`: a button that opens it in a window | `alveby/atrium-forms` |
| Menu | `menu` | `menu` *: the code of a [menu](menus.md), so each language shows its own menu of that code | `alveby/atrium-menus` |

Columns and sections are not blocks: they are the structure of the tree.

- A block that has nothing to show (a form that is switched off, an empty menu, a link to a hidden page on a button) is left out of the page.
- Pictures are resized by the [CDN or imgproxy](cdn.md) when an image driver is set; without one the file is shown as it was uploaded.

## The map block

A **Map** block shows one place, or every place of a module.

| Setting | Key | What it does |
|---|---|---|
| Places from a module | `source` | Empty: one place, written below. A module chosen: every record of it that has a point |
| Map provider | `provider` | `osm`, `yandex` or `google`; empty: [the site's](maps.md#the-provider-and-the-keys) |
| Zoom | `zoom` | 0 to 19, 15 by default. Several places are shown all at once, no closer than this |
| Place | `point` * | Without a module: latitude and longitude, `"48.8584, 2.2945"` |
| Address | `address` ⇄ | Without a module: the line under the map |
| Records at most | `limit` | With a module: 1 to 500, 100 by default |

- The modules offered are those whose records have [pages on the site](modules.md#pages-on-the-site) and a `MapField` that is not translatable, such as the stores (`alveby/atrium-stores`). Each marker's balloon links to the record's page. A visitor sees only the records they can open, in the module's order, as in a [list](#what-visitors-see).
- One place on OpenStreetMap is a frame from openstreetmap.org with a link to the full map. Everything else is drawn by [`<x-atrium::map>`](maps.md#a-map-on-the-site). Either way the visitor's browser asks the provider for the map when it comes near the screen: mention it in your privacy policy if that matters to you.
- A page saved by an earlier version keeps its map: the point, the address and the zoom are read as before.

## Data blocks: list, card and filter

Three blocks put the records of your modules on a page: a **List** of cards, one chosen record as a **Card**, and a **Filter** that visitors narrow a list with. They work with every module whose records have [pages on the site](modules.md#pages-on-the-site) (`public_urls` in `config/atrium.php`), and with [sources of your own](#a-data-source-of-your-own). Without such a module they are not offered.

Choose the **Module** first: the other settings are made from its form. The editor offers the modules you may view (`{module}.view`), and a data block of a module you may not view cannot be added or changed. The preview shows the real records of the site chosen at the top of the panel's sidebar, in the language of the preview.

### What visitors see

A list and a card show only records a visitor can open now: switched on, inside their active period (`active_from`, `active_to`), of the current site, and with a page in the current language (a translated name and code have to be written in it). The title of a card links to the record's page.

A **Card** whose record is switched off or deleted later leaves its place empty. The page is shown without it, and the editor marks the block **Not shown on the page yet**.

### The settings

| Block | Setting | Key | What it does |
|---|---|---|---|
| List | Records per page | `per_page` | 1 to 48; 12 when not set |
| | Split into pages | `pages` | On by default: links to the next and previous page under the cards. Off: the first records only |
| | Follow the filter block on this page | `filtered` | On by default |
| | Order by, Direction | `sort`, `direction` | The module's own order (`@module`), the title (`@title`), or a number or date field. Records without a value come last |
| | Show only | `only__{field}`, or `only__{field}__from` and `__to` | Narrows the list for good: a choice, yes or no, or a range |
| Card | Record | `record` | Found by name or ID |
| List, Card | Show on a card | `show` | `@picture`, `@date`, `@text` (the preview text), all three by default, and fields of the module: a price, say |
| Filter | Filter by | `facets` | The fields visitors may narrow by, in this order |

Which fields of a module's form take part:

| Field | On a card | Filter | Order |
|---|---|---|---|
| Number, date | Yes | A range, from and to | Yes |
| Yes or no | No | Any, yes, no | No |
| Choice, several choices | Yes | Check boxes | No |
| Link to one or many records | Yes | Check boxes, up to 200 of the linked records | No |
| Section of a tree | No | Check boxes; a section takes the sections below it too | No |
| One line of text | Yes | No | No |

- To filter or order by a field, the module's table needs a column of that name which is not translated; links to many records need the relation on the model.
- Other fields (long texts, files, galleries and so on) are not offered. Name, code, active, order, the pictures, the preview and detail texts and the SEO fields have their own places on a card or are not meant for visitors.
- [Custom fields](custom-fields.md) join in when the package is installed: the **Filterable** ones can be filtered by (lines of text excepted), the **Sortable** ones ordered by.

### The filter on the site

A filter works on the lists of the same module on its page: put both blocks anywhere on it.

- It is a plain form that sends a GET request, so it works without JavaScript, and the address, such as `/offers?f[catalog_products][colors][]=black&f[catalog_products][price][min]=100`, can be sent to somebody or bookmarked.
- Only the fields a filter block of the page offers, and only values it offers, are read from the address. Everything else in it is ignored; a name from a request never becomes a column name.
- Each list has its own pages (`page_{block id}`). A new choice starts at the first page.
- **Reset** appears once something is chosen and keeps the other parameters of the address.
- A field with nothing to choose from is left out; a list nothing matches says **Nothing matches the filter.**

### Speed

- The cards of a page are read together, linked records once per field, and modules with the [record cache](cache.md) are read from it. The number of queries does not grow with the number of cards.
- A [page kept whole](cache.md#page-cache) is dropped when a record of a module it lists changes.
- With a [CDN or imgproxy](cdn.md) driver, pictures are asked for at the width the card has in its column.
- The stylesheet of the data blocks is put only on pages that have one.

### A data source of your own

The blocks read records through a small interface, `Atrium\Theme\Data\Source`; a module with public pages is its first implementation (`ModuleSource`). Records of another kind, such as the [entities of the planned builder](extensions.md#the-site-builder) or an outside service, plug in without touching the blocks or the stored pages:

```php
use Atrium\Admin\Hooks\Hooks;
use Atrium\Theme\Data\Sources;

$this->app->make(Hooks::class)->register(Sources::REGISTRY, 'events', new EventsSource);
```

| Method | What it answers |
|---|---|
| `label()` | The name in the **Module** list |
| `allowed()` | Whether who is signed in may put it on a page |
| `fields()` | `DataField`s by name: a label, a `Kind`, whether it can be filtered, ordered by, shown |
| `options($field)` | The values of a field of a choice kind, as value ⇒ label |
| `items(Selection)` | One page of `Item`s (title, address, picture, date, text, lines) matching the conditions, in the order asked |
| `item($id, $show)` | One `Item`, or `null` when a visitor may not see it |
| `picker($name, $searchUrl)`, `search($text, $page)` | The editor's field that chooses one record, and its search |

A source whose records have a point on a map implements `Atrium\Theme\Data\HasPlaces` too, and the [map block](#the-map-block) offers it: `hasPlaces()`, and `places($limit)` with a [`Pin`](maps.md#a-map-on-the-site) for each record a visitor may see.

- The key (`events`) is stored in pages: keep it stable.
- `items()` and `item()` answer for visitors: only public records of the current site and language.
- A `Selection` and its `Condition`s name only fields the source listed. Ignore any other name, and bind the values.
- If your records are cached or the page cache is on, tell it what you read with `app(RecordCache::class)->markRead([...])`.

A package that only adds fields to modules, as custom fields do, needs no source: it answers the filter `atrium.site.data.fields` ([Modules: hooks](modules.md#hooks)).

## Conditions

Any block may have a condition: a [formula](language.md) that comes to yes or no. The field **Show only when** is among the settings of every block, under **Visibility**. The block is on the page when the condition is true; with the field empty it is always there. A condition that comes to nothing, as a comparison with an empty number cannot, counts as no.

| Condition | The block is shown |
|---|---|
| `Language = "en"` | On the English pages |
| `site = "shop"` | On the site with the code `shop` |
| `PARAM("promo") = "1"` | When the address ends in `?promo=1` |
| `AND(price > 1000; in_stock)` | On the card of a record that costs more than 1000 and is in stock |
| `TODAY() < 01.01.2027` | Until the end of 2026 |

### What a condition can name

| Name | What it is |
|---|---|
| `site`, `Сайт` | The code of the site |
| `language`, `Язык` | The language of the page: `en`, `ru` and so on |
| `PARAM("name")`, `ПАРАМЕТР("name")` | A parameter of the address, as a text; empty when there is none, or when it is not a single text |
| A field of the record | On the page of a record: a field of its module's form by its **name**, not its label (labels change with the language), and a [custom field](custom-fields.md) by its code |

- Fields that are a text, a number, a date, yes or no, or one or several choices can be named. A date with a time is its day. SEO fields, links to other records, files and pictures of the module's form cannot.
- `site` and `language` always mean the two above, even if the record has a field of that name.
- A translated field is read in the language of the page.
- All the [functions of the language](language.md#functions) work, and the ones your modules [add](language.md#adding-a-function). `PARAM` exists only in conditions.

### Errors

Publishing the page, saving the form and the API check every condition and refuse one that cannot be read, names a field there is none of, or does not come to yes or no. The message says the block and the line and column. A draft is not checked. While a record is being created, its own fields are not known yet, so their names are accepted.

A condition may still fail later: a field it names is empty, or was removed. Then **visitors do not get the block**, and the log says which one. The preview shows in its place **Visitors do not see this block: its condition has an error.** and what is wrong, in the language of the panel.

A block that its condition leaves out is as if it were not on the page: it takes no space, and a list does not follow its filter. The preview leaves it out too; select it in the **page structure**. The preview's address has no parameters, so `PARAM` is empty there.

### A condition is not access control

Anybody can put a parameter into an address, and the language and the site are theirs to choose. Do not hide anything secret this way: use the rights of the module, or a page that is not public.

With the [page cache](cache.md#page-cache) on, every address with its parameters is kept by itself, so `PARAM` works. A condition on `TODAY()` changes when the kept page expires (10 minutes by default).

## Calculator

A **Calculator** counts something for a visitor of a landing page: the cost of a service, a payment by month, the amount of material. The editor describes the inputs and writes the results as [formulas](language.md) over them; the page counts again with every change, without a request to the server.

### Inputs

Up to six, in the folded groups **Input 1** to **Input 6**. An input exists when it has a name.

| Setting | Key | What it is |
|---|---|---|
| Name in formulas | `input1_name` | What formulas call it: words of letters, digits and `_`, not starting with a digit, say `price` or `floor area`. No two alike, whatever the case |
| Label ⇄ | `input1_label` | What the visitor reads; the name when empty |
| Kind | `input1_type` | **Number** (the default) or **Choice** |
| Starting value | `input1_default` | A number: what the field holds at first |
| Smallest value, Largest value | `input1_min`, `input1_max` | A number: what is accepted |
| Choices ⇄ | `input1_options` | A choice: one per line, `Label = value`, or the value alone. At most 50, each value once. The first is chosen at first |

- A choice is a number to the formulas when every one of its values is a number, otherwise a text.
- Numbers in the settings take a point or a comma, up to 40 digits and 20 decimals.
- The labels of choices are translated; their values have to be the same, in the same order, in every language. A language left empty shows the main one.
- A visitor types a number as the page's language writes it, digits grouped or not. What is not a number, or is outside the limits, is marked by words under the field, and the results that need it show `—`.

### Results

Up to four, in the groups **Result 1** to **Result 4**. A result exists when it has a formula.

| Setting | Key | What it is |
|---|---|---|
| Label ⇄ | `result1_label` | **Result** when empty |
| Formula | `result1_formula` | Over the names of the inputs: `price * quantity`, `IF(distance > 20; 500; 0) + weight * 30` |
| Unit ⇄ | `result1_suffix` | Written after the result: a currency, `m²` |
| Decimal places | `result1_decimals` | The most digits after the point, 0 to 20; 2 when empty. Rounded half away from zero, no zeros at the end |

Numbers, dates and yes or no are written as the language of the page writes them. A result there is none of is `—`: an input it needs is empty, or the formula divides by zero.

The [functions that come with the language](language.md#functions) work, over single values. The functions modules add do not: they are PHP, and a calculator runs in the browser too. `TODAY()` is the day the page was made.

### What is checked, and how it works

Publishing refuses a calculator with no result, and says the first thing that is wrong, with the number of the input or the result: a bad or repeated name, limits that cross, a formula that cannot be read or names what no input is called. The preview lists what is wrong in the block, in the language of the panel. Visitors are never shown an error: what cannot be used is left out, and a calculator with no result left is not on the page.

The server counts the first results, so the page is complete without JavaScript. In the browser the same checked formulas are [worked out by a script](language.md#in-the-browser) that gives the same answers; the formula's text is never run as code.

## The data format

The tree is the `layout` column of the page (JSON). It lives on the record, so a page and its blocks are saved in one transaction, and the [history](history.md) of a page, restoring a version, access rights and the API work for blocks as for any field.

```json
{
    "version": 1,
    "sections": [
        {
            "id": "s1",
            "settings": { "width": "default", "tone": "plain" },
            "columns": [
                {
                    "id": "c1",
                    "settings": { "span": 6 },
                    "screens": { "tablet": { "span": 12 }, "phone": { "order": 2 } },
                    "blocks": [
                        {
                            "id": "b1",
                            "type": "text",
                            "settings": { "html": { "en": "<p>Hello</p>", "de": "<p>Hallo</p>" } }
                        },
                        {
                            "id": "b2",
                            "type": "button",
                            "settings": {
                                "label": { "en": "Contact us", "de": null },
                                "link": { "type": "url", "url": "/contacts" },
                                "style": "primary",
                                "new_tab": false
                            }
                        }
                    ]
                }
            ]
        }
    ]
}
```

| Part | Rule |
|---|---|
| `version` | `1` (`Atrium\Admin\Builder\Layout::VERSION`). A tree of another version is not drawn |
| `sections` | A list, at most 100 |
| `columns` | A list in a section, at most 12 |
| `blocks` | A list in a column, at most 100 |
| `id` | 1 to 40 Latin letters, digits, `-` and `_`; unique in the whole tree. It stays with the node when it moves, so an editor can follow it |
| `type` | The key of a block type |
| section `settings` | `width`: `narrow`, `default`, `full`; `tone`: `plain`, `tinted` |
| column `settings` | `span`: 1 to 12 of the twelve columns of the row; 12 when absent |
| block `settings` | The values of the type's fields, by field name, in the shape the field keeps on a record (a link is `{"type": "url", "url": …}` or `{"type": "record", "model": …, "id": …}`, a gallery is a list of paths) |
| translatable setting | `{"en": …, "de": …}` by content language; `null` or absent: not written |
| `screens` | Of a section, a column or a block, optional: `desktop`, `tablet` and `phone`, each a map of the settings below. A setting that is `null` or absent is that of the wider screen |
| on a screen, every node | `visibility`: `shown`, `hidden`; `order`: its place among its neighbours, from 1 to as many as a list holds (100 sections, 12 columns, 100 blocks) |
| on a screen, a section | also `padding` (above and below) and `gap` (between columns): `none`, `small`, `medium`, `large` |
| on a screen, a column | also `gap` (between blocks), the same four; on `tablet` and `phone` also `span`, 1 to 12. The desktop width is `settings.span`; a phone without a `span` of its own takes 12 |

No other keys are allowed in a node.

### What is checked on save

Publishing, saving the form, the API and restoring a version check the whole tree: its shape, and the settings of every block against the validation rules of the type's fields and of the fields [every block gets](#settings-every-block-gets); then the type may refuse settings that do not go together. A setting none of these has is refused. For a translatable setting the default language must satisfy the rules; the others may be empty. The first problem is reported with its place: `Section 1, column 2, block 1 (Button): The Link field is required.`

A draft is checked only for its shape, the settings of sections and columns and the `screens` of every node: the settings of its blocks may be unfinished until it is published.

A block that arrives exactly as it is stored (the same id, type and settings) is not checked again; its `screens` always are. So a page stays editable after a module was removed: its blocks can be moved, kept or deleted. Restoring an old version that holds such a block is refused if the page does not have it any more.

The [API](configuration.md) reads and writes `layout` as an object. [Import and export](import-export.md) leave it out.

## How a page is drawn

`Atrium\Theme\Builder\LayoutRenderer` turns the sections into HTML:

```html
<div class="atrium-layout">
    <style>/* the grid, and the styles of the block types of this page */</style>
    <section class="b-section b-width-default b-tone-plain" data-section-id="s1">
        <div class="b-inner">
            <div class="b-column b-span-6" data-column-id="c1">
                <div class="b-block b-type-text" data-block-id="b1">…</div>
            </div>
        </div>
    </section>
    <script>/* the scripts of the block types of this page */</script>
</div>
```

- What a node sets per screen becomes classes of the grid (`b-tablet-span-12`, `b-phone-hidden`, `b-pad-large`), and nodes that were moved get their places as the custom properties `--b-order`, `--b-order-tablet` and `--b-order-phone`. It is plain CSS with media queries at 64rem and 40rem; no script takes part.
- Nothing in a block widens the page: a long word or address breaks, and a table or a piece of code wider than its column scrolls by itself.
- Styles and scripts are put into the page once per type that is drawn. A page loads nothing for types it does not use.
- A block whose [condition](#conditions) is not true is left out before its type is asked for anything.
- A block of an unknown type (its module is gone) is left out, and the log says so, once per type on a page. A block that throws an error is left out and logged too. The rest of the page is drawn.
- A theme of your own changes a block's look with a view of the same name in `resources/views/vendor/atrium-theme/builder/blocks/`.
- The templates of a page (**Page**, **Full width, no heading**, your [own ones](modules.md#page-templates)) get the drawn blocks as `$content`, and `$built` says the page is made of blocks.

To draw a tree of your own, call the renderer in a controller, before the view:

```php
use Atrium\Admin\Builder\Layout;
use Atrium\Theme\Builder\LayoutRenderer;

$content = app(LayoutRenderer::class)->render(Layout::sections($record->layout));
```

and give a record that field with `LayoutField::make('layout')` and an `array` cast.

Such a record gets the page editor with no more code: its edit form leads to `/admin/{module}/{id}/builder/{field}`. For a preview there, the model says how one of its records looks on the site by implementing `Atrium\Admin\Contracts\Previewable`:

```php
use Atrium\Admin\Builder\Layout;
use Atrium\Admin\Contracts\Previewable;
use Illuminate\Contracts\Support\Renderable;

class Landing extends Model implements Administrable, Previewable
{
    public function adminPreview(string $language): Renderable
    {
        $content = app(LayoutRenderer::class)->render(Layout::sections($this->layout));

        return view('landing', ['landing' => $this, 'content' => $content]);
    }
}
```

The application's locale is `$language` by then, and the record already holds the tree of the editor, which may be unsaved, so draw from its attributes and save nothing. The site's own page should be drawn by the same code. Without `Previewable` the editor shows the structure and the settings only.

Two things the blocks do not take part in yet: the site search does not look into them, and the automatic meta description is made from the **Text** field, so write one on the **SEO** tab.

## Registering your own block type

A type is a class that extends `Atrium\Admin\Builder\BlockType`:

```php
use Atrium\Admin\Builder\BlockType;
use Atrium\Admin\Fields\NumberField;
use Atrium\Admin\Fields\TextField;

final class PriceBlock extends BlockType
{
    public function label(): string
    {
        return __('acme-price::builder.label');
    }

    public function fields(): array
    {
        return [
            TextField::make('title')->label(__('acme-price::builder.title'))->required()->maxLength(255),
            NumberField::make('amount')->label(__('acme-price::builder.amount'))->required()->min(0),
        ];
    }

    public function translatable(): array
    {
        return ['title'];
    }

    public function view(): string
    {
        return 'acme-price::builder';
    }

    public function data(array $settings): ?array
    {
        $title = is_string($settings['title'] ?? null) ? $settings['title'] : '';
        $amount = $settings['amount'] ?? null;

        return $title === '' || ! is_numeric($amount) ? null : ['title' => $title, 'amount' => $amount];
    }

    public function styles(): array
    {
        return [__DIR__.'/../resources/css/price.css'];
    }
}
```

```blade
{{-- resources/views/builder.blade.php --}}
<p class="price"><span>{{ $title }}</span> <strong>{{ $amount }}</strong></p>
```

and is registered when the module boots:

```php
use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Hooks\Hooks;

$this->app->make(Hooks::class)->register(BlockTypes::REGISTRY, 'price', new PriceBlock, 90);
```

The editor, the check on save and the site know the type from this: a module needs no routes and no JavaScript of its own for the editor.

| Method | What it does |
|---|---|
| `label()` | The name in the editor's list, in the admin's language |
| `view()` | The Blade view of one block |
| `fields()` | The settings, as [form fields](modules.md). The field name is the key in `settings` |
| `translatable()` | The settings written per content language |
| `data($settings)` | What the view gets. Translatable settings arrive already in the visitor's language, or `null`. Return `null` to leave the block out. The stored tree may be older than your class: expect any setting to be missing or of another shape |
| `dataFor($settings, $context)` | Override instead of `data()` when the block needs to know its place: `$context->id`, `$context->span` (1 to 12) and `$context->settingsOf('type')`, the settings of the other blocks of the page by id |
| `variantBy()`, `variants()` | For settings that depend on one of them: the name of the choosing field and, for each of its values, a closure that returns the further fields |
| `settingsProblem($settings)` | What is wrong with settings that are each in order but do not go together, as a message in the admin's language; `null` when nothing is. Asked on publishing, not for a draft. Translatable settings arrive as stored, by language |
| `styles()`, `scripts()` | Paths of CSS and JavaScript files whose text goes into the page |
| `available()` | `false` while the module behind the type is not installed: the type is not offered and its blocks are not drawn |

Good to know:

- **A record picker.** A field that searches records on the server (`BelongsToField::searchRoute()`) uses the route `admin.site-builder.records` with `type` (your key) and `source`; the class implements `Atrium\Admin\Builder\SearchesRecords` and answers there, `null` for what it does not have or the user may not see.
- **The key** (`price`) is stored in pages: keep it stable.
- **The priority** (the last argument of `register`) orders the editor's list: the built-in types take 10 to 80, lower first. Registering a key that exists, with a higher priority, replaces that type and keeps its place.
- **Fields** that keep a plain value work in a block: text, number, checkbox, select, content, image, gallery, link, map and the like. Fields that need the record itself (links to many records, files of a record) do not. A select lists all of its options, so use it for lists of a reasonable size. A checkbox is stored as the editor sends it.
- **The view** is drawn on its own, before the page: `@push` and `@section` in it do not reach the page. Put styles and scripts into `styles()` and `scripts()`. `@once` works across the blocks of a page.
- **Escape** what you print with `{{ }}`: settings are typed by people.
- The files of `scripts()` must not contain the text `</script>`, nor those of `styles()` `</style>`: they are placed inside the tags.

### Settings every block gets

A module can add a setting to the blocks of every type, as the theme adds [conditions](#conditions). Register a closure that makes a field:

```php
use Atrium\Admin\Builder\BlockTypes;
use Atrium\Admin\Fields\TextField;
use Atrium\Admin\Hooks\Hooks;

$this->app->make(Hooks::class)->register(BlockTypes::FIELDS, 'anchor', fn () => TextField::make('anchor')->label('Anchor')->maxLength(64));
```

The value is kept in the block's `settings` under the field's name, so choose one no type uses, and reaches `data()` of the block with the rest. It is not translated. A rule of the field finds the record whose page is being checked in its `FieldContext`.

## For editors of the tree

The admin field describes itself to the screen that edits it. `LayoutField` gives these props:

| Prop | What it holds |
|---|---|
| `types` | `[{type, label, fields, variantBy, variants}]`: the block types that work now, with their fields in the same shape as on a record form; `translatable: true` marks the per-language ones. `variants` maps each value of the field `variantBy` to the fields that come with it. Fields with the attribute `group` are shown folded together under that heading |
| `blockFields` | The settings [every block gets](#settings-every-block-gets), as fields |
| `sectionFields`, `columnFields` | The settings of sections and columns, as fields |
| `screenFields` | What may be set per screen: `{"desktop": {"section": […], "column": […], "block": […]}, "tablet": …, "phone": …}`, as fields |
| `maxSections`, `maxColumns`, `maxBlocks`, `version` | The limits and the format version |
| `landingTemplates` | `[{template, name, description, picture}]`: the [landing templates](#landing-templates) on offer; `picture` is a `data:` address |
| `sectionLibrary` | `{categories: [{category, name}], sections: [{section, category, name, description, picture}]}`: the [ready sections](#ready-sections) on offer and the categories that have one, in order; `picture` is a `data:` address |

The editor takes a tree and sends back the whole tree. Everything it may rely on is the format above; the screens (`Pages/Admin/Builder/Editor.vue` and `Components/Admin/Builder`) can be replaced without touching the stored pages or the block types.

It talks to the panel with these routes, all under `/admin/{module}/{id}/builder/{field}` and all asking for `{module}.update`. A module whose records are only read (`isEditableInAdmin()` is false) answers 403; a field that is disabled, read-only or not on the edit form answers 404:

| Route | What it does |
|---|---|
| `GET` | The editor |
| `POST /preview` | The HTML of the record with the tree sent (`Previewable` only) |
| `PUT /draft`, `DELETE /draft` | Saves or removes the draft |
| `POST /publish` | Saves the field through the module's form |
| `GET /versions/{version}` | The tree of an earlier version |

`GET /admin/site-builder/records` with `type`, `source`, `q` and `page` searches the records a block setting chooses from; it answers 404 for a source the user may not see.

`POST /admin/site-builder/template` with `template` (the key) answers `{"tree": …}`, the copy for the page; it saves nothing of a page. A template that is not on offer answers 404, and it asks for a role that may write something.

`POST /admin/site-builder/section` with `section` (the key) answers `{"sections": […]}`, the copy of a ready section with new ids, for the editor to put where it was asked to; it saves nothing of a page. A section that is not on offer answers 404, and it asks for a role that may write something.

A draft is a row of `admin_revisions` marked with the name of the field. It is not a version: the history, the API and the count of versions kept leave it out. A record in the [trash](history.md#trash) keeps it, and it goes when the record is deleted for good. It is kept for modules that keep no versions too.

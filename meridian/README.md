# Meridian

A serious corporate theme for Synaptik CMS: navy and brass, serif headings, light and dark modes that follow the visitor's device. It is designed to be built with the **Visual Page Builder** plugin, but works without it.

![Home](screenshots/01-accueil-institutionnel.png)

## The short version

1. Activate **Meridian** in the admin (Themes).
2. Activate the **Visual Page Builder** plugin (optional but recommended).
3. Create a page, choose the template **Meridian - Sections (Page Builder)**, then build it from sections.
4. Change colours and fonts in `css/style.css`, the variables at the top (see "Customising").

Everything else is optional.

## Demo content (fastest way to start)

Requires Synaptik CMS 1.4.9 or later. After activating the theme, open **Admin → Appearance → Themes** and click **Install demo content** on the theme card. A window lets you choose what to apply:

- **Demo menu and display settings**: replaces the main menu and sets the per-page counts and labels the demo uses.
- **Demo site title, tagline, footer and contact email**: replaces your site identity with fictional details.

It creates the About, Services, Pricing, Insights (blog), Work (portfolio), Contact and Legal notice pages, four articles, three projects, their images, categories, tags and the menu. If the **Visual Page Builder** plugin is active, it also builds the home page and the About, Services, Pricing and Contact pages from sections; without the plugin those pages show their plain text instead.

What it never does: overwrite an existing page, article or project (an item with the same URL is skipped), or touch your own content. Everything it creates is fictional (names, address, phone, email), so replace it with your own.

To undo, click **Remove demo content** on the same card. It deletes only the items and images it created, and restores the menu and settings it changed (unless you modified them since). Your own content stays.

---

## What is in the folder

```
meridian/
  theme.json              theme manifest
  functions.php           helpers and translation loader
  header.php, footer.php  site frame (menu, footer, search)
  home.php                home page (uses the "home" builder layout)
  404.php
  content-*.php           article, page, project and list views
  page-templates/         templates you pick per page
  partials/               cards, page header, item footer, CTA band
  builder/                Visual Page Builder sections
  lang/                   theme strings (en, fr, es)
  css/style.css           all the styling
  js/script.js            header shadow and mobile menu
  screenshots/            marketing captures
```

## Page templates

Pick one in the page editor, "Template" field.

| Template                 | Use it for                                                         |
| ------------------------ | ------------------------------------------------------------------ |
| Sections (Page Builder)  | Landing pages, about, services, pricing: any page made of sections |
| Full width               | A page whose content spans the whole width                         |
| Content with sidebar     | Long text with a side column                                       |
| Contact                  | Page with the contact form                                         |
| Blog (all articles)      | A page listing every article                                       |
| Portfolio (all projects) | A page listing every project                                       |

Each template first tries to render a Page Builder layout for the page. If none exists, it falls back to the regular page content.

## Building pages with the Visual Page Builder

Open the builder on a page, add sections, fill in the fields. The home page uses the layout named `home`.

### The 18 sections

| Section             | What it does                                                                                                 |
| ------------------- | ------------------------------------------------------------------------------------------------------------ |
| Masthead            | Large hero with title, lead, two buttons, a layout choice and an optional image                              |
| Page banner         | Compact title band for inner pages                                                                           |
| Key figures         | Row of big numbers with labels                                                                               |
| Text section        | Title, lead and free text                                                                                    |
| Image and text      | Two columns, image on either side                                                                            |
| Services grid       | Cards with icon, title and text (2 to 4 columns)                                                             |
| Process steps       | Numbered steps                                                                                               |
| Testimonials        | Quote cards                                                                                                  |
| Team                | People cards with photo, name and role                                                                       |
| FAQ                 | Collapsible questions                                                                                        |
| Pricing plans       | Plans with price, feature list and button; one can be highlighted                                            |
| Call-to-action band | Title, text and button on a coloured band                                                                    |
| Contact panel       | Address, email and phone next to the contact form                                                            |
| Latest posts        | The most recent articles or projects, with the number you choose                                             |
| Logo strip          | A row of client logos                                                                                        |
| Image banner        | Full-width image with optional shade, title, text and button                                                 |
| Free grid (canvas)  | Your own columns, filled with small blocks: heading, text, image, button, list, quote, card, divider, spacer |
| Spacer              | Vertical space (S, M, L)                                                                                     |

Every section has a **background** choice: light, tint, navy or steel. Alternate them to give the page rhythm; two light sections in a row look like one long section.

### Starter layouts

When you create a layout you can start from one of seven starters: blank, landing, about, services, pricing, contact, news. They contain realistic placeholder text in English, French and Spanish. Replace it with your own.

### Links

In a link field you can type `@home`, `@articles`, `@projects` or `@page:slug` (for example `@page:contact`) instead of a URL: the theme turns it into the right address, even when the site lives in a sub-folder.

### Icons

The services section uses a built-in set of 12 icons: shield, chart, users, globe, briefcase, gear, layers, target, lock, clock, mail, check. They are defined in `functions.php` (`mr_icons()`), so adding one is a single line there.

## Customising

### Colours, fonts, sizes

Open `css/style.css`. Everything is driven by variables in the first `:root` block:

```css
--mr-accent:  #1d5fa8;   /* links, buttons */
--mr-navy:    #0f2a4a;   /* dark sections, footer */
--mr-brass:   #a97a2f;   /* small accents, quotes, eyebrows */
--mr-font-head: Georgia, serif;
--mr-wrap:    1180px;    /* page width */
--mr-read:    760px;     /* reading width of articles */
--mr-radius:  6px;
```

Change a value and the whole theme follows, including shortcodes, tabs, columns and the search overlay (the core tokens such as `--color-primary` are mapped onto these variables).

### Dark mode

The dark palette is the second block (`@media (prefers-color-scheme: dark)`), repeated under `:root[data-theme="dark"]`. If you edit one, edit the other. To remove dark mode entirely, delete both blocks.

### Fonts

The theme uses system fonts (no download, fast). To use a web font, load it from your own server, then change `--mr-font-head` and `--mr-font-body`.

### Logo, menu, footer text

- Logo and site name come from the CMS settings.
- The menu is the CMS menu (Menu builder).
- The footer shows the site name, description, the menu and the footer content set in the settings.

### Changing the markup of a section

Each section is one PHP file in `builder/` (for example `builder/services.php`). Edit the HTML there. The shared helpers are in `builder/lib.php`. Section fields, labels and options are declared in `builder/manifest.php`; their names in the editor come from `builder/lang/`.

### Adding a section

1. Create `builder/my_section.php`, copying a small one such as `builder/spacer.php`.
2. Declare its fields in `builder/manifest.php`, copying an existing entry.
3. Add its labels to `builder/lang/en.json`, `fr.json`, `es.json`: `vpb_t_my_section` for the name, `vpb_f_<field>` for each field.

### Partials

Cards in lists and shortcodes come from `partials/article-card.php` and `partials/project-card.php`. The page title band comes from `partials/page-header.php` (it includes the breadcrumb), the author/date/tags block from `partials/item-footer.php`.

### Translations

Theme strings live in `lang/en.json`, `lang/fr.json`, `lang/es.json` (keys start with `mr_`). In templates use `__t('mr_key', 'Fallback')`. Edit the JSON keys by hand and keep the three files in sync.

## Styled CMS features

Callouts, quotes, buttons, table of contents, collapsible columns, tabs, tables, galleries, related items, custom fields, contact form, tags, pagination and the search overlay are all styled, in light and dark. To check a change, create a page that uses each one (callouts with `:::tip ... :::` or `[callout]`, collapsible columns, tab groups, a table):

![Callouts](screenshots/04-callouts-citations-boutons.png)
![Columns, tabs, tables](screenshots/05-colonnes-onglets-tableaux.png)

## Good to know

- Do not link `css/style.css` or `js/script.js` yourself: the CMS loads them.
- The theme needs JavaScript only for the header shadow and for closing the mobile menu. The menu itself works without JavaScript.
- If you modify the theme, copy it under a new folder name and change `folder` and `name` in `theme.json`, otherwise a theme update will overwrite your changes.

## Troubleshooting

| Problem                                         | Fix                                                                             |
| ----------------------------------------------- | ------------------------------------------------------------------------------- |
| The sections list is empty in the builder       | Check that the Visual Page Builder plugin is active and the theme is Meridian   |
| My page shows plain content instead of sections | Set the page template to "Meridian - Sections (Page Builder)" and save a layout |
| A CSS change does not show                      | Reload without cache; the page cache is refreshed when theme files change       |

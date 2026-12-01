# Presence Theme — User Guide

**Presence** is a corporate theme for individual practices — therapists, coaches, consultants, private practitioners. Slate-blue and terracotta palette, light editorial typography, a soft circle motif, and gentle scroll-in animations. It includes a customizable home page and three page templates: Approach, Sessions/pricing and Contact.

---

## Installation

1. Go to **Admin → Appearance → Import Theme**
2. Upload `presence.zip`
3. Click **Activate**

Or manually: copy the `presence/` folder into `theme/` and activate from the theme manager.

---

## Demo content (fastest way to start)

Requires Synaptik CMS 1.4.9 or later. After activating the theme, open **Admin → Appearance → Themes** and click **Install demo content** on the theme card. A window lets you choose what to apply:

- **Demo menu and display settings**: replaces the main menu and sets the per-page counts and labels the demo uses.
- **Demo site title, tagline, footer and contact email**: replaces your site identity with fictional details.

It creates the `home-data` page with the hero, stats, approach items and testimonials filled in, the Approach, Sessions, Contact, Questions (FAQ) and Legal notice pages, nine articles (Reflections), three projects (Groups), their images, categories, tags and the menu. It also adds the custom fields the theme reads, so you can see exactly how each field is used.

What it never does: overwrite an existing page, article or project (an item with the same URL is skipped), or touch your own content. Everything it creates is fictional (names, address, phone, email), so replace it with your own.

To undo, click **Remove demo content** on the same card. It deletes only the items and images it created, and restores the menu and settings it changed (unless you modified them since). Your own content stays.

---

## Quick overview — how it all fits together

Presence has **three kinds of content**:

- **Regular content** (articles, projects, pages) — you create these the normal way in the admin.
- **Home page data** — hero text, stats, approach teaser and testimonials, entered once on a special page called `home-data`. The home page reads that page automatically.
- **Page templates** — the *Approach* and *Sessions* templates turn a normal page into a structured section (a grid of cards, a pricing table…) by reading a few Custom Fields you fill in on that page.

So the usual workflow is: fill in site identity → create the `home-data` page → optionally add an Approach and/or Sessions page → done.

---

## Step 1 — Site identity

Go to **Admin → Settings → General**.

**Site title** → Your name or practice name. Used as the big headline on the home page.
**Site description** → A one-line summary, used by search engines and as a fallback for the hero text if you leave `intro` empty.
**Site logo** → Shown in the header.

Go to **Admin → Settings → Contact** and set **Contact email** — it appears in the header top bar automatically.

---

## Step 2 — Create the home-data page (the important one)

**Admin → Content → Pages → Add new page**

Set the title to exactly: `home-data`

That's the only thing that matters for this page. Presence finds it automatically by slug or title (`home-data`, `about` and `a-propos` all work). You do not need to publish it or add it to the menu — it's a data container, not a page anyone visits directly.

---

## Step 3 — Set up the custom fields (once)

Go to **Admin → Settings → Custom Fields → Pages** and add these fields, one at a time:

| Label            | Key (type this exactly) | Type       |
| ---------------- | ----------------------- | ---------- |
| Tagline          | `tagline`               | Short text |
| Intro            | `intro`                 | Long text  |
| Stats            | `stats`                 | Short text |
| Phone            | `phone`                 | Short text |
| Address          | `address`               | Short text |
| Approach items   | `approach_items`        | Long text  |
| Testimonials     | `testimonials`          | Long text  |
| CTA Title        | `cta_title`             | Short text |
| CTA Text         | `cta_text`              | Long text  |
| CTA Button label | `cta_button`            | Short text |

Save. Then open `home-data` for editing and fill these in from the **Custom Fields** tab.

### Tagline

The small eyebrow label shown above the headline.
Example: `Gestalt therapy · Berlin`

### Intro

The paragraph under the headline. Falls back to your site description if left empty.
Example:

```
A warm, confidential space to explore what's really going on — for individuals
and couples, in person or online.
```

### Stats

Two to four key numbers under the headline. Pipe-separated, each one is a value followed by a label.

Format: `value label | value label | value label`

Example:

```
15+ years | 500+ sessions | 98% satisfaction
```

Leave empty to hide the stats row.

### Phone

Shown in the header top bar and again in the footer. Leave empty to hide it.

### Address

Shown in the footer only. Leave empty to hide it.

### Approach items

Feeds the "How I work" section on the home page. One row per line: `icon | title | description`

```
heart | Person-centred | Every session follows what's alive for you, not a fixed script.
compass | Here and now | We work with what's present in the room, not just the past.
users | Relational | Change happens through genuine contact, not analysis alone.
```

Available icons: `circle`, `circles`, `heart`, `compass`, `anchor`, `message`, `users`, `user`, `eye`, `sun`, `cloud`, `wind`, `sliders`, `check`, `check-circle`, `arrow-right`, `calendar`, `clock`, `map-pin`, `phone`, `mail`, `star`, `book-open`, `shield`, `target`, `layers`. Leave the icon blank to fall back to a plain circle.

**Notes:** lines starting with `#` are skipped (use them as comments). Blank lines are ignored.

### Testimonials

One row per line: `quote | name | role`

```
Working with them changed how I show up in my relationships. | Claire M. | Client since 2023
I finally feel heard, not just listened to. | Antoine R. | Client since 2024
```

### CTA Title / CTA Text / CTA Button label

The call-to-action banner shown near the bottom of the home page (and on the Approach/Sessions templates — see below). Leave `CTA Title` empty to hide the banner entirely. The button links to your Contact page automatically (any page whose slug or title contains "contact"); if `CTA Button label` is empty it defaults to "Get in touch".

---

## Step 4 — Navigation

Go to **Admin → Edit Menu**. A typical structure:

```
Home
Approach       ← link to your Approach page (see below)
Sessions        ← link to your Sessions page (see below)
Articles
Contact
```

---

## Step 5 — Footer

Go to **Admin → Settings → Footer** and set your copyright line (`{year}` is replaced with the current year). Add your social links under **Admin → Settings → Social** — they appear in the footer automatically.

---

## What the home page shows automatically

- **Hero** — tagline, headline (site title), intro paragraph, stats row, and a "Get in touch" / "Learn more" button pair.
- **Approach section** — the grid built from `approach_items`, if filled.
- **Testimonials section** — the grid built from `testimonials`, if filled.
- **CTA banner** — if `cta_title` is filled.
- **Articles section** — your most recent articles, only if **Settings → Homepage → Show articles** is enabled and each article isn't individually hidden from the homepage.
- **Projects section** — same as above, controlled by **Settings → Homepage → Show projects**.

If none of the above has any content, the home page shows a plain "No content published yet" placeholder instead of an empty page.

---

## Optional: Approach page template

Use this for a dedicated, longer "How I work" / "My approach" page (separate from the short teaser on the home page).

1. **Admin → Content → Pages → Add**
2. Title: `Approach` (or anything)
3. Template dropdown: `Approach`
4. Write an optional intro in the main editor — it's rendered above the grid
5. Fill the Custom Fields below, then publish

| Label              | Key                | Type       |
| ------------------ | ------------------ | ---------- |
| [Approach] Eyebrow | `approach_eyebrow` | Short text |
| [Approach] Title   | `approach_title`   | Short text |
| [Approach] Intro   | `approach_intro`   | Long text  |
| [Approach] Items   | `approach_items`   | Long text  |
| [CTA] Title        | `cta_title`        | Short text |
| [CTA] Text         | `cta_text`         | Long text  |
| [CTA] Button label | `cta_button`       | Short text |

- **[Approach] Title** falls back to the page title if left empty.
- **[Approach] Items** uses the same `icon | title | description` format as the home page's `approach_items` field (see above) — they're independent fields, so this page can list different or more detailed items than the home page teaser.
- **[CTA] …** fields work exactly like the home page's CTA banner.

---

## Optional: Sessions page template

Use this for a "How sessions work" page with a numbered process and a pricing table.

1. **Admin → Content → Pages → Add**
2. Title: `Sessions` (or anything)
3. Template dropdown: `Sessions`
4. Fill the Custom Fields below, then publish

| Label                      | Key                        | Type       |
| -------------------------- | -------------------------- | ---------- |
| [Sessions] Eyebrow steps   | `sessions_steps_eyebrow`   | Short text |
| [Sessions] Title steps     | `sessions_steps_title`     | Short text |
| [Sessions] Steps           | `sessions_steps`           | Long text  |
| [Sessions] Eyebrow pricing | `sessions_pricing_eyebrow` | Short text |
| [Sessions] Title pricing   | `sessions_pricing_title`   | Short text |
| [Sessions] Intro pricing   | `sessions_pricing_intro`   | Long text  |
| [Sessions] Pricing         | `sessions_pricing`         | Long text  |
| [Sessions] Footnote        | `sessions_footnote`        | Long text  |
| [CTA] Title                | `cta_title`                | Short text |
| [CTA] Text                 | `cta_text`                 | Long text  |
| [CTA] Button label         | `cta_button`               | Short text |

### Steps field

A numbered process (e.g. "1. Get in touch → 2. First session → 3. Ongoing work"). One row per line: `title | description`

```
Get in touch | Reach out by phone or the contact form to set up a first appointment.
First session | We talk through what brings you here — no commitment beyond that.
Ongoing work | Weekly or biweekly sessions, at a pace that works for you.
```

Numbers (01, 02, 03…) are added automatically — don't include them in the title.

### Pricing field

One row per line, six parts separated by `|`:

```
name | duration | price | note | description | featured
```

- **name** — plan/session name
- **duration** — e.g. `50 min` — leave blank if not applicable
- **price** — e.g. `€70` or `On request`
- **note** — a small badge above the card title, e.g. `First session`, `Most popular` — leave blank for none
- **description** — one line under the price
- **featured** — put the word `featured` in this column to highlight that card, leave blank otherwise

Example:

```
Individual session | 50 min | €70 | | Standard one-to-one session. |
Couples session | 75 min | €95 | Popular | For two people, in person or online. | featured
First session | 60 min | €60 | New clients | A longer first meeting to get to know each other. |
```

Every card gets a "Get in touch" link to your Contact page automatically.

### Footnote field

Optional small print shown under the pricing grid, e.g. `Sliding-scale rates available on request.`

---

## Contact page

Create a page titled or slugged "contact" and choose the **Contact** page template. It shows your phone, address and email (from the home-data page and the site settings) next to the contact form. Every "Get in touch" button in the theme links to it automatically.

---

## Search

The header has no search button by default. If you want the search icon, enable it in the site settings (Show search icon).

---

## Translations

The theme ships its own English, French and Spanish strings in `lang/`. Edit those files to change any wording; core language files are never touched.

# Perpetual Memorial Park — WordPress theme and content

A classic (non-block) WordPress theme carrying the Perpetual Memorial Park
design, plus a content file that fills a fresh site with the whole prototype in
both languages. No build step: the theme ships plain PHP templates and the
prototype's own CSS and JS in `pmp-theme/assets/`.

- Theme name: **Perpetual Memorial Park**
- Slug / text domain: `pmp`
- Version: **1.2.0**
- Requires: WordPress 6.0+, PHP 7.4+
- Optional but recommended: **Polylang** (free) for the English/中文 pairing

## What is in this folder

| File | What it is |
| --- | --- |
| `pmp-theme/` | The theme. Copy this into `wp-content/themes/`. |
| `pmp-content.xml` | Every page, park, FAQ and promotion, in English and 中文, as a WordPress import file. |

## How the site is divided

The layouts are fixed in the theme so the design cannot drift. What changes is
the content, and it lives in two places:

**Pages** hold the prose. Editing a page in wp-admin changes the words on that
page and nothing else.

**Post types** hold the things that repeat, so each one is edited once and
appears wherever the design shows it:

| Post type | Drives | Appears on |
| --- | --- | --- |
| **Parks** | The three memorial parks | Our Parks (full sections), Home (the index of three) |
| **FAQs** | Every question and answer | FAQ, grouped by the Group field |
| **Promotions** | Current offers | Promotions |
| **Products** | The full price list | All Products & Pricing |
| **Halls** | Columbarium halls | Urn Compartments |

Parks, FAQs, promotions and halls have no page of their own, exactly as in the
design — they are pieces of a page, so they are edited in wp-admin and shown
where the design shows them. Products keep their own pages.

## Install

### 1. The theme

1. Copy `pmp-theme` into `wp-content/themes/`, so you have
   `wp-content/themes/pmp-theme/style.css`.
2. **Appearance → Themes**, activate **Perpetual Memorial Park**.

### 2. Polylang, before importing

Install and activate **Polylang**, then run its setup wizard and add:

- **English** (`en_GB`) — set as the default language
- **中文** (`zh_CN`)

Do this *before* the import. The content file pairs each English page with its
Chinese twin, and Polylang has to exist for those pairs to be recorded.

### 3. The content

**Tools → Import → WordPress** (install the importer plugin when prompted),
upload `pmp-content.xml`, assign the posts to your admin user and tick
**Download and import file attachments**.

That single import creates:

- 28 pages — 14 English, 14 中文 — each already paired with its translation
  and already carrying the right page template
- 3 parks, 17 FAQs and 5 promotions, in both languages
- The **Primary** menu, with all 13 items

### 4. Settings

1. **Settings → Reading** → *A static page* → Homepage: **Home**.
   The splash intro only runs on the front page.
2. **Settings → Permalinks** → *Post name*, then Save (this also rebuilds the
   language URLs).
3. **Appearance → Menus** → assign **Primary** to the *Primary* location.

### 5. Images

The prototype points at images still hosted on `cms.perpetual.com.my`. To pull
them into the Media Library:

- **Tools → PMP Media**, run *Import media*, then *Rewrite media URLs*; or
- on a server with WP-CLI:

```bash
wp pmp import-media && wp pmp rewrite-media
```

The rewrite step also hangs each imported picture on the park or promotion that
named it, as its featured image.

## Editing, day to day

- **A park's details** — Parks → the park. The eyebrow line is built from
  Descriptor, Established Year, Acreage and Tenure; the bullet list in the
  editor becomes the ticked checklist; Address, Opening Hours, Google Maps and
  Waze fill the panel beneath it.
- **A new FAQ** — FAQs → Add New, write the question as the title and the
  answer as the content, and pick a Group. It appears in that group on the FAQ
  page, in menu order.
- **A promotion** — Promotions → Add New, pick the park, write the summary in
  the Excerpt box, set a featured image.
- **A page's words** — Pages → the page.

Every one of these exists twice, once per language. Use the Polylang column in
the list screens to move between a post and its translation.

## The Chinese side

`pmp-theme/languages/zh_CN.po` and `.mo` carry the Chinese for the words the
theme itself writes — buttons, labels, the "Est. 1994" line. They were taken
from the approved Chinese of the prototype's own pages, not translated afresh.

A little over fifty strings had no paired Chinese in the prototype and are
listed at the end of the `.po` file, marked `fuzzy`, still in English. Fill
those in and rebuild:

```bash
python scripts/build-translations.py
```

## Rebuilding the content file

`pmp-content.xml` is generated from the prototype in the repository root:

```bash
python scripts/build-wxr.py
```

Re-importing an updated file over an existing site updates the posts it already
created rather than duplicating them.

## Notes for whoever maintains this

- `inc/render.php` holds every helper that turns a post type into markup. A
  helper returns an empty string when there is nothing published, and the
  template simply omits that section.
- `inc/import-content.php` runs after an import and gives each Chinese post the
  slug its English twin took first, so a translation pair shares one slug.
  Re-run it any time with `wp pmp fix-slugs`.
- Theme strings are loaded on `wp` as well as `after_setup_theme`, because
  Polylang settles the language from the query on pages whose URL does not
  carry it.

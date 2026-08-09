# Perpetual Memorial Park — WordPress Theme

Classic (non-block) WordPress theme packaging the Perpetual Memorial Park prototype. No build step: the theme ships plain PHP templates plus the prototype's compiled CSS/JS in `pmp-theme/assets/`.

- Theme name: **Perpetual Memorial Park**
- Slug / text domain: `pmp`
- Version: 1.0.0
- Requires: WordPress 6.0+, PHP 7.4+

## 1. Install the theme

1. Copy the whole `pmp-theme` folder into your site's `wp-content/themes/` directory, so you end up with `wp-content/themes/pmp-theme/style.css`.
2. In wp-admin go to **Appearance → Themes** and activate **Perpetual Memorial Park**.
3. Activating registers two custom post types: **Products** (`pmp_product`) and **Promotions** (`pmp_promotion`). Both appear in the admin menu.

## 2. Create the pages

Create these pages under **Pages → Add New**. Page slugs are suggestions; the menu (step 3) is what actually wires navigation together.

| Page | Template | Notes |
| --- | --- | --- |
| Home | Default | Set as static front page (below); renders `front-page.php` with the splash intro |
| All Products & Pricing | **Products Catalog** | Assign the template in the Page Attributes box; lists imported `pmp_product` posts |
| About | Default | Content pasted from prototype (see Migration notes) |
| Landed Burial Plots | Default | " |
| Urn Compartments | Default | " |
| HDL · Heng Ding Lou | Default | " |
| Promotions | Default | " |
| Our Parks | Default | " |
| Traditions | Default | " |
| News & Events | Default | " |
| Perpetual Care | Default | " |
| FAQ | Default | " |
| Contact | Default | " |

Then go to **Settings → Reading**, choose **A static page**, and set **Homepage** to the Home page you created. The splash animation only runs on the front page.

## 3. Set up the menu

1. Go to **Appearance → Menus**, create a menu (e.g. "Primary").
2. Assign it to the **Primary** theme location.
3. Recreate the prototype's nav order:
   - About
   - Plan Ahead *(parent item — a Custom Link with `#` works)* with children:
     - All Products & Pricing
     - Landed Burial Plots
     - Urn Compartments
     - HDL · Heng Ding Lou
     - Promotions
   - Our Parks
   - Traditions
   - News & Events
   - Perpetual Care
   - FAQ
   - Contact

If no menu is assigned, the header falls back to the prototype's static links.

## 4. Import the products

The product data lives in `research/products.json` in the prototype repo (151 products across Kulai, Ulu Choh and Ipoh). Products are keyed by their source URL (`_pmp_source_url`), so the import is safe to re-run: existing products are updated in place, new ones are created, nothing is duplicated.

**With WP-CLI (preferred):**

```sh
# Copy products.json somewhere on the server first, then:
wp pmp import-products /path/to/products.json

# Preview what would change without writing:
wp pmp import-products /path/to/products.json --dry-run
```

**Without WP-CLI:** go to **Tools → PMP Product Import**, upload `products.json`, and click *Import products*. Requires an administrator account.

Each imported product gets: title, park (`_pmp_park`), category (`_pmp_category`), plot/compartment type (`_pmp_type`), the three price fields (immediate / pre-plan / instalment), Chinese name, status, and source URL. You can edit any of these afterwards in the product's meta box.

## 5. Customizer settings

Under **Appearance → Customize**, the theme adds contact settings used by the top bar, header CTA and footer:

| Setting | Default |
| --- | --- |
| Hotline | `1300 88 8889` |
| WhatsApp number | `60182868889` |
| Email | `info@perpetual.com.my` |
| Opening hours | `Parks open 9am–5pm, every day` |
| Chinese site URL | `https://www.perpetual.com.my/` |

The **Chinese site URL** is what the top bar's 中文 link points at. It ships pointing
at the legacy live site — repoint it once the Chinese pages exist in this install
(or at the `zh/` build of the prototype if that is hosted separately).

WhatsApp CTAs throughout the theme are built from the WhatsApp number, so changing it once updates every button.

## Migration notes

### Porting inner page content

The prototype HTML pages (`about.html`, `traditions.html`, `faq.html`, etc.) are the source of truth for content. For each WordPress page, copy the markup **inside `<main id="main">`** from the corresponding prototype file and paste it into the page editor in HTML mode (Classic editor "Text" tab, or a Custom HTML block). The theme's stylesheet is the same `assets/css/main.css` the prototype uses, so the pasted sections render identically. Do not paste the header, top bar, splash or footer — the theme templates provide those.

Fix internal links as you paste: prototype links like `about.html` should become WordPress permalinks (`/about/`).

### Brand assets are bundled — do not strip them

`pmp-theme/assets/img/` ships eight brand files: `perpetual.svg`, `perpetual-en.svg`,
`perpetual-zh.svg`, `perpetual-shape.svg`, `bg-enter.webp`, `bg-enterM.webp`,
`bg-pattern2.webp` and `favicon.ico`. These **must stay with the theme**.

The opening splash reveals the entry photograph through `perpetual-shape.svg` used as
a CSS mask, and browsers enforce CORS on mask images — served cross-origin the mask
silently fails and the splash degrades to a flat coloured panel. The same applies to
the header plaque logos, which are CSS backgrounds. Keeping these files local also
means the site does not break if the legacy CMS goes offline.

### Photography that is still hotlinked

Page content pasted from the prototype references photographs on
`https://cms.perpetual.com.my/assets/images/...`. Fine for staging; before launch,
upload them to the Media Library and update the URLs:

- Hero/garden visuals (`heng-ding-lou/1k_PMP-Garden-Visual-1.jpg`, the HDL banner webp)
- Product card images (`product/plot-img*.jpg`, `product/_card800X560/...webp`)
- Park/location photos (`location/locations-product-{kulai,uluchoh,ipoh}.png` — note
  these are 290×320 portrait crops; request landscape renditions for the 16:10 cards)
- News/ceremony photography (`news-release/_card800X560/...webp`)
- Product photos for imported `pmp_product` posts are added as featured images
  (the JSON export carries no image URLs, so they are assigned manually in wp-admin).

**Can stay external:**

- Google Fonts (`fonts.googleapis.com` — Cormorant Garamond, Inter, Ma Shan Zheng, Noto Serif SC). The theme enqueues the exact prototype URL. Self-host later if required by privacy policy.
- WhatsApp (`wa.me`) and social profile links — these are outbound links, not assets.

### Chinese pages

The prototype has a parallel `zh/` site. The theme itself is single-language with bilingual brand strings baked into templates. To publish the Chinese pages, create additional WordPress pages and paste content from the `zh/*.html` prototype files the same way, or introduce a multilingual plugin (Polylang/WPML) as a later phase.

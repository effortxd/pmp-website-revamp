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

WhatsApp CTAs throughout the theme are built from the WhatsApp number, so changing it once updates every button.

## Migration notes

### Porting inner page content

The prototype HTML pages (`about.html`, `traditions.html`, `faq.html`, etc.) are the source of truth for content. For each WordPress page, copy the markup **inside `<main id="main">`** from the corresponding prototype file and paste it into the page editor in HTML mode (Classic editor "Text" tab, or a Custom HTML block). The theme's stylesheet is the same `assets/css/main.css` the prototype uses, so the pasted sections render identically. Do not paste the header, top bar, splash or footer — the theme templates provide those.

Fix internal links as you paste: prototype links like `about.html` should become WordPress permalinks (`/about/`).

### Assets that are currently hotlinked

The prototype (and therefore pasted page content) hotlinks these external assets. Fine for staging; for production, move the images into the WordPress Media Library and update the URLs:

**Move to the Media Library:**

- All imagery under `https://cms.perpetual.com.my/assets/images/...` — this includes:
  - Hero/garden visuals (`heng-ding-lou/1k_PMP-Garden-Visual-1.jpg`, HDL banner webp files, HDL logo)
  - Product card images (`product/plot-img*.jpg`, `product/_card800X560/...webp`)
  - Park/location photos (`location/locations-product-{kulai,uluchoh,ipoh}.png`)
- The favicon (`https://www.perpetual.com.my/favicon.ico`) and logo (`https://www.perpetual.com.my/perpetual.svg`) — bundle locally or upload to Media Library.
- Product photos for imported `pmp_product` posts should be added as featured images (the JSON export contains no image URLs, so images are assigned manually in wp-admin).

**Can stay external:**

- Google Fonts (`fonts.googleapis.com` — Cormorant Garamond, Inter, Ma Shan Zheng, Noto Serif SC). The theme enqueues the exact prototype URL. Self-host later if required by privacy policy.
- WhatsApp (`wa.me`) and social profile links — these are outbound links, not assets.

### Chinese pages

The prototype has a parallel `zh/` site. The theme itself is single-language with bilingual brand strings baked into templates. To publish the Chinese pages, create additional WordPress pages and paste content from the `zh/*.html` prototype files the same way, or introduce a multilingual plugin (Polylang/WPML) as a later phase.

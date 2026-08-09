# Perpetual Memorial Park — Website Revamp (prototype)

A complete redesign of perpetual.com.my as a fast, SEO-friendly bilingual static
site in the official brand palette (deep forest structure · burnt orange #ba4a00
from the logo · amber #f5b041 · cream paper) with editorial typography
(Cormorant Garamond + Inter + Noto Serif SC, Ma Shan Zheng brush for marks).
Built Aug 2026 from a full crawl of the live site, its social channels, Google
reviews and competitor teardowns — every fact, price, address and Chinese name
verified against published Perpetual content (see `research/`).

## View it

```bash
python "C:/Users/Jesmon/PMP - Revamp/serve.py" 8123
```

(`serve.py` sends no-cache headers so edits always show. Or just open `index.html`.)

## Pages (14 EN + 14 中文 in `zh/`)

index · about · perpetual-care (charity, "We Give What We Take") ·
**products (all 151 real SKUs with published 3-tier pricing, filterable,
regenerate via `python scripts/build-products.py`)** ·
landed-plots · urn-compartments · heng-ding-lou (HDL 恒定楼 "The Terrace of
Eternal Faith") · promotions (5 real current promos) · locations (3 parks with
the brand's own drone/statue videos + HQ + 2 galleries) · traditions ·
news-events (ritual calendar + press) · faq (17 real FAQs) · contact
(WhatsApp-first + find-your-plan helper) · careers (11 real openings)

## Key improvements over the live site

- Contact details (hotline 1300 88 8889, WhatsApp, email, hours) surfaced
  site-wide instead of buried in JS-only FAQ accordions.
- All content in real HTML — the live Nuxt SPA serves "0 of 0 results" to
  search engines; this prototype is fully indexable and works without JS.
- The three parks differentiated by scale and product mix (incl. the fact,
  never stated on the live site, that plots are Kulai/Ipoh-only and HDL is
  at Kulai).
- Feng shui, pre-planning (0% instalments) and the Perpetual Care charity
  given real narrative weight; calm, dignity-first voice — no urgency,
  no countdowns.
- WCAG-minded: one h1/page, alt text everywhere, keyboard accordions/menus,
  contrast-checked hovers, reduced-motion support, 375px-clean layouts.

## Structure

- `assets/css/main.css` — full design system (tokens + components)
- `assets/js/main.js` — nav, reveal, accordion, floating WhatsApp (all optional)
- `templates/_page-shell.html` — canonical header/footer shell
- `design-system/MASTER.md` — merged brand + ui-ux-pro-max spec
- `research/` — content inventory, page briefs (ground truth), image bank

Images are hotlinked from cms.perpetual.com.my (the brand's own CMS) for the
prototype; swap for exported assets in production.

## Decisions to confirm with the business

1. **Land tenure wording** — live site says "freehold"/"permanent land titles"
   inconsistently; prototype claims freehold for Kulai only.
2. **Footer legal line** — kept "© 2026 Perpetual Memorial Park (548627-P)" to
   match the live site; the registered entity is EPERPETUAL SDN BHD
   200101012870 (548627-P) — legal should confirm the correct attribution.
3. **Prices** — all shown figures are already published on the live site,
   framed as "from RM…" + "indicative" footnotes; confirm before launch.
4. **HDL Chinese name** — 恒定楼 confirmed against the official logo
   ("The Terrace of Eternal Faith"); press coverage that wrote 恒鼎楼 is wrong.
   Likewise verified: 宁祥阁 (hall signage photo), 万富殿, 观好园.
5. **Hotline** — used 1300 88 8889 site-wide (current FAQ). Social listings
   suggest Ipoh may use 1-300-80-8889, and old news mentions 1700 828993 —
   confirm the official number(s) per park.
6. **Bahasa Malaysia** — the live site has no BM content, so the switcher ships
   EN/中文 only; add BM when official copy exists.
7. **Security & trust messaging** — reviews raised security concerns after the
   March 2026 Kulai incident; a "how we care for the park" section is drafted
   nowhere yet because only verified measures should be published.

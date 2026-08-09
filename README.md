# Perpetual Memorial Park — Website Revamp (prototype)

A complete redesign of perpetual.com.my as a fast, SEO-friendly static site in the
Perpetual brand system (ivory paper · deep forest · bronze accent · Playfair
Display + Inter). Built Aug 2026 from a full crawl of the live site — every fact,
price, address and Chinese name comes from published Perpetual content
(see `research/`).

## View it

Open `index.html` in a browser, or serve the folder:

```bash
python -m http.server 8123 --directory "C:/Users/Jesmon/PMP - Revamp"
```

## Pages (13)

index · about · perpetual-care (charity, "We Give What We Take") ·
landed-plots · urn-compartments · heng-ding-lou (HDL 恒定楼 flagship) ·
promotions (5 real current promos) · locations (3 parks + HQ + 2 galleries) ·
traditions · news-events (ritual calendar + press) · faq (17 real FAQs) ·
contact (WhatsApp-first + find-your-plan helper) · careers (11 real openings)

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
4. **HDL Chinese name** — standardised to 恒定楼 (as the live site's page title);
   press coverage used 恒鼎楼.
5. **Hotline** — used 1300 88 8889 (current FAQ); old news mentions
   1700 828993 — retire one officially.

# Perpetual Memorial Park — Corporate Identity Specification (Web)

**Status:** authoritative. This document supersedes `MASTER.md` for colour, typography,
logo and imagery. Where this file and any other document disagree, this file wins.

**Source:** *Perpetual Final CI 2024*, 131 pp. Rules below are traced to page and section
number. Anything not traceable to the manual is marked **[DERIVED]** and is subordinate —
it may be changed without brand approval; rules traced to a page may not.

**Scope note.** The manual contains exactly four pages of true screen specification:
p22 (app icon), p45 (website desktop), p46 (website mobile), p47–49 + p89–92 (social),
p103 (TV screen). Everything else is print/environmental geometry that informs tone,
proportion and colour behaviour, not literal pixel values.

---

## 0. The one-paragraph version

White pages. Photography carries the warmth. **Down to Earth Brown #BA4A00** is the single
dominant brand colour and appears as full-bleed section bands, buttons and the logo mark.
**Progressive Grey #58595B** is the second structural colour — nav links, dark surfaces,
the Chinese characters in the lockup. Body copy is **90% black #414042**. Three yellows are
accent fills only and never text. The typeface is **Avenir** and nothing else — no serif,
no second display face, no italics. Everything is left-aligned. There is no green.

---

## 1. Colour

### 1.1 Palette — the complete and closed set

The manual defines **seven** brand colours across two tiers (p19, §1.10). No other brand
colour exists anywhere in the 131 pages.

#### PRIMARY (p19, top band — 516px tall)

| Token | Name | HEX | RGB | CMYK | Pantone | Role |
|---|---|---|---|---|---|---|
| `--pmp-brown` | **Down to Earth Brown** | `#BA4A00` | 186 74 0 | 20 82 100 10 | **1525 C** | The dominant brand colour. Section-divider bands, CTA bands, primary buttons, logo icon, hairline rules, the one sanctioned solid-colour panel. ~50% of branded surface. |
| `--pmp-brown-honest` | **Honest Brown** | `#8A3200` | 138 50 0 | 29 86 100 31 | **7526 C** | Supporting tone. Hover/pressed state of Down to Earth Brown; deeper band when two brown surfaces meet. Sparing. |
| `--pmp-brown-compassion` | **Compassion Brown** | `#A33012` | 163 48 18 | 24 92 100 19 | **174 C** | Supporting tone, equal weight to Honest Brown. Secondary band, differentiating a nested surface. Sparing. |
| `--pmp-grey` | **Progressive Grey** | `#58595B` | 88 89 91 | 0 0 0 80 | **425 C** | **A primary brand colour, not a neutral.** Nav links, the wave menu glyph, the 萬富 characters, dark inverse surfaces (footer, dark cards), secondary body copy. ~24% of branded surface. |

> **Correction to the old token model.** Progressive Grey was previously treated as a
> greyscale utility. It is not. It sits in the PRIMARY band on p19 and is legitimate as a
> large structural surface. This is what replaces the site's dark green.

#### SECONDARY (p19, lower band — 223px tall, i.e. 2.3× less weight)

| Token | Name | HEX | RGB | CMYK | Pantone | Role |
|---|---|---|---|---|---|---|
| `--pmp-yellow-hopeful` | **Hopeful Yellow** | `#F4D03F` | 244 208 63 | 5 15 87 0 | **129 C** | Accent fill only. |
| `--pmp-yellow-calm` | **Calm Yellow** | `#F5B041` | 245 176 65 | 2 34 86 0 | **143 C** | Accent fill only. |
| `--pmp-yellow-mellow` | **Mellow Yellow** | `#EB984E` | 235 152 78 | 5 46 79 0 | **157 C** | Accent fill only. |

The three yellows share one small, equal accent budget. They are **never** text, never a
line colour, never a link, never a heading, never a large surface.

> **Deployment reality check (p41–70 audit).** In every real application in the manual —
> print ads, flyers, banners, billboards, social, the website comps — **zero** instances of
> any yellow, Honest Brown or Compassion Brown appear. Only Down to Earth Brown and
> Progressive Grey are actually deployed. Treat the secondary palette as *sanctioned but
> unproven*: use it for a highlight, a badge fill, a chart series, an illustration tint —
> not as the basis of a UI.

#### Achromatics and text values

| Token | HEX | Provenance | Role |
|---|---|---|---|
| `--pmp-white` | `#FFFFFF` | p19, p45, p51 | **The page surface.** Exactly white. Not cream, not ivory, not beige. |
| `--pmp-ink` | `#414042` | pp.39–43, 50–53 | **Body and heading text on light.** The literal value of the written rule *"Always maintain the font colour of 90% black/white"*. Not a palette-page colour but a stated rule. |
| `--pmp-ink-on-yellow` | `#231F20` | p19 | The only text colour permitted on any yellow. |
| `--pmp-ink-inverse` | `#FFFFFF` | throughout | Text on browns, on Progressive Grey, and on imagery. |
| — | `#000000` | p14/p15 only | **Logo monochrome artwork only.** Pure black is never used for copy anywhere in the manual. Do not set text in `#000`. |

**Do not create tokens for these** (they appear in the manual but are not brand colours):
`#77787B` (the manual's own annotation grey — fails WCAG AA at 4.41:1 on white),
`#CA252F` (stamp-seal red), `#D1D3D4`/`#CECFD0` (the manual's "image goes here" placeholder),
`#EED8C4`/`#F0DC9F`/`#CBA37E`/`#D9B49B` (metallic finishes — see §1.5),
`#3FA95F`/`#3FA9F5` (annotation guide lines — see §1.6).

### 1.2 On-colour text pairing (mandatory, no exceptions)

The manual applies this without a single exception (p19).

| Background | Text | Contrast | Verdict |
|---|---|---|---|
| `#BA4A00` Down to Earth Brown | `#FFFFFF` | **5.16 : 1** | AA pass (normal + large). Fails AAA. |
| `#8A3200` Honest Brown | `#FFFFFF` | **8.28 : 1** | AAA pass. |
| `#A33012` Compassion Brown | `#FFFFFF` | **7.03 : 1** | AAA pass. |
| `#58595B` Progressive Grey | `#FFFFFF` | **7.01 : 1** | AAA pass. |
| `#F4D03F` / `#F5B041` / `#EB984E` | `#231F20` | 7.09 – 10.82 : 1 | AAA pass. |
| `#FFFFFF` | `#414042` | **10.31 : 1** | AAA pass. |
| `#FFFFFF` | `#58595B` | **7.01 : 1** | AAA pass — use for secondary copy. |
| any yellow | `#FFFFFF` | 1.51 – 2.30 : 1 | **FORBIDDEN.** Fails everything. |

### 1.3 Dominance budget

Swatch geometry on p19 encodes weight. Budget branded (non-photographic, non-white) surface
roughly as: **Down to Earth Brown 50% · Progressive Grey 24% · Honest Brown 13% ·
Compassion Brown 13% · the three yellows sharing a small remainder equally.**

### 1.4 Structural role map — which colour does which job

| Structural role | Colour | Source |
|---|---|---|
| Page surface | `#FFFFFF` | p45, p51 |
| Site header / nav bar | `#FFFFFF`, solid, no border, no shadow, no blur | p45 (§3.4.1) |
| Nav link text | `#58595B` | p45 |
| Menu glyph (the wave mark) | `#58595B` | p45, p46 |
| Hero | **Full-bleed photograph.** No flat-colour hero, no gradient, no scrim. | p45, p46 |
| Hero / on-image copy | `#FFFFFF` | p45 |
| Section-divider band, CTA band | `#BA4A00` + lotus line pattern at `rgba(255,255,255,.13)` | p4, p23, p34, p108, p122 |
| Divider band title | `#FFFFFF`, uppercase, left-aligned, vertically centred | p108, p122 |
| Body / heading text on light | `#414042` | pp.39–43 |
| Secondary / caption text on light | `#58595B` | pp.35–38 |
| Dark inverse surface (footer body, dark cards, the "V.1/V.2 two-surface" pattern) | `#58595B` | p19 tier; p114/p115 two-colourway licence |
| Light inverse surface (stone alternative to the dark card) | derived stone neutral **[DERIVED]** | p115 (§4.3.2) |
| Closing / colophon sign-off strip | `#BA4A00`, white icon-only mark centred | p131 |
| Primary button | `#BA4A00` fill, `#FFFFFF` label; hover `#8A3200` | p19 pairing + dominance |
| Hairline rules, borders | `currentColor` at hairline weight, or `#58595B` at low alpha **[DERIVED]** | p50/p51 footer rule inherits currentColor |
| Accent fill (badge, highlight, chart series) | one of the three yellows, `#231F20` text | p19 |

### 1.5 Metallic gold / copper is a material, not a colour

Across signage, wayfinders, door handles and the certificate, the logo on physical
substrates renders as a rose-gold / champagne / bronze **gradient** (pp.110–121). None of
those values are in the palette and **none appear on any screen in the manual**.

Do not build CSS gold gradients on logos, buttons, headings or borders. Where the same
warmth is wanted on screen, use the sanctioned flat secondaries (`#F4D03F`, `#F5B041`,
`#EB984E`).

### 1.6 There is no green

The palette contains three browns, one grey and three yellows. **No green of any kind
exists in the brand.**

The only green in the entire 131-page document is `#3FA95F`, the colour of the
golden-ratio construction guide lines drawn over the logo diagrams on pp.5 and 8 — together
with `#3FA9F5`/`#009BFF`, the blue Fibonacci circles and dimension arrows on the same pages.
These are **annotation ink on a technical drawing**, in the same category as the dimension
arrows and the dashed clear-space boxes. They are not brand colours and were never
presented as such.

### 1.7 Drop-in token block

```css
:root {
  /* ---- PRIMARY (p19 §1.10) ---- */
  --pmp-brown:              #BA4A00;  /* Down to Earth Brown · PANTONE 1525 C */
  --pmp-brown-honest:       #8A3200;  /* Honest Brown       · PANTONE 7526 C */
  --pmp-brown-compassion:   #A33012;  /* Compassion Brown   · PANTONE 174 C  */
  --pmp-grey:               #58595B;  /* Progressive Grey   · PANTONE 425 C  */

  /* ---- SECONDARY (p19 §1.10) — accent fills only, never text ---- */
  --pmp-yellow-hopeful:     #F4D03F;  /* PANTONE 129 C */
  --pmp-yellow-calm:        #F5B041;  /* PANTONE 143 C */
  --pmp-yellow-mellow:      #EB984E;  /* PANTONE 157 C */

  /* ---- Surfaces & text ---- */
  --pmp-surface:            #FFFFFF;
  --pmp-surface-inverse:    var(--pmp-grey);
  --pmp-surface-brand:      var(--pmp-brown);
  --pmp-ink:                #414042;  /* 90% black — body & headings on light */
  --pmp-ink-secondary:      var(--pmp-grey);
  --pmp-ink-inverse:        #FFFFFF;
  --pmp-ink-on-yellow:      #231F20;

  /* ---- DERIVED (not in the manual; safe to tune) ---- */
  --pmp-hairline:           rgba(88, 89, 91, .20);
  --pmp-stone-50:           #F4F3F2;  /* light neutral surface, per the p115 V.2 licence */
  --pmp-stone-100:          #E7E6E5;  /* image placeholder */
  --pmp-pattern-light:      rgba(255, 255, 255, .13); /* lotus lines on brown */
  --pmp-pattern-dark:       rgba(0, 0, 0, .06);       /* lotus lines on white */
}
```

---

## 2. Typography

### 2.1 The rule

> *"Avenir should be used for all collaterals including print, outdoor, and digital
> materials."* — p20, §1.11

Avenir is the **sole** typeface. The manual names and specimens no serif, no display face,
no companion face, no CJK face. A website must not introduce one.

### 2.2 Weights

The specimen page (p20) sanctions exactly three: **Light**, **Medium**, **Black**.
The document's own embedded-font table tells a different story across all 131 pages:

| Weight | CSS | Sanctioned on p20? | Actual usage in the document |
|---|---|---|---|
| Avenir Light | 300 | ✅ Yes | 124 pages. Hero headline (p45 — the only headline in Light), thematic ad headlines, page numbers, wayfinder listings. |
| Avenir Book / Roman | 400 | ❌ No | 9 pages. Minimum-size callouts only. |
| Avenir Medium | 500 | ✅ Yes | 54 pages. Campaign body copy, large standalone phone numbers. |
| Avenir Heavy | 800 | ❌ No | **142 pages — the most-used weight in the document.** Every running header, every caption, every section-divider title, the social quote card. |
| Avenir Black | 900 | ✅ Yes | 66 pages. Campaign headlines, subheads, nav links, footer phone/URL, straps. |

**Decision.** Load **300 / 400 / 500 / 800 / 900**. Heavy (800) is unavoidable — it sets the
section-divider titles and the running heads, which are the brand's most recognisable
typographic signature. Because it is not on the specimen page, **Heavy requires written
approval from the brand team.** Until that approval lands, map Heavy → Black 900 and accept
the weight shift; do not silently substitute Heavy for Black in the other direction.

**No italics, ever.** No oblique specimen exists for any weight. The single
Avenir-HeavyOblique instance in the document is a quote attribution inside a Facebook
mock-up (p47). Emphasise with weight or colour. `font-style: italic` is banned site-wide,
and `font-synthesis: none` should be set to stop the browser faking it.

### 2.3 Web-font strategy

Avenir is a Linotype/Monotype licence. It is not on Google Fonts and cannot legally be
self-hosted without a webfont licence. The strategy below serves the genuine face to the
substantial share of Malaysian traffic on Apple hardware, and a metrically-tuned free
substitute to everyone else.

**Tier 1 — locally installed Avenir (free, no licence needed).**
macOS and iOS both ship the **Avenir** family (Light, Book, Roman, Medium, Heavy, Black)
*and* **Avenir Next**. Naming `Avenir` before `Avenir Next` matters: Avenir Next has no
300-weight Light, and the brand leans on Light heavily. Apple users get the real typeface
with zero payload.

**Tier 2 — licensed Avenir webfont (recommended purchase).**
`Avenir Next World` or `Avenir LT Pro` web licence from Monotype/Linotype, self-hosted as
woff2, subset to Latin + Latin-Ext, weights 300/400/500/800/900.
**Client action item — the licence is not yet in place.**

**Tier 3 — free substitute until Tier 2 is bought.**
**Nunito Sans** (variable, 200–1000, SIL OFL, self-hostable). It is the closest free match
to Avenir's humanist-geometric skeleton: double-storey `a` and `g`, flat terminals, tall
x-height, open apertures, full weight range including a true 300 and 900. Rejected
alternatives: *Poppins* (single-storey `a` — wrong skeleton), *Jost*/*Futura* clones (too
geometric, tiny x-height), *Montserrat* (too wide, too square), *Inter* (grotesque, not
geometric — the current site's mistake).

**Implementation.** Declare the local Avenir through `@font-face` rather than relying on the
family stack, so each weight maps to the right cut explicitly. A plain
`font-family: Avenir` stack cannot reliably reach Heavy vs Black.

```css
/* Local Avenir, explicitly mapped, zero bytes downloaded */
@font-face { font-family: "PMP Avenir"; font-weight: 300; font-style: normal; font-display: swap;
  src: local("Avenir Light"), local("Avenir-Light"), local("AvenirNext-UltraLight"); }
@font-face { font-family: "PMP Avenir"; font-weight: 400; font-style: normal; font-display: swap;
  src: local("Avenir Book"), local("Avenir-Book"), local("Avenir Roman"), local("AvenirNext-Regular"); }
@font-face { font-family: "PMP Avenir"; font-weight: 500; font-style: normal; font-display: swap;
  src: local("Avenir Medium"), local("Avenir-Medium"), local("AvenirNext-Medium"); }
@font-face { font-family: "PMP Avenir"; font-weight: 800; font-style: normal; font-display: swap;
  src: local("Avenir Heavy"), local("Avenir-Heavy"), local("AvenirNext-DemiBold"); }
@font-face { font-family: "PMP Avenir"; font-weight: 900; font-style: normal; font-display: swap;
  src: local("Avenir Black"), local("Avenir-Black"), local("AvenirNext-Bold"); }

/* Tier 3 fallback, metrically tuned so the swap does not reflow.
   size-adjust is a starting point — measure cap-height against real Avenir and correct. */
@font-face { font-family: "PMP Sans Fallback"; font-weight: 300 900; font-style: normal;
  font-display: swap; size-adjust: 97%; ascent-override: 96%; descent-override: 24%;
  src: url("/assets/fonts/nunito-sans-var.woff2") format("woff2-variations"); }

:root {
  --font-brand: "PMP Avenir", "Avenir", "Avenir Next", "PMP Sans Fallback",
                "Nunito Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  --font-zh: "Noto Sans SC", "PingFang SC", "Microsoft YaHei", sans-serif; /* PROVISIONAL — see 2.4 */
}
* { font-synthesis: none; }
body { font-family: var(--font-brand); }
```

### 2.4 Chinese — an open gap, escalate

**The manual specifies no Chinese brand typeface.** The only CJK font in the PDF is
Kozuka Gothic, and it appears solely inside fake Facebook UI chrome on pp.47/48/89/91. That
is a mock-up artefact, not a rule.

- The 萬富 in the logo is **fixed vector artwork**. It must never be re-typed in a system
  CJK font in any context, at any size (§1.12 DON'T #1).
- For Chinese body copy, use a **sans-serif** face that sits with Avenir — `Noto Sans SC` is
  the pragmatic interim. It must be labelled provisional in the handover, not presented as
  compliant. **A CJK face needs brand-team sign-off.**
- A Chinese **serif** (Noto Serif SC, Songti) is not an acceptable interim: it contradicts
  the "Avenir only, no serif" rule more loudly than a neutral sans does.
- Bilingual labels: **Chinese always precedes Latin.** Short pairs inline on one line with a
  single space; long pairs stacked, Chinese on line 1, Latin on line 2, both flush to the
  same edge. Both scripts in a light weight, at matched optical sizes so neither dominates
  (pp.114–118).

### 2.5 Tracking (measured convention, pp.19–22)

Bimodal and exact:

```css
.eyebrow, .section-label, .nav a, .strap, .running-head {
  text-transform: uppercase;
  letter-spacing: 0.1em;   /* exactly 100/1000 em */
}
h1, h2, h3, h4, p, li, label, td, th { letter-spacing: 0; }
```

Everything else — headlines, subheads, body copy, swatch names, specimen alphabets — is set
at **exactly zero** tracking. Do not track headlines. Do not track body copy.

**Exception:** display-size section-divider titles are set at ~0 tracking even though they
are uppercase (p108, p122). Only *small* uppercase labels take the +0.1em.

**Exception:** the hero headline on p45 measures ~0.095em tracking. Uppercase Avenir Light
at 4.6vw needs it. Treat the hero as its own case.

### 2.6 Type scales

Two voices, both from the manual. Pick one per page and hold it.

**A. Editorial / thematic voice** (pp.35–38) — brand storytelling, hero, About, values.
Signature move: a large ALL-CAPS headline in **Light**. Do not bold it.

| Element | Weight | Ratio | Case |
|---|---|---|---|
| Headline | 300 Light | 1.00 | ALL CAPS, one idea per line, tight leading |
| Sub-label / strap | 900 Black | 0.33 | ALL CAPS |
| Body | 300 Light | 0.35 | Sentence case |

**B. Campaign / functional voice** (pp.39–43, 50–51) — products, pricing, promotions, forms.

| Element | Weight | Written rule | As actually built | Case |
|---|---|---|---|---|
| Headline (h1) | 900 Black | 1.00 | 1.00 | Sentence case (print) / CAPS (outdoor & hero) |
| Subhead (h2) | 900 Black | 0.50 | **0.39** | Sentence case |
| Body | 500 Medium | ~0.26 | 0.21 | Sentence case |
| Phone / CTA figure | 900 Black inline, 500 Medium standalone at display size | = subhead | = subhead | — |
| Location strap | 900 Black | 0.35 × phone size | 0.35 | ALL CAPS |

> **Contradiction, flagged.** The placeholder copy says *"This is a subhead, 50% smaller
> than the headline."* Every one of the four measured artworks builds it at **0.39×**
> (24.2/61.9 on p50 and p51, 9.9/25.3 on p52, 18.4/35.0 on p41). **Follow the artwork
> (0.39×)** — four independent instances agree — but confirm with the brand owner.

**Line-height, as measured:** h1 **0.89** (very tight — the browser default 1.2 is wrong),
h2 **1.03**, body **1.25**, hero **1.20**, quote card **1.21**.

> **Accessibility deviation, declared.** The manual sets caption copy at line-height 1.2.
> WCAG 2.1 SC 1.4.12 requires paragraphs to remain usable at 1.5. For running paragraphs
> longer than ~4 lines, use **1.5–1.6** and drop from Heavy to Medium/Book. Keep 1.2 for
> captions, straps, labels and single-line copy. This is a deliberate, documented departure.

**Measure:** the manual caps its caption column at ~34 characters. For web body copy, cap at
**60–68ch**; for captions and sidebars, **34ch**.

### 2.7 Alignment

**Everything is left-aligned.** *"Ensure that all copy are aligned to the left"* appears on
essentially every application page in the manual.

The only two documented exceptions in the entire document:
1. **The mobile hero headline** (p46) — centred. Desktop stays left.
2. **The social quote card** (p47) — centred, on a brown square.

Do not centre section headings, card text, feature copy, CTA blocks, footer columns or
pull-quotes in page flow.

### 2.8 Headline overflow

> *"You are allowed to reduce the headline's size by 30% if the copy is too long."*
> *"Headline should always consist of 7 words or less."*

```css
h1 { font-size: clamp(<0.7 × base>, <fluid>, <base>); }
```

The floor is **70% of base — not lower**. Long headlines are never handled by centring,
hyphenating, letter-spacing compression, or reflowing into the image area. Cap CMS headline
fields at **7 words**.

### 2.9 Page grid (pp.106–130, consistent across every content page)

- Page gutter: **4.8%** each side (x = 93 of 1920). Mirrored exactly.
- Running head: top-left, uppercase, Heavy, +0.1em, at **5.3%** from the top.
- Section index: top-right, Light, same size and tracking, right edge on the mirrored gutter.
- Interior two-column shell: sidebar **18.5%** of width, content from **30.2%**, content top
  band **18.5%** of height.
- Section-divider title: vertically centred at **46%** of height, left on the page gutter.

The uppercase-Heavy eyebrow top-left paired with a light-weight index top-right is the
single most recognisable Perpetual page signature. Reproduce it on interior pages.

---

## 3. Logo

### 3.1 The six lockups, and when to use each

Six distinct SVGs exist precisely so no re-arrangement is ever needed. Each is **one
indivisible asset**.

| # | Lockup | Ink ratio (w:h) | Construction frame | Min width | Use for |
|---|---|---|---|---|---|
| 1.1 | **Bilingual Vertical** (master) | 1 : 1.58 | 1 : 1.618 | 68px | Narrow/portrait slots — sidebars, mobile header (p46 uses this), splash, square social avatar. Icon + PERPETUAL left-aligned; 萬富 stacked top-right, interlocking diagonally over the icon. |
| 1.2 | **Bilingual Horizontal** (master) | 1.49 : 1 | 1.618 : 1 | 68px | Wide-but-tall slots — desktop footer, letterhead-style header. 萬富 column left, icon right, PERPETUAL beneath the icon. **Much taller than 1.6 — never substitute one for the other in a fixed-height bar.** |
| 1.3 | **Chinese Vertical** | 1 : 1.351 | — | 68px | Chinese-language pages, portrait slots. |
| 1.4 | **Chinese Horizontal** | 2.407 : 1 | — | 68px | Chinese-language header. Squatter than the English horizontal — **size language variants by HEIGHT, not width, in a nav bar.** |
| 1.5 | **English Vertical** | 1.04 : 1 (square) | — | 68px | Square containers, centred mobile splash. Icon is **centred** on the wordmark here — unlike 1.1, where it is left-aligned. Do not derive one from the other by hiding the Chinese. |
| 1.6 | **English Horizontal** | 3.99 : 1 (≈4:1) | — | **94px** | **The default desktop website header logo.** Icon left, PERPETUAL right on one line. |
| 1.9 | **Icon alone** | 1.006 : 1 (square) | — | **38px** | Favicon, app icon, avatar, loading state, section marker, bullet, colophon sign-off. |

Reserve the slot with `aspect-ratio` and let the SVG fill it. Never letterbox, never pad
asymmetrically, never stretch.

```css
.logo--en-h  { aspect-ratio: 4 / 1;      min-width: 94px; }
.logo--bi-v  { aspect-ratio: 1 / 1.618;  min-width: 68px; }
.logo--bi-h  { aspect-ratio: 1.618 / 1;  min-width: 68px; }
.logo--zh-h  { aspect-ratio: 2.407 / 1;  min-width: 68px; }
.logo--en-v  { aspect-ratio: 1 / 1;      min-width: 68px; }
.logo--icon  { aspect-ratio: 1 / 1;      min-width: 38px; }
.logo svg    { width: 100%; height: 100%; }  /* preserveAspectRatio in the SVG */
```

### 3.2 Minimum sizes — there is no single number

| Asset | Print | Digital |
|---|---|---|
| Bilingual vertical (1.1), bilingual horizontal (1.2), Chinese vertical (1.3), Chinese horizontal (1.4), English vertical (1.5) | 18 mm | **68 px** |
| **English horizontal (1.6)** | **25 mm** | **94 px** |
| Icon alone (1.9) | 10 mm | **38 px** |

18 mm at 96 dpi = 68.03 px and 25 mm = 94.5 px, so "pixels" means **CSS px at 1×**.

Below the floor for a given lockup, **switch asset** — do not shrink. Vertical bilingual
below 68px → icon-only (floor 38px). English horizontal below 94px → vertical lockup or
icon-only. A 32px favicon or a 24px mobile-nav mark is below the brand minimum for in-page
use; ship 48/64/180/192/512 raster favicons.

### 3.3 Clear space — the X formula

> *"X Space is derived from the 'Wave' height."* — p6, §1.1.1

X is the height of the icon's three white wave stripes, and is applied **equally on all four
sides**. Measured across seven pages, the arrows are identical top, bottom, left and right.

| Element | Clear space X |
|---|---|
| Icon alone | **1/3 (33.3%) of the icon's rendered height** |
| Full vertical lockup | **1/6 (16.67%) of the lockup's rendered height** |

> **Drafting variance, resolved.** X is drawn at a constant 72.8pt on every page while the
> icons are drawn at different scales. On p13 (English Horizontal) that works out to 0.395 ×
> icon height; on pp.6/9/10/11/12/18 it is ~0.31. **Implement at ≥ 1/3 of the icon height.**
> That satisfies the written wave rule and matches the most generous drawn example. Erring
> generous is always compliant; erring tight is not.

```css
.logo-lockup { --logo-h: 40px; padding: calc(var(--logo-h) * .3333); }
```

Nothing may enter the band — no nav links, rules, image edges, buttons, borders or text.
Clear space is **isotropic**: never squeeze left/right to fit a narrow header while keeping
top/bottom. If horizontal room is tight, scale the whole logo down (to the minimum) or swap
asset.

### 3.4 Header geometry — the 2X rule (p45, p46)

```
header height = logo height + 2X
logo left edge = 2X from the viewport edge
right-hand control right edge = 2X from the viewport edge  (symmetric)
```

Both comps verify this: desktop X = 18.4pt, logo at 36.2pt; mobile X = 9.7pt, logo at 19.3pt.
On a 1440px site with X = 22px, the logo starts at 44px. Do **not** use a centred max-width
container that breaks the symmetry.

### 3.5 The crown breaks the frame

In every construction and clear-space diagram, the boulder icon's crown deliberately rises
**above** the reference box — up to 8.2% of the frame height. The reference is set to the
type block / icon shoulder, not the geometric apex.

**Do not vertically align the logo by its SVG bounding box against adjacent text** — the
overshoot will read as sitting too high. Align on the icon's optical shoulder or the
wordmark cap-height, and let the crown break out of the nav's baseline grid.

### 3.6 Colour of the logo

**Full-colour, bilingual (1.1, 1.2) and Chinese-only (1.3, 1.4):**
- boulder icon → `#BA4A00`
- PERPETUAL (bilingual only) → `#BA4A00`
- 萬富 → `#58595B`

**Full-colour, English-only (1.5, 1.6) — the non-obvious rule:**
- boulder icon → `#BA4A00`
- **PERPETUAL → `#58595B` (Progressive Grey, NOT brown)**

This inverts the bilingual rule: there the grey is carried by the Chinese characters, so the
wordmark takes the brown. In the English-only lockups the wordmark carries the grey.
Verified from vector fill data on both full-size artworks and both minimum-size thumbnails.
**An all-brown "icon + PERPETUAL" header logo is wrong.**

Contrast consequence: `#58595B` on white is 7.01:1 (fine), but the grey wordmark will fail on
any mid-tone ground. On coloured grounds, **switch to a sanctioned monochrome variant** —
never recolour the full-colour SVG.

**Sanctioned monochrome sets** (§1.7, §1.8). In every one of these the two-colour split is
**dropped** — icon, characters and wordmark all take a single flat colour:

| Variant | Logo | Ground |
|---|---|---|
| Black & white positive (1.7) | 100% `#000000` | `#FFFFFF` |
| Black & white reversed (1.7) | 100% `#FFFFFF` | `#000000` |
| One-colour positive (1.8) | 100% `#BA4A00` | `#FFFFFF` |
| One-colour reversed (1.8) | 100% `#FFFFFF` | `#BA4A00` |

No yellow and no grey one-colour logo is authorised anywhere. Do not invent one.

**Reverse rule (§1.12 DO #3):** *"Always use reverse white logo on colour backgrounds."*
This triggers on **every** coloured background, not just dark ones, and **all three
elements go white** — including the 萬富 that are grey in the default lockup. A "partial
reverse" keeping the CJK grey is a violation.

### 3.7 Permitted logo backgrounds

Only these:
1. Flat `#FFFFFF`
2. Flat `#000000` (mono reversed)
3. Flat `#BA4A00` (one-colour reversed — the **only** sanctioned treatment on a brand-brown band)
4. Quiet, low-frequency photography — sky, water, plain wall, soft gradient (§1.12 DO #2)
5. A **white container** over anything busier (§1.12 DO #4)

The reversed panels in the manual are flat, edge-to-edge solids with **no** gradient,
texture, border, drop shadow, glow or containing shape.

**The white container:** a plain white rectangle, **square corners**, no stroke, no shadow,
holding the full-colour logo with the full X clear space preserved *inside*.

```css
.logo-container {
  background: #fff; border-radius: 0; border: none; box-shadow: none;
  padding: calc(var(--logo-h) * .3333);
}
```

Never a rounded pill, never a translucent scrim, never a shadow, never an outline.
**On video the container is mandatory** (p48); on stills it is optional.

### 3.8 Position

Fixed per layout — *"Do not move the position of the logo."*

- **Website header: top-LEFT**, inset 2X (p45, p46). This is the governing reference for site chrome.
- **All collateral, social and outdoor: top-RIGHT**, inset ≥X.
- Never float it, never centre it, never bottom-anchor it, never move it on scroll (the
  *asset* may swap on scroll; the *slot* may not move).

### 3.9 The four DO's and four DON'Ts (§1.12, p21) — the complete official list

**DO:** maintain clear space · place on simple backgrounds · use the reverse-white logo on
colour backgrounds · maintain clear space when using the logo in a container.

**DON'T:** change the font of the logo · use the logo on busy backgrounds · distort the logo
· move elements within the logo.

There is no fifth item. Do not invent extras. The stated test for any judgement call is
**visibility and legibility**.

Implementation consequences:
- The wordmark is **always vector artwork**. Never render "PERPETUAL" as HTML text in a
  webfont, and never let a font-loading fallback expose system text where the logo should
  be. Correct brand colour does not excuse a typeface swap — the failure example on p21 is
  correctly coloured and still wrong.
- Never build the lockup from separate DOM nodes (`<img>` icon + `<span>` text). The
  bilingual vertical lockup's characters and icon **interlock diagonally** — 富 overlaps
  0.142H below the icon's top edge and 0.028H inside its right edge. It cannot be
  reconstructed in CSS.
- Forbidden on the logo element: `transform: skew*`, non-uniform scale (`scaleX ≠ scaleY`),
  `rotate`, `font-style: italic`, any width/height pair that breaks the intrinsic ratio,
  `filter`, `opacity`, `box-shadow`, `border-radius`.
- Never re-space the icon-to-wordmark gap (fixed at 21.8% of icon height on 1.6), never
  change the wordmark's letter-spacing, never recolour individual elements, never
  responsively re-stack, never drop the CJK or the wordmark "to simplify for mobile."

### 3.10 The app icon is restricted (§1.13, p22)

> *"Do not use it on any on-site or off-site banners. Use it only as an app icon."*

The strictest don't in the manual. Geometry: 1:1 square, corner radius ≈ **20% of the side**.
It uses a **third arrangement found nowhere else** — 萬富 stacked vertically to the **LEFT**
of the icon, PERPETUAL beneath. Two variants: white fill with a Progressive-Grey hairline
outline holding the full-colour logo; and solid `#BA4A00` holding the all-white reverse.

Its only legitimate web appearances: **favicon, apple-touch-icon, PWA manifest icon, and an
app-store download module.** Using it as the site header logo, in a hero, in any banner or
ad unit, or anywhere in the page body is a §1.13 violation. Use the dedicated artwork — do
not crop or re-lay-out a standard lockup to fake it.

### 3.11 The stamp seal is not a web asset (§4.1, p109)

> *"The usage of the stamp seal is reserved for official documents, wayfinders, main
> signages, and selected architectural elements such as door handles."*

That is an explicit **closed list**, and a website is not on it. The seal (a circle
containing 萬富山莊 in squared grid-constructed Chinese lettering, impression red `#CA252F`)
may appear on screen only as the **depiction of a real document** — a certificate preview, a
wayfinding page. It is not a favicon, not a header mark, not a watermark, not a decorative
flourish, not a section ornament. `#CA252F` is never a UI accent, link, error or badge colour.

The *diamond* medallion derived from the lattice motif (§4) is a separate, permitted
ornament — see §5.3.

### 3.12 Naming

Two English name treatments, used deliberately (p120):
- **"PERPETUAL"** — the wordmark. Used with the mark, in the header lockup.
- **"PERPETUAL MEMORIAL PARK"** — the full descriptive name. Used beneath horizontal
  Chinese, and in the footer, legal copy, `<title>` and `og:site_name`.

The Malay descriptor **"TAMAN PERINGATAN"** sits above PERPETUAL on all three site signages
at ~52% of the wordmark cap-height, extra-tracked and optically justified to exactly the
wordmark's width (pp.110–113). Any descriptor line on the site should follow that: half the
cap-height, wider tracking, justified to the wordmark's measure — never running short or
overhanging.

---

## 4. Imagery

### 4.1 Art direction

There is no photography page in the manual — the words "photography" and "photograph" appear
zero times in 131 pages. The brief below is inferred from 24 moodboard images (pp.125–130)
and every piece of artwork, which are strikingly consistent.

**Do:** warm, high-key, low-contrast, strongly backlit with visible flare and heavy bokeh ·
shallow depth of field · soft natural light, no hard shadows · muted, desaturated warm-earth
or cool-grey palettes · neutral wardrobe · **hands and gesture carry the meaning** (faces are
frequently cropped, turned away, or out of focus) · one clear focal subject · large calm
empty areas · landscape crops.

**Subjects, mapped to the six brand values:**

| Value | Imagery | Use on |
|---|---|---|
| Authentic (5.3) | Hands on shoulders, clasped hands, consultation, daylight interiors | About, team |
| Professional (5.4) | Tea being poured, laptop/clipboard consultations, bright neutral rooms | Services, process |
| Innovative (5.5) | Phones and tablets held with deliberately **blank white screens**, multigenerational, warm domestic interiors | Digital services |
| Compassionate (5.6) | Held hands, embraces, elderly couples, golden-hour parkland | Grief support, care |
| Hope (5.7) | White lotus and water lily, a butterfly or bird in cupped hands, gold bokeh | Memorial, Perpetual Care |
| Serenity (5.8) | White peony on flat sage/khaki seamless, misty layered mountains at sunrise, pastel skies | Parks, locations |

The brand's own icon story sets the visual vocabulary: *"the shape of the rock is inspired by
a boulder from the river; the wavy water stripes are derived from the Chinese earth
element."* River stones, boulders, flowing water, wet sand, earth, lotus.

**Reject:** crisp high-contrast corporate stock · blue-toned imagery · saturated colour
blocks · busy or high-local-contrast frames · stock-cheerful faces · anything obviously
funereal (coffins, hearses, gravestones in rows) — the manual never shows any.

**Greyscale test:** p40 renders a full-page hero entirely in greyscale. Every hero must stay
legible when desaturated. Verify with `filter: grayscale(1)`.

### 4.2 Negative space is mandatory — and legibility may not come from CSS

Recurring rule across §3.3.6, §3.6.3, §3.7.3, §3.18.9, §3.20.3:

> *"Image chosen must always consist of negative space for the copy."*

Paired don'ts: *"Do not place the copy on a busy background."* · *"Do not highlight the copy
or put them in a box."* · *"Do not apply drop shadow to the copy (if drop shadow is really
needed, only up to 30% opacity is allowed)."* · *"Do not adjust the image size and ensure
that the copy does not overlap onto the image."* · *"Do not use a small or blurred image."* ·
*"Do not choose an image that will blend in with its surrounding environment."* · *"Ensure
that the image is cropped in a visually appealing manner."*

**Banned:** dark or light scrims behind hero text · full-width overlay divs used purely to
force contrast · translucent copy panels · coloured highlight bars behind headings · rounded
"chip" backgrounds on copy · `text-shadow` above 30% opacity.

**Permitted instead:** art-direct the photograph so the quadrant carrying the headline is
genuinely empty (sky, water, sand, blur), enforce it responsively with `<picture>` and
per-breakpoint crops, flip the copy colour per block, or use the Frame template (§4.4) which
sidesteps the problem entirely. The absolute maximum, and only if legibility genuinely
fails: `text-shadow: 0 2px 8px rgba(0,0,0,.3)`.

### 4.3 Copy colour flips per block, not per page

On the same full-image flyer (p50) the headline sits in `#414042` over pale sky at the top
while the footer phone, URL and rule are `#FFFFFF` over dark grass at the bottom. The choice
is made **per text block against its local background**. The same component must support
both.

### 4.4 The two composition modes

Every layout in the manual is one of exactly two. Pick one per section and apply its logo
treatment consistently.

| | **FRAME** | **FULL IMAGE** |
|---|---|---|
| Image | Inset as a contained panel with a white margin | Bleeds edge to edge |
| Copy | On the adjacent white, **never overlapping the image** | Reversed `#FFFFFF` over the quiet side |
| Logo | Placed directly on white, **no container** | Placed in a **white container** |
| Carve-out | — | In the framed variant, only phone number, address and website may sit over imagery |

The universal skeleton for full-image compositions: **headline top-left, logo top-right,
contact block bottom-left, all text on one shared left margin.** A diagonal composition —
do not centre-stack hero content.

### 4.5 Content order

> *"Headline should always be on top, followed by the description, and phone number."* (p58)

Fixed DOM and visual order in any hero or promo block:
**headline → subhead/description → body → phone/CTA.**
Do not lead with an eyebrow label, a CTA button or the phone number.

### 4.6 Image grid

The 2×2 grid on pp.125–130 is pixel-identical across all six pages:

```css
.brand-grid {
  display: grid; grid-template-columns: 1fr 1fr;
  gap: 3.84%;           /* equal horizontal and vertical */
}
.brand-grid > * {
  aspect-ratio: 7 / 4;  /* 1.74 : 1 */
  border-radius: 0; border: none; box-shadow: none;
}
```

Square corners, borderless, shadowless, captionless, no hover-zoom, no caption overlay,
tiles butting directly against the gutter with no padding. **Two columns is the brand's
default** — do not default to three or four.

### 4.7 Illustration (explicitly cleared for digital — §5.1, p123)

> *"Simple and classy illustration may be used to bring out the subject matter in print or
> digital applications."*

Subject is **exclusively lotus / water-lily botanical**. Two registers:
1. Uniform hairline monochrome line art, dark grey on white, no fills, no shading.
2. Muted naturalistic botanical in dusty pink, sage green, slate blue-grey and pencil grey
   on white.

Compositions **bleed off the container edge** rather than sitting as isolated spots.

> The pastel tints in register 2 (sage, dusty pink) are **illustration-internal**. They are
> not in the palette and **must not leak into UI tokens**. A sage-green illustration does not
> license a sage-green button, border or pill.

**Banned illustration styles:** flat-vector "corporate Memphis" people, 3D renders,
gradients, isometric scenes, generic stock icon sets.

---

## 5. Graphic devices

Five sanctioned devices. Nothing else.

### 5.1 The lotus line pattern

The brand's section-band texture. Full-bleed, tone-on-tone, **always over its own ground**.

```css
.section--brand {
  background-color: #BA4A00;
  background-image: url("lotus-pattern.svg");   /* strokes: rgba(255,255,255,.13) */
  background-size: 22vw;                        /* one pad ≈ 22% of viewport width */
  background-repeat: repeat;
}
```

- Line colour measured at `#C26222`/`#BF672A` over `#BA4A00` — equivalent to white at
  **12–15% opacity**. Keep the contrast this low: it is a texture, not a graphic.
- Scale is always very large — 4–5 pads across a 1920pt width, each motif 20–26% of the
  canvas. Let it bleed off all edges. No visible repeat seam.
- Strokes are hand-drawn, irregular, hairline.
- Colour it **only with opacity**. Never tint the pattern a different hue from its ground,
  never shrink it into a small busy texture, never place body copy over a high-contrast
  version of it.
- Over white, use `rgba(0,0,0,.06)`.

### 5.2 The Chinese lattice motif (explicitly cleared for digital — §5.2, p124)

> *"Motif graphic inspired from Chinese elements can also be used in all print and digital
> applications where necessary."*

A seamless square lattice: strictly 0°/45°/90° geometry, sharp mitred joins, no curves —
an octagon at each module centre, four interlocking 卍-style fret knots at the corners,
joined by chamfered diagonal links.

- Stroke weight **3.5% of the module size** (≈1/29). `stroke-linejoin: miter`.
- **Outline only, no fill.** Monochrome — black, white, or a single brand brown.
- Works as a seamless tile, a corner crop, or a single module rotated 45° into a diamond.
- Never gradient it, never round the corners, never scale the stroke independently of the
  tile.
- *"Where necessary"* means **sparing**. Do not pattern every section.

### 5.3 The diamond seal accent

A small 45°-rotated single lattice module, ~1/3 the cap-height of the headline block wide,
sitting **immediately above the heading, left-aligned to the heading's left edge**, in
hairline strokes inheriting `currentColor` (`#58595B` on light, `#FFFFFF` reversed).

This is the brand's eyebrow ornament. It **replaces** a generic kicker rule or a coloured
bar. Used once, as a single accent — not tiled, not repeated, not scaled into a watermark.

### 5.4 The Wave

The logo's own wave element, scaled to environmental size. On every main signage it splits
the composition: cool grey stone above, warm golden earth below, with a luminous glow along
the line.

As a section boundary: a single low-amplitude SVG path, **~1.5 gentle crests across the
viewport**, amplitude **≈12% of section height**, cool/neutral above and warm brown or white
below. Optionally a 1–2px `#F4D03F` highlight stroke along the path to echo the signage's
edge-lighting.

Never a steep wave, never multi-crest, never an SVG-generator "blob".

### 5.5 The wave glyph as the menu icon

The three stacked wavy lines lifted from the logo mark are the navigation/menu button
(p45, p46) — far right of the header, `#58595B`, ~**40 × 26** (aspect ≈1.53:1), vertically
centred in the bar. On mobile it is the only nav control.

This is the single most distinctive UI device in the manual. **Do not substitute a generic
three-bar hamburger or an icon-font glyph.** Inline SVG only.

### 5.6 Arrows and small UI

- **Directional arrows:** open, hairline, single-stroke — a straight shaft with a simple
  two-line chevron head. No fill, no solid triangle, no rounded caps. Stroke ≈1/40 of the
  arrow length. Use for link arrows, back, carousel controls, breadcrumb separators. Never a
  filled triangle or a heavy Material-style icon.
- **Grouped lists:** put the arrow above the group it governs rather than inline on every
  row, with inter-group spacing ≈**1.8×** intra-group spacing.
- **Circular badge** (from the door-handle seal, p119): ring band **9.4%** of the outer
  diameter, inner content disc **61.5%** of OD, ~**10%** annular gap between them. Good for a
  scroll-to-top button, a section marker, a certified badge.
- **Vertical directory card** (from the wayfinder, pp.114–115): badge **44%** of card width
  at the top; listing block **35%** of card height; full-height rail aspect ~1:3.75.
- **Hero carousel indicators** (p45, p46): exactly four solid white circles, diameter ≈**1%
  of viewport width**, centre-to-centre spacing **2.17× diameter**, horizontally centred,
  bottom offset ≈**9% of hero height**. No pills, bars, arrows or numeric counters appear
  anywhere in the manual.

### 5.7 The two-surface licence

Every wayfinder is presented in **both** colourways side by side as equally valid: V.1 the
whole panel in Down to Earth Brown with white copy; V.2 the identical panel in light stone
grey with dark copy (pp.114–118).

This explicitly sanctions a **two-surface system** on the site — brown inverse cards and
light stone cards using the same layout, with copy flipping white ↔ dark. It is **not**
licence for a black dark-mode: the dark surface is brown (or Progressive Grey), the light
surface is warm-neutral stone, and both keep the warm accent.

---

## 6. Component specs traceable to the manual

### 6.1 Site header (p45 §3.4.1, p46 §3.4.2) — the governing screen reference

```css
.site-header {
  background: #FFFFFF;              /* solid, exactly white */
  border-bottom: none;              /* no divider line */
  box-shadow: none;                 /* no shadow */
  backdrop-filter: none;            /* no translucency, no blur */
  height: calc(var(--logo-h) + 2 * var(--X));
  padding-inline: calc(2 * var(--X));   /* symmetric */
}
.site-header .nav a {
  font-family: var(--font-brand); font-weight: 900;
  text-transform: uppercase; letter-spacing: .09em;
  color: #58595B;                   /* not brown, not black */
}
.site-header .nav { gap: 3.6em; }   /* 3.6 × the nav font size */
```

- Desktop bar height measured at 9.1% of viewport width. Logo **top-left**.
- Nav items right-aligned as a group, vertically centred. Gap to the wave glyph ≈3.2em.
- Observed labels: OUR STORY, OUR PARKS, LOGIN.
- **Mobile keeps the full vertical lockup** at left plus the wave glyph at right, and drops
  the nav links entirely. Do **not** swap to a horizontal or mark-only logo at small sizes;
  the logo scales to ≈12.5% of viewport width tall.
- The header sits directly on top of the hero image with no divider.

### 6.2 Hero (p45, p46)

- Full-bleed **photograph**, 16:9 on desktop. No flat-colour hero, no gradient overlay, no
  scrim, no colour wash — the imagery's own warm tones carry the palette.
- Headline: **Avenir Light**, UPPERCASE, `#FFFFFF`, ≈**4.6vw**, line-height **1.20**,
  tracking ≈**0.095em**, **left**-aligned, three lines, block sitting slightly above the
  vertical centre, left edge ≈5.9% of viewport width.
  *This is the only headline in the entire manual set in Light. Do not bold the hero.*
- Mobile: same headline **centred**, ≈11vw, line-height unchanged at 1.20.
- Four white carousel dots per §5.6.

### 6.3 Footer contact lockup (pp.41, 50, 51)

Three parts, all sharing the headline's left edge:
1. Phone number `|` website on one line, Avenir Black, separated by a thin vertical pipe.
2. A hairline rule directly beneath — 0.46–0.64pt, spanning the full copy measure, inheriting
   `currentColor` so it flips with the text.
3. A small uppercase location strap — Avenir Black at **0.35×** the phone-line size.

```css
.footer-contact hr { border: 0; border-top: 1px solid currentColor; margin: 2px 0 8px; }
```

### 6.4 Solid-brown panels are rationed

The 1:1 social post (p47) is the **only** artwork in the entire application range with a
solid brand-colour background: a full brown field carrying a lotus photograph reduced to a
low-contrast darker-brown monotone so it reads as texture. All type white.

> *"Do not build a brown navbar, brown hero or brown footer."*

Legitimate solid-brown surfaces: **section-divider bands** (pp.4, 23, 34, 108, 122 — these
*are* full-bleed brown), the **closing/colophon sign-off strip** (p131), **CTA bands**, quote
cards, OG/share images, and small feature tiles. Not the page background, not the persistent
chrome.

### 6.5 Section divider band (pp.4, 23, 34, 108, 122)

Full-bleed `#BA4A00` · lotus line pattern at ~13% white · **one** white uppercase Avenir
Heavy title at 48pt-equivalent, ~0 tracking, left-aligned to the 4.8% page gutter, optically
vertically centred at 46% of height · nothing else on the band. No page number, no body copy,
no logo, no subtitle, no CTA, no gradient, no photograph behind the label.

### 6.6 Colophon / sign-off (p131)

Solid `#BA4A00`, no pattern · the **icon alone** in 100% white, centred, ≈7.5% of page width,
square · beneath it one line of white uppercase Avenir Heavy at +0.1em tracking · gap between
mark and text = **15% of the mark's height**. Also the template for a 404 or splash.

### 6.7 Quote / testimonial card (p47)

Avenir Heavy, white on brown, **centred**, line-height 1.21, size ≈4.7% of the square's side.
Attribution beneath at 0.82×. Logo reversed to white in the top-right, **flush to the corner
with zero outer margin** — social crops get no inset, unlike the header's 2X.

---

## 7. Voice

Use the six brand-value statements **verbatim** (pp.125–130). Do not paraphrase.

- **AUTHENTIC** — *We are always true to who we are. Our expertise and respect for all cultures let us preserve traditions that are true to people's heritage accurately for eternity.*
- **PROFESSIONAL** — *We perform our duties with utmost integrity and attention to detail, to provide people with the most meaningful experience.*
- **INNOVATIVE** — *We are constantly innovating and finding new and better ways to preserve the traditions and memories of the dearly departed, near or far.*
- **COMPASSIONATE** — *We focus on people's every need to support them through challenging times, so that they can send off their loved ones in peace and dignity.*
- **HOPE** — *We are here as a guiding light to those who are lost in the darkness. To bring hope when there seems to be none. We are here to guide those grieving step-by-step.*
- **SERENITY** — *When everything seems to be in chaos, we bring a sense of peace and comfort. Allowing them to breathe and process at their own pace.*

Site-wide voice, derived from those six: first-person plural **"we"**, not "the company" ·
present tense · plain vocabulary · short sentences, 22–35 words per statement · **no
superlatives, no urgency, no scarcity, no exclamation marks, no product or price language in
brand copy.**

Words the brand actually uses: *preserve, traditions, heritage, dignity, comfort, guide,
peace, memories, dearly departed.*

---

## 8. Do-not list

**Colour**
1. Never use green. It does not exist in the brand.
2. Never use cream, ivory, beige, parchment or any tinted off-white as the page surface. The white is `#FFFFFF` exactly; the warmth comes from photography.
3. Never set text in brown. Brown is a fill colour — bands, buttons, rules, the logo icon.
4. Never set text, links, headings or line work in any yellow.
5. Never put white text on a yellow.
6. Never set copy in pure `#000000`.
7. Never adopt `#77787B` as a body-text token (4.41:1 — fails AA).
8. Never introduce `#CA252F`, gold gradients, or any sampled metallic value as a UI colour.
9. Never eyedropper the brown from a PDF page or exported mock-up — placed assets render as `#BC4A00`, `#BB4A00` or `#B84D1D`. The token is `#BA4A00`.

**Typography**
10. No serif. No display face. No second family. No brush/calligraphic face.
11. No italics or obliques anywhere. Set `font-synthesis: none`.
12. Never re-type 萬富 in a system CJK font. It is vector artwork.
13. Never track headlines or body copy. +0.1em is for small uppercase labels only.
14. Never centre headings, body copy, cards, CTA blocks or footer columns. Left-aligned everywhere except the mobile hero headline and the quote card.
15. Never handle a long headline by centring, hyphenating, compressing tracking or reflowing into the image area. Reduce size by up to 30%, floor at 70%.

**Logo**
16. Never build the lockup from HTML text plus an icon image.
17. Never skew, rotate, non-uniformly scale, shadow, blur, fade or filter the logo.
18. Never recolour individual elements of the full-colour lockup, and never render an all-brown "icon + PERPETUAL".
19. Never place the two-tone full-colour logo on a coloured or dark background — switch to the all-white reverse.
20. Never build a "partial reverse" that keeps the CJK grey.
21. Never add a chip, pill, rounded card, border, outline or shadow behind the logo to force contrast.
22. Never render the English horizontal lockup below 94px, any other lockup below 68px, or the icon below 38px.
23. Never squeeze clear space on one axis to fit a slot.
24. Never use the rounded-square app icon anywhere but the favicon / apple-touch / PWA manifest / app-store module.
25. Never use the stamp seal as a web ornament, favicon or watermark.

**Imagery and layout**
26. Never place a scrim, overlay, gradient wash or highlight box behind copy to force legibility.
27. Never apply a text-shadow above 30% opacity.
28. Never let copy overlap an inset image in the Frame layout (only phone, address and website may sit over imagery).
29. Never use a small, blurred, high-contrast, busy, blue-toned or saturated image.
30. Never add border-radius, borders, shadows, caption overlays or hover-zoom to brand image tiles.
31. Never lead a hero or promo block with an eyebrow, a button or a phone number — headline first.
32. Never tile the lattice motif everywhere, and never tint the lotus pattern a different hue from its ground.
33. Never let illustration-internal pastels (sage, dusty pink, slate) become UI tokens.

---

## 9. Open items requiring brand-team sign-off

| # | Item | Why it is open | Recommendation |
|---|---|---|---|
| 1 | **Avenir Heavy (800)** | Most-used weight in the document but absent from the p20 specimen | Approve it; it sets divider titles and running heads |
| 2 | **Avenir Book (400)** | Used on 9 pages, absent from the specimen | Approve as a body option |
| 3 | **Avenir web licence** | Not purchased | Buy Avenir Next World / Avenir LT Pro webfont; ship Nunito Sans until then |
| 4 | **Chinese typeface** | None specified anywhere in 131 pages | Escalate. Interim `Noto Sans SC`, labelled provisional |
| 5 | **Subhead ratio** | Written rule says 0.5×, all four measured artworks build 0.39× | Follow the artwork (0.39×), confirm |
| 6 | **Copy colour** | Campaign pages use `#414042` (90% black, written rule); thematic pages use `#58595B` | `#414042` for functional copy, `#58595B` for brand/editorial and secondary |
| 7 | **`#77787B`** | The manual's own caption grey, not on the palette page, fails AA | Do not tokenise. Large (≥24px) non-essential text only |
| 8 | **Hyperlink colour** | The manual specifies none, and brown-as-text contradicts the observed rule | `#414042` text with a `#BA4A00` underline — brown as fill, not as text |
| 9 | **Button geometry** | Never specified. All brand containers are square-cornered | Square or 2px radius; the pill is an unsupported invention |
| 10 | **Company registration number** | Certificate (p106) gives *Perpetual Memorial Park Berhad*, reg. **272021 X**, Lot 785 Jalan Kota Tinggi (6km), 81000 Kulai, Johor. The current site footer states **(548627-P)** and the schema.org block gives a Petaling Jaya head-office address | **Do not publish either until legal confirms.** Discrepancy, not a design decision |

Authoritative contact details from the certificate (p106): Tel **07 663 1777** · Fax
**07 662 1528** · Hotline **1300 88 8889**.

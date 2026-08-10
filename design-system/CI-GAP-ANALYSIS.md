# CI Gap Analysis — Current Site vs. Perpetual CI

**Audited:** `assets/css/main.css` (646 lines), `index.html`, plus a hex/selector sweep across
all 28 HTML pages (14 EN + 14 ZH) and `templates/_page-shell.html`.
**Measured against:** `design-system/CI-SPEC.md`.
**Verdict:** the site is well-built and genuinely well-composed. It is also **substantially
off-brand** — the two most visible layers of the design, its structural colour and both of
its typefaces, are inventions with no basis in the CI manual.

This document is deliberately blunt. The layout craft is worth keeping; almost none of the
surface treatment is.

---

## 0. Summary scorecard

| Layer | State | Severity |
|---|---|---|
| Structural colour (green) | **Not in the brand at all** | 🔴 Critical |
| Typefaces (Cormorant Garamond + Inter + Ma Shan Zheng + Noto Serif SC) | **Four non-brand faces; zero Avenir** | 🔴 Critical |
| Page surface (ivory `#faf6ea` + paper grain) | Manual says `#FFFFFF` exactly, "no cream, off-white, beige or tinted neutral anywhere" | 🔴 Critical |
| Logo construction (`.brand__name`) | Wordmark rebuilt from HTML text in Inter — a §1.12 DON'T #1 violation | 🔴 Critical |
| Hero scrim | Explicitly banned overlay used on every hero | 🔴 Critical |
| Stamp seal (`.seal`) | Reserved to a closed list that excludes websites; also re-typed and rotated | 🔴 Critical |
| Brown as text colour | Used for eyebrows, links, meta, years, chapter numerals — "brown is never a text colour" | 🟠 Major |
| Menu icon | Generic 3-bar hamburger instead of the wave glyph — the brand's most distinctive UI device | 🟠 Major |
| Header treatment | Translucent + blur + border instead of solid white, no border, no shadow | 🟠 Major |
| Logo clear space & minimum sizes | Non-compliant on mobile; shadow on the container | 🟠 Major |
| Italics | Used on ~8 components; no italic is sanctioned anywhere in the brand | 🟠 Major |
| Invented accent `#f7c463` | Not in the palette | 🟠 Major |
| Radii, shadows, hover-zoom on image tiles | Brand tiles are square, borderless, shadowless, zoom-free | 🟡 Moderate |
| Tracking (`.22em` / `.18em` / `.16em`) | Convention is exactly `0.1em` | 🟡 Moderate |
| Brush-font watermarks & numerals (`.wm`, `.card__num`) | Not a sanctioned graphic device | 🟡 Moderate |
| `MASTER.md` colour table | Stale — lists `#a87942`/`#835b2f` bronze that the CSS no longer uses | 🟡 Moderate |
| Sanctioned devices unused | Lotus pattern, lattice motif, diamond accent, wave divider — all absent | 🟡 Moderate |
| Layout architecture, spacing, responsive behaviour, a11y scaffolding | **Good. Keep it.** | ✅ |

---

## 1. THE HEADLINE GAP — green is not a brand colour

### 1.1 The finding

The site's entire structural skeleton is dark forest green. **Green does not appear anywhere
in the Perpetual palette.** The palette is three browns, one grey and three yellows — seven
colours, closed set, defined on p19 §1.10 and nowhere contradicted in 131 pages.

The only green anywhere in the source manual is `#3FA95F` — the colour of the golden-ratio
**construction guide lines** drawn over the logo diagrams on pp.5 and 8, alongside the blue
Fibonacci circles `#3FA9F5` and the dashed clear-space arrows. That is annotation ink on a
technical drawing, in the same category as a dimension arrow. It was never a brand colour and
was never presented as one.

### 1.2 Scale of the problem

Green is not an accent here. It is load-bearing:

- **9 CSS custom properties** are green or green-tinted: `--pmp-forest`, `--pmp-forest-deep`,
  `--pmp-sage`, `--pmp-ink` (`#25322d` is a green-black), `--pmp-ink-muted` (`#5c6a63`), plus
  both shadow tokens (`rgba(47,58,52,…)`).
- **Every `<h1>`–`<h4>` on the site** is `var(--pmp-forest-deep)`.
- **Every hero** is a green gradient, and every photographic hero adds a
  `rgba(23,43,37,.92)` green scrim.
- **The footer** is `#172b25`.
- **`.section--forest`** appears **1–2 times per page across 26 of 28 pages** (only
  `products.html` and `zh/products.html` omit it) — 30 instances site-wide.
- `#172b25` is hard-coded as `theme-color` and as the skip-link background in **all 28 HTML
  files** plus the page template.
- Three image-placeholder gradients (`#31493f → #1d332b`) on `.card--photo figure`,
  `.split__media` and `.panorama__media`.
- `.pill--sage` (`#9db5a7` / `#346d52`), `.wm` stroke (`rgba(120,145,132,.18)`),
  `.nav__toggle` colour, `.lang [aria-current]` background, `.float-wa` background and
  `.float-wa svg` (`#6fcf8e`).

This cannot be patched with a find-and-replace on two hex values. It needs a role-by-role
reassignment.

### 1.3 What takes over each structural role

This is the core of the restyle. Green currently plays **six** distinct structural roles, and
they must not all collapse onto brown — the manual explicitly says *"Do not build a brown
navbar, brown hero or brown footer"* (p47) and budgets Down to Earth Brown at ~50% of branded
surface, not 100%.

| Role green plays now | Current value | **CI replacement** | Why |
|---|---|---|---|
| **Persistent chrome** (header, nav) | ivory + blur; `.nav__toggle` green | **`#FFFFFF` solid**, nav links **`#58595B`** | p45 §3.4.1 is the governing screen reference: solid white bar, no border, no shadow, no blur, Progressive Grey nav |
| **Hero background** | `linear-gradient(160deg, #263f36, #172b25)` + `rgba(23,43,37,.92)` scrim | **Full-bleed photograph, no gradient, no scrim.** Where a flat hero is unavoidable: `#BA4A00` + lotus pattern | p45/p46 — there is no flat-colour hero anywhere in the manual, and scrims are explicitly banned |
| **Section bands** (`.section--forest`, 30×) | green gradient | **`#BA4A00` + lotus line pattern at `rgba(255,255,255,.13)`**, white copy | pp.4/23/34/108/122 — the full-bleed brown band *is* the brand's section device |
| **Footer surface** | `#172b25` | **`#58595B` Progressive Grey**, white copy (7.01:1) | Progressive Grey is a **PRIMARY** colour with a 24% dominance budget and is the manual's second structural colour. Brown footer is explicitly banned |
| **Footer sign-off strip** | part of the green footer | **`#BA4A00`**, white **icon-only** mark centred, one white uppercase Heavy line beneath, gap = 15% of mark height | p131 colophon |
| **Heading & body ink** | `#172b25` / `#25322d` / `#5c6a63` | **`#414042`** (90% black) headings + body; **`#58595B`** secondary/captions | pp.39–43 written rule; pp.35–38 thematic copy |
| **Image placeholders** | `linear-gradient(140deg,#31493f,#1d332b)` | flat neutral stone `#E7E6E5` **[derived]** | Manual's own placeholder is a flat neutral; the stone surface is sanctioned by the p115 V.2 colourway |
| **Floating CTA** | `#172b25` pill | **`#BA4A00`** fill, white label, hover `#8A3200` | Primary-button colour per the p19 pairing rule |

The resulting rhythm — **white pages, brown punctuation bands, a grey footer, brown buttons**
— preserves exactly the editorial cadence the green version has, stays inside the dominance
budget, and is fully traceable to the manual.

### 1.4 Every green token, mapped

| Token / selector | Current | Replace with | File · line |
|---|---|---|---|
| `--pmp-forest` | `#263f36` | **delete** | main.css:8 |
| `--pmp-forest-deep` | `#172b25` | **delete** | main.css:9 |
| `--pmp-sage` | `#789184` | **delete** | main.css:10 |
| `--pmp-ink` | `#25322d` | `#414042` | main.css:16 |
| `--pmp-ink-muted` | `#5c6a63` | `#58595B` | main.css:17 |
| `--pmp-ivory` | `#faf6ea` | `#FFFFFF` | main.css:13 |
| `--pmp-paper` | `#fffdf9` | `#FFFFFF` | main.css:14 |
| `--pmp-line` | `#ddd4c6` | `rgba(88,89,91,.20)` | main.css:15 |
| `--shadow-soft` / `--shadow-lift` | `rgba(47,58,52,…)` | **delete both** (see §7.1) | main.css:24–25 |
| `h1,h2,h3,h4 { color }` | `--pmp-forest-deep` | `#414042` | main.css:70 |
| `.section--forest` | `linear-gradient(168deg,#263f36,#172b25)` | rename `.section--brand`; `background:#BA4A00` + lotus pattern | main.css:81 |
| `.hero` | `linear-gradient(160deg,#263f36 10%,#172b25 90%)` | remove; photo only | main.css:342 |
| `.hero--photo .hero__bg::after` | `linear-gradient(100deg, rgba(23,43,37,.92)…)` | **delete entirely** — banned scrim | main.css:347–350 |
| `.site-footer` | `background: var(--pmp-forest-deep)` | `background:#58595B` | main.css:549 |
| `.float-wa` | `background: var(--pmp-forest-deep)` | `background:#BA4A00`; hover `#8A3200` | main.css:579, 587 |
| `.float-wa svg` | `#6fcf8e` | `currentColor` (white) | main.css:588 |
| `.card--photo figure` | `linear-gradient(140deg,#31493f,#1d332b)` | `#E7E6E5` | main.css:415 |
| `.split__media` | same gradient | `#E7E6E5` | main.css:449 |
| `.panorama__media` | same gradient | `#E7E6E5` | main.css:470 |
| `.pill--sage` | `#9db5a7` / `#346d52` | **delete rule** | main.css:539 |
| `.wm` stroke | `rgba(120,145,132,.18)` | **delete component** (see §6.3) | main.css:146 |
| `.nav__toggle { color }` | `var(--pmp-forest)` | `#58595B`; replace glyph (see §5.2) | main.css:631 |
| `.lang [aria-current]` | `background: var(--pmp-forest)` | `background:#BA4A00` | main.css:599 |
| `.stat__num`, `table.pmp td:first-child`, `.accordion__q` | `--pmp-forest-deep` | `#414042` | main.css:434, 518, 499 |
| `.quote blockquote`, `.pullquote blockquote` | `var(--pmp-forest)` | `#414042` | main.css:522, 529 |
| `<meta name="theme-color">` | `#172b25` | `#BA4A00` | **all 28 HTML files** |
| `.skip-link` inline `background` | `#172b25` | `#58595B` | **all 28 HTML files** + `templates/_page-shell.html` |

### 1.5 What the site already gets right

`--pmp-bronze: #ba4a00` **is** Down to Earth Brown and `--pmp-bronze-dark: #8a3200` **is**
Honest Brown — both exact palette values. Rename them (`--pmp-brown`, `--pmp-brown-honest`);
"bronze" implies a metallic that the manual explicitly forbids on screen. `#58595b` also
already appears once, on `.brand__name small` (main.css:269).

Note that `MASTER.md` is **stale**: its colour table still lists `--pmp-bronze: #a87942` and
`--pmp-bronze-dark: #835b2f`, neither of which exists in the CSS or the brand.

---

## 2. TYPOGRAPHY — four non-brand faces, zero Avenir

### 2.1 The finding

`index.html:23` loads, from Google Fonts:

```
Cormorant Garamond (ital, 500/600/700) · Inter (400–800) · Ma Shan Zheng · Noto Serif SC (500/600)
```

The manual is unambiguous: *"Avenir should be used for all collaterals including print,
outdoor, and digital materials."* It names, specimens and sanctions **exactly one typeface**.
The site uses four, and none of them is it.

| Current | Role on the site | CI status | Replacement |
|---|---|---|---|
| **Cormorant Garamond** | `--font-display`: all h1–h4, stat numerals, timeline years, drop caps, accordion questions, quotes, footer word, table first column | **Banned.** No serif is sanctioned anywhere; a serif is literally the p21 "avoid changing the font of the logo" failure example | **Avenir Black 900** (campaign headings) / **Avenir Light 300** (editorial + hero) |
| **Inter** | `--font-ui`: body, nav, buttons, eyebrows, all UI | Not a brand font. Also the wrong genus — a grotesque, where Avenir is geometric-humanist | **Avenir Book 400 / Medium 500** |
| **Ma Shan Zheng** | `--font-brush`: `.wm` watermarks, `.card__num`, `.panorama__num` | **Banned.** A calligraphic display face; no second family is sanctioned | Delete the components (§6.3) |
| **Noto Serif SC** | `--font-zh`: all Chinese copy, plus the fake logo characters in `.brand__name small` | No CJK face is specified in the manual — this is a genuine open gap — but a **serif** CJK contradicts "Avenir only, no serif" most loudly | **`Noto Sans SC`**, labelled provisional, pending brand-team sign-off |

### 2.2 The Avenir stack decision

Avenir is Linotype/Monotype and cannot be self-hosted without a webfont licence — which
Perpetual does not currently hold. The recommended three-tier stack:

1. **Locally installed Avenir.** macOS and iOS ship the full **Avenir** family (Light, Book,
   Roman, Medium, Heavy, Black) *and* Avenir Next. Naming `Avenir` **before** `Avenir Next`
   matters: Avenir Next has no 300 Light, and this brand leans hard on Light (the hero
   headline on p45 is Light). Apple visitors get the genuine face for zero bytes.
2. **Licensed webfont** — `Avenir Next World` / `Avenir LT Pro`, self-hosted woff2, subset to
   Latin + Latin-Ext, weights 300/400/500/800/900. **Client action item.**
3. **`Nunito Sans`** (variable 200–1000, SIL OFL) as the free interim. Closest match to
   Avenir's skeleton: double-storey `a` and `g`, flat terminals, tall x-height, open
   apertures, true 300 and 900. Rejected: *Poppins* (single-storey `a`), *Jost*/Futura clones
   (tiny x-height), *Montserrat* (too wide and square), and *Inter* — the current choice, a
   grotesque with none of Avenir's geometry.

```css
--font-brand: "PMP Avenir", "Avenir", "Avenir Next", "Nunito Sans",
              -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
```

Declare local Avenir via `@font-face` + `local()` per weight (full block in
`CI-SPEC.md` §2.3) — a plain family stack cannot reliably distinguish Heavy from Black.

**Weights:** 300 / 400 / 500 / 800 / 900. Heavy (800) is the most-used weight in the whole
manual but is absent from the p20 specimen — flag for written approval; until then map
Heavy → 900.

### 2.3 Other typographic gaps

| Gap | Current | CI | Selector |
|---|---|---|---|
| **Italics on 8 components** — no italic or oblique is sanctioned anywhere | `.chapter b`, `.stat__num small`, `.timeline__year`, `.quote blockquote`, `.pullquote blockquote`, `.footer-word`, `.dropcap`, `.hero h1 em` all use `font-style: italic` or an italic Cormorant cut | Remove every one. Emphasise with weight or colour. Add `* { font-synthesis: none }` | main.css:111, 435, 490, 522, 528, 553, 160; index.html:125 |
| **Tracking** | `.eyebrow` `.22em`, `.tlink` `.18em`, `.card__link`/`.panorama__meta` `.16em`, `.pill` `.14em`, footer h3 `.22em` | **Exactly `0.1em`** on all small uppercase labels; `0` everywhere else | main.css:95, 332, 408, 474, 538, 561 |
| **Headings letter-spacing** | `h1–h4 { letter-spacing: -0.005em }`, hero `-0.01em`, `.stat__num` `-0.02em` | **0**. The manual never tracks headlines in either direction | main.css:71, 354, 434 |
| **Nav links** | Inter 600, 13.5px, sentence case, `--pmp-ink` | Avenir **Black 900**, **UPPERCASE**, `0.09em`, **`#58595B`**, gap `3.6em` | main.css:276–279 |
| **Hero headline** | Cormorant 600, sentence case, `clamp(46px,6.8vw,92px)`, `line-height:1.0`, with an italic `<em>` in `#f7c463` | Avenir **Light 300**, **UPPERCASE**, `#FFFFFF`, `4.6vw`, `line-height:1.20`, tracking `0.095em`, left (centred on mobile only) | main.css:352–357 |
| **Type ratios** | ad hoc `clamp()` per component | h2 = **0.39×** h1, body = 0.21×; line-heights h1 `0.89`, h2 `1.03`, body `1.25` (relax to 1.5 for long paragraphs) | throughout |
| **Centred content** | `.section-head--center`, `.cta-band`, `.pullquote`, `.rule-orn` all centre-align | Left-align everything. Only exceptions: mobile hero headline, quote card | main.css:382, 526, 543, 154 |
| **Chinese before Latin** | Site consistently puts English first (`HDL · Heng Ding Lou 恒定楼`, `Kulai 古来`) | **Chinese always precedes Latin** in bilingual labels (pp.114–118) | index.html:172, 181, 189, 234, 243, 252 |

---

## 3. SURFACE — cream and grain vs. exactly white

**Current:** `--pmp-ivory: #faf6ea` page background, `--pmp-paper: #fffdf9` cards, plus a
fixed full-viewport SVG turbulence **paper-grain overlay** at 50% opacity in
`multiply` blend mode (`body::before`, main.css:52–56), and a global sepia photo grade
(`filter: sepia(.14) saturate(.88)…`, main.css:87).

**CI (p41–70 audit):** *"There is no cream, off-white, beige or tinted neutral anywhere — the
white is `#FFFFFF` exactly."* And: *"Resist adding a beige/parchment tone to 'warm up' the
page — the warmth comes from the photography."*

That is close to a direct rebuttal of the current art direction, which is built on the phrase
"ivory paper" in the file's own header comment.

| Item | Current | CI replacement | Selector |
|---|---|---|---|
| Page background | `#faf6ea` | `#FFFFFF` | `--pmp-ivory` → `--pmp-surface` |
| Card/panel surface | `#fffdf9` | `#FFFFFF` | `--pmp-paper` |
| Header background | `rgba(246,241,232,.94)` | `#FFFFFF` solid | main.css:256 |
| Paper grain overlay | turbulence SVG, opacity .5, multiply | **Delete** | main.css:52–56 |
| Global sepia photo grade | `sepia(.14) saturate(.88) contrast(1.03)` | **Delete** — art-direct the photography instead (§4.1) | main.css:86–88 |
| Table header fill | `#ede7dd` | `#F4F3F2` derived stone, or `#58595B` at 8% | main.css:514 |
| `#f6f1e8` vs `#faf6ea` | Two different "ivory" values in play (header + all the `rgba(246,241,232,…)` text colours use `#f6f1e8`; the token is `#faf6ea`) | Moot once both become `#FFFFFF`, but note the existing internal drift | main.css:13 vs 256, 357, 366… |

**Keep the warmth by keeping the photography.** The proposed white surface plus full-bleed
brown bands plus warm backlit imagery is *warmer* on the page than the current ivory, because
the brown bands are far more saturated than anything on the site today.

---

## 4. IMAGERY AND HERO — the banned scrim

### 4.1 The scrim (critical)

```css
/* main.css:347–350 — CURRENT */
.hero--photo .hero__bg::after {
  content: ""; position: absolute; inset: 0;
  background: linear-gradient(100deg, rgba(23,43,37,.92) 22%, rgba(23,43,37,.55) 60%, rgba(23,43,37,.35));
}
```

This is simultaneously three violations: it is a **green** wash, it is a **gradient overlay
used purely to force text legibility**, and it is the exact thing the manual bans across five
separate sections — *"Do not highlight the copy or put them in a box"*, *"Image chosen must
always consist of negative space for the copy"*, *"Do not place the copy on a busy
background."*

**Replacement — delete the pseudo-element** and solve legibility the sanctioned way:

1. Art-direct the hero image so the left quadrant, where the headline lands, is genuinely
   empty — sky, water, wet sand, blur. The manual's own reference hero is an empty stretch of
   wet sand for exactly this reason.
2. Enforce it responsively with `<picture>` and per-breakpoint crops, not with CSS.
3. Flip copy colour per block (`#FFFFFF` over dark regions, `#414042` over pale ones) rather
   than forcing one colour with an overlay.
4. Absolute last resort, and the stated maximum: `text-shadow: 0 2px 8px rgba(0,0,0,.3)`.
5. Or switch that section to the **Frame** template — photo inset with a white margin, copy on
   the white beside it, no overlap. Sidesteps the problem completely.

The current hero image (`1k_PMP-Garden-Visual-1.jpg`) is a busy garden render with no empty
quadrant. It needs replacing or re-cropping regardless of the CSS.

### 4.2 Other imagery gaps

| Gap | Current | CI |
|---|---|---|
| Hover zoom on tiles | `.card--photo:hover figure img { transform: scale(1.035) }`, `.panorama` `scale(1.03)` | Brand tiles have **no hover-zoom** (pp.125–130) |
| Tile radius / border / shadow | `--radius-panel: 4px`, `1px solid --pmp-line`, `--shadow-soft` | **Square corners, borderless, shadowless** |
| Grid columns | `.grid--3`, `.grid--4` used on the home page and throughout | **Two columns is the brand default**; gap 3.84%, tiles 7:4 |
| Tile aspect | `16/10`, `21/9`, `4/3`, `3/4` variously | **7:4** for brand image grids |
| Content order | Hero is headline → sub → CTA ✅ | Correct. Keep |
| Greyscale legibility | Untested | Every hero must stay legible under `filter: grayscale(1)` (p40) |

---

## 5. LOGO

### 5.1 `.brand__name` rebuilds the wordmark in HTML text — critical

```html
<!-- index.html:334 — CURRENT -->
<span class="brand__name"><b>Perpetual</b><small>万富山庄 · Memorial Park</small></span>
```
```css
/* main.css:268–269 */
.brand__name b { font-weight: 800; letter-spacing: .22em; text-transform: uppercase; color: var(--pmp-bronze); }
.brand__name small { font-family: var(--font-zh); letter-spacing: .3em; color: #58595b; }
```

This renders "PERPETUAL" in **Inter 800 at 0.22em tracking** and the Chinese characters in
**Noto Serif SC**, next to a favicon-as-emblem. It is:

- **§1.12 DON'T #1** — *"Avoid changing the font of the logo."* The p21 failure example is
  exactly this, and it is even correctly coloured, which the manual points out does not
  excuse it.
- **§1.12 DON'T #4** — *"Avoid moving elements in the logo."* The real lockup's characters and
  icon interlock diagonally (富 overlaps 0.142H below the icon's top edge, 0.028H inside its
  right edge). It cannot be reconstructed from separate DOM nodes.
- Wrong characters — the lockup is **萬富** (traditional), not 万富山庄.
- Wrong emblem source — `assets/img/favicon.ico` used as an `<img>` at 40px.

**Fix:** delete `.brand__name` and `.brand__emblem` entirely. Use `perpetual-en.svg` (or
`perpetual-zh.svg`) as a single indivisible asset. Locations: `index.html:332–335` (footer)
and the equivalent block in all 28 pages.

### 5.2 The menu icon is generic

```html
<!-- index.html:109 — CURRENT -->
<path d="M4 7h16M4 12h16M4 17h16"/>   <!-- three straight bars -->
```

The brand's nav control is the **wave glyph** lifted from the logo mark — three stacked wavy
lines, ~40 × 26 (aspect 1.53:1), `#58595B`, vertically centred, far right (p45, p46). It is
described in the extraction as *the single most distinctive UI device in the range*.

Replace the three straight paths with the wave SVG. On mobile it is the only nav control.
Selector: `.nav__toggle` (main.css:628–632) + the inline SVG in all 28 pages.

### 5.3 The brand plaque

```css
/* main.css:191–215 — CURRENT */
.brand-plaque { width:90px; height:125px; padding:5px; background:#fff url(perpetual.svg) 50%/90%;
                box-shadow: 2px 2px 5px 2px rgba(0,0,0,.1); }
html.scrolled .brand-plaque { width:150px; height:50px; background-image:url(perpetual-en.svg); }
@media (max-width:800px){ .brand-plaque{ width:50px; height:78px } html.scrolled .brand-plaque{ width:96px; height:40px } }
```

| Issue | Detail | Fix |
|---|---|---|
| **Shadow on a logo container** | `box-shadow: 2px 2px 5px 2px rgba(0,0,0,.1)` — §1.12 DO #4 specifies *no stroke, no drop shadow* | `box-shadow: none` |
| **Clear space** | `padding: 5px` on a ~115px-tall vertical lockup. Required X = **1/6 of lockup height ≈ 19px** | `padding: calc(var(--logo-h) / 6)` |
| **Mobile minimum size** | Unscrolled mobile plaque is **50px wide** with a bilingual vertical lockup. Floor is **68px** | Raise to ≥68px, or swap to the icon-only mark (floor 38px) |
| **Mobile scrolled** | 96px wide with `perpetual-en.svg` (English horizontal). Floor is **94px** — passes by 2px | Raise to 100px for margin |
| **Header inset** | `left: clamp(20px,4.5vw,44px)` | Should be exactly **2X** from the viewport edge, mirrored on the right |
| **Container corners** | No radius set ✅ | Keep at 0 |
| Desktop scrolled 150×50 | English horizontal ≥94px ✅, ratio 3:1 vs. the true 3.99:1 ✗ | Set `aspect-ratio: 4/1` and let the SVG fill it |

Also `.footer-logo` (main.css:272) is a white logo container with `border-radius: 4px` —
containers are square-cornered. And it sits on `--pmp-paper`; once the footer becomes
`#58595B`, a white container there is correct per DO #4.

### 5.4 The stamp seal — critical

```html
<!-- index.html:315 — CURRENT -->
<span class="seal"><span>山</span><span>萬</span><span>莊</span><span>富</span></span>
```
```css
/* main.css:118–126 */
.seal { width:52px; height:52px; border:1.5px solid var(--pmp-bronze); border-radius:3px;
        font-family: var(--font-zh); transform: rotate(-2.5deg); }
```

Four violations at once:

1. **§4.1 restricts the stamp seal to a closed list** — *"official documents, wayfinders, main
   signages, and selected architectural elements such as door handles."* A website is not on
   it. This is the strictest restriction in the manual after the app icon.
2. The real seal is a **circle**, not a rounded square.
3. The characters are **live type in Noto Serif SC**, not the grid-constructed lettering
   artwork.
4. It is **rotated** `-2.5deg`.

**Fix:** delete `.seal` / `.seal--light` and the markup at `index.html:315`. If a ceremonial
mark is wanted above the closing CTA, use the **diamond lattice medallion** (§5.3 of the
spec) — a sanctioned accent that does exactly this job: small, 45°-rotated, hairline,
`currentColor`, left-aligned above the heading.

### 5.5 Favicon and app icon

`assets/img/favicon.ico` is the only icon asset and is also used in-page as
`.brand__emblem` at 40px. The brand floor for the icon as a visible element is **38px**, so
40px passes — but it must be the vector mark, not a rasterised .ico. Ship 48/64/180/192/512
raster favicons plus the **dedicated app-icon artwork** (1:1, 20% radius, 萬富 stacked to the
*left* of the mark) for `apple-touch-icon` and the PWA manifest. That third arrangement is
app-icon-only and must never appear in the page body.

---

## 6. NON-BRAND COMPONENTS AND COLOURS

### 6.1 Invented colours

| Value | Where | Status | Replacement |
|---|---|---|---|
| `#f7c463` | `.hero h1 em`, `.crumbs a:hover`, `.site-footer a:hover`, `index.html:131` inline | **Not in the palette.** An invented gold | Delete. On brown/grey grounds the highlight colour is `#FFFFFF` |
| `#f5b041` | `.eyebrow` on dark, `.seal--light`, `.vmark--dark`, `.stat__num small`, footer accents, `.pill--onDark` | **Is** Calm Yellow — a real palette colour — but used as **text**, which is banned outright | `#FFFFFF` on brown/grey grounds. Keep `#F5B041` only as a *fill* (badge, highlight, chart series) with `#231F20` text |
| `#cdbfa9` | `.card__num`, `.panorama__num` | Not in the palette | Delete the components (§6.3) |
| `#ede7dd` | `table.pmp th` | Not in the palette | `#F4F3F2` derived stone |
| `#6fcf8e` | `.float-wa svg` | Not in the palette | `currentColor` |
| `#9db5a7` / `#346d52` | `.pill--sage` | Not in the palette (green) | Delete the rule |

### 6.2 Brown used as a text colour — major

The p41–70 audit is explicit: **"Brown is never a text colour — it exists only inside the
logo."** All copy in the artwork is `#FFFFFF`, `#414042` or `#58595B`.

The site currently sets brown text on:
`a` (main.css:60) · `.eyebrow` (96) · `.chapter` (110) · `.dropcap::first-letter` (162) ·
`.nav a:hover` / `[aria-current]` (280–281) · `.tlink` (333) · `.card h3 .zh` (398) ·
`.card__link` (408) · `.section-head h2 .zh` (378) · `.panorama__meta` (474) ·
`.timeline__year` (490) · `.accordion__q svg` (503) · `.stat__num small` (435) ·
`.pill` (538) · `.pullquote .zh` (531) · plus inline `color:var(--pmp-bronze-dark)` in
`index.html:234, 243, 252`.

**Fix:** text goes to `#414042` (primary) or `#58595B` (secondary). Brown survives as **fill**
— button backgrounds, band backgrounds, the `.eyebrow::before` rule, the
`.nav a[aria-current]::after` underline, the `.quote` left border, the `.checklist` tick
icons, the `.timeline` dot borders. That keeps the brown accent visually present at roughly
its current density while satisfying the rule.

**Links** are the one genuinely undefined case — the manual specifies no hyperlink colour.
Recommendation: `#414042` text with a `#BA4A00` underline (brown as fill, not as text). Flag
for sign-off.

### 6.3 Off-system components to delete

| Component | What it is | Why |
|---|---|---|
| `.wm` (main.css:142–150) | Giant 220–430px brush-font Chinese character behind sections (`傳`, `心`), stroke-only in sage | Not a sanctioned graphic device. The sanctioned devices are the lotus pattern, the lattice motif, the diamond accent and the wave. Also uses the banned brush face and a green stroke |
| `.card__num` / `.panorama__num` (407, 468) | Brush-font Chinese words (`清明`, `习俗`, `壹`, `贰`) at 42–50px in `#cdbfa9` | Banned face, non-brand colour, no equivalent device in the manual |
| `.seal` / `.seal--light` (118–126) | See §5.4 | Restricted asset, wrong geometry, live type, rotated |
| `.dropcap` (159–163) | Serif drop cap | Serif is banned; drop caps appear nowhere in the manual |
| `.rule-orn` (154–156) | Centred hairline with a diamond | Centred; the diamond accent is **left-aligned above a heading**, not a centred divider |
| `.chapter` (107–115) | `01 · 始于孝心` in italic serif | Italic + serif. **Replace, don't delete** — the manual's running-head + right-aligned index pair does the same job compliantly: uppercase Heavy label left, Light index right, `0.1em` tracking |
| `.vmark` (129–139) | Vertical Chinese down the page edge, sage/gold | Not a sanctioned device; uses non-brand colours |
| `.pill--sage`, `.pill--onDark` | Green and yellow pill variants | Non-brand colour / yellow as text |

### 6.4 Devices the site is missing

None of the five sanctioned graphic devices is implemented:

1. **Lotus line pattern** — the section-band texture. Absent. (`bg-pattern2.webp` exists and
   is used only in the splash screen.)
2. **Chinese lattice motif** — explicitly cleared for digital. Absent.
3. **Diamond seal accent** — the brand's eyebrow ornament. Absent (the site invents
   `.eyebrow::before`, a 34px bronze rule, instead).
4. **The Wave as a section boundary** — 1.5 crests, 12% amplitude. Absent.
5. **The wave glyph as the menu icon.** Absent (see §5.2).

Adding devices 1, 3 and 5 alone would do most of the work of making the restyled site read as
Perpetual rather than as a generic warm-brown editorial template.

---

## 7. SMALLER GAPS

### 7.1 Radii and shadows

| Current | CI | Note |
|---|---|---|
| `--radius-panel: 4px` | `0` on image tiles and logo containers | Brand tiles are square-cornered, borderless, shadowless |
| `--radius-pill: 999px` on all buttons | Undefined in the manual | The manual shows no button. Every brand container is square. Recommend square or 2px — but flag: **this is an extrapolation, not a rule** |
| `.footer-social a { border-radius: 50% }` | — | Acceptable as UI chrome; the circular badge ring proportions (9.4% band / 61.5% disc) are the brand-derived option |
| `--shadow-soft` / `--shadow-lift` | No shadow anywhere in the manual | Delete both. `.card:hover` should change border or background, not lift |
| `.brand-plaque` shadow | Explicitly banned on a logo container | Remove |

### 7.2 Header chrome

| Current (main.css:254–260) | CI (p45) |
|---|---|
| `position: sticky` | The comp shows a static bar; sticky is a reasonable web adaptation — **keep**, but make it solid |
| `background: rgba(246,241,232,.94)` | `#FFFFFF` solid |
| `backdrop-filter: blur(10px)` | **None.** *"Do not add a translucent/blurred header"* |
| `border-bottom: 1px solid --pmp-line` | **None.** *"Do not add a bottom border"* |
| `padding-left: calc(clamp(20px,4.5vw,44px) + 112px)` | `2X`, mirrored exactly on the right |
| `min-height: 78px` | `logo height + 2X` |

### 7.3 The topbar

`.topbar` (main.css:166) is a full-bleed `#BA4A00` utility strip with white links. The colour
pairing is correct (5.16:1) and it matches the live site — but *"Do not build a brown
navbar"* (p47) and the p45 header comp shows white chrome with no utility strip above it.

**Judgement call, flagged for the client:** the topbar is persistent chrome, and persistent
chrome in the manual is white. Either (a) fold the hotline and language switcher into the
white header, which is the CI-faithful reading, or (b) keep the brown strip as a deliberate,
documented departure justified by the live site's existing pattern. Do not leave it
undocumented.

### 7.4 Accessibility notes on the restyle

- White on `#BA4A00` is **5.16:1** — passes AA for all text but **fails AAA**. All the other
  primaries pass AAA. Where long-form copy sits on a brown band, prefer `#8A3200` (8.28:1) or
  move the copy to white ground.
- `#77787B` — the manual's own caption grey — is **4.41:1** on white and **fails AA**. Do not
  tokenise it. Use `#58595B` (7.01:1) for secondary copy.
- The manual's caption line-height of **1.2** conflicts with WCAG 1.4.12. Use 1.5–1.6 for
  running paragraphs and keep 1.2 for captions, straps and single-line labels. Document this
  as a deliberate departure.
- Existing a11y scaffolding is good and must survive the restyle: skip link, `aria-expanded`
  on the nav toggle and dropdowns, `aria-current`, `prefers-reduced-motion` handling, 44px
  touch targets on the language switcher, alt text throughout. **Keep all of it.**
- `:focus-visible` outline (main.css:62) is currently `--pmp-bronze` — that is `#BA4A00` and
  stays correct. Update the dark-context override at main.css:63–64 from `#faf6ea` to
  `#FFFFFF` and change the selector list from `.section--forest` to `.section--brand`.

---

## 8. RESTYLE PLAN

The goal is to keep the editorial layout — which is the best thing about this site — and
replace only the surface. The composition (chapter openers, bento spread, panorama index,
stat band, split features, generous rhythm) maps cleanly onto the CI's own archetypes: the
"Frame" and "Full image" templates, the two-column interior shell, and the 2×2 brand grid.

### Phase 1 — Token swap (highest impact, ~1 day)

1. Replace the `:root` block with the CI token block from `CI-SPEC.md` §1.7.
2. Keep `--pmp-bronze`/`--pmp-bronze-dark` as **aliases** to `--pmp-brown`/`--pmp-brown-honest`
   for one commit so nothing breaks, then rename call sites and drop the aliases.
3. Delete `--pmp-forest`, `--pmp-forest-deep`, `--pmp-sage`, both shadow tokens.
4. Apply the §1.4 mapping table.
5. Global find-and-replace across all 28 HTML files: `theme-color` `#172b25` → `#BA4A00`;
   skip-link `background:#172b25` → `#58595B`; `.section--forest` → `.section--brand`.
6. Delete `body::before` (paper grain) and the global sepia photo grade.

**Visual result after Phase 1:** white pages, brown section bands, grey footer, brown buttons
— already recognisably Perpetual, still typographically wrong.

### Phase 2 — Typography (~1–2 days)

7. Drop the Google Fonts link. Add the `@font-face` block (local Avenir) and self-hosted
   Nunito Sans variable woff2.
8. `--font-display` and `--font-ui` both collapse to `--font-brand`.
9. `--font-zh` → `Noto Sans SC` (provisional). Delete `--font-brush`.
10. Strip every `font-style: italic`; add `* { font-synthesis: none }`.
11. Normalise tracking: `0.1em` on `.eyebrow`, `.tlink`, `.card__link`, `.panorama__meta`,
    `.pill`, nav links, footer `h3`; `0` on all headings and body.
12. Rebuild the hero headline as Avenir Light uppercase, and adopt the 1 / 0.39 / 0.21 scale
    with line-heights 0.89 / 1.03 / 1.5.
13. Uppercase the nav, weight 900, colour `#58595B`, gap 3.6em.

### Phase 3 — Logo compliance (~1 day)

14. Delete `.brand__name` / `.brand__emblem`; serve the single-asset SVG lockups.
15. Produce the missing assets: all-white mono lockup (needed for every brown band and the
    grey footer), icon-only mark, and the app-icon artwork.
16. Fix the plaque — remove the shadow, set clear space to `height/6`, raise the mobile
    minimum to ≥68px (or swap to the icon), set `aspect-ratio: 4/1` when scrolled.
17. Swap the hamburger for the wave glyph.
18. Delete `.seal`.

### Phase 4 — Devices and imagery (~2 days)

19. Delete the hero scrim; re-crop or re-source hero imagery with a genuinely empty headline
    quadrant; add `<picture>` art direction per breakpoint.
20. Build the lotus pattern SVG; apply to `.section--brand` at `rgba(255,255,255,.13)`,
    `background-size: 22vw`.
21. Build the diamond lattice medallion; use it as the eyebrow ornament in place of
    `.eyebrow::before`.
22. Replace `.chapter` with the running-head + right-aligned Light index pair.
23. Delete `.wm`, `.card__num`, `.panorama__num`, `.dropcap`, `.rule-orn`, `.vmark`,
    `.pill--sage`.
24. Remove radii, borders, shadows and hover-zoom from image tiles; move brand image grids to
    2 columns, 7:4, gap 3.84%.
25. Add the colophon strip at the foot of the footer: `#BA4A00`, white icon-only mark centred,
    one line of white uppercase Heavy beneath, gap 15% of mark height.

### Phase 5 — Verification

26. Contrast audit against the §1.2 pairing table.
27. Greyscale test on every hero (`filter: grayscale(1)`).
28. Logo minimum-size audit at 320 / 375 / 768 / 1024 / 1440 / 1920.
29. Clear-space audit — nothing within X of any logo on any breakpoint.
30. Confirm no green, no italic, no serif, no yellow text and no scrim remain:
    `grep -riE "263f36|172b25|789184|italic|Cormorant|Ma\+Shan|Serif\+SC|f7c463" .`

### What to keep, unchanged

The container width and section rhythm · the reveal-on-scroll pattern (already
`prefers-reduced-motion`-gated) · the bento, panorama, split, stat-band, timeline and
accordion **structures** · the responsive breakpoint ladder · the language switcher and its
44px mobile targets · the whole a11y scaffolding · the splash-screen choreography (its
`#8a3200` base is Honest Brown — already compliant) · the WhatsApp float (recolour only) ·
every content decision.

---

## 9. Content discrepancy — not a design issue, but blocking

The certificate on p106 gives the legal entity as **Perpetual Memorial Park Berhad, reg.
272021 X**, at **Lot 785, Jalan Kota Tinggi (6km), 81000 Kulai, Johor**, Tel **07 663 1777**,
Fax **07 662 1528**, Hotline **1300 88 8889**.

The site currently states **"(548627-P)"** in the footer of all 28 pages
(`index.html:388`) and a **Petaling Jaya head-office address** in the schema.org block
(`index.html:39–43`).

Both may be legitimate — a company can re-register and can have a head office separate from
its parks — but they cannot both be presented as *the* registration number. **Do not publish
either until legal confirms which is current.**

# Perpetual Memorial Park — Website Revamp Design System (MASTER)

Merged from the `perpetual-brand` skill (authoritative for colour/type/voice) and
ui-ux-pro-max recommendations (Trust & Authority pattern, spacious density,
standard motion). Brand tokens always win over generator defaults.

## Direction

**"A well-set annual report meets a serene garden."** Editorial, dignified, warm.
Serif display, ivory paper, deep forest structure, bronze as the single accent.
Never loud, never urgent, never grief-exploitative. The site should feel like a
calm conversation with a care consultant, not a property brochure.

Anti-patterns (hard bans): AI purple/pink gradients, emoji as icons, urgency
countdowns, superlatives, fear copy, generic SaaS hero, multi-hue charts,
hidden credentials, prices without approval.

## Colour (CSS custom properties)

| Token | Hex | Role |
|---|---|---|
| `--pmp-forest` | `#263f36` | Primary structure: header, hero panels, footer |
| `--pmp-forest-deep` | `#172b25` | Darkest structure, tooltips, footer base |
| `--pmp-sage` | `#789184` | Muted accents, secondary icons |
| `--pmp-bronze` | `#a87942` | THE accent: primary CTAs, active states, marks |
| `--pmp-bronze-dark` | `#835b2f` | Bronze hover, eyebrow text |
| `--pmp-ivory` | `#f6f1e8` | Page background |
| `--pmp-paper` | `#fffdf9` | Card/panel surface |
| `--pmp-line` | `#ddd4c6` | Borders, dividers |
| `--pmp-ink` | `#25322d` | Body text |

One accent rule: if something needs emphasis, use size/serif — not new colours.

## Typography

- Display: **Playfair Display** 500–600, tight letter-spacing (−.01 to −.025em).
  Chinese display: **Noto Serif SC** fallback chain.
- UI/body: **Inter** 400–800; Chinese body: **Noto Sans SC**.
- Eyebrow pattern above every heading: 11px, weight 700–800, uppercase,
  letter-spacing .14em, bronze-dark.
- Scale (desktop → mobile): hero h1 clamp(38–64px), section h2 clamp(28–40px),
  card h3 20–22px, body 16–17px/1.65, small 13–14px.
- Serif numerals for all big figures (years, acreage, counts).

## Layout & density

Spacious (density dial 3): section padding 96px desktop / 56px mobile;
container max 1180px; grid gap 24–32px. Every surface works at 375px with no
horizontal scroll. Generous whitespace is a feature, not waste.

## Components

- **Header:** sticky, ivory at 92% opacity + blur, 1px line border-bottom,
  logo on light circle, nav links Inter 600 14px, bronze underline for active,
  pill WhatsApp CTA right.
- **Hero:** forest gradient panel (`#263f36 → #172b25`), decorative concentric
  circles (SVG, bronze at low opacity), white serif h1, ivory subcopy, dual CTA
  (bronze primary + translucent white outline secondary).
- **Panels/cards:** paper, 16px radius, `--pmp-line` border, shadow
  `0 7px 22px rgba(47,58,52,.055)`, 24–28px padding.
- **Stat band:** serif 40px numbers + one plain-English sentence each.
- **Buttons:** pill (999px). Primary bronze/white → bronze-dark. Secondary
  paper/line/forest. On dark: translucent white outline.
- **Section head:** eyebrow + serif h2 + one muted intro sentence, max 62ch.
- **Timeline (history):** vertical line `--pmp-line`, bronze dots, serif years.
- **Accordion (FAQ):** paper cards, plus/minus SVG, no surprise motion.
- **Location cards:** photo/map top, serif park name, address, hours, tel +
  WhatsApp buttons.
- **Footer:** forest-deep, ivory text, 4 columns → accordion on mobile, socials
  as SVG icons, company no. 548627-P, Perpetual Care line.
- **Floating WhatsApp:** bottom-right pill, appears after first scroll,
  "Chat with a care consultant".

## Motion (standard, dial 4)

- Scroll reveal: opacity 0→1, y 16→0, 400ms ease-out, stagger 60ms
  (IntersectionObserver; `prefers-reduced-motion` disables all).
- Hover: 180ms ease; cards lift 2px + shadow deepen; never scale text.
- No parallax, no pinning, no autoplaying carousels.

## Voice

Warm, respectful, reassuring; invite, never pressure. CTAs invite a
low-pressure WhatsApp chat with "care consultants". EN / BM / 中文 first-class.
Forbidden phrases: see `api/_safety.js` list (no urgency, fear, guarantees,
prices without approval).

## Accessibility checklist (pre-delivery)

Contrast ≥4.5:1 body (bronze on ivory is display/eyebrow only — check each
use), visible focus rings (bronze 2px offset), keyboard navigable menu +
accordion, alt text everywhere, 44×44 touch targets, base 16px, semantic
landmarks, `lang` attributes correct per language, no emoji icons — inline SVG
(Lucide-style 1.5px stroke) only.

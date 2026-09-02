# Reconcile main.css with the updated perpetual-brand skill (CI manual is authority).
from pathlib import Path
import re

CSS = Path("assets/css/main.css")
t = CSS.read_text(encoding="utf8")

TOKENS = """:root {
  /* ===== Manual 1.10 — the seven named colours, and no others ===== */
  --ci-brown:        #BA4A00;  /* Down to Earth Brown · 1525C · THE accent */
  --ci-brown-deep:   #8A3200;  /* Honest Brown        · 7526C · dark ground */
  --ci-brown-red:    #A33012;  /* Compassion Brown    · 174C  · second accent */
  --ci-yellow:       #F4D03F;  /* Hopeful Yellow      · 129C  · accent ON DARK */
  --ci-yellow-calm:  #F5B041;  /* Calm Yellow         · 143C  · display-size accent */
  --ci-yellow-mellow:#EB984E;  /* Mellow Yellow       · 157C  · decorative numerals */
  --ci-grey:         #58595B;  /* Progressive Grey    · 425C  · muted text */

  /* ===== Interface depth the print manual does not cover — derived ===== */
  --pmp-hero:      #7A2C00;  /* hero ground: Honest Brown one step lighter */
  --pmp-ivory:     #F8F6F3;  /* page ground, warm off-white */
  --pmp-paper:     #FFFFFF;  /* card / panel surface */
  --pmp-line:      #E5DDD5;  /* warm hairline */
  --pmp-ink:       #2F2B28;  /* body text, warm near-black */
  --pmp-ink-muted: #58595B;  /* Progressive Grey */
  --pmp-on-yellow: #231F20;  /* the only text colour the manual sets on yellow */

  /* ===== Legacy aliases onto the manual colours ===== */
  --pmp-brown: var(--ci-brown);
  --pmp-brown-deep: var(--ci-brown-deep);
  --pmp-brown-red: var(--ci-brown-red);
  --pmp-grey: var(--ci-grey);
  --pmp-yellow: var(--ci-yellow);
  --pmp-yellow-calm: var(--ci-yellow-calm);
  --pmp-yellow-mellow: var(--ci-yellow-mellow);
  --pmp-brand: var(--ci-brown);
  --pmp-brand-deep: var(--ci-brown-deep);
  --pmp-grey-structural: var(--ci-grey);
  --pmp-ink-deep: var(--pmp-ink);
  --pmp-sage: var(--ci-grey);

  /* ===== Manual 1.11 — Avenir, Light/Medium/Black = 300/500/900. No serif. ===== */
  --font-ui:      "Avenir Next", "Avenir", "Nunito Sans", "Noto Sans SC", "Segoe UI", sans-serif;
  --font-display: "Avenir Next", "Avenir", "Nunito Sans", "Noto Sans SC", "Segoe UI", sans-serif;
  --font-zh:      "Noto Sans SC", "Avenir Next", "Avenir", sans-serif;
  --font-brush:   "Noto Sans SC", sans-serif;

  --shadow-soft: 0 7px 22px rgba(47, 58, 52, 0.055);
  --shadow-lift: 0 14px 34px rgba(47, 58, 52, 0.11);
  --radius-panel: 4px;
  --radius-pill: 999px;

  --container: 1180px;
  --section-y: clamp(64px, 10vw, 128px);
}"""

t = re.sub(r":root \{.*?\n\}", TOKENS, t, count=1, flags=re.S)

FIXES = [
    # Accent on dark must be Hopeful Yellow — Calm is 4.40:1 on Honest Brown, under AA at eyebrow sizes.
    (".section--brand .eyebrow, .hero .eyebrow { color: var(--pmp-yellow-calm); }",
     ".section--brand .eyebrow, .hero .eyebrow { color: var(--ci-yellow); }"),
    (".section--brand .eyebrow::before, .hero .eyebrow::before,\n.section--brand .eyebrow::after, .hero .eyebrow::after { background: var(--pmp-yellow-calm); }",
     ".section--brand .eyebrow::before, .hero .eyebrow::before,\n.section--brand .eyebrow::after, .hero .eyebrow::after { background: var(--ci-yellow); }"),
    # Hero ground: derived #7A2C00, not the full-strength accent.
    (".hero {\n  position: relative; overflow: hidden;\n  background: var(--pmp-brown);",
     ".hero {\n  position: relative; overflow: hidden;\n  background: var(--pmp-hero);"),
    # Table header per the skill.
    ("background: #ede7dd; text-transform: uppercase; font-size: 11px;",
     "background: var(--pmp-ivory); text-transform: uppercase; font-size: 10px;"),
]
missing = []
for old, new in FIXES:
    if old in t:
        t = t.replace(old, new)
    else:
        missing.append(old.split("{")[0].strip()[:60])

# Manual repeats "font colour is always 90% black/white" 36 times: lift every
# on-dark text opacity to .9 (borders/decoration keep their low alphas).
t = re.sub(r"rgba\(255,\s*255,\s*255,\s*0?\.(6[0-9]|7[0-9]|8[0-9])\)", "rgba(255,255,255,.9)", t)
t = re.sub(r"rgba\(255,\s*255,\s*255,\s*0\.(6[0-9]|7[0-9]|8[0-9])\)", "rgba(255,255,255,.9)", t)

CSS.write_text(t, encoding="utf8", newline="\n")
print("tokens rewritten")
print("targeted fixes applied:", len(FIXES) - len(missing), "/", len(FIXES))
for m in missing:
    print("   NOT FOUND:", m)

body = CSS.read_text(encoding="utf8")
print("\nchecks:")
print("  ci- tokens defined :", len(re.findall(r"--ci-[a-z-]+:", body)))
print("  Avenir Next first  :", '--font-ui:      "Avenir Next"' in body)
print("  hero ground        :", "var(--pmp-hero)" in body)
print("  on-dark <90% left  :", len(re.findall(r"rgba\(255,\s?255,\s?255,\s?\.?0?\.[5-8]\d?\)", body)))
small = [s for s in re.findall(r"font-size:\s*(\d+(?:\.\d+)?)px", body) if float(s) < 10]
print("  font-size <10px    :", small if small else "none")

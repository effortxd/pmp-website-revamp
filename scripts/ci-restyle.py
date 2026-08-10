# One-off: bring main.css onto the official CI palette and structural rules.
from pathlib import Path

CSS = Path(r"C:\Users\Jesmon\PMP - Revamp\assets\css\main.css")
t = CSS.read_text(encoding="utf8")

subs = [
    # Stamp seal is reserved by the CI (§4.1) — not permitted on a website.
    ("/* seal chop — 万富山庄 in a bronze-ink stamp */",
     "/* Stamp seal is RESERVED by the CI (4.1) for official documents, wayfinders\n"
     "   and signage. A website is not on that list, so .seal is not used. */"),

    # Section-break bands: full-bleed Down to Earth Brown with tone-on-tone pattern.
    (".section--forest { background: linear-gradient(168deg, var(--pmp-forest), var(--pmp-forest-deep)); color: rgba(255, 255, 255, 0.92); }",
     ".section--forest { background: var(--pmp-brown); color: rgba(255, 255, 255, 0.95); }\n"
     "/* CI: the lotus line pattern is always tone-on-tone over its own ground */\n"
     ".section--forest::after { content: \"\"; position: absolute; inset: 0; pointer-events: none;\n"
     "  background-image: radial-gradient(circle at 82% 22%, rgba(255,255,255,.10) 0 1.5px, transparent 1.6px),\n"
     "    radial-gradient(circle at 18% 78%, rgba(255,255,255,.07) 0 1.5px, transparent 1.6px);\n"
     "  background-size: 30px 30px, 42px 42px; }"),

    # Footer takes Progressive Grey so the page is not wall-to-wall orange.
    (".site-footer { background: var(--pmp-forest-deep);", ".site-footer { background: var(--pmp-grey);"),

    # Floating WhatsApp pill on Honest Brown.
    ("background: var(--pmp-forest-deep); color: #fff; font-size: 13.5px; font-weight: 700;",
     "background: var(--pmp-brown-deep); color: #fff; font-size: 13.5px; font-weight: 700;"),
    (".float-wa:hover { color: #fff; background: var(--pmp-forest);",
     ".float-wa:hover { color: #fff; background: var(--pmp-brown);"),

    # Hero fallback (photo-less heroes) -> brand brown, matching CI section dividers.
    ("background: linear-gradient(160deg, var(--pmp-forest) 10%, var(--pmp-forest-deep) 90%);",
     "background: var(--pmp-brown);"),

    # Media placeholders were dark green; use a warm neutral instead.
    ("background: linear-gradient(140deg, #31493f, #1d332b)", "background: #efe9e3"),

    # Topbar sits on Honest Brown so it is distinct from the brown section bands.
    (".topbar { background: var(--pmp-bronze);", ".topbar { background: var(--pmp-brown-deep);"),
]

missing = []
for old, new in subs:
    if old in t:
        t = t.replace(old, new)
    else:
        missing.append(old[:70])

CSS.write_text(t, encoding="utf8", newline="\n")

print("applied:", len(subs) - len(missing), "/", len(subs))
for m in missing:
    print("  NOT FOUND:", m)

checks = {
    "green gradient": ("31493f", "1d332b"),
    "forest var refs": ("var(--pmp-forest",),
    "italic": ("font-style: italic",),
    "Cormorant": ("Cormorant",),
}
print()
for label, needles in checks.items():
    n = sum(t.count(x) for x in needles)
    print(f"{label}: {n}")

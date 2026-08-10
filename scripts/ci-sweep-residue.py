# Final CI sweep: replace every remaining off-palette hex in markup and theme PHP.
from pathlib import Path

ROOT = Path(r"C:\Users\Jesmon\PMP - Revamp")
targets = (
    sorted(ROOT.glob("*.html"))
    + sorted((ROOT / "zh").glob("*.html"))
    + [ROOT / "templates" / "_page-shell.html"]
    + sorted((ROOT / "wordpress" / "pmp-theme").glob("*.php"))
    + sorted((ROOT / "wordpress" / "pmp-theme" / "page-templates").glob("*.php"))
)

# off-CI value -> CI value
MAP = {
    "#172b25": "#8a3200",   # green theme-colour / skip-link -> Honest Brown
    "#263f36": "#58595b",   # green structural -> Progressive Grey
    "#f7c463": "#f5b041",   # invented gold -> Calm Yellow (PANTONE 143C)
    "#cfa06b": "#f5b041",
    "#e8c79a": "#f5b041",
    "#a87942": "#ba4a00",
    "#835b2f": "#8a3200",
    "#1d332b": "#efe9e3",
    "#31493f": "#efe9e3",
    "#f6f1e8": "#ffffff",
    "#faf6ea": "#ffffff",
}

changed = 0
hits = {k: 0 for k in MAP}
for f in targets:
    if not f.exists():
        continue
    s = f.read_text(encoding="utf8")
    o = s
    for bad, good in MAP.items():
        for variant in (bad, bad.upper()):
            if variant in s:
                hits[bad] += s.count(variant)
                s = s.replace(variant, good)
    if s != o:
        f.write_text(s, encoding="utf8", newline="\n")
        changed += 1

print(f"files changed: {changed}")
for k, v in hits.items():
    if v:
        print(f"  {k} -> {MAP[k]} : {v}")

# verify nothing off-palette survives
left = 0
for f in targets:
    if not f.exists():
        continue
    s = f.read_text(encoding="utf8").lower()
    for bad in MAP:
        left += s.count(bad)
print("\noff-CI hex remaining in markup/theme:", left)

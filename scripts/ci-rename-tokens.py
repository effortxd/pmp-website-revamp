# The palette is now the CI's, so the legacy "forest"/"bronze" names are
# misleading. Rename them to what they actually are.
from pathlib import Path

ROOT = Path(r"C:\Users\Jesmon\PMP - Revamp")
targets = (
    sorted(ROOT.glob("*.html"))
    + sorted((ROOT / "zh").glob("*.html"))
    + [ROOT / "templates" / "_page-shell.html"]
    + [ROOT / "assets" / "css" / "main.css", ROOT / "assets" / "js" / "main.js"]
    + sorted((ROOT / "wordpress" / "pmp-theme").rglob("*.php"))
    + [ROOT / "wordpress" / "pmp-theme" / "assets" / "css" / "main.css"]
)

# order matters: longest first so prefixes don't collide
RENAMES = [
    ("--pmp-forest-deep", "--pmp-ink-deep"),
    ("--pmp-forest", "--pmp-grey-structural"),
    ("--pmp-bronze-dark", "--pmp-brand-deep"),
    ("--pmp-bronze", "--pmp-brand"),
    ("section--forest", "section--brand"),
]

changed = 0
counts = {a: 0 for a, _ in RENAMES}
for f in targets:
    if not f.exists():
        continue
    s = f.read_text(encoding="utf8")
    o = s
    for old, new in RENAMES:
        if old in s:
            counts[old] += s.count(old)
            s = s.replace(old, new)
    if s != o:
        f.write_text(s, encoding="utf8", newline="\n")
        changed += 1

print(f"files changed: {changed}")
for k, v in counts.items():
    print(f"  {k} -> {dict(RENAMES)[k]} : {v}")

left = 0
for f in targets:
    if f.exists():
        left += f.read_text(encoding="utf8").lower().count("forest")
print("\n'forest' occurrences remaining:", left)

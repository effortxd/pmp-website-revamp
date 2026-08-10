# Bring every page onto the CI: remove the reserved stamp seal, load Avenir's
# web fallback instead of Cormorant, and use the brand Wave mark as the menu icon.
import re
from pathlib import Path

ROOT = Path(r"C:\Users\Jesmon\PMP - Revamp")
files = sorted(ROOT.glob("*.html")) + sorted((ROOT / "zh").glob("*.html")) + [ROOT / "templates" / "_page-shell.html"]

OLD_FONTS = re.compile(
    r'<link href="https://fonts\.googleapis\.com/css2\?family=Cormorant[^"]*" rel="stylesheet">'
)
NEW_FONTS = (
    '<link href="https://fonts.googleapis.com/css2?'
    'family=Nunito+Sans:ital,wght@0,300;0,400;0,600;0,700;0,900&'
    'family=Noto+Sans+SC:wght@300;400;500;700&display=swap" rel="stylesheet">'
)

# CI 3.4.1: the three stacked wavy lines lifted from the logo mark are the menu icon.
OLD_BURGER = re.compile(
    r'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
    r'stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>'
)
WAVE = (
    '<svg class="wave-icon" width="40" height="26" viewBox="0 0 40 26" fill="none" '
    'stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">'
    '<path d="M2 6c5-3.2 9-3.2 14 0s9 3.2 14 0"/>'
    '<path d="M2 14c5-3.2 9-3.2 14 0s9 3.2 14 0"/>'
    '<path d="M2 22c5-3.2 9-3.2 14 0s9 3.2 14 0"/></svg>'
)

# The seal block the CI reserves for official documents / wayfinders / signage.
SEAL_BLOCK = re.compile(
    r'\s*<div style="display:flex;justify-content:center;margin-bottom:26px" class="reveal">'
    r'<span class="seal[^"]*" aria-hidden="true">.*?</span></div>',
    re.S,
)

stats = {"fonts": 0, "wave": 0, "seal": 0, "ver": 0}
for f in files:
    if not f.exists():
        continue
    s = f.read_text(encoding="utf8")
    o = s

    s, n = OLD_FONTS.subn(NEW_FONTS, s)
    stats["fonts"] += n
    s, n = OLD_BURGER.subn(WAVE, s)
    stats["wave"] += n
    s, n = SEAL_BLOCK.subn("", s)
    stats["seal"] += n

    if "v=13" in s:
        s = s.replace("v=13", "v=14")
        stats["ver"] += 1

    if s != o:
        f.write_text(s, encoding="utf8", newline="\n")

print("font links swapped :", stats["fonts"])
print("wave menu icons    :", stats["wave"])
print("seals removed      :", stats["seal"])
print("files cache-busted :", stats["ver"])

# residue check
res = {"Cormorant": 0, "Ma+Shan": 0, 'class="seal': 0, "M4 7h16": 0}
for f in files:
    if not f.exists():
        continue
    s = f.read_text(encoding="utf8")
    for k in res:
        res[k] += s.count(k)
print("\nresidue:", res)

# Remaining CI gaps: no cream/grain surface, no re-typed wordmark,
# logo minimum size, no invented shadow on the logo container.
from pathlib import Path
import re

ROOT = Path(r"C:\Users\Jesmon\PMP - Revamp")
CSS = ROOT / "assets" / "css" / "main.css"
t = CSS.read_text(encoding="utf8")

# 1. CI: the surface is #FFFFFF. No cream, no beige, no paper texture.
t = t.replace("--pmp-ivory: #faf7f3;        /* faintest warm tint for alternating bands */",
              "--pmp-ivory: #ffffff;        /* CI: surface is pure white — no cream, no beige */")
t = re.sub(
    r"/\* paper grain — the whole site sits on textured stock \*/\s*body::before \{.*?\}\n",
    "/* CI: no paper texture — warmth comes from photography, not from a tinted ground. */\n",
    t, flags=re.S)

# alternating bands need a hair of separation now that both are white
t = t.replace(".section--paper { background: var(--pmp-paper); border-top: 1px solid var(--pmp-line); border-bottom: 1px solid var(--pmp-line); }",
              ".section--paper { background: #fbf9f8; border-top: 1px solid var(--pmp-line); border-bottom: 1px solid var(--pmp-line); }")

# 2. Logo container: CI shows a plain white box. No invented drop shadow.
t = t.replace("box-shadow: 2px 3px 8px rgba(0,0,0,.12);", "box-shadow: none;")
t = t.replace("box-shadow: 2px 2px 5px 2px rgba(0, 0, 0, 0.1);", "box-shadow: 2px 2px 5px 2px rgba(0, 0, 0, 0.10);")

# 3. Logo minimum size is 68px wide for digital (CI 1.1.2). 50px was below the floor.
t = t.replace(".brand-plaque { width: 50px; height: 78px; top: 0; left: 16px; padding: 5px; box-shadow: none; }",
              ".brand-plaque { width: 70px; height: 104px; top: 0; left: 16px; padding: 6px; box-shadow: none; }")
t = t.replace("html.scrolled .brand-plaque { width: 96px; height: 40px; }",
              "html.scrolled .brand-plaque { width: 104px; height: 42px; }")
t = t.replace("@media (max-width: 800px) { .site-header__inner { padding-left: 82px;",
              "@media (max-width: 800px) { .site-header__inner { padding-left: 100px;")

CSS.write_text(t, encoding="utf8", newline="\n")
print("css: surface/grain/shadow/min-size done")

# 4. The footer re-typed the wordmark in live type — CI 1.12 DON'T #1.
#    Replace with the official artwork only.
pages = (sorted(ROOT.glob("*.html")) + sorted((ROOT / "zh").glob("*.html"))
         + [ROOT / "templates" / "_page-shell.html"])
BRAND_RE = re.compile(
    r'<a class="brand" href="[^"]*"[^>]*>\s*'
    r'<img class="brand__emblem"[^>]*>\s*'
    r'<span class="brand__name">.*?</span>\s*</a>', re.S)

n = 0
for f in pages:
    if not f.exists():
        continue
    s = f.read_text(encoding="utf8")
    prefix = "../" if f.parent.name == "zh" else ""
    repl = (f'<a class="footer-mark" href="index.html" aria-label="Perpetual Memorial Park 万富山庄">'
            f'<img src="{prefix}assets/img/perpetual-en.svg" alt="Perpetual Memorial Park" width="190" height="62"></a>')
    s2, k = BRAND_RE.subn(repl, s)
    if k:
        # the old .footer-logo block is now redundant
        s2 = re.sub(r'\s*<div class="footer-logo"><img[^>]*></div>', "", s2)
        f.write_text(s2, encoding="utf8", newline="\n")
        n += k
print("footer wordmarks replaced with official artwork:", n)

# style the new footer mark
t = CSS.read_text(encoding="utf8")
if ".footer-mark" not in t:
    t = t.replace(".footer-brand .brand__name { color: #fff; }",
                  ".footer-mark { display: inline-block; background: #fff; padding: 14px 18px; border-radius: 3px; }\n"
                  ".footer-mark img { width: 190px; height: auto; }\n"
                  ".footer-brand .brand__name { color: #fff; }")
    CSS.write_text(t, encoding="utf8", newline="\n")
    print("footer-mark styled")

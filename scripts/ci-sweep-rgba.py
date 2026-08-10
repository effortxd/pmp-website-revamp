# Replace remaining rgba() colours that still carry the old green cast.
from pathlib import Path

CSS = Path(r"C:\Users\Jesmon\PMP - Revamp\assets\css\main.css")
t = CSS.read_text(encoding="utf8")

subs = [
    # Hero scrim: CI shows an unscrimmed photograph, but white text needs contrast.
    # Use Honest Brown at a lighter weight so the tint is warm and on-palette.
    ("linear-gradient(100deg, rgba(23, 43, 37, .92) 22%, rgba(23, 43, 37, .55) 60%, rgba(23, 43, 37, .35))",
     "linear-gradient(100deg, rgba(138, 50, 0, .86) 20%, rgba(138, 50, 0, .48) 58%, rgba(65, 64, 66, .30))"),

    # Shadows: neutral warm-grey instead of green-black.
    ("rgba(47, 58, 52, 0.055)", "rgba(65, 64, 66, 0.07)"),
    ("rgba(47, 58, 52, 0.11)", "rgba(65, 64, 66, 0.13)"),
    ("rgba(47, 58, 52, 0.16)", "rgba(65, 64, 66, 0.16)"),
    ("rgba(47,58,52,.12)", "rgba(65,64,66,.12)"),
    ("rgba(23, 43, 37, 0.35)", "rgba(65, 64, 66, 0.32)"),

    # Watermark stroke was sage green.
    ("rgba(120, 145, 132, .18)", "rgba(88, 89, 91, .16)"),
]

missing = []
for old, new in subs:
    if old in t:
        t = t.replace(old, new)
    else:
        missing.append(old[:60])

# Cream-on-dark text (246,241,232) is fine on brown/grey, but align it to pure
# white tints so it matches the CI's own on-brown text colour (#FFFFFF).
t = t.replace("rgba(246, 241, 232,", "rgba(255, 255, 255,").replace("rgba(246,241,232,", "rgba(255,255,255,")

CSS.write_text(t, encoding="utf8", newline="\n")
print("applied:", len(subs) - len(missing), "/", len(subs))
for m in missing:
    print("  NOT FOUND:", m)

for needle in ("rgba(23, 43, 37", "rgba(47, 58, 52", "rgba(120, 145, 132", "rgba(246"):
    print(f"{needle}: {t.count(needle)}")

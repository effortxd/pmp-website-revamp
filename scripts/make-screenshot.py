# Builds the theme screenshot WordPress shows in Appearance > Themes.
# 1200x900, brand palette, real hero photograph behind a forest scrim.
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont, ImageFilter
import urllib.request
import io

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "wordpress" / "pmp-theme" / "screenshot.png"
W, H = 1200, 900

FOREST_DEEP = (23, 43, 37)
ORANGE = (186, 74, 0)
AMBER = (245, 176, 65)
CREAM = (250, 246, 234)

HERO = "https://cms.perpetual.com.my/assets/images/heng-ding-lou/1k_PMP-Garden-Visual-1.jpg"


def load_font(names, size):
    for n in names:
        for path in (f"C:/Windows/Fonts/{n}", n):
            try:
                return ImageFont.truetype(path, size)
            except OSError:
                continue
    return ImageFont.load_default()


serif = load_font(["georgiab.ttf", "georgia.ttf", "times.ttf"], 76)
serif_it = load_font(["georgiaz.ttf", "georgiai.ttf", "timesi.ttf"], 76)
ui_bold = load_font(["segoeuib.ttf", "arialbd.ttf"], 18)
ui = load_font(["segoeui.ttf", "arial.ttf"], 22)
cjk = load_font(["msyh.ttc", "simsun.ttc", "msjh.ttc"], 26)

canvas = Image.new("RGB", (W, H), FOREST_DEEP)

# hero photograph, darkened toward the left so the wordmark stays legible
try:
    with urllib.request.urlopen(HERO, timeout=25) as r:
        photo = Image.open(io.BytesIO(r.read())).convert("RGB")
    ratio = max(W / photo.width, H / photo.height)
    photo = photo.resize((int(photo.width * ratio), int(photo.height * ratio)), Image.LANCZOS)
    left = (photo.width - W) // 2
    top = (photo.height - H) // 2
    canvas.paste(photo.crop((left, top, left + W, top + H)), (0, 0))
except Exception:
    pass

scrim = Image.new("RGBA", (W, H), (0, 0, 0, 0))
sd = ImageDraw.Draw(scrim)
for x in range(W):
    a = int(238 - (x / W) * 130)
    sd.line([(x, 0), (x, H)], fill=FOREST_DEEP + (max(a, 62),))
canvas = Image.alpha_composite(canvas.convert("RGBA"), scrim).convert("RGB")

d = ImageDraw.Draw(canvas)

# top utility bar in brand orange
d.rectangle([0, 0, W, 46], fill=ORANGE)
d.text((56, 14), "1300 88 8889", font=ui_bold, fill=(255, 255, 255))
d.text((222, 14), "info@perpetual.com.my", font=ui_bold, fill=(255, 255, 255, 230))
cjk_sm = load_font(["msyh.ttc", "simsun.ttc", "msjh.ttc"], 19)
d.text((W - 142, 13), "EN", font=ui_bold, fill=(255, 255, 255))
d.text((W - 104, 12), "\u4e2d\u6587", font=cjk_sm, fill=(255, 255, 255))

# hanging white plaque carrying the official logo
px, py, pw, ph = 56, 46, 108, 150
d.rectangle([px, py, px + pw, py + ph], fill=(255, 255, 255))
try:
    ico = Image.open(ROOT / "assets" / "img" / "favicon.ico").convert("RGBA")
    target = pw - 26
    ico = ico.resize((target, max(1, round(ico.height * target / ico.width))), Image.LANCZOS)
    canvas.paste(ico, (px + (pw - ico.width) // 2, py + (ph - ico.height) // 2), ico)
except Exception:
    d.ellipse([px + 30, py + 58, px + 78, py + 100], fill=ORANGE)


# eyebrow, headline, subline
d.text((56, 300), "KULAI  ·  ULU CHOH  ·  IPOH  —  SINCE 1994", font=ui_bold, fill=AMBER)
d.text((56, 348), "Where memory", font=serif, fill=(255, 255, 255))
d.text((56, 436), "is ", font=serif, fill=(255, 255, 255))
w_is = d.textlength("is ", font=serif)
d.text((56 + w_is, 436), "kept beautifully", font=serif_it, fill=AMBER)
d.text((58, 546), "\u8ba9\u6bcf\u4e00\u4efd\u4f20\u627f\uff0c\u88ab\u6c38\u4e45\u94ed\u8bb0", font=cjk, fill=(246, 241, 232))

d.text((56, 616), "Three garden parks tended in perpetuity —", font=ui, fill=(230, 226, 214))
d.text((56, 650), "Kulai, Ulu Choh and Ipoh.", font=ui, fill=(230, 226, 214))

# primary call to action
bx, by, bw, bh = 56, 716, 300, 56
d.rounded_rectangle([bx, by, bx + bw, by + bh], radius=28, fill=ORANGE)
d.text((bx + 44, by + 17), "Chat with a care consultant", font=ui_bold, fill=(255, 255, 255))

# hairline + wordmark footer strip
d.line([(56, 836), (W - 56, 836)], fill=(255, 255, 255, 60), width=1)
d.text((56, 852), "PERPETUAL MEMORIAL PARK  \u00b7", font=ui_bold, fill=CREAM)
fw = d.textlength("PERPETUAL MEMORIAL PARK  \u00b7 ", font=ui_bold)
d.text((56 + fw + 6, 849), "\u4e07\u5bcc\u5c71\u5e84", font=load_font(["msyh.ttc", "simsun.ttc"], 21), fill=CREAM)

canvas.save(OUT, "PNG", optimize=True)
print(f"{OUT} written — {OUT.stat().st_size:,} bytes, {W}x{H}")

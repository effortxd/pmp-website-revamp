# Generates products.html from research/products.json.
# All 151 products render as static HTML (SEO + no-JS complete);
# the filter bar only shows/hides cards client-side.
# Usage: python scripts/build-products.py
import json
import html
import re
import urllib.parse
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
products = json.loads((ROOT / "research" / "products.json").read_text(encoding="utf-8"))

PARKS = [("kulai", "Kulai 古来"), ("ulu-choh", "Ulu Choh 乌鲁槽"), ("ipoh", "Ipoh 怡保")]
PARK_META = {
    "kulai": "Flagship park · Est. 1994 · Freehold",
    "ulu-choh": "Est. 2015 · Columbarium park · Pontian",
    "ipoh": "Est. 2014 · Kinta Valley · Perak",
}
CAT_LABEL = {"urn-compartment": "Urn compartment", "landed-plot": "Landed plot", "ancestral-tablet": "Ancestral tablet"}
NUM = {"kulai": "壹", "ulu-choh": "贰", "ipoh": "叁"}


# A published price is always a STARTING price, so every figure must carry the
# "From" qualifier — the source CMS emits it unconditionally. A zero amount is
# how the CMS stores "no price for this tier"; it must never print as RM 0.00.
PRICE_ROWS = (("Immediate use", "price_immediate"),
              ("Pre-planning", "price_preplan"),
              ("Instalment", "price_instalment"))
ZERO_PRICE = re.compile(r"^(?:From\s+)?RM\s*0+(?:[.,]0+)?$", re.IGNORECASE)
FROM_PREFIX = re.compile(r"^(?:From\s+)+", re.IGNORECASE)


def fmt_price(raw):
    """Return display text for one price field.

    None  -> field is null/empty, the tier is not published, omit the row.
    "N/A" -> field holds a zero amount, i.e. no price exists for this tier.
    else  -> the figure carrying exactly one "From " qualifier.
    """
    value = (raw or "").strip()
    if not value:
        return None
    if ZERO_PRICE.match(value):
        return "N/A"
    return "From " + FROM_PREFIX.sub("", value)


def price_block(p):
    rows = []
    for label, key in PRICE_ROWS:
        value = fmt_price(p.get(key))
        if value is None:
            continue
        rows.append(f'<div class="pr"><span>{label}</span><b>{html.escape(value)}</b></div>')
    if not rows:
        rows.append('<div class="pr"><span>Pricing</span><b>Ask a consultant</b></div>')
    return "\n            ".join(rows)


def card(p):
    name = html.escape(p["name"])
    zh = f' <span class="zh">{html.escape(p["name_zh"])}</span>' if p.get("name_zh") else ""
    status = f'<span class="pill" style="margin-left:8px">{html.escape(p["status"])}</span>' if p.get("status") else ""
    typ = (p.get("type") or "other").lower()
    cat = p.get("category") or "other"
    wa_text = urllib.parse.quote(f"Hello! I would like to learn more about {p['name']} at Perpetual Memorial Park.")
    return f'''      <article class="panel card prod" data-park="{p["park"]}" data-cat="{cat}" data-type="{typ}">
        <p class="prod__meta">{CAT_LABEL.get(cat, "Product")} · {html.escape((p.get("type") or "").capitalize())}{status}</p>
        <h3 class="prod__name">{name}{zh}</h3>
        <div class="prod__prices">
            {price_block(p)}
        </div>
        <a class="card__link" href="https://wa.me/60182868889?text={wa_text}" target="_blank" rel="noopener">Ask about this</a>
      </article>'''


sections = []
for park_id, park_name in PARKS:
    items = [p for p in products if p["park"] == park_id]
    cards = "\n".join(card(p) for p in items)
    sections.append(f'''  <section class="section{' section--paper' if park_id == 'ulu-choh' else ''}" id="{park_id}">
    <div class="container">
      <div class="chapter reveal"><b>{NUM[park_id]}</b><span>{park_name.split(" ")[-1]}</span></div>
      <div class="section-head reveal">
        <span class="eyebrow">{PARK_META[park_id]}</span>
        <h2>{park_name} <span style="font-size:.55em;color:var(--pmp-ink-muted);font-family:var(--font-ui);font-weight:600">({len(items)} choices)</span></h2>
      </div>
      <div class="grid grid--3 prod-grid">
{cards}
      </div>
    </div>
  </section>''')

shell = (ROOT / "index.html").read_text(encoding="utf-8")

# header/topbar/footer from the canonical page, with products nav marked current
m_head = re.search(r"(?s)^(.*?)<main id=\"main\">", shell)
m_foot = re.search(r"(?s)</main>(.*)$", shell)
head = m_head.group(1)
foot = m_foot.group(1)
head = head.replace('<a href="products.html">All Products &amp; Pricing</a>',
                    '<a href="products.html" aria-current="page">All Products &amp; Pricing</a>')
head = head.replace('<a href="zh/index.html" lang="zh">中文</a>', '<a href="zh/products.html" lang="zh">中文</a>')

# The shell is index.html, so every page-identifying tag it carries is index's
# and must be retargeted to products.html — otherwise each rebuild silently
# republishes this page under the homepage's title, canonical and hreflang set.
BASE = "https://effortxd.github.io/pmp-website-revamp"
PAGE_TITLE = "All Products &amp; Pricing 万富产品 | Perpetual Memorial Park 万富山庄"
PAGE_DESC = ("Every resting place at Perpetual Memorial Park with transparent published pricing — "
             f"{len(products)} landed burial plots, urn compartments and ancestral tablets "
             "across Kulai, Ulu Choh and Ipoh.")

head = re.sub(r"(?s)<title>.*?</title>", f"<title>{PAGE_TITLE}</title>", head)
head = re.sub(r'<meta name="description" content="[^"]*">',
              f'<meta name="description" content="{PAGE_DESC}">', head)
head = re.sub(r'<meta property="og:title" content="[^"]*">',
              f'<meta property="og:title" content="{PAGE_TITLE}">', head)
head = re.sub(r'<meta property="og:description" content="[^"]*">',
              f'<meta property="og:description" content="{PAGE_DESC}">', head)
head = re.sub(r'<meta property="og:url" content="[^"]*">',
              f'<meta property="og:url" content="{BASE}/products.html">', head)
head = re.sub(r'<link rel="canonical" href="[^"]*">',
              f'<link rel="canonical" href="{BASE}/products.html">', head)
head = re.sub(r'<link rel="alternate" hreflang="en" href="[^"]*">',
              f'<link rel="alternate" hreflang="en" href="{BASE}/products.html">', head)
head = re.sub(r'<link rel="alternate" hreflang="zh-Hans" href="[^"]*">',
              f'<link rel="alternate" hreflang="zh-Hans" href="{BASE}/zh/products.html">', head)
head = re.sub(r'<link rel="alternate" hreflang="x-default" href="[^"]*">',
              f'<link rel="alternate" hreflang="x-default" href="{BASE}/products.html">', head)

# Homepage-only markup that must not be duplicated onto this page.
head = re.sub(r'(?s)<script type="application/ld\+json">.*?</script>\n', "", head)
head = re.sub(r'(?s)<div class="splash" id="splash".*?\n</div>\n\n', "", head)
head = head.replace("</head>", '''<style>
  .prod-grid { align-items: stretch; }
  .prod__meta { font-size: 11px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--pmp-ink-muted); margin: 0 0 8px; }
  .prod__name { font-size: 19px; margin-bottom: 14px; }
  .prod__name .zh { font-family: var(--font-zh); font-size: .85em; color: var(--pmp-bronze-dark); }
  .prod__prices { display: grid; gap: 7px; margin-bottom: 4px; }
  .pr { display: flex; justify-content: space-between; gap: 12px; font-size: 13.5px; color: var(--pmp-ink-muted); border-top: 1px dashed var(--pmp-line); padding-top: 7px; }
  .pr b { font-family: var(--font-display); font-size: 15.5px; font-weight: 600; color: var(--pmp-forest-deep); white-space: nowrap; }
  .filters { display: flex; flex-wrap: wrap; gap: 10px 26px; align-items: center; }
  .filters fieldset { border: 0; padding: 0; margin: 0; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
  .filters legend { float: left; font-size: 11px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--pmp-ink-muted); margin-right: 10px; padding: 9px 0; }
  .fbtn { font: inherit; font-size: 13px; font-weight: 600; color: var(--pmp-ink); background: var(--pmp-paper); border: 1px solid var(--pmp-line); border-radius: 999px; padding: 8px 16px; min-height: 44px; cursor: pointer; }
  .fbtn:hover { border-color: var(--pmp-bronze); color: var(--pmp-bronze-dark); }
  .fbtn[aria-pressed="true"] { background: var(--pmp-forest); border-color: var(--pmp-forest); color: #fff; }
  .fcount { font-size: 13.5px; color: var(--pmp-ink-muted); margin-left: auto; }
  .prod[hidden] { display: none; }
</style>
</head>''')

filters = '''  <section class="section section--paper" style="padding:26px 0" id="filterbar">
    <div class="container filters">
      <fieldset data-filter="park">
        <legend>Park</legend>
        <button class="fbtn" type="button" data-value="" aria-pressed="true">All</button>
        <button class="fbtn" type="button" data-value="kulai" aria-pressed="false">Kulai</button>
        <button class="fbtn" type="button" data-value="ulu-choh" aria-pressed="false">Ulu Choh</button>
        <button class="fbtn" type="button" data-value="ipoh" aria-pressed="false">Ipoh</button>
      </fieldset>
      <fieldset data-filter="cat">
        <legend>Type</legend>
        <button class="fbtn" type="button" data-value="" aria-pressed="true">All</button>
        <button class="fbtn" type="button" data-value="urn-compartment" aria-pressed="false">Urn compartments</button>
        <button class="fbtn" type="button" data-value="landed-plot" aria-pressed="false">Landed plots</button>
        <button class="fbtn" type="button" data-value="ancestral-tablet" aria-pressed="false">Ancestral tablets</button>
      </fieldset>
      <fieldset data-filter="type">
        <legend>For</legend>
        <button class="fbtn" type="button" data-value="" aria-pressed="true">All</button>
        <button class="fbtn" type="button" data-value="single" aria-pressed="false">Single</button>
        <button class="fbtn" type="button" data-value="double" aria-pressed="false">Double</button>
        <button class="fbtn" type="button" data-value="family" aria-pressed="false">Family</button>
      </fieldset>
      <span class="fcount" aria-live="polite"><b id="fcount-n">''' + str(len(products)) + '''</b> resting places shown</span>
    </div>
  </section>'''

hero = '''  <section class="hero hero--page">
    <span class="vmark vmark--dark" aria-hidden="true">万富产品</span>
    <div class="container">
      <div class="hero__inner">
        <nav class="crumbs reveal" aria-label="Breadcrumb">
          <a href="index.html">Home</a>
          <span aria-hidden="true">›</span>
          <span>All Products &amp; Pricing</span>
        </nav>
        <span class="eyebrow reveal" data-delay="60">Plan Ahead · 万富产品</span>
        <h1 class="reveal" data-delay="120">Every resting place,<br><em>honestly priced</em></h1>
        <p class="hero__sub reveal" data-delay="180">All ''' + str(len(products)) + ''' published choices across our three parks — with the price shown, the way it should be. Pre-planning prices are lower, and instalment plans run up to five years at 0% interest.</p>
      </div>
    </div>
  </section>'''

note = '''  <section class="section" style="padding:34px 0 0">
    <div class="container">
      <p class="muted" style="max-width:70ch;font-size:14px">Prices are as published by Perpetual Memorial Park and shown as "from" figures — final pricing depends on zone, level and position. Please confirm current pricing and availability with a care consultant. 价格如有更改，恕不另行通知。</p>
    </div>
  </section>'''

script = '''<script>
(function () {
  var state = { park: "", cat: "", type: "" };
  var cards = [].slice.call(document.querySelectorAll(".prod"));
  var sections = { kulai: document.getElementById("kulai"), "ulu-choh": document.getElementById("ulu-choh"), ipoh: document.getElementById("ipoh") };
  function apply() {
    var n = 0;
    cards.forEach(function (c) {
      var ok = (!state.park || c.dataset.park === state.park) &&
               (!state.cat || c.dataset.cat === state.cat) &&
               (!state.type || c.dataset.type === state.type);
      c.hidden = !ok; if (ok) n++;
    });
    Object.keys(sections).forEach(function (k) {
      var sec = sections[k]; if (!sec) return;
      var any = cards.some(function (c) { return c.dataset.park === k && !c.hidden; });
      sec.style.display = any ? "" : "none";
    });
    var el = document.getElementById("fcount-n"); if (el) el.textContent = n;
  }
  document.querySelectorAll(".filters fieldset").forEach(function (fs) {
    var key = fs.dataset.filter;
    fs.addEventListener("click", function (e) {
      var btn = e.target.closest(".fbtn"); if (!btn) return;
      state[key] = btn.dataset.value;
      fs.querySelectorAll(".fbtn").forEach(function (b) { b.setAttribute("aria-pressed", b === btn ? "true" : "false"); });
      apply();
    });
  });
})();
</script>'''

page = (head + '<main id="main">\n\n' + hero + "\n\n" + filters + "\n\n" + note + "\n\n"
        + "\n\n".join(sections) + "\n\n</main>" + foot)
page = page.replace("</body>", script + "\n</body>")

(ROOT / "products.html").write_text(page, encoding="utf-8", newline="\n")
print(f"products.html written: {len(products)} products, {len(page)} bytes")

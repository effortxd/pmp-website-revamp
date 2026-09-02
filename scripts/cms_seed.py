#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Read the editorial records out of the prototype pages.

The prototype carries its parks, FAQs and promotions as frozen HTML. Once the
site runs on WordPress those three belong in custom post types, so this module
reads them back out of the markup and hands build-wxr.py plain dictionaries to
export. It also reports which sections it took, so the same sections can be cut
from the page body the import writes — otherwise every one of them would appear
twice, once from the page and once from the post type.

Both languages are read from the same structures: zh/ mirrors the English files
element for element, so one set of patterns serves both and the pairing is by
position.
"""

import html
import io
import os
import re

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ZH_DIR = os.path.join(ROOT, 'zh')

PARK_SLUGS = ['kulai', 'ulu-choh', 'ipoh']

# The four groups the FAQ accordion is divided into, keyed by the id prefix the
# prototype gives each question. pmp_render_faq_accordion() rebuilds the group
# headings itself, so only the slug travels with the question.
FAQ_GROUPS = {
    'faq-gs': 'getting-started',
    'faq-vs': 'visiting',
    'faq-pp': 'pricing',
    'faq-sc': 'services',
}

SVG_RE = re.compile(r'<svg\b.*?</svg>', re.IGNORECASE | re.DOTALL)
TAG_RE = re.compile(r'<[^>]+>')
WS_RE = re.compile(r'\s+')


def read(path):
    with io.open(path, encoding='utf-8') as handle:
        return handle.read()


def text_of(markup):
    """Collapse a markup fragment to its plain text.

    Entities are resolved here: these strings become post meta, which the
    theme escapes again on output, so leaving them encoded would print the
    ampersand of "Lot 24139 & 14547" as literal "&amp;".
    """
    return html.unescape(
        WS_RE.sub(' ', TAG_RE.sub('', SVG_RE.sub('', markup)))
    ).strip()


def inner_html(markup):
    """Strip the decorative SVGs but keep the inline markup."""
    return WS_RE.sub(' ', SVG_RE.sub('', markup)).strip()


def section_bounds(markup, start):
    """Return (start, end) of the <section> that begins at `start`.

    Sections do not nest in the prototype, so the first closing tag wins.
    """
    end = markup.index('</section>', start) + len('</section>')
    return start, end


# --------------------------------------------------------------------------
# Parks
# --------------------------------------------------------------------------

def extract_parks(markup):
    """Read the three park sections of locations.html."""
    records = []
    spans = []

    for slug in PARK_SLUGS:
        match = re.search(r'<section class="[^"]*" id="%s">' % re.escape(slug),
                          markup)
        if match is None:
            raise ValueError('park section missing: %s' % slug)

        start, end = section_bounds(markup, match.start())
        spans.append((start, end))
        block = markup[start:end]

        eyebrow = re.search(r'<span class="eyebrow">(.*?)</span>', block,
                            re.DOTALL)
        heading = re.search(r'<h2>(.*?)</h2>', block, re.DOTALL)
        summary = re.search(r'</h2>\s*<p>(.*?)</p>', block, re.DOTALL)
        video = re.search(r'<iframe src="[^"]*embed/([A-Za-z0-9_-]{11})"',
                          block)
        image = re.search(r'<img src="([^"]+)"', block)
        maps = re.search(r'href="(https://maps[^"]+)"', block)
        waze = re.search(r'href="(https://waze[^"]+)"', block)
        meta_lines = re.findall(r'<span>([^<]+)</span>\s*</li>', block)
        bullets = re.findall(r'<li>\s*<svg.*?</svg>\s*<span>(.*?)</span>\s*</li>',
                             block, re.DOTALL)
        wa_label = re.search(r'btn--primary"[^>]*>\s*<svg.*?</svg>\s*(.*?)\s*</a>',
                             block, re.DOTALL)

        if heading is None:
            raise ValueError('park heading missing: %s' % slug)

        # The eyebrow reads "<descriptor> · Est. <year> · <acreage>[ · <tenure>]".
        parts = [p.strip() for p in text_of(eyebrow.group(1)).split('·')] \
            if eyebrow else []
        note, est_year, acreage, tenure = '', '', '', ''

        for part in parts:
            year = re.search(r'(1[89]\d{2}|20\d{2})', part)
            if year and ('Est' in part or '年' in part or '创立' in part):
                est_year = year.group(1)
            elif re.search(r'acre|英亩|亩', part, re.IGNORECASE):
                acreage = part
            elif re.search(r'freehold|永久地契', part, re.IGNORECASE):
                tenure = part
            elif not note:
                note = part

        title = text_of(heading.group(1))
        # The Chinese name travels in its own field, not inside the title.
        name_zh = ''
        zh_tail = re.search(r'([一-鿿][一-鿿\s]*)$', title)
        if zh_tail and not re.match(r'^[一-鿿]', title):
            name_zh = zh_tail.group(1).strip()
            title = title[:zh_tail.start()].strip()

        records.append({
            'slug': slug,
            'title': title,
            'name_zh': name_zh,
            'excerpt': text_of(summary.group(1)) if summary else '',
            'content': ''.join('<li>%s</li>' % inner_html(b) for b in bullets),
            'list_wrapper': True,
            'image': image.group(1) if image and not video else '',
            'meta': [
                ('_pmp_note', note),
                ('_pmp_est_year', est_year),
                ('_pmp_acreage', acreage),
                ('_pmp_tenure', tenure),
                ('_pmp_address', text_of(meta_lines[0]) if meta_lines else ''),
                ('_pmp_hours', text_of(meta_lines[1])
                 if len(meta_lines) > 1 else ''),
                ('_pmp_maps_url', maps.group(1) if maps else ''),
                ('_pmp_waze_url', waze.group(1) if waze else ''),
                ('_pmp_video', video.group(1) if video else ''),
                ('_pmp_short_name', _short_name(wa_label, title)),
            ],
        })

    return records, spans


SHORT_NAME_RES = [
    re.compile(r'Plan an? (.+?) visit'),
    # The Chinese button reads 预约参观古来山庄 — "book a visit to the Kulai
    # park" — so the short name sits between the verb and 山庄.
    re.compile('\u9884\u7ea6\u53c2\u89c2(.+?)\u5c71\u5e84'),
]


def _short_name(wa_label, title):
    """The park's short name, as the prototype's WhatsApp button words it."""
    if wa_label is None:
        return ''

    label = text_of(wa_label.group(1))

    for pattern in SHORT_NAME_RES:
        match = pattern.search(label)

        if match:
            return match.group(1)

    return ''


# --------------------------------------------------------------------------
# FAQs
# --------------------------------------------------------------------------

def extract_faqs(markup):
    """Read every accordion item of faq.html, in page order."""
    records = []
    spans = []
    order = 0

    # Each of the four group sections goes away wholesale: the renderer
    # rebuilds the headings from its own group table.
    for prefix in FAQ_GROUPS:
        anchor = markup.find('aria-controls="%s-1"' % prefix)
        if anchor == -1:
            continue
        start = markup.rindex('<section', 0, anchor)
        spans.append(section_bounds(markup, start))

    pattern = re.compile(
        r'<button class="accordion__q"[^>]*aria-controls="([a-z-]+)-(\d+)"[^>]*>'
        r'(.*?)</button>\s*'
        r'<div class="accordion__a" id="[^"]*">(.*?)</div>\s*</div>',
        re.DOTALL,
    )

    for match in pattern.finditer(markup):
        prefix, number, question, answer = match.groups()

        if prefix not in FAQ_GROUPS:
            raise ValueError('unknown FAQ group prefix: %s' % prefix)

        order += 1
        records.append({
            'slug': '%s-%s' % (prefix, number),
            'title': text_of(question),
            'excerpt': '',
            'content': inner_html(answer),
            'list_wrapper': False,
            'image': '',
            'order': order,
            'meta': [('_pmp_faq_group', FAQ_GROUPS[prefix])],
        })

    return records, spans


# --------------------------------------------------------------------------
# Promotions
# --------------------------------------------------------------------------

PARK_BY_PILL = {
    'kulai': 'kulai',
    'ulu choh': 'ulu-choh',
    'pontian': 'ulu-choh',
    'ipoh': 'ipoh',
    '古来': 'kulai',
    '乌鲁槽': 'ulu-choh',
    '笨珍': 'ulu-choh',
    '怡保': 'ipoh',
}


def extract_promotions(markup):
    """Read the promotion cards of promotions.html, in page order."""
    records = []
    spans = []
    order = 0

    pattern = re.compile(
        r'<article class="panel card card--photo promo-card reveal"[^>]*>(.*?)</article>',
        re.DOTALL,
    )

    for match in pattern.finditer(markup):
        block = match.group(1)
        order += 1

        image = re.search(r'<img src="([^"]+)"', block)
        pill = re.search(r'<span class="pill"[^>]*>(.*?)</span>', block,
                         re.DOTALL)
        heading = re.search(r'<h3>(.*?)</h3>', block, re.DOTALL)
        summary = re.search(r'</h3>\s*<p>(.*?)</p>', block, re.DOTALL)

        if heading is None:
            raise ValueError('promotion without a heading')

        pill_text = text_of(pill.group(1)) if pill else ''
        park = ''
        for needle, slug in PARK_BY_PILL.items():
            if needle in pill_text.lower():
                park = slug
                break

        title = text_of(heading.group(1))
        slug = _slugify(title, '')

        # Two parks run the same urn-compartment offer, so the park slug is
        # what tells the pair apart.
        if slug and park:
            slug = '%s-%s' % (slug, park)

        records.append({
            'slug': slug or 'promotion-%d' % order,
            'title': title,
            'excerpt': text_of(summary.group(1)) if summary else '',
            'content': '',
            'list_wrapper': False,
            'image': image.group(1) if image else '',
            'order': order,
            'meta': [('_pmp_park', park)],
        })

    # The whole grid section goes: the renderer rebuilds it from the records.
    first = markup.find('<article class="panel card card--photo promo-card')
    if first != -1:
        spans.append(section_bounds(markup, markup.rindex('<section', 0, first)))

    return records, spans


def _slugify(text, fallback):
    slug = re.sub(r'[^a-z0-9]+', '-', text.lower()).strip('-')

    return slug if slug else fallback


# --------------------------------------------------------------------------
# Page bodies
# --------------------------------------------------------------------------

EXTRACTORS = {
    'locations.html': extract_parks,
    'faq.html': extract_faqs,
    'promotions.html': extract_promotions,
}

POST_TYPES = {
    'locations.html': 'pmp_park',
    'faq.html': 'pmp_faq',
    'promotions.html': 'pmp_promotion',
}


def collect(language_dir, filename):
    """Return (records, spans) for one page file in one language."""
    extractor = EXTRACTORS.get(filename)

    if extractor is None:
        return [], []

    return extractor(read(os.path.join(language_dir, filename)))


def collect_from(markup, filename):
    """Return (records, spans) for an already-loaded page fragment.

    The spans are offsets into the string passed in, so the caller can cut
    them straight out of the same string.
    """
    extractor = EXTRACTORS.get(filename)

    if extractor is None:
        return [], []

    return extractor(markup)


def cut_spans(markup, spans):
    """Remove the given (start, end) spans from the markup.

    Called with offsets taken from the same string the caller passes in.
    """
    for start, end in sorted(spans, reverse=True):
        markup = markup[:start] + markup[end:]

    return markup

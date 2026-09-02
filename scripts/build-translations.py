#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Build the theme's Chinese translation from the prototype's own pages.

Every string the theme renders in English was written for the prototype first,
and zh/ already carries the approved Chinese for it. So nothing here is
translated: the two versions of a page are walked side by side, and where they
line up the Chinese text node opposite an English one is taken as its
translation.

Anything that does not line up is left untranslated and listed at the end, for
the client to supply. Guessing at Chinese wording on a memorial park's website
would be worse than leaving the English in place.

Writes wordpress/pmp-theme/languages/zh_CN.po and the .mo beside it.
"""

import glob
import html
import io
import os
import re
import struct
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ZH_DIR = os.path.join(ROOT, 'zh')
THEME = os.path.join(ROOT, 'wordpress', 'pmp-theme')
LANG_DIR = os.path.join(THEME, 'languages')

TEXT_DOMAIN = 'pmp'
LOCALE = 'zh_CN'

# Strings the theme builds with a placeholder. The prototype can only show the
# finished sentence, so the placeholder is put back by hand — the wording is
# still the client's own, quoted from the page named beside it.
DERIVED = {
    # zh/locations.html eyebrow: "1994年创立"
    'Est. %s': '%s\u5e74\u521b\u7acb',
    # zh/locations.html iframe title: "古来万富山庄空中航拍导览"
    'Aerial tour of %s': '%s\u7a7a\u4e2d\u822a\u62cd\u5bfc\u89c8',
    # zh/locations.html primary button: "预约参观古来山庄"
    'Plan a %s visit': '\u9884\u7ea6\u53c2\u89c2%s\u5c71\u5e84',
}


# The theme files whose strings reach the front end.
SOURCE_FILES = [
    'inc/render.php',
    'front-page.php',
    'header.php',
    'footer.php',
    'page.php',
    'index.php',
    '404.php',
    'single-pmp_product.php',
]

GETTEXT_RE = re.compile(
    r"(?:__|esc_html__|esc_attr__|esc_html_e|esc_attr_e|_e)"
    r"\(\s*'((?:[^'\\]|\\.)*)'\s*,\s*'" + TEXT_DOMAIN + r"'\s*\)"
)

# Attributes that hold visible words, paired the same way text nodes are.
ATTR_RE = re.compile(
    r'(?:alt|aria-label|title|placeholder)\s*=\s*"([^"]*)"', re.IGNORECASE)

# Everything between tags, with script and style contents dropped.
DROP_RE = re.compile(r'<(script|style|svg)\b.*?</\1\s*>', re.IGNORECASE | re.DOTALL)
COMMENT_RE = re.compile(r'<!--.*?-->', re.DOTALL)
BODY_RE = re.compile(r'<body[^>]*>(.*)</body>', re.IGNORECASE | re.DOTALL)
WS_RE = re.compile(r'\s+')


def theme_strings():
    """Every translatable string in the theme's front-end code."""
    found = []
    seen = set()

    for name in SOURCE_FILES + sorted(
        os.path.relpath(p, THEME).replace(os.sep, '/')
        for p in glob.glob(os.path.join(THEME, 'page-templates', '*.php'))
    ):
        path = os.path.join(THEME, name)

        if not os.path.isfile(path):
            continue

        with io.open(path, encoding='utf-8') as handle:
            for raw in GETTEXT_RE.findall(handle.read()):
                value = raw.replace("\\'", "'").replace('\\\\', '\\')

                if value and value not in seen:
                    seen.add(value)
                    found.append((value, name))

    return found


def text_nodes(markup):
    """The visible words of a page, in document order.

    Text nodes and the handful of attributes that carry copy — an alt text or
    an aria-label is as much approved wording as a paragraph is.
    """
    body = BODY_RE.search(markup)
    inner = body.group(1) if body else markup
    inner = DROP_RE.sub(' ', COMMENT_RE.sub(' ', inner))

    nodes = []
    for piece in re.split(r'(<[^>]+>)', inner):
        if piece.startswith('<'):
            for value in ATTR_RE.findall(piece):
                text = WS_RE.sub(' ', html.unescape(value)).strip()

                if text:
                    nodes.append(text)
            continue

        text = WS_RE.sub(' ', html.unescape(piece)).strip()

        if text:
            nodes.append(text)

    return nodes


def build_pairs():
    """Map English text to Chinese, from every page whose nodes line up.

    The same English sometimes carries slightly different Chinese in different
    places — both are the client's own approved wording, so the one used most
    often wins and a genuine tie is left alone.
    """
    counts = {}
    identical = set()
    aligned, skipped = [], []

    for path in sorted(glob.glob(os.path.join(ROOT, '*.html'))):
        name = os.path.basename(path)
        zh_path = os.path.join(ZH_DIR, name)

        if not os.path.isfile(zh_path):
            continue

        with io.open(path, encoding='utf-8') as handle:
            en_nodes = text_nodes(handle.read())
        with io.open(zh_path, encoding='utf-8') as handle:
            zh_nodes = text_nodes(handle.read())

        if len(en_nodes) != len(zh_nodes):
            skipped.append((name, len(en_nodes), len(zh_nodes)))
            continue

        aligned.append(name)

        for english, chinese in zip(en_nodes, zh_nodes):
            if english == chinese:
                identical.add(english)
                continue

            counts.setdefault(english, {})
            counts[english][chinese] = counts[english].get(chinese, 0) + 1

    pairs = {}
    ties = set()

    for english, options in counts.items():
        ranked = sorted(options.items(), key=lambda item: (-item[1], item[0]))

        if len(ranked) > 1 and ranked[0][1] == ranked[1][1]:
            ties.add(english)
            continue

        pairs[english] = ranked[0][0]

    return pairs, aligned, skipped, ties, identical


def po_escape(value):
    return (value.replace('\\', '\\\\')
                 .replace('"', '\\"')
                 .replace('\n', '\\n'))


def write_po(path, entries, untranslated):
    lines = [
        '# Chinese (China) translation for the Perpetual Memorial Park theme.',
        '# Taken from the approved Chinese of the prototype pages in zh/.',
        '#',
        '# Rebuild with: python scripts/build-translations.py',
        'msgid ""',
        'msgstr ""',
        '"Project-Id-Version: PMP\\n"',
        '"Language: zh_CN\\n"',
        '"MIME-Version: 1.0\\n"',
        '"Content-Type: text/plain; charset=UTF-8\\n"',
        '"Content-Transfer-Encoding: 8bit\\n"',
        '"Plural-Forms: nplurals=1; plural=0;\\n"',
        '',
    ]

    for english, chinese, source in entries:
        lines.append('#: %s' % source)
        lines.append('msgid "%s"' % po_escape(english))
        lines.append('msgstr "%s"' % po_escape(chinese))
        lines.append('')

    if untranslated:
        lines.append('# Strings the prototype has no paired Chinese for. Fill')
        lines.append('# these in and rebuild the .mo to finish the Chinese side.')
        lines.append('')

        for english, source in untranslated:
            lines.append('#: %s' % source)
            lines.append('#, fuzzy')
            lines.append('msgid "%s"' % po_escape(english))
            lines.append('msgstr ""')
            lines.append('')

    with io.open(path, 'w', encoding='utf-8', newline='\n') as handle:
        handle.write('\n'.join(lines))


def write_mo(path, entries):
    """Write a binary .mo holding the translated entries."""
    catalogue = {'': 'Content-Type: text/plain; charset=UTF-8\n'}

    for english, chinese, _ in entries:
        catalogue[english] = chinese

    keys = sorted(catalogue)
    ids = b''
    strs = b''
    offsets = []

    for key in keys:
        encoded_id = key.encode('utf-8')
        encoded_str = catalogue[key].encode('utf-8')
        offsets.append((len(ids), len(encoded_id), len(strs), len(encoded_str)))
        ids += encoded_id + b'\x00'
        strs += encoded_str + b'\x00'

    count = len(keys)
    key_start = 7 * 4 + 16 * count
    value_start = key_start + len(ids)
    key_table = b''
    value_table = b''

    for id_offset, id_length, str_offset, str_length in offsets:
        key_table += struct.pack('<II', id_length, id_offset + key_start)
        value_table += struct.pack('<II', str_length, str_offset + value_start)

    output = struct.pack('<Iiiiiii', 0x950412de, 0, count, 7 * 4,
                         7 * 4 + count * 8, 0, 0)
    output += key_table + value_table + ids + strs

    with open(path, 'wb') as handle:
        handle.write(output)


def main():
    pairs, aligned, skipped, conflicts, identical = build_pairs()
    strings = theme_strings()

    entries = []
    untranslated = []

    same = 0

    for english, source in strings:
        chinese = pairs.get(english)

        if chinese is None:
            # Try the entity-decoded form: the theme writes &amp; where the
            # prototype's text node holds a bare ampersand.
            chinese = pairs.get(html.unescape(english))

        if chinese is None:
            chinese = DERIVED.get(english)

        if chinese:
            entries.append((english, chinese, source))
        elif english in identical:
            # Reads the same in both languages — Google Maps, Waze, EN. An
            # empty translation would be a regression, so gettext keeps the
            # English and nothing needs writing.
            same += 1
        else:
            untranslated.append((english, source))

    if not os.path.isdir(LANG_DIR):
        os.makedirs(LANG_DIR)

    write_po(os.path.join(LANG_DIR, '%s.po' % LOCALE), entries, untranslated)
    write_mo(os.path.join(LANG_DIR, '%s.mo' % LOCALE), entries)

    print('pages aligned      : %d' % len(aligned))
    for name, en_count, zh_count in skipped:
        print('  not aligned      : %-22s en=%d zh=%d' % (name, en_count, zh_count))
    print('paired text nodes  : %d' % len(pairs))
    print('unresolved ties    : %d (left untranslated)' % len(conflicts))
    print('theme strings      : %d' % len(strings))
    print('  translated       : %d' % len(entries))
    print('  same in both     : %d' % same)
    print('  still English    : %d' % len(untranslated))

    if untranslated:
        print()
        print('Needs the client\'s Chinese copy:')
        for english, source in untranslated:
            print('  %-28s %s' % (source, english[:64]))

    return 0


if __name__ == '__main__':
    sys.exit(main())

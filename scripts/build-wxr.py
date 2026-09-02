#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Build a WordPress eXtended RSS (WXR 1.2) file from the static prototype.

Reads the 14 English pages in the project root and the 14 Chinese pages in
``zh/`` and writes ``wordpress/pmp-content.xml``, ready for Tools -> Import ->
WordPress on a site running the pmp theme and Polylang.

What lands in the file:

* one ``page`` item per prototype page (28 in total). ``post_content`` is the
  inner HTML of ``<main id="main">`` with the leading hero ``<section>``
  stripped, because ``page.php`` and the page templates render the hero from
  the post title themselves;
* the Polylang ``language`` terms (``en``, ``zh``), the matching
  ``term_language`` terms, and one ``post_translations`` term per page pairing
  the English post with its Chinese counterpart;
* a ``nav_menu`` term named "Primary" with the menu items that mirror the
  static header, including the Plan Ahead dropdown.

Run from anywhere:

    python scripts/build-wxr.py
"""

import datetime
import hashlib
import html
import io
import os
import re
import sys
import xml.etree.ElementTree as ET

# --------------------------------------------------------------------------
# Configuration
# --------------------------------------------------------------------------

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

import cms_seed  # noqa: E402  (path is set immediately above)

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ZH_DIR = os.path.join(ROOT, 'zh')
THEME_DIR = os.path.join(ROOT, 'wordpress', 'pmp-theme')
OUTPUT = os.path.join(ROOT, 'wordpress', 'pmp-content.xml')

# Only seeds the <link> and <guid> values in the export; the importer rewrites
# permalinks against the destination site.
SITE_URL = 'https://www.perpetual.com.my'
SITE_TITLE = 'Perpetual Memorial Park'
SITE_DESCRIPTION = 'Perpetual Memorial Park 万富山庄'

# The importer maps this login to a real user on the destination site during
# the "Assign Authors" step of the import.
AUTHOR_LOGIN = 'admin'

# Fixed so that re-running the script produces a byte-identical file and so
# that re-importing is idempotent: the WordPress importer skips an item whose
# post title and post date already exist.
BUILD_DATE = '2026-09-02 00:00:00'

# Prototype filename (without .html) -> page slug. index becomes home.
def slug_for(filename):
    """Page slug for a prototype filename."""
    base = os.path.splitext(filename)[0]
    return 'home' if base == 'index' else base


# Prototype filename -> theme page template. Templates render the hero and the
# listing body, so the imported post_content is a fallback for the prose only.
PAGE_TEMPLATES = {
    'products.html': 'page-templates/products.php',
    'locations.html': 'page-templates/parks.php',
    'faq.html': 'page-templates/faq.php',
    'promotions.html': 'page-templates/promotions.php',
    'news-events.html': 'page-templates/news-events.php',
}

# Polylang language definitions. slug/name/locale/flag follow Polylang's own
# predefined language list; en_GB is used because the site writes British
# English, and zh_CN because the Chinese pages are in Simplified Chinese.
# Change the locale and flag_code here if the site is configured differently.
LANGUAGES = [
    {
        'slug': 'en',
        'name': 'English',
        'locale': 'en_GB',
        'rtl': 0,
        'flag_code': 'gb',
        'dir': ROOT,
        'url_prefix': '',
    },
    {
        'slug': 'zh',
        'name': '中文',
        'locale': 'zh_CN',
        'rtl': 0,
        'flag_code': 'cn',
        'dir': ZH_DIR,
        # Assumes Polylang's default "directory name" URL mode, which serves the
        # secondary language under /zh/. Change this if the site is set to
        # subdomains or a separate domain.
        'url_prefix': '/zh',
    },
]

# Home page titles, taken from the breadcrumb "Home" link on the prototype
# pages of each language rather than from <title>, whose English and Chinese
# variants are both just the site name plus a tagline.
HOME_TITLES = {'en': 'Home', 'zh': '首页'}

# Fragments of the site name that are stripped out of <title> to leave the
# page name. Longest first so the compound forms match before the parts.
SITE_NAME_FRAGMENTS = [
    'Perpetual Memorial Park 万富山庄',
    '万富山庄 Perpetual Memorial Park',
    'Perpetual Memorial Park',
    '万富山庄',
]

# The static header order, with the Plan Ahead sub-items. Each entry is
# (label, prototype filename) and children hang off a custom-link parent.
PRIMARY_MENU = [
    ('About', 'about.html', []),
    (
        'Plan Ahead',
        None,
        [
            ('All Products & Pricing', 'products.html'),
            ('Landed Burial Plots', 'landed-plots.html'),
            ('Urn Compartments', 'urn-compartments.html'),
            ('HDL · Heng Ding Lou', 'heng-ding-lou.html'),
            ('Promotions', 'promotions.html'),
        ],
    ),
    ('Our Parks', 'locations.html', []),
    ('Traditions', 'traditions.html', []),
    ('News & Events', 'news-events.html', []),
    ('Perpetual Care', 'perpetual-care.html', []),
    ('FAQ', 'faq.html', []),
    ('Contact', 'contact.html', []),
]

# Id ranges. They only have to be unique inside the file; the importer maps
# every one of them onto a fresh id on the destination site.
FIRST_TERM_ID = 1001
FIRST_POST_ID = 2001
FIRST_MENU_ITEM_ID = 3001
FIRST_CMS_POST_ID = 4001


# --------------------------------------------------------------------------
# Helpers
# --------------------------------------------------------------------------

def php_serialize(value):
    """Serialize a value the way PHP's serialize() does.

    Supports the int, string, and associative-array shapes Polylang stores in
    a term description. String lengths are byte lengths, as PHP counts them.
    """
    if isinstance(value, bool):
        return 'b:%d;' % (1 if value else 0)
    if isinstance(value, int):
        return 'i:%d;' % value
    if isinstance(value, str):
        return 's:%d:"%s";' % (len(value.encode('utf-8')), value)
    if isinstance(value, dict):
        parts = ['a:%d:{' % len(value)]
        for key, item in value.items():
            parts.append(php_serialize(key))
            parts.append(php_serialize(item))
        parts.append('}')
        return ''.join(parts)
    if isinstance(value, (list, tuple)):
        return php_serialize({index: item for index, item in enumerate(value)})
    raise TypeError('cannot serialize %r' % type(value))


def cdata(text):
    """Wrap text in a CDATA section, splitting any literal ]]> inside it."""
    return '<![CDATA[%s]]>' % str(text).replace(']]>', ']]]]><![CDATA[>')


def rfc2822(stamp):
    """Format 'YYYY-MM-DD HH:MM:SS' as the RFC 2822 date WXR uses in pubDate."""
    parsed = datetime.datetime.strptime(stamp, '%Y-%m-%d %H:%M:%S')
    days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
    months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
              'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
    return '%s, %02d %s %04d %02d:%02d:%02d +0000' % (
        days[parsed.weekday()], parsed.day, months[parsed.month - 1],
        parsed.year, parsed.hour, parsed.minute, parsed.second,
    )


def translation_group_slug(page_slug):
    """Stable Polylang translation-group term slug for a page.

    Polylang names these terms 'pll_' plus a 13-character uniqid(). A hash of
    the page slug is used instead of a random value so that rebuilding the file
    produces the same terms and a re-import updates rather than duplicates.
    """
    return 'pll_' + hashlib.md5(page_slug.encode('utf-8')).hexdigest()[:13]


def read_page(path):
    """Return the raw text of a prototype page."""
    with io.open(path, 'r', encoding='utf-8') as handle:
        return handle.read()


def extract_main(markup, path):
    """Return the inner HTML of <main id="main">."""
    start = markup.find('<main id="main">')
    if start == -1:
        raise ValueError('no <main id="main"> in %s' % path)
    start += len('<main id="main">')
    end = markup.rfind('</main>')
    if end == -1 or end < start:
        raise ValueError('no closing </main> in %s' % path)
    return markup[start:end]


SECTION_OPEN_RE = re.compile(r'<section\b', re.IGNORECASE)
SECTION_CLOSE_RE = re.compile(r'</section\s*>', re.IGNORECASE)
CLASS_RE = re.compile(r'class\s*=\s*"([^"]*)"', re.IGNORECASE)


def strip_hero(inner, path):
    """Remove the leading hero <section> and the comment that introduces it.

    Every prototype page opens <main> with a hero section (hero--page, or
    hero--photo on the home page). The theme renders that hero from the post
    title, so it must not be duplicated inside post_content.
    """
    opener = SECTION_OPEN_RE.search(inner)
    if not opener:
        raise ValueError('no <section> inside <main> in %s' % path)

    tag_end = inner.find('>', opener.start())
    if tag_end == -1:
        raise ValueError('unterminated <section> tag in %s' % path)

    attributes = inner[opener.start():tag_end]
    classes = CLASS_RE.search(attributes)
    if not classes or 'hero' not in classes.group(1).split():
        raise ValueError('first <section> in %s is not the hero' % path)

    # Walk forward matching nested <section> tags to find the hero's close tag.
    depth = 1
    cursor = tag_end + 1
    while depth:
        next_open = SECTION_OPEN_RE.search(inner, cursor)
        next_close = SECTION_CLOSE_RE.search(inner, cursor)
        if not next_close:
            raise ValueError('unbalanced <section> tags in %s' % path)
        if next_open and next_open.start() < next_close.start():
            depth += 1
            cursor = next_open.end()
        else:
            depth -= 1
            cursor = next_close.end()

    before = inner[:opener.start()]
    # Drop the "<!-- ==== PAGE HERO ==== -->" banner comment that precedes it.
    trimmed = before.rstrip()
    if trimmed.endswith('-->'):
        comment_start = trimmed.rfind('<!--')
        if comment_start != -1:
            before = trimmed[:comment_start]

    return (before + inner[cursor:]).strip()


def clean_title(raw_title, filename, language_slug):
    """Page title from <title>, with the site-name suffix removed."""
    if filename == 'index.html':
        return HOME_TITLES[language_slug]

    title = html.unescape(raw_title).strip()

    segments = []
    for segment in re.split(r'\s+[—|]\s+', title):
        for fragment in SITE_NAME_FRAGMENTS:
            segment = segment.replace(' · ' + fragment, '')
            segment = segment.replace(fragment + ' · ', '')
        segment = segment.strip()
        if not segment or segment in SITE_NAME_FRAGMENTS:
            continue
        segments.append(segment)

    if not segments:
        raise ValueError('title of %s is only the site name: %r' % (filename, title))

    return segments[0]


TITLE_RE = re.compile(r'<title>(.*?)</title>', re.IGNORECASE | re.DOTALL)


def extract_title(markup, path):
    """Return the raw text of the document <title>."""
    match = TITLE_RE.search(markup)
    if not match:
        raise ValueError('no <title> in %s' % path)
    return match.group(1)


def build_link_map(filenames):
    """Prototype filename -> site path, per language."""
    links = {}
    for language in LANGUAGES:
        prefix = language['url_prefix']
        table = {}
        for filename in filenames:
            page_slug = slug_for(filename)
            if page_slug == 'home':
                table[filename] = (prefix + '/') if prefix else '/'
            else:
                table[filename] = '%s/%s/' % (prefix, page_slug)
        links[language['slug']] = table
    return links


HREF_RE = re.compile(r'(href=")([A-Za-z0-9._-]+\.html)((?:#[^"]*)?)(")')


def rewrite_links(markup, table, path):
    """Point the prototype's sibling .html links at WordPress permalinks."""
    def replace(match):
        target = match.group(2)
        if target not in table:
            raise ValueError('link to unknown page %r in %s' % (target, path))
        return match.group(1) + table[target] + match.group(3) + match.group(4)

    return HREF_RE.sub(replace, markup)


# --------------------------------------------------------------------------
# Collection
# --------------------------------------------------------------------------

def collect_pages():
    """Read every prototype page and return the page records, per language."""
    english = sorted(
        name for name in os.listdir(ROOT)
        if name.endswith('.html') and os.path.isfile(os.path.join(ROOT, name))
    )
    chinese = sorted(
        name for name in os.listdir(ZH_DIR)
        if name.endswith('.html') and os.path.isfile(os.path.join(ZH_DIR, name))
    )

    missing = sorted(set(english) - set(chinese))
    if missing:
        raise ValueError('English pages without a Chinese counterpart: %s'
                         % ', '.join(missing))
    extra = sorted(set(chinese) - set(english))
    if extra:
        raise ValueError('Chinese pages without an English counterpart: %s'
                         % ', '.join(extra))

    links = build_link_map(english)
    pages = {language['slug']: {} for language in LANGUAGES}
    records = {language['slug']: {} for language in LANGUAGES}
    post_id = FIRST_POST_ID

    for language in LANGUAGES:
        for filename in english:
            path = os.path.join(language['dir'], filename)
            markup = read_page(path)
            content = strip_hero(extract_main(markup, path), path)

            # Parks, FAQs and promotions become post-type records, so the
            # sections holding them are cut from the page body the import
            # writes. Leaving them in would print each one twice: once from
            # the page, once from the post type that now owns it.
            found, spans = cms_seed.collect_from(content, filename)
            if found:
                records[language['slug']][filename] = found
                content = cms_seed.cut_spans(content, spans)

            content = rewrite_links(content, links[language['slug']], path)

            pages[language['slug']][filename] = {
                'id': post_id,
                'title': clean_title(extract_title(markup, path), filename,
                                     language['slug']),
                'slug': slug_for(filename),
                'content': content,
                'template': PAGE_TEMPLATES.get(filename, 'default'),
                'language': language['slug'],
                'link': SITE_URL + links[language['slug']][filename],
            }
            post_id += 1

    return english, pages, records


# --------------------------------------------------------------------------
# XML writing
# --------------------------------------------------------------------------

def write_term(out, term_id, taxonomy, slug, name, description=None):
    """Emit one <wp:term> element."""
    out.append('\t<wp:term>')
    out.append('\t\t<wp:term_id>%d</wp:term_id>' % term_id)
    out.append('\t\t<wp:term_taxonomy>%s</wp:term_taxonomy>' % cdata(taxonomy))
    out.append('\t\t<wp:term_slug>%s</wp:term_slug>' % cdata(slug))
    out.append('\t\t<wp:term_parent><![CDATA[]]></wp:term_parent>')
    out.append('\t\t<wp:term_name>%s</wp:term_name>' % cdata(name))
    if description is not None:
        out.append('\t\t<wp:term_description>%s</wp:term_description>'
                   % cdata(description))
    out.append('\t</wp:term>')


def write_item(out, item):
    """Emit one <item> element."""
    out.append('\t<item>')
    out.append('\t\t<title>%s</title>' % cdata(item['title']))
    out.append('\t\t<link>%s</link>' % item['link'])
    stamp = item.get('date', BUILD_DATE)
    out.append('\t\t<pubDate>%s</pubDate>' % rfc2822(stamp))
    out.append('\t\t<dc:creator>%s</dc:creator>' % cdata(AUTHOR_LOGIN))
    out.append('\t\t<guid isPermaLink="false">%s/?p=%d</guid>'
               % (SITE_URL, item['id']))
    out.append('\t\t<description></description>')
    out.append('\t\t<content:encoded>%s</content:encoded>'
               % cdata(item.get('content', '')))
    out.append('\t\t<excerpt:encoded>%s</excerpt:encoded>'
               % cdata(item.get('excerpt', '')))
    out.append('\t\t<wp:post_id>%d</wp:post_id>' % item['id'])
    out.append('\t\t<wp:post_date>%s</wp:post_date>' % cdata(stamp))
    out.append('\t\t<wp:post_date_gmt>%s</wp:post_date_gmt>' % cdata(stamp))
    out.append('\t\t<wp:post_modified>%s</wp:post_modified>' % cdata(stamp))
    out.append('\t\t<wp:post_modified_gmt>%s</wp:post_modified_gmt>'
               % cdata(stamp))
    out.append('\t\t<wp:comment_status><![CDATA[closed]]></wp:comment_status>')
    out.append('\t\t<wp:ping_status><![CDATA[closed]]></wp:ping_status>')
    out.append('\t\t<wp:post_name>%s</wp:post_name>' % cdata(item['slug']))
    out.append('\t\t<wp:status><![CDATA[publish]]></wp:status>')
    out.append('\t\t<wp:post_parent>%d</wp:post_parent>' % item.get('parent', 0))
    out.append('\t\t<wp:menu_order>%d</wp:menu_order>' % item.get('menu_order', 0))
    out.append('\t\t<wp:post_type>%s</wp:post_type>' % cdata(item['post_type']))
    out.append('\t\t<wp:post_password><![CDATA[]]></wp:post_password>')
    out.append('\t\t<wp:is_sticky>0</wp:is_sticky>')

    for domain, nicename, label in item.get('categories', []):
        out.append('\t\t<category domain="%s" nicename="%s">%s</category>'
                   % (domain, nicename, cdata(label)))

    for key, value in item.get('meta', []):
        out.append('\t\t<wp:postmeta>')
        out.append('\t\t\t<wp:meta_key>%s</wp:meta_key>' % cdata(key))
        out.append('\t\t\t<wp:meta_value>%s</wp:meta_value>' % cdata(value))
        out.append('\t\t</wp:postmeta>')

    out.append('\t</item>')


def cms_group_slug(post_type, record_slug):
    """Stable Polylang translation-group term slug for one post-type record."""
    return translation_group_slug('%s:%s' % (post_type, record_slug))


def record_stamp(offset):
    """A distinct timestamp for the nth post-type record.

    WordPress's importer skips an item whose title, date and content all match
    one already imported. Two parks run the same urn-compartment offer under
    the same words, so without a distinct minute the second one is dropped on
    the floor. Stepping a minute per record also gives the newest-first
    ordering of the promotion cards something real to sort on.
    """
    parsed = datetime.datetime.strptime(BUILD_DATE, '%Y-%m-%d %H:%M:%S')

    return (parsed + datetime.timedelta(minutes=offset)).strftime(
        '%Y-%m-%d %H:%M:%S')


def build_cms_records(records):
    """Pair the English and Chinese post-type records and assign post ids.

    zh/ mirrors the English pages element for element, so the two languages
    pair by position. The English record owns the slug: a Chinese title has no
    Latin characters to slugify, and both halves of a translation pair are
    easier to find in wp-admin when they share one.
    """
    paired = []
    post_id = FIRST_CMS_POST_ID
    english_slug = LANGUAGES[0]['slug']

    for filename in sorted(cms_seed.POST_TYPES):
        post_type = cms_seed.POST_TYPES[filename]
        by_language = {
            language['slug']: records[language['slug']].get(filename, [])
            for language in LANGUAGES
        }
        english = by_language[english_slug]

        for language in LANGUAGES:
            found = len(by_language[language['slug']])
            if found != len(english):
                raise ValueError(
                    '%s holds %d %s records in %s but %d in %s'
                    % (filename, found, post_type, language['slug'],
                       len(english), english_slug))

        for index, record in enumerate(english):
            group = cms_group_slug(post_type, record['slug'])
            entry = {
                'post_type': post_type,
                'slug': record['slug'],
                'group': group,
                'menu_order': record.get('order', index + 1),
                'ids': {},
                'records': {},
            }

            for language in LANGUAGES:
                entry['ids'][language['slug']] = post_id
                entry['records'][language['slug']] = \
                    by_language[language['slug']][index]
                post_id += 1

            entry['date'] = record_stamp(len(paired))

            paired.append(entry)

    return paired


def cms_content(record):
    """The post body for one record.

    A park's bullets are stored as a plain list, which is what an editor sees
    in the block editor and what pmp_render_checklist() turns back into the
    prototype's checklist.
    """
    content = record.get('content', '')

    if content and record.get('list_wrapper'):
        return '<ul>%s</ul>' % content

    return content


def cms_meta(record):
    """The post meta for one record, skipping the fields it leaves empty."""
    meta = [(key, value) for key, value in record['meta'] if value]

    if record.get('name_zh'):
        meta.append(('_pmp_name_zh', record['name_zh']))

    # The prototype's remote image. wp pmp import-media sideloads it and
    # wp pmp rewrite-media hangs it on the post as the featured image.
    if record.get('image'):
        meta.append(('_pmp_source_image', record['image']))

    return meta


def build_menu_items(pages, menu_slug, menu_name):
    """Build the nav_menu_item records for the Primary menu.

    Menu items point at the English pages by their in-file post id;
    the importer remaps those ids, and the parent links, as it goes.
    """
    english = pages['en']
    items = []
    item_id = FIRST_MENU_ITEM_ID
    order = 1

    for label, filename, children in PRIMARY_MENU:
        parent_item_id = item_id

        if filename is None:
            # Plan Ahead has no page of its own; the theme's nav walker turns a
            # top-level item that has children into the dropdown button, so the
            # URL is never rendered. A custom link points at itself, the way
            # WordPress stores custom menu links.
            meta = [
                ('_menu_item_type', 'custom'),
                ('_menu_item_menu_item_parent', '0'),
                ('_menu_item_object_id', str(parent_item_id)),
                ('_menu_item_object', 'custom'),
                ('_menu_item_target', ''),
                ('_menu_item_classes', php_serialize([''])),
                ('_menu_item_xfn', ''),
                ('_menu_item_url', '#'),
            ]
        else:
            meta = [
                ('_menu_item_type', 'post_type'),
                ('_menu_item_menu_item_parent', '0'),
                ('_menu_item_object_id', str(english[filename]['id'])),
                ('_menu_item_object', 'page'),
                ('_menu_item_target', ''),
                ('_menu_item_classes', php_serialize([''])),
                ('_menu_item_xfn', ''),
                ('_menu_item_url', ''),
            ]

        items.append({
            'id': parent_item_id,
            'title': label,
            'slug': str(parent_item_id),
            'link': '%s/?p=%d' % (SITE_URL, parent_item_id),
            'post_type': 'nav_menu_item',
            'menu_order': order,
            'categories': [('nav_menu', menu_slug, menu_name)],
            'meta': meta,
        })
        item_id += 1
        order += 1

        for child_label, child_filename in children:
            items.append({
                'id': item_id,
                'title': child_label,
                'slug': str(item_id),
                'link': '%s/?p=%d' % (SITE_URL, item_id),
                'post_type': 'nav_menu_item',
                'menu_order': order,
                'categories': [('nav_menu', menu_slug, menu_name)],
                'meta': [
                    ('_menu_item_type', 'post_type'),
                    ('_menu_item_menu_item_parent', str(parent_item_id)),
                    ('_menu_item_object_id', str(english[child_filename]['id'])),
                    ('_menu_item_object', 'page'),
                    ('_menu_item_target', ''),
                    ('_menu_item_classes', php_serialize([''])),
                    ('_menu_item_xfn', ''),
                    ('_menu_item_url', ''),
                ],
            })
            item_id += 1
            order += 1

    return items


def build_document(filenames, pages, cms_records):
    """Assemble the whole WXR document as a string."""
    menu_slug = 'primary'
    menu_name = 'Primary'

    out = []
    out.append('<?xml version="1.0" encoding="UTF-8" ?>')
    out.append('<!-- Perpetual Memorial Park content export, generated by '
               'scripts/build-wxr.py from the static prototype. -->')
    out.append('<!-- Import with Tools > Import > WordPress on a site running '
               'the pmp theme with Polylang activated. -->')
    out.append('<rss version="2.0"')
    out.append('\txmlns:excerpt="http://wordpress.org/export/1.2/excerpt/"')
    out.append('\txmlns:content="http://purl.org/rss/1.0/modules/content/"')
    out.append('\txmlns:wfw="http://wellformedweb.org/CommentAPI/"')
    out.append('\txmlns:dc="http://purl.org/dc/elements/1.1/"')
    out.append('\txmlns:wp="http://wordpress.org/export/1.2/"')
    out.append('>')
    out.append('')
    out.append('<channel>')
    out.append('\t<title>%s</title>' % cdata(SITE_TITLE))
    out.append('\t<link>%s</link>' % SITE_URL)
    out.append('\t<description>%s</description>' % cdata(SITE_DESCRIPTION))
    out.append('\t<pubDate>%s</pubDate>' % rfc2822(BUILD_DATE))
    out.append('\t<language>en-GB</language>')
    out.append('\t<wp:wxr_version>1.2</wp:wxr_version>')
    out.append('\t<wp:base_site_url>%s</wp:base_site_url>' % SITE_URL)
    out.append('\t<wp:base_blog_url>%s</wp:base_blog_url>' % SITE_URL)
    out.append('')
    out.append('\t<wp:author><wp:author_id>1</wp:author_id>'
               '<wp:author_login>%s</wp:author_login>'
               '<wp:author_email><![CDATA[]]></wp:author_email>'
               '<wp:author_display_name>%s</wp:author_display_name>'
               '<wp:author_first_name><![CDATA[]]></wp:author_first_name>'
               '<wp:author_last_name><![CDATA[]]></wp:author_last_name>'
               '</wp:author>' % (cdata(AUTHOR_LOGIN), cdata(AUTHOR_LOGIN)))
    out.append('')

    term_id = FIRST_TERM_ID

    # Polylang languages. The term description is the serialized array Polylang
    # reads the locale, text direction and flag from.
    out.append('\t<!-- Polylang languages. -->')
    for language in LANGUAGES:
        write_term(
            out, term_id, 'language', language['slug'], language['name'],
            php_serialize({
                'locale': language['locale'],
                'rtl': language['rtl'],
                'flag_code': language['flag_code'],
            }),
        )
        term_id += 1

    # Polylang creates a matching term_language term ("pll_" + slug) alongside
    # every language and uses it to language-tag taxonomy terms. Polylang's own
    # WXR export includes them, so they are emitted here too; without them a
    # language created purely by import is only half set up.
    out.append('')
    out.append('\t<!-- Polylang term languages, one per language. -->')
    for language in LANGUAGES:
        write_term(out, term_id, 'term_language',
                   'pll_' + language['slug'], language['name'])
        term_id += 1

    # One post_translations term per page. The description is the serialized
    # PHP array mapping each language slug to the post id of that language's
    # page. Polylang's importer integration (PLL_WP_Import::remap_translations)
    # rewrites these ids to the ids WordPress assigns during the import, so
    # Polylang must be active when the file is imported.
    out.append('')
    out.append('\t<!-- Polylang translation groups: one term per page, '
               'pairing the English post with the Chinese one. -->')
    group_terms = {}
    for filename in filenames:
        page_slug = slug_for(filename)
        group_slug = translation_group_slug(page_slug)
        group_terms[filename] = group_slug
        write_term(
            out, term_id, 'post_translations', group_slug, group_slug,
            php_serialize({
                language['slug']: pages[language['slug']][filename]['id']
                for language in LANGUAGES
            }),
        )
        term_id += 1

    out.append('')
    out.append('\t<!-- Polylang translation groups for the post-type records: '
               'parks, FAQs and promotions. -->')
    for entry in cms_records:
        write_term(
            out, term_id, 'post_translations', entry['group'], entry['group'],
            php_serialize(entry['ids']),
        )
        term_id += 1

    out.append('')
    out.append('\t<!-- Primary navigation menu. -->')
    write_term(out, term_id, 'nav_menu', menu_slug, menu_name)
    term_id += 1

    out.append('')
    out.append('\t<generator>%s</generator>' % SITE_URL)
    out.append('')

    language_names = {language['slug']: language['name']
                      for language in LANGUAGES}

    for language in LANGUAGES:
        for filename in filenames:
            page = pages[language['slug']][filename]
            meta = [('_wp_page_template', page['template'])]
            write_item(out, {
                'id': page['id'],
                'title': page['title'],
                'slug': page['slug'],
                'link': page['link'],
                'content': page['content'],
                'post_type': 'page',
                'menu_order': 0,
                'categories': [
                    ('language', language['slug'],
                     language_names[language['slug']]),
                    ('post_translations', group_terms[filename],
                     group_terms[filename]),
                ],
                'meta': meta,
            })

    for entry in cms_records:
        for language in LANGUAGES:
            record = entry['records'][language['slug']]
            post_id = entry['ids'][language['slug']]
            write_item(out, {
                'id': post_id,
                'title': record['title'],
                'slug': entry['slug'],
                'link': '%s/?p=%d' % (SITE_URL, post_id),
                'content': cms_content(record),
                'excerpt': record.get('excerpt', ''),
                'post_type': entry['post_type'],
                'menu_order': entry['menu_order'],
                'date': entry['date'],
                'categories': [
                    ('language', language['slug'],
                     language_names[language['slug']]),
                    ('post_translations', entry['group'], entry['group']),
                ],
                'meta': cms_meta(record),
            })

    for menu_item in build_menu_items(pages, menu_slug, menu_name):
        write_item(out, menu_item)

    out.append('</channel>')
    out.append('</rss>')
    out.append('')

    return '\n'.join(out)


# --------------------------------------------------------------------------
# Verification
# --------------------------------------------------------------------------

def verify(path):
    """Parse the written file and report what it contains."""
    namespaces = {
        'wp': 'http://wordpress.org/export/1.2/',
        'content': 'http://purl.org/rss/1.0/modules/content/',
    }

    tree = ET.parse(path)
    channel = tree.getroot().find('channel')

    counts = {}
    for item in channel.findall('item'):
        post_type = item.find('wp:post_type', namespaces).text
        counts[post_type] = counts.get(post_type, 0) + 1

    term_counts = {}
    for term in channel.findall('wp:term', namespaces):
        taxonomy = term.find('wp:term_taxonomy', namespaces).text
        term_counts[taxonomy] = term_counts.get(taxonomy, 0) + 1

    languages = {}
    for item in channel.findall('item'):
        if item.find('wp:post_type', namespaces).text != 'page':
            continue
        for category in item.findall('category'):
            if category.get('domain') == 'language':
                nicename = category.get('nicename')
                languages[nicename] = languages.get(nicename, 0) + 1

    return counts, term_counts, languages


def main():
    # The report below prints Chinese titles; the Windows console defaults to
    # a codepage that cannot encode them.
    if hasattr(sys.stdout, 'reconfigure'):
        sys.stdout.reconfigure(encoding='utf-8', errors='replace')

    filenames, pages, records = collect_pages()
    cms_records = build_cms_records(records)

    missing_templates = sorted({
        template for template in PAGE_TEMPLATES.values()
        if not os.path.isfile(os.path.join(THEME_DIR, template))
    })

    document = build_document(filenames, pages, cms_records)

    output_dir = os.path.dirname(OUTPUT)
    if not os.path.isdir(output_dir):
        os.makedirs(output_dir)
    with io.open(OUTPUT, 'w', encoding='utf-8', newline='\n') as handle:
        handle.write(document)

    counts, term_counts, languages = verify(OUTPUT)

    print('Wrote %s (%d bytes)' % (OUTPUT, os.path.getsize(OUTPUT)))
    print('Parsed with xml.etree: OK')
    print('')
    print('Items by post type:')
    for post_type in sorted(counts):
        print('  %-16s %d' % (post_type, counts[post_type]))
    print('')
    print('Terms by taxonomy:')
    for taxonomy in sorted(term_counts):
        print('  %-20s %d' % (taxonomy, term_counts[taxonomy]))
    print('')
    print('Page items by language:')
    for slug in sorted(languages):
        print('  %-4s %d' % (slug, languages[slug]))
    print('')
    print('Page titles:')
    for language in LANGUAGES:
        for filename in filenames:
            page = pages[language['slug']][filename]
            print('  %-3s %-18s %-22s %s'
                  % (language['slug'], page['slug'], page['template'],
                     page['title']))

    if missing_templates:
        print('')
        print('Note: these page templates are referenced by _wp_page_template '
              'but do not exist in the theme yet:')
        for template in missing_templates:
            print('  %s' % template)

    if counts.get('page') != 28:
        print('')
        print('ERROR: expected 28 page items, found %d' % counts.get('page', 0))
        return 1

    return 0


if __name__ == '__main__':
    sys.exit(main())

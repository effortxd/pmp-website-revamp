# Perpetual Memorial Park (万富山庄) — Content Inventory & Research Dossier

**Prepared for:** perpetual.com.my redesign
**Compiled:** 2026-08-09 from 8 site crawlers + 2 brand researchers
**Current site:** Nuxt 2 + Vuetify static SPA, headless CMS at cms.perpetual.com.my (GraphQL), GTM installed. Chinese default at root paths; English mirror under `/en/`.

---

## 1. Brand Snapshot & Positioning

| Item | Detail |
|---|---|
| Brand (EN) | Perpetual Memorial Park |
| Brand (ZH) | 万富山庄 (Wan Fu Shan Zhuang); social alias 萬富 / 萬富山莊 |
| Company reg. shown in footer | 548627-P |
| Operating entity (Terms of Use) | EPERPETUAL SDN BHD, Reg. No. 200101012870 (548627-P) |
| Park entities | Perpetual Memorial Park Berhad (Kulai, inc. 2 Aug 1993, reg. 199301017283 / 272021-X); Perpetual Memorial Park (Ipoh) Berhad; Perpetual Memorial Park (Ulu Choh) Berhad |
| Founded | 1994 (Kulai) — "first full-fledged bereavement care provider in Southern Malaysia" / 马来西亚南部首座墓园 |
| Positioning line | "Johor's Premier Integrated Memorial Service Provider" |
| Taglines | "keep your legacy alive"; About banner "PRESERVING TRADITIONS" / 「继承传统的美好」 |
| Meta claim (EN) | "Malaysia's most luxurious cemetery and burial plots" (clashes with on-page "affordable prices" positioning) |
| Values triad | COMPASSION/热忱 · AUTHENTICITY/真我 · ETERNITY/永恒 |
| Mission (EN) | "We believe that every legacy deserves to be immortalised, so that it will be remembered for generations to come… providing a sanctuary that protects your legacy." |
| Mission (ZH) | 「每一份传承都值得被永久铭记，代代相传。因此，特别为您的传承回忆打造一处庇护地正是我们引以为傲的使命。」 |
| Trust mechanism (historical, from old corporate blog) | Continuity/perpetual-care fund — 10–15% of every sale held in escrow under trustee management; "operating the right and proper way" legal-compliance messaging. Not surfaced on current site. |
| CSR arm | "Perpetual Care" (est. 2010), motto "We Give What We Take" / 「我们接受，我们给予。」 — separate microsite perpetualcare.com.my; in-kind donations only ("NO CASH INVOLVED"); free/subsidised cremation, urns and funeral services for the needy, esp. homeless elderly; 20 niches donated annually |
| Market perception | The established local pioneer of southern Malaysia — trustworthy, legally proper, more affordable alternative to national giant Nirvana. Heritage-rooted, community-minded, but visually/digitally dated. |
| Google reviews | Kulai ~4.0 stars from ~129 reviews — "peaceful, scenic, carefully manicured, wheelchair-accessible" |
| Social reach | Facebook 萬富 Perpetual ~127K followers (primary channel, Chinese-first); Instagram @perpetual.memorial.park ~2,843; Xiaohongshu 萬富 Eperpetual ~1,000 followers / 10K+ likes (currently shows platform risk warning 该账号疑似存在风险); TikTok @perpetual_2023 and YouTube @perpetualmemorialpark negligible |
| Awards | None found. Differentiation = pioneer status ("first in Southern Malaysia") + legal compliance, not badges. |
| Press profile | Very low, except March 2026 urn-theft crime wave: 22 urns of 20 families stolen from a Kulai columbarium block (reported 6–9 Mar 2026; The Star, FMT, The Rakyat Post, SCMP); block had no CCTV or guards; 4 suspects arrested by 15 Mar; company responded with family support team, memorial ceremonies, public apology ("sincerely apologise for the emotional burden"). Security trust gap now needs visible repair. |
| Commercial model | 3-tier pricing on every product: Immediate Use / Pre-planning Upfront (discounted) / Pre-planning Instalment (monthly, up to 5 years, 0% interest) |

### The three parks at a glance

| Park | Est. | Size | Key facts |
|---|---|---|---|
| **Kulai, Johor** (古来万富山庄) | 1994 | 100+ acres, freehold (永久地契) | First memorial park in southern Malaysia; feng shui landscaping; landed plots + urn compartments; flagship HDL building; 72 products, ~50 zone codes |
| **Ipoh / Tanjung Rambutan, Perak** (怡保万富山庄) | 2014 (some sources say 2004) | 50 acres | 4,000 burial plots; 16,900 urn compartments; temple; mountainous setting "naturally harnesses auspicious 'Qi' energies"; only park with all 3 product lines incl. HDL listing; new Guan Hao Park 观好园 zone |
| **Ulu Choh / Pontian, Johor** (乌鲁槽万富山庄) | 2015 | 10 acres | 6 themed columbarium buildings; ~40,000 urn niches; crematorium; 2 funeral parlours; Tua Pek Kong temple (大伯公庙); no landed plots; air-conditioned Wan Fu Dian 万福殿 |

---

## 2. Site Map (Current Site)

Bilingual mirror structure — ZH at root, EN under `/en/`. Nav is a **flat 11-item hamburger overlay** (no dropdowns, even desktop):

```
Home (首页)                            /            /en/
All About Us (关于我们)                 /all-about-us/
Products (万富产品)                     /products/
  ├─ Kulai park page                  /products/kulai/
  ├─ Ipoh park page                   /products/ipoh/
  ├─ Ulu Choh park page               /products/ulu-choh/
  └─ Product detail pages             /products/{park}/{product-slug}/
Products - Landed Plots (万富福地)      /landed-plots/  (+ /kulai/, /ipoh/, /ulu-choh/ — all identical template)
Products - Urn Compartments (万富骨灰位) /urn-compartments/  (+ /kulai/, /ipoh/, /ulu-choh/)
HDL - Heng Ding Lou (HDL - 恒定楼)      /heng-ding-lou/
Promotions (万富优惠)                   /promotions/  → /promotions/{park}/{slug}/
Preserving Traditions (万富传承)        /preserving-traditions/  → /{category}/{subcategory}/{numeric-id}/
Events (万富活动)                       /events/  (2 entries only)
News (新闻/信息)                        /news/  (8 articles total)
Perpetual Care                         /perpetual-care/  → external perpetualcare.com.my
─── Footer-only ───
Careers (职业发展)                      /careers/  → /careers/{location}/{slug}/
FAQ (常见问答)                          /faq/
Privacy Policy (隐私政策)               /privacy-policy/
Terms of Use (规则与条件)               /terms-of-use/
Plan finder (查找配套) — NOT in nav     /plan/  /en/plan/
Contact — /contact-us/ EXISTS BUT RENDERS EMPTY
```

Notes:
- No Locations page and no working Contact page. Parks are reachable only as product-filter pages, duplicated under 3 URL trees (`/products/`, `/landed-plots/`, `/urn-compartments/`).
- Homepage flow: ~3–4s full-screen splash animation (bg-enter.webp masked through logo shape) → fixed navbar + 中/EN toggle → 4-slide image-only hero carousel → Our Products → All About Us → Preserving Traditions → Promotions → plan-finder CTA → looping 3-branch location carousel → footer → floating "Chat with us" button.
- All listing pages (products, promotions, events, news, blog archives, careers) ship as JS-only — static HTML shows "Showing 0 of 0 results" / 显示0个结果中的0个. Invisible to crawlers and no-JS users.

---

## 3. Content Inventory Per Section

### 3.1 Homepage

**Key copy (ZH):**
- Meta title: 万富山庄 - 马来西亚高级墓地坟墓与骨灰灵位管理
- Meta description: 「万富山庄是马来西亚一所高级墓园山庄. 我们的服务包括出售福地, 骨灰灵位以及殡仪服务. 我们以最佳的方式和最高的敬意保留传统, 这也是我们一贯坚持的信念, 更是我们坚守的使命.」
- h1: 「万福山庄」 — **TYPO: uses 福; brand is 万富山庄 in all 63 other occurrences**
- Our Products: 「在万富山庄，我们致力帮助您守护传承，谨以实惠的价格，提供您正宗高品质的殡葬产品。」
- About: 「柔佛古来万富山庄是马来西亚南部首座墓园，占地 100 英亩的永久地契之合法风景墓园，景致怡人，是先人入土为安，福荫子孙，福禄祯祥之灵地。」
- Preserving Traditions: 「以镜头记录传统遗迹，书写文化历史，发现继承传统的美好」
- Promotions: 「独家优惠。探索万富最新优惠，无论是事前规划或立即使用，皆是您的最好的选择。」
- Plan finder: 「请让我们了解您的需求。请回答一些问题，我们将根据您的需求为您量身定制适合您的配套。」
- Ulu Choh card: 「开设于2015年的乌鲁槽万富山庄，在占地10英亩土地上，共有6栋独特主题，可容纳约40,000个的骨灰位。山庄内设有万富火化场设施，2间庄严殡仪馆设备，大伯公庙和其他公共设施。」
- Ipoh card: 「怡保万富山庄于2014年首次推出，占地50英亩，约有4,000幅土葬福地和16,900骨灰位、寺庙和便利设施。」

**Key copy (EN):**
- Meta description: "Perpetual Memorial Park is Malaysia's most luxurious cemetery and burial plots. We help preserve traditions & ancestry in: Ipoh, Kulai and Ulu Choh."
- Our Products: "At Perpetual, we strive to help you keep your legacy alive, by providing authentic, high-quality funeral products at affordable prices." CTA "Find A Plan"
- About: "Johor's Premier Integrated Memorial Service Provider… inaugural full-fledged bereavement care provider in Southern Malaysia. Idyllically nestled in Kulai, Johor, the memorial park spans across a scenic 100-acre freehold land…"
- Ipoh card: "…set against a mountainous region, which naturally harnesses auspicious 'Qi' energies of the land, which offers a favourable Feng Shui…"
- Plan block: "LET US HELP YOU FIND WHAT YOU NEED. Answer a few questions and we'll come up with a plan that's tailored to your needs."
- Footer: "Copyright © 2026 Perpetual Memorial Park (548627-P). All rights reserved."

**Imagery:** 4 CMS hero banners (1920x1078 / 960x539 / 430x780) with ALL text baked into images; alts are just section names. Chinese-motif decorative layers (bg-flower-left/right, bg-pattern 1–3, cloud-effect.png, bg-circle.svg). Splash: bg-enter.webp + perpetual-shape.svg logo mask. 250px square branch thumbs. OG image /facebook.jpg; WhatsApp share image literally named `/whatapp.jpg` (sic).

**Data points:** No phone/address/email anywhere on homepage or footer. Floating "Chat with us" (label English even on ZH site) → WhatsApp wa.me/60182868889 + emails staff/agency (ngyuetkim@, lohks@, foonghp@ perpetual.com.my; agnes.yap@ / zac.yeong@ digitas.com — **exposed in public JS bundle**). GTM event `chat_contact_us_click`. Location carousel duplicates cards in DOM (screen-reader/SEO noise).

### 3.2 Plan Finder (/plan/, /en/plan/)

3-step wizard: 「您的首选位置？」/ "Where is your preferred location?" (Kulai / Ipoh / Ulu Choh) → 「您感兴趣的产品是？」/ "What product are you interested in?" (with "Unsure" tile + "Why are we asking this?" helper) → 「请让我们知道您的预算。」/ "Let us know your budget." → recommendations. Empty state: 未找到产品! / "No product found!" — **the core conversion tool currently returns no products**. Not surfaced in nav.

### 3.3 All About Us

Nearly empty brand-values page. ZH: tagline 「继承传统的美好」; values 热忱 「无论在任何时候，我们始终秉持善念，特别是被需要的时候。」 真我 「在弘扬文化与传统的同时，我们始终忠于真我。」 永恒 「我们付出努力以确保我们所做的一切都经得起时间的考验。」 EN: COMPASSION "We will always choose kindness above all, especially in times of need." AUTHENTICITY "We will always stay true to who we are as we celebrate cultures and tradition." ETERNITY "We put in effort to ensure all that we do stand the test of time, and is everlasting."
No founding year, timeline, leadership, park facts, or photos. The real corporate story lives on the homepage only.

### 3.4 Products — Landed Plots (万富福地 / 风水福地)

- Hero (EN): "At Perpetual Memorial Park, we provide serene and dignified burial plots for your loved ones."
- 3 pillars: 历史悠久 Timeless Tradition / 宁静致远 Peaceful Environment / 永续传承 Long-Term Legacy
- Plot types: 单人福地 Single (one individual, standard size, "Ideal for single memorials") / 双人福地 Double (couples, "Perfect for shared memorials with a spouse") / 家族福地 Family (multiple members, premium, "Suitable for long-term family memorials")
- **Only stated price: single plots RM 25,000–55,000** (FAQ on page). CMS catalog actual: Kulai landed RM33,308–493,359; Ipoh landed RM34,298–222,811. Ulu Choh has NO landed plots.
- Included: regular cleaning, landscaping, repairs. Customisation: headstones, plaques, engravings "depending on the package" (no package names/tiers listed anywhere).
- **Broken:** per-location URLs (/landed-plots/kulai|ipoh|ulu-choh/) all serve the identical generic template; product filter shows "0 of 0 results"; ZH Kulai URL carries an Ipoh SEO title (万富山庄 - 怡保 - 风水福地).
- **Despite the name 风水福地, zero actual feng shui content** (no orientation, mountain, water, dragon-vein narrative) anywhere in the product section.

### 3.5 Products — Urn Compartments (万富骨灰位)

- Intro (ZH): 「万富山庄提供现代化骨灰位，融合传统精髓与个性化定制，为您的至亲打造宁静的安息之所，让爱与记忆在时光中静静流淌，传承不息。」
- USPs: 传统与现代相结合 Traditional & Modern / 价格经济实惠 Affordable / 温暖真挚的关怀 Personalised Care; product USPs 优良风水 GOOD FENG SHUI ("Harmonious placements that bring peace") / 定制设计 CUSTOMISABLE / 灵活转让 TRANSFERABLE
- Cross-sold services: cremation 火化服务, memorial parlour rental 灵堂租借, proxy worship 代拜和祭灵服务
- **Catalog: 82 urn SKUs across 3 parks, RM5,304 – RM38,605.** Every product has 3-tier pricing (Immediate / Pre-planning Upfront / Instalment at 0% interest, up to 5 years — monthly instalment pricing is not published; live pages render "Pre-planning (Instalment): N/A"). Filters: price bands (RM1,000–5,000 up to RM500,001+), layout 单位/双位/家庭.
- Entry level: Ipoh 寜祥閣 Ning Xiang Ge single RM5,304; Ulu Choh floral zone AAA double RM5,888; 銀藏閣 Yin Zang Ge ("new", Zen design with Ksitigarbha imagery) single RM6,532 / double RM7,686; ancestral tablet 神主牌 at Ulu Choh 萬富殿 Wan Fu Dian RM6,888 (immediate-use only).
- Premium: Pre Launch Jing Hui Xuan single RM24,574 / double RM29,671; Kulai The Temple of Qian Long 乾隆阁 single RM24,592 / double RM32,151; Kulai Heng Ding Lou single RM25,203 / double RM30,478; Kulai GUC Sec B double RM28,263, Sec F RM30,564, GUC II double RM38,605 (highest); ACUC II single RM17,110 / double RM24,160; Ipoh Centre Court single RM15,765 / double RM21,397; Ulu Choh Wan Fu Dian Zone 8&9 double RM26,588; 竹安閣 Zhu An Ge (bamboo theme) single RM9,688 / double RM13,088; Kulai gardens 怀思园 Huai Si Yuan double RM8,888, 思亲园 Si Qin Yuan single RM9,290.
- Named pavilions — Ipoh: 寜祥閣, 銀藏閣, 菩提閣 Pu Ti Ge, Centre Court + zones B1/B2/B3/B13/B1A/BB1-3/BBB3A/BBB3B/BBBAA/BBBAB. Ulu Choh: 竹安閣, Yong An Ge, Ji Le Ge, 萬富殿 + zones A1-2/AA1-3/AAA/B1-2/BB1-2/BBA/E1-2/EE1-2. Kulai: 恒定楼, 乾隆阁, GUC Sec B/F/II, ACUC II, 怀思园, 思亲园.
- **Zone codes are raw internal jargon (BBBAB, EE2, ACUCII) with no maps, legends, or level explanations.** Product detail pages = one sentence + prices + WhatsApp CTA + disclaimer "Perpetual reserves the right to make amendments on any prices without prior notice." No dimensions, availability, galleries, or related products.

### 3.6 HDL — Heng Ding Lou (恒定楼), Kulai flagship

- Positioning: 「五星级骨灰殿理念，传统与记忆并存。」 / "A luxurious 5-star urn concept where your legacy is forever stored as memories." Signature phrase 玉镂金殿 ("jade-carved golden palace").
- Emotional copy: 「慎终追远忆先人，缅怀追思表心声。纵然生命有限，但美好回忆却永恒不变…」 EN grammar slip: "memories that is passed down".
- USPs: all niches at eye level (max 6 tiers), concealed 隐蔽式 or open 公开式 display; modern-traditional blend; generational durability; indoor greenery + natural daylight + ventilation. One zone shown: 花园 Garden ("A lush space with strategic indoor greenery").
- 360° VR tour: vr.properly.com.my/perpetualmemorialparkkulai/ (third-party domain). Video tour + site-visit booking (预约实地参观).
- **From the Sin Chew news article (richest data on site):** 55,000+ sq ft, 3 storeys, 6,000 niche units, claimed 全马首创 Malaysia's first all-eye-level ("全视觉水平线") columbarium; Phase 1 = 500 units (ground floor holds 1,000); 35 family suites 家族套间 ~150 sq ft each holding 6–8 niches. Quote from ops director 詹有利: 「我们的骨灰阁只有6层，全部都是处于视线水平，易于后人悼念和祭拜。」
- **PRICE CONTRADICTION:** landing page says single from RM15,810* / double from RM21,888* (asterisk undefined); catalog/detail pages say single RM25,203 immediate / RM21,978 upfront / RM324.30/mo, double RM30,478 / RM26,578 / RM392.17/mo.
- HDL is absent from the Products hub (nav-only), absent from the Kulai park page; hero carousel repeats the same slide 4x; imagery is ~1K renders, not photography.

### 3.7 Park / Location Pages

Shared template: hero banner, photo gallery, three "why choose" info cards (identical boilerplate across parks, name swapped), per-location FAQ, Google Maps iframe + Maps/Waze links, WhatsApp CTA. Wheelchair accessibility (ramps, paved paths) is a recurring selling point. No opening hours, phone, or heritage storytelling on any park page. Some CMS fields serve English text on ZH pages (e.g. Ulu Choh description). Kulai gallery PMP-KULAI-1..11.webp; Ipoh pavilion shoots 银藏阁-03..30.webp; Zhu An Ge gallery ZAG-04..12.webp; info cards reuse the same 3 stock photos across all parks.

Zhu An Ge product copy (ZH, example of good writing): 「清风竹影，象征高尚与永恒。先人在此安息，不仅远离喧嚣纷扰，更寄托不朽的精神品格。」
Yin Zang Ge: 【銀藏閣】采用禅风简约为设计背景，让先人安心长眠，后人生活无忧。

### 3.8 Promotions (5 live, Aug 2026)

| Promo | Park | Offer |
|---|---|---|
| Guan Hao Park 观好园 launch | Ipoh | New zone anchored by **9 m four-faced Ksitigarbha Bodhisattva statue, claimed tallest in Perak**; 风水宝地; "first-come, first-served"; no figures |
| Urn Compartment 40% | Ipoh | "Enjoy 40% OFF for a limited time only"; pre-planning framing |
| WAN FU DIAN air-conditioned niches | Ulu Choh | "Fully air-conditioned for year-round comfort"; no discount figure |
| Landed Burial Plot 15% | Kulai | 古来风水福地 · 限时 15% 特别优惠; 数量有限，售完为止 |
| Urn Compartment 40% | Kulai | 40% off selected niches, limited time |

All say "T&C Apply" with no terms text; none states a price, end date, or direct contact (generic Contact Us link only). ZH copy leads with feng shui/Buddhist blessing language (慈悲加持，福佑先人安息); EN copy is flat boilerplate. Index pages render "0 of 0 results" statically.

### 3.9 Events

- Only genuine listing: 2026 全年共修法会 / 2026 Chanting Events — 31 Dec 2025 – 30 Dec 2026, merit dedicated to ancestors (「上报四重恩，下济三途苦」), free, register via WhatsApp; zero individual ceremony dates published.
- Miscategorised entry: 一站式殡葬礼仪服务 (one-stop funeral services ad, ZH-only) — 从遗体接运、灵堂布置、宗教仪式安排到出殡安葬; serves Buddhist, Taoist, non-religious families.
- Real festival life is only in /news/ retrospectively: Ullambana 盂兰节 at all 3 parks (Ulu Choh 7 Sep 2025 with Dharma Boat burning finale; Ipoh 31 Aug 2025 with Breaking of Hell ceremony; Kulai Enlightenment Ceremony 超度法会 25 Aug 2025), 西方三圣开光大典 at HDL (18 Aug 2025).

### 3.10 Preserving Traditions (万富传承) content hub

Editorial thesis: 「传统，不代表墨守成规，更不与古板并列…让传统文化'活起来'。」 / "Traditional does not mean sticking in the mud or being old-fashioned…"

5 categories, each with intro + 5 featured articles + 5 pages pagination:
1. **传统节庆 Traditional Festival** (Qingming, gods' birthdays, others) — intro: 「流传百年的传统节日随着时代更迭增添了新元素，但其不变的核心价值是传承文化，团圆共聚」
2. **食之有味 Taste of Food** — 「而你我他的成长历程中一定有一种味道叫作'家'。」 (Eight Treasure Duck, Xi Shi shrimp rolls, braised pork belly; YouTube Shorts embeds)
3. **殡葬习俗 Funeral Customs** (only subcat: Taoism) — motto 「'相信，但不迷信'」 / "It's belief but not superstition" (spouse burial taboos, choosing urn compartments, 种生基 Prosperity Life Burial 2-article cluster with byline 特约作者 陈季谊)
4. **守艺传承 Inheritance / Handicraft Preservation** — artisan profiles (e.g. 马发强 of 南合玻璃美术镜庄, Simpang, Perak, handwritten glass ancestral tablets: 「电脑字虽然整齐，但没有温度」)
5. **心系原乡 Our Native Land** — currently Penang series 【原乡柔情 | 槟城纪】 (Tai Su Yeah ~140-year Bukit Mertajam effigy tradition; Persatuan Teong Guan Pulau Pinang est. 1973, 400+ street communities, 200 temples; zo tok banquet culture). Johor tag exists but thin.

Sub-brand series: 【原乡柔情 | 槟城纪】, 老行业, 庙宇巡礼, 行业主神. Publish dates 17-02-2025 → 26-03-2026 (actively maintained; Qingming 9-step ritual guide published 26-03-2026). Original photography credited 图片来源：万富山庄; branded ritual-steps infographic. Commercial layering: heritage articles have zero tie-in; funeral-customs guides name facilities (HDL Kulai, Ning Xiang Ge Ipoh), cite feng shui master placement, 3 payment modes, WhatsApp CTA. Archive pages are JS-only (0 articles server-side); numeric-ID URLs; no dates/authors on cards; no search, newsletter, or content-to-product bridges.

### 3.11 News

8 articles total (2022–2025), no categories — source labels only (星洲日報 Sin Chew Daily x4, 访问网 x1, 萬富 Perpetual Official Facebook x3). 5 of 8 untranslated Chinese on the EN site; 3 undated; 1 OCR-garbled; 1 default.webp placeholder. Executives named: Group CEO 叶钦荣, Chief Business Development Officer 叶钦耀, COO 李劲龙, Operations Director 詹有利, Southern deputy GM 韩凯旺. 2023 Perpetual Care article: 20 urn niches donated, principle 「取之社会,用之社会」, enquiry line 1-700-82-8993.

### 3.12 FAQ — see Section 5 (17 Q&A verbatim)

### 3.13 Careers

Philosophy: "We believe that WORK-LIFE BALANCE is the key to high performance… We TRUST our people… FLEXIBILITY to choose… in-office or hybrid working." 11 openings: Admin Executive + Customer Service Executive at all 3 parks; Finance Manager, Finance internship, Marketing internship, Legal & Compliance Executive, Personal Driver (drives Regional COO) at PJ HQ. Park roles: 6-day week, Diploma min, English & Mandarin (CSE + BM and "pleasant looking" — dated requirement). **No application mechanism at all** — no email, form, or ATS. Testimonial: Liang Wai Lun (intern → Account Executive) with dummy-image.webp avatar; culture photos include two files named "MicrosoftTeams-image.webp". JDs untranslated on ZH page; "Strategy & Growth" department label untranslated.

---

## 4. Contact & Location Details

### Master table

| Location | Entity | Address | Contact / Links |
|---|---|---|---|
| **Kulai Memorial Park** | Perpetual Memorial Park Berhad | Lot 785, Jalan Kota Tinggi (6km), 81000 Kulai, Johor, Malaysia | Maps: maps.app.goo.gl/3x9ryXk7WvosCjr1A · Waze: waze.com/ul/hw239wpjbr |
| **Ipoh Memorial Park** | Perpetual Memorial Park (Ipoh) Berhad | Lot 24139 & 14547, Jalan Tanjung Rambutan, Bt. 10, 31250 Tanjung Rambutan, Perak, Malaysia | Maps: maps.app.goo.gl/pboZy6dDQAoWBEYBA · Waze: waze.com/ul/hw0zfwh8t2 |
| **Ulu Choh Memorial Park** | Perpetual Memorial Park (Ulu Choh) Berhad | Lot 788, GN4726, Mukim Jeram Batu, Ulu Choh, 81500 Pontian (FAQ variant: Daerah Pontian), Johor, Malaysia | Maps: maps.app.goo.gl/xVh6zptr4fW5XVTNA · Waze: waze.com/ul/hw238s3bwr |
| **PJ HQ Office** | EPERPETUAL SDN BHD (200101012870 / 548627-P) | 3-5, Level 3, KPMG Tower, 8 First Avenue, Bandar Utama, 47800 Petaling Jaya, Selangor Darul Ehsan | Only appears in Terms of Use; no map/hours/phone anywhere |
| **JB sales office** ("Kulai office" — mislabelled) | — | D-1-8 & D-3-8, Pusat Komersial Bayu Tasek, Persiaran Kota, Persiaran Southkey 1, Kota Southkey, 80150 Johor Bahru, Johor. *Near Mid Valley JB | Satellite office with 3D virtual park tours |
| **Ipoh Town sales office** | — | 61, Jalan Masjid, Taman Jubilee, 30300 Ipoh, Perak | — |

### Channels

| Channel | Value | Notes |
|---|---|---|
| Hotline (current, FAQ) | **1300 88 8889** | Never shown outside FAQ accordions |
| Sales hotline (older news) | 1700 828993 / 1-700-82-8993 | Two numbers never reconciled |
| WhatsApp | **+60 18-286 8889** (wa.me/60182868889) | Sole direct channel on product pages; per-product pre-filled messages; also in IG bio |
| Email | info@perpetual.com.my | Privacy Policy only |
| Chat-form recipients (exposed in JS bundle) | ngyuetkim@perpetual.com.my, lohks@perpetual.com.my, foonghp@perpetual.com.my, agnes.yap@digitas.com, zac.yeong@digitas.com | Digitas = digital agency; should not be public |
| Visiting hours | **9am–5pm daily incl. weekends & public holidays**; no appointment needed | FAQ-only; staff on site unlock niches, lend umbrellas |
| Facebook | facebook.com/PerpetualMemorialParkBerhad ("萬富 Perpetual", ~127K) | Primary audience |
| Instagram | instagram.com/perpetual.memorial.park (~2,843) | |
| YouTube | youtube.com/@perpetualmemorialpark | |
| Xiaohongshu | xiaohongshu.com/user/profile/62dd64f7000000001e01ec5f (~1,000; risk-warning flag active) | |
| TikTok | tiktok.com/@perpetual_2023 | |
| VR tour | vr.properly.com.my/perpetualmemorialparkkulai/ | Third-party domain |
| CSR contact form | perpetualcare.com.my/en_gb/contact-us/ (Name, E-mail, Contact Number, Message) | |

---

## 5. FAQ — 17 Questions Verbatim

(Answers render client-side only; extracted from Nuxt payload. EN versions given; ZH equivalents exist at /faq/.)

1. **How can I contact Perpetual Memorial Park?** — "You can call us at 1300 88 8889 or leave your contact information here, and our customer service personnel will contact you."
2. **Where can I learn more about your products/urn compartments/landed plots?** — "You can refer to our product page here, or leave your contact information " *(sentence ends abruptly — truncated in production; ZH version links to the EN products page — wrong locale)*
3. **I don't know where to start / I'm not sure which product is suitable / I would like to compare packages.** — "Take this quiz [/en/plan] to find out what's suitable for you."
4. **I would like to know the ongoing promotions.** — "Head on over to our promotion page here to check out our latest promotions."
5. **Are there installment plans available?** — "We have installment plans of up to 5 years, all with 0% interest."
6. **What are the visiting hours like?** — "Visiting hours are from 9am to 5pm every day, including weekends and public holidays."
7. **How can I get to Perpetual Memorial Park?** — Lists the three park addresses (as in Section 4).
8. **Do I need to make a reservation before visiting?** — "No appointments are required. However, if you wish to unlock the urn compartments or request for umbrellas for the burial plots, reach out to any of our staff on site."
9. **How much does a unit cost?** — "Prices start from RM2,800. For further questions on our offerings, you can call us at 1300 88 8889 or leave your contact…"
10. **What services does Perpetual offer? Are there funeral services available?** — Generic "call us at 1300 88 8889" boilerplate *(non-answer to a high-stakes question)*
11. **Do you have Zhong Sheng Ji (种生基) services?** — "Yes, we do provide that service. For more info, call us at 1300 88 8889…"
12. **I would like to find out the owner of a specific plot…** — "Unfortunately, we are unable to disclose any information that are deemed private and confidential, other than to the owner of the plot. If you'd like, you may leave your name, IC number, and contact number with us, so that we can contact the owner to receive consent."
13. **I would like to move a family member's burial plot from one location to another. How much will it cost?** — Same generic "call us" boilerplate as Q10.
14. **It's my first time praying. What should I bring?** — "Common offerings needed for ancestor worship include tea, rice wine, fruits, and so forth. To learn more, look into 'Preserving Traditions'. https://www.perpetual.com.my/preserving-traditions/"
15. **Does Perpetual offer Chao Du (超度) praying services?** — "Perpetual Memorial Park holds an Enlightenment Ceremony every year. For more details, call us at 1300 88 8889…"
16. **I have already bought an urn compartment/burial plot. Is it possible to change to another unit?** — "Unfortunately, we do not allow exchanges to be made after the 14 days grace period. You can, however, sell it to someone else and purchase the unit you want."
17. **Does Pereptual Memorial Park have physical stores?** *(sic — brand misspelled in production)* — "Perpetual Memorial Park have physical stores in Johor Bahru, and Ipoh, Perak. Address, Kulai office: D-1-8 & D-3-8, Pusat Komersial Bayu Tasek, Persiaran Kota, Persiaran Southkey 1, Kota Southkey, 80150 Johor Bahru, Johor. *Near Mid Valley JB / Ipoh Town office: 61, Jalan Masjid, Taman Jubilee, 30300 Ipoh, Perak"

**FAQ hard numbers:** prices from RM2,800 · instalments up to 5 years 0% interest · hours 9–5 daily · no appointment · 14-day exchange grace period (resale-only after).

---

## 6. Voice & Tone Notes

- **Register:** warm, reverent, dignified; heavy use of legacy/sanctuary/heritage vocabulary. Chinese copy is the primary voice and is consistently better than English — four-character idioms (福荫子孙, 福禄祯祥, 慎终追远, 玉镂金殿), poetic closings, feng shui and merit-dedication language. English is often flat transcreation with occasional errors ("it is your best choice", "memories that is passed down", "sticking in the mud", "betting on love in the works", "Xiao Hong Su").
- **Reusable voice assets:** values triad Compassion/Authenticity/Eternity; "Every legacy deserves to be immortalised"; 「继承传统的美好」; the editorial motto 「相信，但不迷信」 ("belief, not superstition") — a smart, ownable stance for feng shui/ritual content.
- **Tension to resolve:** meta claims "Malaysia's most luxurious" while body copy says "affordable prices" — pick a lane or reconcile (e.g. "premium care, honest prices").
- **Two languages sell differently:** ZH leads with feng shui, blessings, filial piety; EN is generic "peaceful, dignified, well-maintained". The redesign should transcreate, not translate — keep the ZH emotional register and give EN its own idiomatic warmth.
- **Content hub voice** (Preserving Traditions) is the brand at its best: literary-nostalgic, documentary, original photography, restrained selling. Extend this voice into product and location pages.
- **Consistency bugs:** h1 typo 万福山庄 vs 万富山庄; "Pereptual" typo; 万富殿 vs 万福殿 spelling drift between pages; brand split (万富山庄 vs Perpetual) with no lockup pairing; English product names are bare pinyin (Pu Ti Ge) with no meaning given.

---

## 7. Competitor Takeaways

- **Nirvana Asia (nvasia.my)** — the scale/luxury benchmark: 7 product lines + pet memorial + Eternal Blessing Lights; "Nirvana Life Plan" pre-need; est. 1990, ISO 9002, **RM100 million perpetual trust fund** as a single-number trust weapon; dual-entry IA by "Your Needs" (immediate vs pre-planning). Weaknesses: zero pricing, phone-only booking, badly fragmented domain estate (cautionary tale — keep one canonical perpetual.com.my).
- **Xiao En (xiao-en.com)** — the humanistic benchmark: grief counselling (first in Malaysia, 2012), Life Education/PIETY blog, founder-legacy storytelling, values "Filial Piety | Gratitude | Virtue". Contemplative, values-led. Weakness: no pricing, weak conversion.
- **Nirvana Singapore (nirvanamemorial.com.sg)** — proof that **price transparency works in this exact culture**: "All our prices are fully transparent, with no hidden costs", 4-year 0% instalments, per-product pricing pages, "Plan today for peace tomorrow", advisors branded "Afterlife Planner", "Schedule a VVIP Personal Tour", WhatsApp-first.
- **Lungyen Taiwan (lyls.com.tw)** — the design ceiling: "What Is Your Legacy" reframing, Pritzker-winner-designed 光之殿堂, architecture-as-brand, contemporary minimalism, zero morbidity, 24-hour hotline in header, pre-need equal billing.
- **Chiisana Osohshiki Japan (osohshiki.jp)** — pricing-transparency disruptor: exact all-in plan prices on the homepage (¥89,000–¥549,000 tiers), 24/365 support, free-guide lead magnet, media-logo trust bars. Radical clarity beat opaque incumbents.
- **Bare (AU)** — "Hard, made easier", "the price you see is the price you pay", online quote tool, 4,000+ five-star reviews, real staff photos, zero jargon.
- **Exit Here (London)** — warm editorial design, published price list incl. PDF (from £1,850), "Plan Your Own Funeral" as a positive act, "What to do when someone dies" immediate-need pathway.

**Cross-market patterns to adopt:** (1) dual-entry hero — immediate need vs planning ahead; (2) pre-planning reframed as an act of love/filial duty; (3) dignity-first photography (architecture, gardens, light, families in life — never grief); (4) persistent 24/7 phone + WhatsApp in header; (5) trust bar (years, fund, families served); (6) pricing transparency as the biggest open differentiator in Malaysia; (7) education layer as lead-gen.

**Perpetual's open positioning gap:** nobody in Malaysia occupies "clarity + calm modernity". Perpetual can be the only Malaysian memorial brand showing real price ranges + 0% instalments online, wrapped in Lungyen-grade contemporary design and legacy framing — while leaning on its authentic "first and proper since 1994" credibility that Nirvana and Xiao En can't copy in the south.

---

## 8. Gaps & Opportunities (what the current site does badly)

### Critical / conversion-killing
1. **Contact info is effectively hidden.** No phone, address, or email on homepage, footer, or any product/park page. Hotline (1300 88 8889), visiting hours (9–5 daily), and both sales offices exist ONLY inside JS-rendered FAQ accordions; PJ HQ address only in Terms of Use small print. /contact-us/ renders empty. Two conflicting hotlines (1300 88 8889 vs 1700 828993) never reconciled. → Build a real Locations + Contact section; put phone/WhatsApp/hours in the header and footer sitewide.
2. **The entire catalog is invisible without JavaScript.** Products (82 urn SKUs + landed plots), promotions, events, news, blog archives, FAQ answers, and careers all serve "0 of 0 results" in static HTML. Massive SEO/accessibility failure. → Server-render everything.
3. **The plan finder — the primary CTA — returns "No product found!"** Live and broken. → Fix first; end every flow with price ranges + WhatsApp/tour CTA.
4. **Price contradictions:** HDL landing RM15,810 vs catalog RM25,203; marketing range RM25k–55k for single plots vs catalog RM33k–493k; FAQ "from RM2,800" appears nowhere else. → One pricing source of truth.
5. **~3–4 second forced splash animation** before any content; hero = 4 rotating banners with all copy baked into images (no DOM headline, no per-language text, alt = section name). No written value proposition above the fold.

### Trust & credibility
6. **Feng shui is the headline promise with zero substance.** Product literally named 风水福地; SEO titles lead with it; "GOOD FENG SHUI" is a USP card — but no page explains orientation, mountain backing, water, master involvement, or zone-level geomancy. The #1 research topic for this audience is unanswered.
7. **No perpetual-maintenance story.** "Perpetual Care" confusingly names the CSR charity, not a maintenance endowment; the historical 10–15% escrow trust fund is absent from the site. Competitor Nirvana wields "RM100m trust fund" as a single line. → Surface fund/maintenance promise explicitly; also address post-March-2026 security upgrades (CCTV, guards) — a live trust wound.
8. **No people, no history, no proof.** About page = 3 one-line values; no 1994→2010→2014→2015 timeline, no leadership (CEO 叶钦荣 et al. only in news clippings), no 127K-follower or 4.0-star proof points, no press/awards section.
9. **Production sloppiness that reads as neglect:** h1 brand typo 万福山庄, "Pereptual" typo, truncated FAQ answer, whatapp.jpg, OCR-garbled news article, dummy-image.webp testimonial avatar, MicrosoftTeams-image.webp culture photos, wrong-locale links, Ipoh SEO title on Kulai URL, staff/agency emails exposed in the JS bundle, "© 2026" auto-stamp.

### Product & content
10. **Zone codes are customer-hostile** (BBBAB, EE2, ACUCII, 10E) with no maps, masterplans, level diagrams, or explanation of 3–7x price differences. Product detail pages are one sentence + prices. No dimensions, availability, galleries, or related products.
11. **The three parks read identically** despite 10x scale differences — same boilerplate cards, same 3 stock photos. Genuinely differentiating facts (Ipoh's 16,900 niches + temple + mountain qi; Ulu Choh's crematorium + 2 funeral parlours + air-conditioned Wan Fu Dian; Kulai's freehold heritage + HDL) are buried in single paragraphs. HDL — the flagship — is missing from the Products hub and the Kulai park page, and relies on repeated logo slides + low-res renders.
12. **Promotions waste their urgency:** no prices, no deadlines, no T&C text, no direct WhatsApp deep link — just "Contact Us".
13. **Events section is dead** while real, photogenic ritual life (Ullambana Dharma Boat, Breaking of Hell, Enlightenment Ceremony, 3 Saints consecration) is buried as retrospective news. → Build a festival calendar (Qingming, Ullambana, year-round 共修法会) with per-park filtering and WhatsApp registration.
14. **Content hub and commerce never touch:** Qingming guide (peak season) ends with no CTA; no article→product bridges; no newsletter/WhatsApp broadcast opt-in; archives JS-only; numeric-ID URLs; no search; Funeral Customs covers only Taoism; Native Land covers only Penang (parks are in Johor/Perak).
15. **No pre-need vs at-need entry paths**, no financing calculator despite the excellent 3-tier/0%-instalment model, no BM language layer (untaken market differentiator), no careers application mechanism (11 JDs, zero way to apply).

### Assets already in hand (leverage, don't rebuild)
- 82-SKU catalog with 3-tier pricing in CMS; real park photo galleries (PMP-KULAI-1..11, 银藏阁, ZAG); 360° VR tour; branded infographics; genuinely strong bilingual editorial hub with original photography; five social channels; 17-question FAQ that maps the true customer journey (种生基, 超度, first-visit offerings, ownership lookup, relocation); annual ritual calendar; named executives and Sin Chew coverage; HDL "Malaysia-first all-eye-level" claim; CSR stories (20 niches/year donated).

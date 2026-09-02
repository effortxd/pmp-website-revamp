<?php
/**
 * Front page template.
 *
 * Ports the prototype homepage (index.html) one-to-one: opening splash,
 * photographic hero, editorial opener with stats, Plan Ahead bento, Why
 * Perpetual split, parks panorama, Perpetual Care brand band, traditions
 * teasers and the closing CTA.
 *
 * Phase 2: move section copy (headings, paragraphs, stats) into Customizer
 * settings or post meta so editors can update it without touching code.
 * For launch, copy is hardcoded to match the approved prototype exactly.
 *
 * @package pmp
 */

get_header();

$pmp_wa_url = pmp_wa_link( 'Hello! I would like to learn more about Perpetual Memorial Park.' );
?>

  <?php /* Hero — full-bleed photography */ ?>
  <section class="hero hero--photo">
    <div class="hero__bg" aria-hidden="true">
      <img src="https://cms.perpetual.com.my/assets/images/heng-ding-lou/1k_PMP-Garden-Visual-1.jpg" alt="" fetchpriority="high">
    </div>
    <span class="vmark vmark--dark" aria-hidden="true">万富山庄・自一九九四</span>
    <div class="container">
      <div class="hero__inner">
        <span class="eyebrow reveal"><?php echo esc_html( pmp_home_text( 'pmp_home_hero_eyebrow' ) ); ?></span>
        <h1 class="reveal" data-delay="60"><?php echo pmp_home_html( 'pmp_home_hero_headline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <em><?php echo esc_html( pmp_home_text( 'pmp_home_hero_accent' ) ); ?></em>
          <span class="zh"><?php echo esc_html( pmp_home_text( 'pmp_home_hero_zh' ) ); ?></span>
        </h1>
        <p class="hero__sub reveal" data-delay="120"><?php echo pmp_home_html( 'pmp_home_hero_sub' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
        <div class="hero__actions reveal" data-delay="180">
          <a class="btn btn--primary" href="<?php echo esc_url( $pmp_wa_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( pmp_home_text( 'pmp_home_hero_cta' ) ); ?></a>
          <a class="tlink" style="color:#f5b041" href="<?php echo esc_url( home_url( '/locations/' ) ); ?>"><?php esc_html_e( 'Visit our parks', 'pmp' ); ?></a>
        </div>
      </div>
    </div>
  </section>

  <?php /* Editorial opener + stats */ ?>
  <section class="section section--paper">
    <div class="container">
      <div class="split" style="align-items:start">
        <div class="reveal">
          <div class="chapter"><b>01</b><span><?php echo esc_html( pmp_home_text( 'pmp_home_open_chapter' ) ); ?></span></div>
          <h2 style="font-size:clamp(30px,3.6vw,46px)"><?php echo pmp_home_html( 'pmp_home_open_heading' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
        </div>
        <div class="reveal" data-delay="80">
          <p class="dropcap" style="font-size:17.5px"><?php echo pmp_home_html( 'pmp_home_open_p1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
          <p class="muted"><?php echo pmp_home_html( 'pmp_home_open_p2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
        </div>
      </div>
      <div class="stats" style="margin-top:clamp(44px,6vw,72px)">
<?php
$pmp_stats = array(
	array( 'key' => 'stat1', 'delay' => '' ),
	array( 'key' => 'stat2', 'delay' => '60' ),
	array( 'key' => 'stat3', 'delay' => '120' ),
	array( 'key' => 'stat4', 'delay' => '180' ),
);

foreach ( $pmp_stats as $pmp_stat ) :
	$pmp_stat_unit = pmp_home_text( 'pmp_home_' . $pmp_stat['key'] . '_unit' );
	?>
        <div class="stat reveal"<?php echo '' !== $pmp_stat['delay'] ? ' data-delay="' . esc_attr( $pmp_stat['delay'] ) . '"' : ''; ?>><div class="stat__num"><?php echo esc_html( pmp_home_text( 'pmp_home_' . $pmp_stat['key'] . '_num' ) ); ?><?php echo '' !== $pmp_stat_unit ? '<small>' . esc_html( $pmp_stat_unit ) . '</small>' : ''; ?></div><p><?php echo esc_html( pmp_home_text( 'pmp_home_' . $pmp_stat['key'] . '_text' ) ); ?></p></div>
	<?php
endforeach;
?>
      </div>
    </div>
  </section>

  <?php /* Plan Ahead — bento spread */ ?>
  <section class="section">
    <span class="wm" aria-hidden="true">傳</span>
    <div class="container">
      <div class="chapter reveal"><b>02</b><span>安身之所</span></div>
      <div class="section-head reveal">
        <h2>Choose the right resting place,<br>at your own pace <span class="zh">按您的步调，选择合适的安身之所</span></h2>
      </div>
      <div class="bento">
        <a class="panel card card--photo bento__tall reveal" href="<?php echo esc_url( home_url( '/heng-ding-lou/' ) ); ?>">
          <figure><img src="https://cms.perpetual.com.my/assets/images/heng-ding-lou/_banner430X780/21959/430x780-HDL-61_2025-07-14-035158_uyii.webp" alt="<?php esc_attr_e( 'Interior hall of Heng Ding Lou, the premium columbarium at Kulai', 'pmp' ); ?>" loading="lazy"></figure>
          <div class="card__body">
            <div style="margin-bottom:12px"><span class="pill"><?php esc_html_e( 'Flagship · Kulai', 'pmp' ); ?></span></div>
            <h3>HDL · Heng Ding Lou <span class="zh">恒定楼</span></h3>
            <p><?php esc_html_e( 'The five-star columbarium — 55,000 square feet of daylight, greenery and quiet craftsmanship, with every niche at eye level — believed to be a first for Malaysia.', 'pmp' ); ?></p>
            <span class="card__link"><?php esc_html_e( 'Discover HDL', 'pmp' ); ?></span>
          </div>
        </a>
        <div class="bento__stack">
          <a class="panel card card--photo reveal" data-delay="60" href="<?php echo esc_url( home_url( '/landed-plots/' ) ); ?>">
            <figure><img src="https://cms.perpetual.com.my/assets/images/product/plot-img5_2024-11-26-035316_ocjl.jpg" alt="<?php esc_attr_e( 'Landscaped landed burial plots among gardens', 'pmp' ); ?>" loading="lazy"></figure>
            <div class="card__body">
              <h3>Landed Burial Plots <span class="zh">福地</span></h3>
              <p><?php esc_html_e( 'Feng shui–guided single, double and family plots at Kulai and Ipoh.', 'pmp' ); ?></p>
              <span class="card__link"><?php esc_html_e( 'Explore plots', 'pmp' ); ?></span>
            </div>
          </a>
          <a class="panel card card--photo reveal" data-delay="120" href="<?php echo esc_url( home_url( '/urn-compartments/' ) ); ?>">
            <figure><img src="https://cms.perpetual.com.my/assets/images/product/_card800X560/16079/ningxiangge-05.webp" alt="<?php esc_attr_e( 'Ning Xiang Ge urn compartment hall in Ipoh', 'pmp' ); ?>" loading="lazy"></figure>
            <div class="card__body">
              <h3>Urn Compartments <span class="zh">骨灰位</span></h3>
              <p><?php esc_html_e( 'Serene halls across all three parks, and ancestral tablets 神主牌 at Ulu Choh’s Wan Fu Dian 万富殿.', 'pmp' ); ?></p>
              <span class="card__link"><?php esc_html_e( 'Explore compartments', 'pmp' ); ?></span>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <?php /* Why Perpetual — split with offset media */ ?>
  <section class="section section--paper">
    <div class="container">
      <div class="split">
        <div class="reveal">
          <div class="chapter"><b>03</b><span>四个承诺</span></div>
          <h2>Cared for today.<br>Protected for generations.</h2>
          <ul class="checklist">
            <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span><strong><?php esc_html_e( 'A freehold flagship', 'pmp' ); ?></strong> — <?php esc_html_e( 'Kulai has rested on 100 freehold acres since 1994, and every park is maintained in perpetuity.', 'pmp' ); ?></span></li>
            <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span><strong><?php esc_html_e( 'Feng shui–guided grounds', 'pmp' ); ?></strong> — <?php esc_html_e( 'parks planned with classical principles of mountain, water and orientation.', 'pmp' ); ?></span></li>
            <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span><strong><?php esc_html_e( 'Care included, always', 'pmp' ); ?></strong> — <?php esc_html_e( 'regular cleaning, landscaping and upkeep of gardens, halls and temples come with every plot and niche.', 'pmp' ); ?></span></li>
            <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span><strong><?php esc_html_e( 'Gentle pre-planning', 'pmp' ); ?></strong> — <?php esc_html_e( 'unhurried guidance, with instalment plans at 0% interest over up to five years.', 'pmp' ); ?></span></li>
          </ul>
          <a class="tlink" href="<?php echo esc_url( home_url( '/perpetual-care/' ) ); ?>"><?php esc_html_e( 'Our promises in full', 'pmp' ); ?></a>
        </div>
        <div class="split__media split__media--offset reveal" data-delay="80"><img src="https://cms.perpetual.com.my/assets/images/product/plot-img1.jpg" alt="<?php esc_attr_e( 'Gardens and memorial grounds at Perpetual Memorial Park Kulai', 'pmp' ); ?>" loading="lazy"></div>
      </div>
    </div>
  </section>

  <?php /* Our parks — panorama index */ ?>
  <section class="section">
    <span class="vmark" aria-hidden="true">三园一心</span>
    <div class="container">
      <div class="chapter reveal"><b>04</b><span>万富三园</span></div>
      <div class="section-head reveal">
        <h2><?php esc_html_e( 'Three parks, one standard of care', 'pmp' ); ?></h2>
        <p><?php esc_html_e( 'Each park is a landscaped sanctuary with its own character — visit any of them, any day, 9am to 5pm. No appointment needed.', 'pmp' ); ?></p>
      </div>
      <?php
		$pmp_panorama = function_exists( 'pmp_render_park_panorama' ) ? pmp_render_park_panorama() : '';

		if ( '' !== $pmp_panorama ) :
			echo $pmp_panorama; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in pmp_render_park_panorama().
		else :
			// No park has been published yet, so the prototype's three parks stand in.
			?>
        <div class="panorama">
          <a class="panorama__item reveal" href="<?php echo esc_url( home_url( '/locations/#kulai' ) ); ?>">
            <span class="panorama__num" aria-hidden="true">壹</span>
            <div class="panorama__media"><img src="https://cms.perpetual.com.my/assets/images/location/locations-product-kulai.png" alt="<?php esc_attr_e( 'Perpetual Memorial Park Kulai', 'pmp' ); ?>" loading="lazy"></div>
            <div class="panorama__body">
              <span class="panorama__meta"><?php esc_html_e( 'Est. 1994 · 100 acres · Johor', 'pmp' ); ?></span>
              <h3>Kulai <span class="zh" style="font-family:var(--font-zh);font-size:.7em;color:var(--pmp-brand-deep)">古来</span></h3>
              <p>Our freehold flagship — the first memorial park in Malaysia's south, home to burial plots, garden niches and HDL 恒定楼.</p>
            </div>
          </a>
          <a class="panorama__item reveal" href="<?php echo esc_url( home_url( '/locations/#ulu-choh' ) ); ?>">
            <span class="panorama__num" aria-hidden="true">贰</span>
            <div class="panorama__media"><img src="https://cms.perpetual.com.my/assets/images/location/locations-product-uluchoh.png" alt="<?php esc_attr_e( 'Perpetual Memorial Park Ulu Choh', 'pmp' ); ?>" loading="lazy"></div>
            <div class="panorama__body">
              <span class="panorama__meta"><?php esc_html_e( 'Est. 2015 · 10 acres · Pontian', 'pmp' ); ?></span>
              <h3>Ulu Choh <span class="zh" style="font-family:var(--font-zh);font-size:.7em;color:var(--pmp-brand-deep)">乌鲁槽</span></h3>
              <p><?php esc_html_e( 'Six themed columbarium buildings with some 40,000 niches, a crematorium, two funeral parlours and a Tua Pek Kong temple.', 'pmp' ); ?></p>
            </div>
          </a>
          <a class="panorama__item reveal" href="<?php echo esc_url( home_url( '/locations/#ipoh' ) ); ?>">
            <span class="panorama__num" aria-hidden="true">叁</span>
            <div class="panorama__media"><img src="https://cms.perpetual.com.my/assets/images/location/locations-product-ipoh.png" alt="<?php esc_attr_e( 'Perpetual Memorial Park Ipoh', 'pmp' ); ?>" loading="lazy"></div>
            <div class="panorama__body">
              <span class="panorama__meta"><?php esc_html_e( 'Est. 2014 · 50 acres · Perak', 'pmp' ); ?></span>
              <h3>Ipoh <span class="zh" style="font-family:var(--font-zh);font-size:.7em;color:var(--pmp-brand-deep)">怡保</span></h3>
              <p>Fifty acres in the Kinta Valley — 4,000 burial plots, 16,900 niches, and the new Guan Hao Park 观好园.</p>
            </div>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <?php /* Perpetual Care — brand band */ ?>
  <section class="section section--brand">
    <span class="wm" aria-hidden="true">心</span>
    <div class="container">
      <div class="split">
        <div class="reveal">
          <div class="chapter"><b>05</b><span>回馈社会</span></div>
          <h2><?php esc_html_e( 'We give what we take', 'pmp' ); ?></h2>
          <p style="color:rgba(246,241,232,.8);max-width:52ch"><?php esc_html_e( 'Perpetual Care is our giving-back arm, founded in 2010 — donations in kind to orphanages, elderly homes, disability centres and schools around our parks, and dignified funerals given free to those with no one else to provide them.', 'pmp' ); ?></p>
          <a class="btn btn--ghost-light" style="margin-top:12px" href="<?php echo esc_url( home_url( '/perpetual-care/' ) ); ?>"><?php esc_html_e( 'About our giving back', 'pmp' ); ?></a>
        </div>
        <figure class="pullquote reveal" data-delay="100" style="text-align:left;margin:0">
          <blockquote style="font-size:clamp(22px,2.6vw,34px);color:#ffffff">"我们接受，我们给予。 We Give What We Take."
            <span class="zh" style="letter-spacing:.3em">我们接受，我们给予</span>
          </blockquote>
          <figcaption style="color:rgba(246,241,232,.55)"><?php esc_html_e( 'The Perpetual Care programme · since 2010', 'pmp' ); ?></figcaption>
        </figure>
      </div>
    </div>
  </section>

  <?php /* Traditions — editorial teasers */ ?>
  <section class="section section--paper">
    <div class="container">
      <div class="chapter reveal"><b>06</b><span>万富传承</span></div>
      <div class="section-head reveal">
        <h2>Keeping traditions alive <span class="zh">让传统文化『活起来』</span></h2>
        <p><?php esc_html_e( 'From Qingming to funeral rites, our writers and photographers document the customs that give remembrance its meaning — written first in 中文, with English editions for many of the guides.', 'pmp' ); ?></p>
      </div>
      <div class="grid grid--3">
        <a class="panel card reveal" href="<?php echo esc_url( home_url( '/traditions/' ) ); ?>">
          <div class="card__num" aria-hidden="true">清明</div>
          <h3><?php esc_html_e( 'Festivals of remembrance', 'pmp' ); ?></h3>
          <p>Qingming 清明, Ullambana 盂兰节 and the rhythms of the memorial year — what they mean and how families observe them.</p>
          <span class="card__link"><?php esc_html_e( 'Read about festivals', 'pmp' ); ?></span>
        </a>
        <a class="panel card reveal" data-delay="60" href="<?php echo esc_url( home_url( '/traditions/' ) ); ?>">
          <div class="card__num" aria-hidden="true">习俗</div>
          <h3><?php esc_html_e( 'Customs, explained', 'pmp' ); ?></h3>
          <p>Gentle guides to funeral rites, ancestral tablets and offerings — "It's belief, not superstition."</p>
          <span class="card__link"><?php esc_html_e( 'Browse the guides', 'pmp' ); ?></span>
        </a>
        <a class="panel card reveal" data-delay="120" href="<?php echo esc_url( home_url( '/news-events/' ) ); ?>">
          <div class="card__num" aria-hidden="true">法会</div>
          <h3><?php esc_html_e( 'Park ceremonies', 'pmp' ); ?></h3>
          <p><?php esc_html_e( 'Ullambana observances, chanting assemblies and community gatherings across our three parks.', 'pmp' ); ?></p>
          <span class="card__link"><?php esc_html_e( "See what's on", 'pmp' ); ?></span>
        </a>
      </div>
    </div>
  </section>

  <?php /* Closing CTA */ ?>
  <section class="section cta-band" style="padding-bottom:clamp(72px,10vw,140px)">
    <div class="container">
      
      <h2 class="reveal" data-delay="60">Whenever you're ready,<br>we're here</h2>
      <p class="reveal muted" data-delay="120"><?php esc_html_e( 'No appointments, no obligation — a care consultant is a message away, in English, Bahasa Malaysia or 中文.', 'pmp' ); ?></p>
      <div class="hero__actions reveal" data-delay="180">
        <a class="btn btn--primary" href="<?php echo esc_url( $pmp_wa_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat on WhatsApp', 'pmp' ); ?></a>
        <a class="btn btn--secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Plan a park visit', 'pmp' ); ?></a>
      </div>
    </div>
  </section>


<?php
get_footer();

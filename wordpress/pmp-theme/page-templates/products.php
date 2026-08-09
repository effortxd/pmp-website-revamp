<?php
/**
 * Template Name: Products Catalog
 *
 * Full catalogue of resting places grouped by park (Kulai, Ulu Choh, Ipoh)
 * with a client-side filter bar. Ported from the prototype products page.
 *
 * @package pmp
 */

if ( ! function_exists( 'pmp_product_category_label' ) ) {
	/**
	 * Human label for a product category slug.
	 *
	 * @param string $slug Category slug.
	 * @return string
	 */
	function pmp_product_category_label( $slug ) {
		$labels = array(
			'urn-compartment'  => __( 'Urn compartment', 'pmp' ),
			'landed-plot'      => __( 'Landed plot', 'pmp' ),
			'ancestral-tablet' => __( 'Ancestral tablet', 'pmp' ),
		);
		return isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug;
	}
}

if ( ! function_exists( 'pmp_product_type_label' ) ) {
	/**
	 * Human label for a product type slug.
	 *
	 * @param string $slug Type slug.
	 * @return string
	 */
	function pmp_product_type_label( $slug ) {
		$labels = array(
			'single' => __( 'Single', 'pmp' ),
			'double' => __( 'Double', 'pmp' ),
			'family' => __( 'Family', 'pmp' ),
			'other'  => __( 'Other', 'pmp' ),
		);
		return isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug;
	}
}

if ( ! function_exists( 'pmp_render_product_card' ) ) {
	/**
	 * Render one product card using the prototype card markup.
	 *
	 * @param WP_Post $product Product post object.
	 */
	function pmp_render_product_card( $product ) {
		$id      = $product->ID;
		$title   = get_the_title( $id );
		$park    = get_post_meta( $id, '_pmp_park', true );
		$cat     = get_post_meta( $id, '_pmp_category', true );
		$type    = get_post_meta( $id, '_pmp_type', true );
		$name_zh = get_post_meta( $id, '_pmp_name_zh', true );
		$prices  = array(
			__( 'Immediate use', 'pmp' ) => get_post_meta( $id, '_pmp_price_immediate', true ),
			__( 'Pre-planning', 'pmp' )  => get_post_meta( $id, '_pmp_price_preplan', true ),
			__( 'Instalment', 'pmp' )    => get_post_meta( $id, '_pmp_price_instalment', true ),
		);

		$message = sprintf( 'Hello! I would like to learn more about %s at Perpetual Memorial Park.', $title );
		$wa_url  = function_exists( 'pmp_wa_link' ) ? pmp_wa_link( $message ) : 'https://wa.me/60182868889?text=' . rawurlencode( $message );
		?>
		<article class="panel card prod" data-park="<?php echo esc_attr( $park ); ?>" data-cat="<?php echo esc_attr( $cat ); ?>" data-type="<?php echo esc_attr( $type ); ?>">
			<p class="prod__meta"><?php echo esc_html( pmp_product_category_label( $cat ) ); ?> &middot; <?php echo esc_html( pmp_product_type_label( $type ) ); ?></p>
			<h3 class="prod__name"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>" style="color:inherit"><?php echo esc_html( $title ); ?></a><?php if ( $name_zh ) : ?> <span class="zh"><?php echo esc_html( $name_zh ); ?></span><?php endif; ?></h3>
			<div class="prod__prices">
				<?php foreach ( $prices as $label => $value ) : ?>
					<?php if ( '' !== $value ) : ?>
					<div class="pr"><span><?php echo esc_html( $label ); ?></span><b><?php echo esc_html( $value ); ?></b></div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<a class="card__link" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask about this', 'pmp' ); ?></a>
		</article>
		<?php
	}
}

$pmp_products_query = new WP_Query(
	array(
		'post_type'      => 'pmp_product',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);

$pmp_grouped = array(
	'kulai'    => array(),
	'ulu-choh' => array(),
	'ipoh'     => array(),
);

foreach ( $pmp_products_query->posts as $pmp_product_post ) {
	$pmp_park_meta = get_post_meta( $pmp_product_post->ID, '_pmp_park', true );
	if ( isset( $pmp_grouped[ $pmp_park_meta ] ) ) {
		$pmp_grouped[ $pmp_park_meta ][] = $pmp_product_post;
	}
}

$pmp_total = count( $pmp_grouped['kulai'] ) + count( $pmp_grouped['ulu-choh'] ) + count( $pmp_grouped['ipoh'] );

$pmp_park_sections = array(
	'kulai'    => array(
		'class'   => 'section',
		'number'  => '壹',
		'zh'      => '古来',
		'eyebrow' => __( 'Flagship park · Est. 1994 · Freehold', 'pmp' ),
		'title'   => 'Kulai 古来',
	),
	'ulu-choh' => array(
		'class'   => 'section section--paper',
		'number'  => '贰',
		'zh'      => '乌鲁槽',
		'eyebrow' => __( 'Est. 2015 · Columbarium park · Pontian', 'pmp' ),
		'title'   => 'Ulu Choh 乌鲁槽',
	),
	'ipoh'     => array(
		'class'   => 'section',
		'number'  => '叁',
		'zh'      => '怡保',
		'eyebrow' => __( 'Est. 2014 · Kinta Valley · Perak', 'pmp' ),
		'title'   => 'Ipoh 怡保',
	),
);

get_header();
?>
<style>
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

<main id="main">

  <section class="hero hero--page">
    <span class="vmark vmark--dark" aria-hidden="true">万富产品</span>
    <div class="container">
      <div class="hero__inner">
        <nav class="crumbs reveal" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pmp' ); ?>">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pmp' ); ?></a>
          <span aria-hidden="true">&rsaquo;</span>
          <span><?php esc_html_e( 'All Products & Pricing', 'pmp' ); ?></span>
        </nav>
        <span class="eyebrow reveal" data-delay="60"><?php esc_html_e( 'Plan Ahead', 'pmp' ); ?> · 万富产品</span>
        <h1 class="reveal" data-delay="120"><?php esc_html_e( 'Every resting place,', 'pmp' ); ?><br><em><?php esc_html_e( 'honestly priced', 'pmp' ); ?></em></h1>
        <p class="hero__sub reveal" data-delay="180"><?php echo esc_html( sprintf( __( 'All %d published choices across our three parks — with the price shown, the way it should be. Pre-planning prices are lower, and instalment plans run up to five years at 0%% interest.', 'pmp' ), $pmp_total ) ); ?></p>
      </div>
    </div>
  </section>

  <section class="section section--paper" style="padding:26px 0" id="filterbar">
    <div class="container filters">
      <fieldset data-filter="park">
        <legend><?php esc_html_e( 'Park', 'pmp' ); ?></legend>
        <button class="fbtn" type="button" data-value="" aria-pressed="true"><?php esc_html_e( 'All', 'pmp' ); ?></button>
        <button class="fbtn" type="button" data-value="kulai" aria-pressed="false"><?php esc_html_e( 'Kulai', 'pmp' ); ?></button>
        <button class="fbtn" type="button" data-value="ulu-choh" aria-pressed="false"><?php esc_html_e( 'Ulu Choh', 'pmp' ); ?></button>
        <button class="fbtn" type="button" data-value="ipoh" aria-pressed="false"><?php esc_html_e( 'Ipoh', 'pmp' ); ?></button>
      </fieldset>
      <fieldset data-filter="cat">
        <legend><?php esc_html_e( 'Type', 'pmp' ); ?></legend>
        <button class="fbtn" type="button" data-value="" aria-pressed="true"><?php esc_html_e( 'All', 'pmp' ); ?></button>
        <button class="fbtn" type="button" data-value="urn-compartment" aria-pressed="false"><?php esc_html_e( 'Urn compartments', 'pmp' ); ?></button>
        <button class="fbtn" type="button" data-value="landed-plot" aria-pressed="false"><?php esc_html_e( 'Landed plots', 'pmp' ); ?></button>
        <button class="fbtn" type="button" data-value="ancestral-tablet" aria-pressed="false"><?php esc_html_e( 'Ancestral tablets', 'pmp' ); ?></button>
      </fieldset>
      <fieldset data-filter="type">
        <legend><?php esc_html_e( 'For', 'pmp' ); ?></legend>
        <button class="fbtn" type="button" data-value="" aria-pressed="true"><?php esc_html_e( 'All', 'pmp' ); ?></button>
        <button class="fbtn" type="button" data-value="single" aria-pressed="false"><?php esc_html_e( 'Single', 'pmp' ); ?></button>
        <button class="fbtn" type="button" data-value="double" aria-pressed="false"><?php esc_html_e( 'Double', 'pmp' ); ?></button>
        <button class="fbtn" type="button" data-value="family" aria-pressed="false"><?php esc_html_e( 'Family', 'pmp' ); ?></button>
      </fieldset>
      <span class="fcount" aria-live="polite"><b id="fcount-n"><?php echo esc_html( (string) $pmp_total ); ?></b> <?php esc_html_e( 'resting places shown', 'pmp' ); ?></span>
    </div>
  </section>

  <section class="section" style="padding:34px 0 0">
    <div class="container">
      <p class="muted" style="max-width:70ch;font-size:14px"><?php esc_html_e( 'Prices are as published by Perpetual Memorial Park and shown as "from" figures — final pricing depends on zone, level and position. Please confirm current pricing and availability with a care consultant.', 'pmp' ); ?> 价格如有更改，恕不另行通知。</p>
    </div>
  </section>

  <?php foreach ( $pmp_park_sections as $pmp_park_slug => $pmp_section ) : ?>
    <?php
    if ( empty( $pmp_grouped[ $pmp_park_slug ] ) ) {
		continue;
    }
    $pmp_park_count = count( $pmp_grouped[ $pmp_park_slug ] );
    ?>
  <section class="<?php echo esc_attr( $pmp_section['class'] ); ?>" id="<?php echo esc_attr( $pmp_park_slug ); ?>">
    <div class="container">
      <div class="chapter reveal"><b><?php echo esc_html( $pmp_section['number'] ); ?></b><span><?php echo esc_html( $pmp_section['zh'] ); ?></span></div>
      <div class="section-head reveal">
        <span class="eyebrow"><?php echo esc_html( $pmp_section['eyebrow'] ); ?></span>
        <h2><?php echo esc_html( $pmp_section['title'] ); ?> <span style="font-size:.55em;color:var(--pmp-ink-muted);font-family:var(--font-ui);font-weight:600"><?php echo esc_html( sprintf( __( '(%d choices)', 'pmp' ), $pmp_park_count ) ); ?></span></h2>
      </div>
      <div class="grid grid--3 prod-grid">
      <?php foreach ( $pmp_grouped[ $pmp_park_slug ] as $pmp_product_post ) : ?>
        <?php pmp_render_product_card( $pmp_product_post ); ?>
      <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endforeach; ?>

</main>

<script>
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
</script>

<?php
get_footer();

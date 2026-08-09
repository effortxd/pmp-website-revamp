<?php
/**
 * Single template for pmp_product.
 *
 * A simple, dignified product page: title, Chinese name, park pill,
 * published price rows, WhatsApp enquiry and a link back to the catalogue.
 *
 * @package pmp
 */

if ( ! function_exists( 'pmp_products_page_url' ) ) {
	/**
	 * Permalink of the page using the Products Catalog template.
	 *
	 * @return string
	 */
	function pmp_products_page_url() {
		$pages = get_pages(
			array(
				'meta_key'   => '_wp_page_template',
				'meta_value' => 'page-templates/products.php',
				'number'     => 1,
			)
		);
		if ( ! empty( $pages ) ) {
			return get_permalink( $pages[0]->ID );
		}
		return home_url( '/' );
	}
}

if ( ! function_exists( 'pmp_single_park_label' ) ) {
	/**
	 * Bilingual park label for a park slug.
	 *
	 * @param string $slug Park slug.
	 * @return string
	 */
	function pmp_single_park_label( $slug ) {
		$labels = array(
			'kulai'    => 'Kulai 古来',
			'ulu-choh' => 'Ulu Choh 乌鲁槽',
			'ipoh'     => 'Ipoh 怡保',
		);
		return isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug;
	}
}

if ( ! function_exists( 'pmp_single_category_label' ) ) {
	/**
	 * Human label for a product category slug.
	 *
	 * @param string $slug Category slug.
	 * @return string
	 */
	function pmp_single_category_label( $slug ) {
		$labels = array(
			'urn-compartment'  => __( 'Urn compartment', 'pmp' ),
			'landed-plot'      => __( 'Landed plot', 'pmp' ),
			'ancestral-tablet' => __( 'Ancestral tablet', 'pmp' ),
		);
		return isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug;
	}
}

if ( ! function_exists( 'pmp_single_type_label' ) ) {
	/**
	 * Human label for a product type slug.
	 *
	 * @param string $slug Type slug.
	 * @return string
	 */
	function pmp_single_type_label( $slug ) {
		$labels = array(
			'single' => __( 'Single', 'pmp' ),
			'double' => __( 'Double', 'pmp' ),
			'family' => __( 'Family', 'pmp' ),
			'other'  => __( 'Other', 'pmp' ),
		);
		return isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug;
	}
}

get_header();
?>
<style>
  .single-prod { max-width: 680px; }
  .single-prod__pills { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 28px; }
  .single-prod__zh { display: block; font-family: var(--font-zh); font-size: .5em; font-weight: 500; letter-spacing: .3em; color: #f7c463; margin-top: 12px; }
  .single-prod .prod__prices { display: grid; gap: 9px; margin: 0 0 30px; }
  .single-prod .pr { display: flex; justify-content: space-between; gap: 12px; font-size: 15px; color: var(--pmp-ink-muted); border-top: 1px dashed var(--pmp-line); padding-top: 9px; }
  .single-prod .pr b { font-family: var(--font-display); font-size: 19px; font-weight: 600; color: var(--pmp-forest-deep); white-space: nowrap; }
  .single-prod__actions { display: flex; flex-wrap: wrap; gap: 16px; align-items: center; margin-top: 34px; }
  .single-prod__back { font-size: 12px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--pmp-bronze-dark); }
  .single-prod__note { font-size: 13.5px; margin-top: 26px; }
</style>

<main id="main">

<?php while ( have_posts() ) : ?>
	<?php
	the_post();
	$pmp_id      = get_the_ID();
	$pmp_park    = get_post_meta( $pmp_id, '_pmp_park', true );
	$pmp_cat     = get_post_meta( $pmp_id, '_pmp_category', true );
	$pmp_type    = get_post_meta( $pmp_id, '_pmp_type', true );
	$pmp_name_zh = get_post_meta( $pmp_id, '_pmp_name_zh', true );
	$pmp_prices  = array(
		__( 'Immediate use', 'pmp' ) => get_post_meta( $pmp_id, '_pmp_price_immediate', true ),
		__( 'Pre-planning', 'pmp' )  => get_post_meta( $pmp_id, '_pmp_price_preplan', true ),
		__( 'Instalment', 'pmp' )    => get_post_meta( $pmp_id, '_pmp_price_instalment', true ),
	);

	$pmp_message = sprintf( 'Hello! I would like to learn more about %s at Perpetual Memorial Park.', get_the_title() );
	$pmp_wa_url  = function_exists( 'pmp_wa_link' ) ? pmp_wa_link( $pmp_message ) : 'https://wa.me/60182868889?text=' . rawurlencode( $pmp_message );
	?>

  <section class="hero hero--page">
    <span class="vmark vmark--dark" aria-hidden="true">万富产品</span>
    <div class="container">
      <div class="hero__inner">
        <nav class="crumbs reveal" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pmp' ); ?>">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pmp' ); ?></a>
          <span aria-hidden="true">&rsaquo;</span>
          <a href="<?php echo esc_url( pmp_products_page_url() ); ?>"><?php esc_html_e( 'All Products & Pricing', 'pmp' ); ?></a>
          <span aria-hidden="true">&rsaquo;</span>
          <span><?php the_title(); ?></span>
        </nav>
        <span class="eyebrow reveal" data-delay="60"><?php esc_html_e( 'Plan Ahead', 'pmp' ); ?> · 万富产品</span>
        <h1 class="reveal" data-delay="120"><?php the_title(); ?><?php if ( $pmp_name_zh ) : ?><span class="single-prod__zh"><?php echo esc_html( $pmp_name_zh ); ?></span><?php endif; ?></h1>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container single-prod">
      <div class="single-prod__pills">
        <?php if ( $pmp_park ) : ?>
        <span class="pill"><?php echo esc_html( pmp_single_park_label( $pmp_park ) ); ?></span>
        <?php endif; ?>
        <?php if ( $pmp_cat ) : ?>
        <span class="pill pill--sage"><?php echo esc_html( pmp_single_category_label( $pmp_cat ) ); ?><?php if ( $pmp_type ) : ?> &middot; <?php echo esc_html( pmp_single_type_label( $pmp_type ) ); ?><?php endif; ?></span>
        <?php endif; ?>
      </div>

      <div class="prod__prices">
        <?php foreach ( $pmp_prices as $pmp_label => $pmp_value ) : ?>
          <?php if ( '' !== $pmp_value ) : ?>
        <div class="pr"><span><?php echo esc_html( $pmp_label ); ?></span><b><?php echo esc_html( $pmp_value ); ?></b></div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>

      <?php the_content(); ?>

      <p class="muted single-prod__note"><?php esc_html_e( 'Prices are as published and shown as "from" figures — final pricing depends on zone, level and position. Please confirm current pricing and availability with a care consultant.', 'pmp' ); ?> 价格如有更改，恕不另行通知。</p>

      <div class="single-prod__actions">
        <a class="btn btn--primary" href="<?php echo esc_url( $pmp_wa_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat with a care consultant', 'pmp' ); ?></a>
        <a class="single-prod__back" href="<?php echo esc_url( pmp_products_page_url() ); ?>">&larr; <?php esc_html_e( 'All Products & Pricing', 'pmp' ); ?></a>
      </div>
    </div>
  </section>

<?php endwhile; ?>

</main>

<?php
get_footer();

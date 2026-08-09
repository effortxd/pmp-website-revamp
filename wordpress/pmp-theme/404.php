<?php
/**
 * Template for the not-found page.
 *
 * @package pmp
 */

get_header();

$pmp_hotline = get_theme_mod( 'pmp_hotline', '1300 88 8889' );
$pmp_wa_url  = pmp_wa_link( __( 'Hello! I was looking for something on the Perpetual Memorial Park website and could not find it. Could you point me the right way?', 'pmp' ) );
?>

<section class="hero hero--page">
	<span class="vmark vmark--dark" aria-hidden="true">万富山庄</span>
	<div class="container">
		<div class="hero__inner">
			<nav class="crumbs reveal" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pmp' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pmp' ); ?></a>
				<span aria-hidden="true">›</span>
				<span><?php esc_html_e( 'Page not found', 'pmp' ); ?></span>
			</nav>
			<span class="eyebrow reveal" data-delay="60"><?php esc_html_e( 'Page not found', 'pmp' ); ?> · 404</span>
			<h1 class="reveal" data-delay="120"><?php esc_html_e( 'This page has', 'pmp' ); ?> <em><?php esc_html_e( 'quietly moved on', 'pmp' ); ?></em></h1>
			<p class="hero__sub reveal" data-delay="180"><?php esc_html_e( 'The page you were looking for may have been renamed or retired. Everything else remains exactly where it should be — and we are happy to walk you back.', 'pmp' ); ?></p>
			<div class="hero__actions reveal" data-delay="240">
				<a class="btn btn--primary" href="<?php echo esc_url( $pmp_wa_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat with a care consultant', 'pmp' ); ?></a>
				<a class="btn btn--ghost-light" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return to the homepage', 'pmp' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="section section--paper">
	<div class="container">
		<div class="section-head">
			<h2><?php esc_html_e( 'If you were searching for something in particular', 'pmp' ); ?></h2>
			<p>
				<?php
				printf(
					/* translators: %s: hotline phone number. */
					esc_html__( 'A care consultant can point you the right way within minutes — send us a message on WhatsApp, or call our hotline at %s. Parks are open 9am–5pm, every day.', 'pmp' ),
					'<a href="tel:' . esc_attr( preg_replace( '/\s+/', '', $pmp_hotline ) ) . '">' . esc_html( $pmp_hotline ) . '</a>'
				);
				?>
			</p>
		</div>
		<a class="tlink" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'pmp' ); ?></a>
	</div>
</section>

<?php
get_footer();

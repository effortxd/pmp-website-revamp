<?php
/**
 * Perpetual Memorial Park theme bootstrap.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PMP_THEME_VERSION', '1.0.0' );

/**
 * Theme setup: supports, menus.
 */
function pmp_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'width'       => 66,
			'height'      => 91,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'pmp' ),
		)
	);
}
add_action( 'after_setup_theme', 'pmp_setup' );

/**
 * Early head output, printed before enqueued styles to mirror the static head:
 * font preconnects and the js-gate / splash-seen class script.
 */
function pmp_head_early() {
	?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<script>document.documentElement.classList.add('js');try{if(sessionStorage.getItem('pmpSplash'))document.documentElement.classList.add('splash-seen');else sessionStorage.setItem('pmpSplash','1')}catch(e){}</script>
	<?php
}
add_action( 'wp_head', 'pmp_head_early', 0 );

/**
 * Enqueue fonts, stylesheet and behaviour script.
 */
function pmp_enqueue_assets() {
	wp_enqueue_style(
		'pmp-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Inter:wght@400;500;600;700;800&family=Ma+Shan+Zheng&family=Noto+Serif+SC:wght@500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'pmp-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'pmp-fonts' ),
		PMP_THEME_VERSION
	);

	wp_enqueue_script(
		'pmp-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		PMP_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'pmp_enqueue_assets' );

/**
 * Customizer: contact details used across the topbar, footer and CTAs.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function pmp_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'pmp_contact',
		array(
			'title'    => __( 'Contact Details', 'pmp' ),
			'priority' => 30,
		)
	);

	$settings = array(
		'pmp_hotline'  => array(
			'default' => '1300 88 8889',
			'label'   => __( 'Hotline', 'pmp' ),
		),
		'pmp_whatsapp' => array(
			'default' => '60182868889',
			'label'   => __( 'WhatsApp number (digits only, with country code)', 'pmp' ),
		),
		'pmp_email'    => array(
			'default' => 'info@perpetual.com.my',
			'label'   => __( 'Email address', 'pmp' ),
		),
		'pmp_hours'    => array(
			'default' => 'Parks open 9am–5pm, every day',
			'label'   => __( 'Opening hours line', 'pmp' ),
		),
	);

	foreach ( $settings as $id => $args ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $args['default'],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'section' => 'pmp_contact',
				'label'   => $args['label'],
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'pmp_customize_register' );

/**
 * Read a theme contact setting with its shipped default.
 *
 * @param string $key Setting id (pmp_hotline, pmp_whatsapp, pmp_email, pmp_hours).
 * @return string
 */
function pmp_setting( $key ) {
	$defaults = array(
		'pmp_hotline'  => '1300 88 8889',
		'pmp_whatsapp' => '60182868889',
		'pmp_email'    => 'info@perpetual.com.my',
		'pmp_hours'    => 'Parks open 9am–5pm, every day',
	);

	$default = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return (string) get_theme_mod( $key, $default );
}

/**
 * Build a WhatsApp chat link for the configured number.
 *
 * @param string $message Optional prefilled message; the standard enquiry line when empty.
 * @return string
 */
function pmp_wa_link( $message = '' ) {
	$number = preg_replace( '/\D+/', '', pmp_setting( 'pmp_whatsapp' ) );

	if ( '' === $message ) {
		$message = __( 'Hello! I would like to learn more about Perpetual Memorial Park.', 'pmp' );
	}

	return 'https://wa.me/' . $number . '?text=' . rawurlencode( $message );
}

if ( ! function_exists( 'pmp_nav_fallback' ) ) {
	/**
	 * Primary menu fallback: the static navigation from the design, including
	 * the Plan Ahead dropdown group.
	 */
	function pmp_nav_fallback() {
		?>
		<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'pmp' ); ?></a>
		<div class="nav__group">
			<button type="button" aria-expanded="false" aria-controls="plan-ahead-menu"><?php esc_html_e( 'Plan Ahead', 'pmp' ); ?>
				<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
			</button>
			<div class="nav__menu" id="plan-ahead-menu">
				<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'All Products & Pricing', 'pmp' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/landed-plots/' ) ); ?>"><?php esc_html_e( 'Landed Burial Plots', 'pmp' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/urn-compartments/' ) ); ?>"><?php esc_html_e( 'Urn Compartments', 'pmp' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/heng-ding-lou/' ) ); ?>"><?php esc_html_e( 'HDL · Heng Ding Lou', 'pmp' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/promotions/' ) ); ?>"><?php esc_html_e( 'Promotions', 'pmp' ); ?></a>
			</div>
		</div>
		<a href="<?php echo esc_url( home_url( '/locations/' ) ); ?>"><?php esc_html_e( 'Our Parks', 'pmp' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/traditions/' ) ); ?>"><?php esc_html_e( 'Traditions', 'pmp' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/news-events/' ) ); ?>"><?php esc_html_e( 'News & Events', 'pmp' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/perpetual-care/' ) ); ?>"><?php esc_html_e( 'Perpetual Care', 'pmp' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php esc_html_e( 'FAQ', 'pmp' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'pmp' ); ?></a>
		<?php
	}
}

require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/meta-boxes.php';
require get_template_directory() . '/inc/import-products.php';

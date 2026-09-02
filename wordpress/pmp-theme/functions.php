<?php
/**
 * Perpetual Memorial Park theme bootstrap.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PMP_THEME_VERSION', '1.2.0' );

/**
 * Load the theme's translations.
 *
 * The Chinese catalogue in languages/ is built from the approved wording of
 * the prototype's own zh/ pages by scripts/build-translations.py.
 */
function pmp_load_textdomain() {
	// WordPress keeps one catalogue per text domain, so a second load is a
	// no-op until the first is dropped -- which is exactly what a language
	// change needs.
	if ( is_textdomain_loaded( 'pmp' ) ) {
		unload_textdomain( 'pmp' );
	}

	load_theme_textdomain( 'pmp', get_template_directory() . '/languages' );
}

/*
 * Polylang settles the language from the URL before after_setup_theme when the
 * permalink carries it, but only from the query afterwards when it does not --
 * a ?page_id= link, a preview, a page set as the front page. It changes the
 * locale through the locale filter, so no action announces it; loading again
 * once the query is parsed is what covers both cases.
 */
add_action( 'wp', 'pmp_load_textdomain', 1 );

/**
 * Theme setup: supports, menus.
 */
function pmp_setup() {
	pmp_load_textdomain();

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'pmp' ),
		)
	);
}
add_action( 'after_setup_theme', 'pmp_setup' );

/**
 * Enqueue fonts, stylesheet and behaviour script.
 */
function pmp_enqueue_assets() {
	wp_enqueue_style(
		'pmp-fonts',
		'https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;700;900&family=Noto+Sans+SC:wght@300;400;500;700&display=swap',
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
 * Default social preview image, overridden by a page's featured image.
 *
 * @return string
 */
function pmp_share_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
		if ( $src ) {
			return $src[0];
		}
	}

	return 'https://cms.perpetual.com.my/assets/images/heng-ding-lou/1k_PMP-Garden-Visual-1.jpg';
}

/**
 * Open Graph tags so shared links (WhatsApp is the primary channel) preview well.
 */
function pmp_open_graph() {
	$title = wp_get_document_title();
	$desc  = get_bloginfo( 'description' );

	if ( is_singular() ) {
		$excerpt = get_the_excerpt();
		if ( $excerpt ) {
			$desc = $excerpt;
		}
	}

	printf(
		'<meta name="theme-color" content="#8a3200">' . "\n" .
		'<meta property="og:type" content="website">' . "\n" .
		'<meta property="og:site_name" content="%s">' . "\n" .
		'<meta property="og:title" content="%s">' . "\n" .
		'<meta property="og:description" content="%s">' . "\n" .
		'<meta property="og:image" content="%s">' . "\n" .
		'<meta property="og:url" content="%s">' . "\n" .
		'<meta property="og:locale" content="en_MY">' . "\n",
		esc_attr( get_bloginfo( 'name' ) ),
		esc_attr( $title ),
		esc_attr( wp_strip_all_tags( $desc ) ),
		esc_url( pmp_share_image() ),
		esc_url( home_url( add_query_arg( array() ) ) )
	);
}
add_action( 'wp_head', 'pmp_open_graph', 5 );

/**
 * Organization structured data, emitted on the front page only.
 */
function pmp_structured_data() {
	if ( ! is_front_page() ) {
		return;
	}

	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Organization',
		'name'        => get_bloginfo( 'name' ),
		'alternateName' => '万富山庄',
		'url'         => home_url( '/' ),
		'logo'        => get_template_directory_uri() . '/assets/img/perpetual.svg',
		'foundingDate' => '1994',
		'email'       => pmp_setting( 'pmp_email' ),
		'telephone'   => pmp_setting( 'pmp_hotline' ),
		'sameAs'      => array(
			'https://www.facebook.com/PerpetualMemorialParkBerhad',
			'https://www.instagram.com/perpetual.memorial.park/',
			'https://www.youtube.com/@perpetualmemorialpark',
			'https://www.tiktok.com/@perpetual_2023',
			'https://www.xiaohongshu.com/user/profile/62dd64f7000000001e01ec5f',
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'pmp_structured_data', 6 );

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
		'pmp_zh_url'   => array(
			'default' => 'https://www.perpetual.com.my/',
			'label'   => __( 'Chinese site URL (topbar 中文 link)', 'pmp' ),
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

require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/meta-boxes.php';
require get_template_directory() . '/inc/import-products.php';
require get_template_directory() . '/inc/import-media.php';
require get_template_directory() . '/inc/import-content.php';
require get_template_directory() . '/inc/customizer-home.php';
require get_template_directory() . '/inc/render.php';

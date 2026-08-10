<?php
/**
 * Theme header: document head, top bar, brand plaque and primary navigation.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'PMP_Nav_Walker' ) ) {
	/**
	 * Renders menu items as flat anchors, with second-level items inside
	 * a .nav__group dropdown, matching the theme stylesheet and script.
	 */
	class PMP_Nav_Walker extends Walker_Nav_Menu {

		/**
		 * ID attribute of the dropdown panel currently being rendered.
		 *
		 * @var string
		 */
		private $menu_panel_id = '';

		/**
		 * Opens the dropdown panel for a parent item.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   wp_nav_menu() arguments.
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			if ( 0 === $depth ) {
				$output .= '<div class="nav__menu" id="' . esc_attr( $this->menu_panel_id ) . '">';
			}
		}

		/**
		 * Closes the dropdown panel.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   wp_nav_menu() arguments.
		 */
		public function end_lvl( &$output, $depth = 0, $args = null ) {
			if ( 0 === $depth ) {
				$output .= '</div>';
			}
		}

		/**
		 * Outputs a single menu item.
		 *
		 * @param string   $output Passed by reference.
		 * @param WP_Post  $item   Menu item data object.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   wp_nav_menu() arguments.
		 * @param int      $id     Current item ID.
		 */
		public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
			$classes      = (array) $item->classes;
			$has_children = in_array( 'menu-item-has-children', $classes, true );
			$title        = apply_filters( 'the_title', $item->title, $item->ID );
			$url          = ! empty( $item->url ) ? $item->url : '#';

			if ( 0 === $depth && $has_children ) {
				$this->menu_panel_id = 'nav-menu-' . (int) $item->ID;

				$output .= '<div class="nav__group">';
				$output .= '<button type="button" aria-expanded="false" aria-controls="' . esc_attr( $this->menu_panel_id ) . '">' . esc_html( $title );
				$output .= '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
				$output .= '</button>';
				return;
			}

			$current = $item->current ? ' aria-current="page"' : '';
			$output .= '<a href="' . esc_url( $url ) . '"' . $current . '>' . esc_html( $title ) . '</a>';
		}

		/**
		 * Closes the .nav__group wrapper after a parent item's dropdown.
		 *
		 * @param string   $output Passed by reference.
		 * @param WP_Post  $item   Menu item data object.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   wp_nav_menu() arguments.
		 */
		public function end_el( &$output, $item, $depth = 0, $args = null ) {
			if ( 0 === $depth && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
				$output .= '</div>';
			}
		}
	}
}

if ( ! function_exists( 'pmp_primary_nav_fallback' ) ) {
	/**
	 * Static primary navigation shown until a menu is assigned to the
	 * 'primary' location.
	 */
	function pmp_primary_nav_fallback() {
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

$pmp_hotline = get_theme_mod( 'pmp_hotline', '1300 88 8889' );
$pmp_email   = get_theme_mod( 'pmp_email', 'info@perpetual.com.my' );
$pmp_hours   = get_theme_mod( 'pmp_hours', 'Parks open 9am–5pm, every day' );
$pmp_tel     = preg_replace( '/[^0-9+]/', '', $pmp_hotline );
$pmp_wa_url  = pmp_wa_link( 'Hello! I would like to learn more about Perpetual Memorial Park.' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#8a3200">
<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/favicon.ico' ); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<script>document.documentElement.classList.add('js')</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main" style="position:absolute;left:-9999px;top:0;background:#8a3200;color:#fff;padding:10px 18px;z-index:100;" onfocus="this.style.left='0'" onblur="this.style.left='-9999px'"><?php esc_html_e( 'Skip to content', 'pmp' ); ?></a>

<?php if ( is_front_page() ) : ?>
<div class="splash" id="splash" aria-hidden="true">
  <div class="splash__base"></div>
  <div class="splash__reveal"></div>
</div>
<?php endif; ?>

<div class="topbar">
  <div class="container topbar__inner">
    <a href="<?php echo esc_url( 'tel:' . $pmp_tel ); ?>"><?php echo esc_html( $pmp_hotline ); ?></a>
    <a class="topbar__hide-sm" href="<?php echo esc_url( 'mailto:' . $pmp_email ); ?>"><?php echo esc_html( $pmp_email ); ?></a>
    <span class="topbar__hide-sm"><?php echo esc_html( $pmp_hours ); ?></span>
    <span class="topbar__spacer"></span>
    <nav class="lang" aria-label="<?php esc_attr_e( 'Language', 'pmp' ); ?>">
      <span aria-current="true"><?php esc_html_e( 'EN', 'pmp' ); ?></span>
      <a href="<?php echo esc_url( get_theme_mod( 'pmp_zh_url', 'https://www.perpetual.com.my/' ) ); ?>" lang="zh">中文</a>
    </nav>
  </div>
</div>

<header class="site-header">
  <div class="container site-header__inner">
    <a class="brand-plaque" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Perpetual Memorial Park 万富山庄 home', 'pmp' ); ?>"><span class="sr-only" style="position:absolute;left:-9999px">Perpetual Memorial Park 万富山庄</span></a>

    <nav class="nav" id="nav" aria-label="<?php esc_attr_e( 'Main', 'pmp' ); ?>">
      <?php
      wp_nav_menu(
        array(
          'theme_location' => 'primary',
          'container'      => false,
          'items_wrap'     => '%3$s',
          'depth'          => 2,
          'walker'         => new PMP_Nav_Walker(),
          'fallback_cb'    => 'pmp_primary_nav_fallback',
        )
      );
      ?>
    </nav>

    <a class="btn btn--primary btn--small header-cta" href="<?php echo esc_url( $pmp_wa_url ); ?>" target="_blank" rel="noopener">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07a8.2 8.2 0 0 1-2.4-1.49 9 9 0 0 1-1.66-2.07c-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.2 5.1 4.49.71.3 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35Z"/><path d="M12.04 2a9.9 9.9 0 0 0-8.55 14.9L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01A9.94 9.94 0 0 0 22 11.92 9.9 9.9 0 0 0 12.04 2Zm5.82 15.74a8.25 8.25 0 0 1-5.82 2.42 8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.23 8.23 0 1 1 12.8 1.44Z"/></svg>
      <?php esc_html_e( 'WhatsApp Us', 'pmp' ); ?>
    </a>

    <button class="nav__toggle" aria-expanded="false" aria-controls="nav" aria-label="<?php esc_attr_e( 'Menu', 'pmp' ); ?>">
      <svg class="wave-icon" width="40" height="26" viewBox="0 0 40 26" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M2 6c5-3.2 9-3.2 14 0s9 3.2 14 0"/><path d="M2 14c5-3.2 9-3.2 14 0s9 3.2 14 0"/><path d="M2 22c5-3.2 9-3.2 14 0s9 3.2 14 0"/></svg>
    </button>
  </div>
</header>

<main id="main">

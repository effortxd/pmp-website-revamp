<?php
/**
 * Custom post type registrations.
 *
 * Registers the Product, Promotion, Park, Hall and FAQ post types used across
 * the theme, plus the News and Traditions categories on the native post type.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme's custom post types.
 */
function pmp_register_post_types() {

	$product_labels = array(
		'name'                  => __( 'Products', 'pmp' ),
		'singular_name'         => __( 'Product', 'pmp' ),
		'menu_name'             => __( 'Products', 'pmp' ),
		'name_admin_bar'        => __( 'Product', 'pmp' ),
		'add_new'               => __( 'Add New', 'pmp' ),
		'add_new_item'          => __( 'Add New Product', 'pmp' ),
		'new_item'              => __( 'New Product', 'pmp' ),
		'edit_item'             => __( 'Edit Product', 'pmp' ),
		'view_item'             => __( 'View Product', 'pmp' ),
		'all_items'             => __( 'All Products', 'pmp' ),
		'search_items'          => __( 'Search Products', 'pmp' ),
		'not_found'             => __( 'No products found.', 'pmp' ),
		'not_found_in_trash'    => __( 'No products found in Trash.', 'pmp' ),
		'featured_image'        => __( 'Product Image', 'pmp' ),
		'set_featured_image'    => __( 'Set product image', 'pmp' ),
		'remove_featured_image' => __( 'Remove product image', 'pmp' ),
		'use_featured_image'    => __( 'Use as product image', 'pmp' ),
	);

	register_post_type(
		'pmp_product',
		array(
			'labels'          => $product_labels,
			'description'     => __( 'Resting places offered across the Perpetual Memorial Park locations.', 'pmp' ),
			'public'          => true,
			'has_archive'     => false,
			'menu_position'   => 20,
			'menu_icon'       => 'dashicons-portfolio',
			'supports'        => array( 'title', 'editor', 'thumbnail' ),
			'rewrite'         => array( 'slug' => 'product', 'with_front' => false ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'show_in_rest'    => false,
		)
	);

	$promotion_labels = array(
		'name'               => __( 'Promotions', 'pmp' ),
		'singular_name'      => __( 'Promotion', 'pmp' ),
		'menu_name'          => __( 'Promotions', 'pmp' ),
		'name_admin_bar'     => __( 'Promotion', 'pmp' ),
		'add_new'            => __( 'Add New', 'pmp' ),
		'add_new_item'       => __( 'Add New Promotion', 'pmp' ),
		'new_item'           => __( 'New Promotion', 'pmp' ),
		'edit_item'          => __( 'Edit Promotion', 'pmp' ),
		'view_item'          => __( 'View Promotion', 'pmp' ),
		'all_items'          => __( 'All Promotions', 'pmp' ),
		'search_items'       => __( 'Search Promotions', 'pmp' ),
		'not_found'          => __( 'No promotions found.', 'pmp' ),
		'not_found_in_trash' => __( 'No promotions found in Trash.', 'pmp' ),
	);

	register_post_type(
		'pmp_promotion',
		array(
			'labels'          => $promotion_labels,
			'description'     => __( 'Current offers and campaigns for the Perpetual Memorial Park locations.', 'pmp' ),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'has_archive'     => false,
			'menu_position'   => 21,
			'menu_icon'       => 'dashicons-megaphone',
			'supports'        => array( 'title', 'editor' ),
			'rewrite'         => false,
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'show_in_rest'    => false,
		)
	);

	$park_labels = array(
		'name'                  => __( 'Parks', 'pmp' ),
		'singular_name'         => __( 'Park', 'pmp' ),
		'menu_name'             => __( 'Parks', 'pmp' ),
		'name_admin_bar'        => __( 'Park', 'pmp' ),
		'add_new'               => __( 'Add New', 'pmp' ),
		'add_new_item'          => __( 'Add New Park', 'pmp' ),
		'new_item'              => __( 'New Park', 'pmp' ),
		'edit_item'             => __( 'Edit Park', 'pmp' ),
		'view_item'             => __( 'View Park', 'pmp' ),
		'all_items'             => __( 'All Parks', 'pmp' ),
		'search_items'          => __( 'Search Parks', 'pmp' ),
		'not_found'             => __( 'No parks found.', 'pmp' ),
		'not_found_in_trash'    => __( 'No parks found in Trash.', 'pmp' ),
		'featured_image'        => __( 'Park Image', 'pmp' ),
		'set_featured_image'    => __( 'Set park image', 'pmp' ),
		'remove_featured_image' => __( 'Remove park image', 'pmp' ),
		'use_featured_image'    => __( 'Use as park image', 'pmp' ),
	);

	register_post_type(
		'pmp_park',
		array(
			'labels'          => $park_labels,
			'description'     => __( 'The memorial parks families can visit, with their addresses, directions and opening hours.', 'pmp' ),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'has_archive'     => false,
			'menu_position'   => 22,
			'menu_icon'       => 'dashicons-palmtree',
			'supports'        => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'rewrite'         => false,
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'show_in_rest'    => true,
		)
	);

	$hall_labels = array(
		'name'                  => __( 'Halls', 'pmp' ),
		'singular_name'         => __( 'Hall', 'pmp' ),
		'menu_name'             => __( 'Halls', 'pmp' ),
		'name_admin_bar'        => __( 'Hall', 'pmp' ),
		'add_new'               => __( 'Add New', 'pmp' ),
		'add_new_item'          => __( 'Add New Hall', 'pmp' ),
		'new_item'              => __( 'New Hall', 'pmp' ),
		'edit_item'             => __( 'Edit Hall', 'pmp' ),
		'view_item'             => __( 'View Hall', 'pmp' ),
		'all_items'             => __( 'All Halls', 'pmp' ),
		'search_items'          => __( 'Search Halls', 'pmp' ),
		'not_found'             => __( 'No halls found.', 'pmp' ),
		'not_found_in_trash'    => __( 'No halls found in Trash.', 'pmp' ),
		'featured_image'        => __( 'Hall Image', 'pmp' ),
		'set_featured_image'    => __( 'Set hall image', 'pmp' ),
		'remove_featured_image' => __( 'Remove hall image', 'pmp' ),
		'use_featured_image'    => __( 'Use as hall image', 'pmp' ),
	);

	register_post_type(
		'pmp_hall',
		array(
			'labels'          => $hall_labels,
			'description'     => __( 'Columbarium halls within the memorial parks.', 'pmp' ),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'has_archive'     => false,
			'menu_position'   => 23,
			'menu_icon'       => 'dashicons-building',
			'supports'        => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'rewrite'         => false,
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'show_in_rest'    => true,
		)
	);

	$faq_labels = array(
		'name'               => __( 'FAQs', 'pmp' ),
		'singular_name'      => __( 'FAQ', 'pmp' ),
		'menu_name'          => __( 'FAQs', 'pmp' ),
		'name_admin_bar'     => __( 'FAQ', 'pmp' ),
		'add_new'            => __( 'Add New', 'pmp' ),
		'add_new_item'       => __( 'Add New FAQ', 'pmp' ),
		'new_item'           => __( 'New FAQ', 'pmp' ),
		'edit_item'          => __( 'Edit FAQ', 'pmp' ),
		'view_item'          => __( 'View FAQ', 'pmp' ),
		'all_items'          => __( 'All FAQs', 'pmp' ),
		'search_items'       => __( 'Search FAQs', 'pmp' ),
		'not_found'          => __( 'No FAQs found.', 'pmp' ),
		'not_found_in_trash' => __( 'No FAQs found in Trash.', 'pmp' ),
	);

	register_post_type(
		'pmp_faq',
		array(
			'labels'          => $faq_labels,
			'description'     => __( 'Questions families ask most, grouped by topic.', 'pmp' ),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'has_archive'     => false,
			'menu_position'   => 24,
			'menu_icon'       => 'dashicons-editor-help',
			'supports'        => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'rewrite'         => false,
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'show_in_rest'    => true,
		)
	);
}
add_action( 'init', 'pmp_register_post_types' );

/**
 * The post types the theme manages, used for the Polylang registration.
 *
 * @return array Post type slugs.
 */
function pmp_translatable_post_types() {
	return array( 'pmp_product', 'pmp_promotion', 'pmp_park', 'pmp_hall', 'pmp_faq' );
}

/**
 * Mark every theme post type translatable in Polylang.
 *
 * Translation is part of the content model rather than an editor preference,
 * so the types are forced on and hidden from the Polylang settings screen.
 *
 * @param array $post_types  Post types Polylang handles.
 * @param bool  $is_settings Whether the list is being built for the settings screen.
 * @return array
 */
function pmp_polylang_post_types( $post_types, $is_settings ) {
	foreach ( pmp_translatable_post_types() as $post_type ) {
		if ( $is_settings ) {
			unset( $post_types[ $post_type ] );
		} else {
			$post_types[ $post_type ] = $post_type;
		}
	}

	return $post_types;
}
add_filter( 'pll_get_post_types', 'pmp_polylang_post_types', 10, 2 );

/**
 * The categories News and Traditions entries live in.
 *
 * @return array Slug => label pairs.
 */
function pmp_post_category_slugs() {
	return array(
		'news'       => __( 'News', 'pmp' ),
		'traditions' => __( 'Traditions', 'pmp' ),
	);
}

/**
 * Create the News and Traditions categories on the native post type if absent.
 *
 * Runs in the admin only, and stops checking once both terms exist.
 */
function pmp_ensure_post_categories() {
	if ( 'done' === get_option( 'pmp_default_categories' ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	$created = true;

	foreach ( pmp_post_category_slugs() as $slug => $name ) {
		if ( term_exists( $slug, 'category' ) ) {
			continue;
		}

		$term = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );

		if ( is_wp_error( $term ) ) {
			$created = false;
		}
	}

	if ( $created ) {
		update_option( 'pmp_default_categories', 'done', false );
	}
}
add_action( 'admin_init', 'pmp_ensure_post_categories' );

/**
 * Flush rewrite rules once after the theme is activated so the new
 * post type permalinks resolve without a manual settings save.
 */
function pmp_flush_rewrite_on_activation() {
	pmp_register_post_types();
	pmp_ensure_post_categories();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'pmp_flush_rewrite_on_activation' );

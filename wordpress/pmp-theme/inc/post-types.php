<?php
/**
 * Custom post type registrations.
 *
 * Registers the Product and Promotion post types used across the theme.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the pmp_product and pmp_promotion post types.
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
			'public'          => true,
			'has_archive'     => false,
			'menu_position'   => 21,
			'menu_icon'       => 'dashicons-megaphone',
			'supports'        => array( 'title', 'editor' ),
			'rewrite'         => array( 'slug' => 'promotion', 'with_front' => false ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'show_in_rest'    => false,
		)
	);
}
add_action( 'init', 'pmp_register_post_types' );

/**
 * Flush rewrite rules once after the theme is activated so the new
 * post type permalinks resolve without a manual settings save.
 */
function pmp_flush_rewrite_on_activation() {
	pmp_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'pmp_flush_rewrite_on_activation' );

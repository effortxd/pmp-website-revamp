<?php
/**
 * Classic meta boxes for the Product and Promotion post types.
 *
 * Handles the detail fields shown on product cards (park, category, type,
 * pricing, Chinese name, status, source URL) and the park assignment for
 * promotions, plus the matching admin list columns.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Park choices shared by products and promotions.
 *
 * @return array Slug => label pairs.
 */
function pmp_meta_park_options() {
	return array(
		'kulai'    => __( 'Kulai', 'pmp' ),
		'ulu-choh' => __( 'Ulu Choh', 'pmp' ),
		'ipoh'     => __( 'Ipoh', 'pmp' ),
	);
}

/**
 * Product category choices.
 *
 * @return array Slug => label pairs.
 */
function pmp_meta_category_options() {
	return array(
		'urn-compartment'  => __( 'Urn Compartment', 'pmp' ),
		'landed-plot'      => __( 'Landed Plot', 'pmp' ),
		'ancestral-tablet' => __( 'Ancestral Tablet', 'pmp' ),
	);
}

/**
 * Product type choices.
 *
 * @return array Slug => label pairs.
 */
function pmp_meta_type_options() {
	return array(
		'single' => __( 'Single', 'pmp' ),
		'double' => __( 'Double', 'pmp' ),
		'family' => __( 'Family', 'pmp' ),
		'other'  => __( 'Other', 'pmp' ),
	);
}

/**
 * Register the meta boxes for both post types.
 */
function pmp_add_meta_boxes() {
	add_meta_box(
		'pmp_product_details',
		__( 'Product Details', 'pmp' ),
		'pmp_render_product_meta_box',
		'pmp_product',
		'normal',
		'high'
	);

	add_meta_box(
		'pmp_promotion_details',
		__( 'Promotion Details', 'pmp' ),
		'pmp_render_promotion_meta_box',
		'pmp_promotion',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'pmp_add_meta_boxes' );

/**
 * Print a select control for a meta field.
 *
 * @param string $key     Meta key.
 * @param string $label   Field label.
 * @param array  $options Slug => label pairs.
 * @param string $value   Current value.
 */
function pmp_meta_select_field( $key, $label, $options, $value ) {
	$field_id = ltrim( $key, '_' );
	?>
	<p>
		<label for="<?php echo esc_attr( $field_id ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
		<select id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $key ); ?>">
			<option value=""><?php esc_html_e( '— Select —', 'pmp' ); ?></option>
			<?php foreach ( $options as $slug => $option_label ) : ?>
				<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $value, $slug ); ?>><?php echo esc_html( $option_label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

/**
 * Print a text input control for a meta field.
 *
 * @param string $key         Meta key.
 * @param string $label       Field label.
 * @param string $value       Current value.
 * @param string $placeholder Optional placeholder text.
 * @param string $type        Input type, text or url.
 */
function pmp_meta_text_field( $key, $label, $value, $placeholder = '', $type = 'text' ) {
	$field_id = ltrim( $key, '_' );
	?>
	<p>
		<label for="<?php echo esc_attr( $field_id ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
		<input type="<?php echo esc_attr( $type ); ?>" class="widefat" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
	</p>
	<?php
}

/**
 * Render the product details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function pmp_render_product_meta_box( $post ) {
	wp_nonce_field( 'pmp_product_meta', 'pmp_product_meta_nonce' );

	$park            = get_post_meta( $post->ID, '_pmp_park', true );
	$category        = get_post_meta( $post->ID, '_pmp_category', true );
	$type            = get_post_meta( $post->ID, '_pmp_type', true );
	$price_immediate = get_post_meta( $post->ID, '_pmp_price_immediate', true );
	$price_preplan   = get_post_meta( $post->ID, '_pmp_price_preplan', true );
	$price_instal    = get_post_meta( $post->ID, '_pmp_price_instalment', true );
	$name_zh         = get_post_meta( $post->ID, '_pmp_name_zh', true );
	$status          = get_post_meta( $post->ID, '_pmp_status', true );
	$source_url      = get_post_meta( $post->ID, '_pmp_source_url', true );

	pmp_meta_select_field( '_pmp_park', __( 'Park', 'pmp' ), pmp_meta_park_options(), $park );
	pmp_meta_select_field( '_pmp_category', __( 'Category', 'pmp' ), pmp_meta_category_options(), $category );
	pmp_meta_select_field( '_pmp_type', __( 'Type', 'pmp' ), pmp_meta_type_options(), $type );
	pmp_meta_text_field( '_pmp_price_immediate', __( 'Price (Immediate Need)', 'pmp' ), $price_immediate, __( 'e.g. From RM 48,678.00', 'pmp' ) );
	pmp_meta_text_field( '_pmp_price_preplan', __( 'Price (Pre-Planning)', 'pmp' ), $price_preplan, __( 'e.g. From RM 44,731.00', 'pmp' ) );
	pmp_meta_text_field( '_pmp_price_instalment', __( 'Price (Instalment)', 'pmp' ), $price_instal, __( 'e.g. RM 500.00 / month', 'pmp' ) );
	pmp_meta_text_field( '_pmp_name_zh', __( 'Chinese Name', 'pmp' ), $name_zh, '恒定楼' );
	pmp_meta_text_field( '_pmp_status', __( 'Status', 'pmp' ), $status, __( 'e.g. Fully Sold, New Release', 'pmp' ) );
	pmp_meta_text_field( '_pmp_source_url', __( 'Source URL', 'pmp' ), $source_url, 'https://', 'url' );
}

/**
 * Render the promotion details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function pmp_render_promotion_meta_box( $post ) {
	wp_nonce_field( 'pmp_promotion_meta', 'pmp_promotion_meta_nonce' );

	$park = get_post_meta( $post->ID, '_pmp_park', true );

	pmp_meta_select_field( '_pmp_park', __( 'Park', 'pmp' ), pmp_meta_park_options(), $park );
}

/**
 * Save a select-backed meta value, restricted to the allowed choices.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param array  $options Allowed slug => label pairs.
 */
function pmp_save_choice_meta( $post_id, $key, $options ) {
	if ( ! isset( $_POST[ $key ] ) ) {
		return;
	}

	$value = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );

	if ( '' === $value ) {
		delete_post_meta( $post_id, $key );
		return;
	}

	if ( array_key_exists( $value, $options ) ) {
		update_post_meta( $post_id, $key, $value );
	}
}

/**
 * Save a free-text meta value.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param bool   $is_url  Whether the value is a URL.
 */
function pmp_save_text_meta( $post_id, $key, $is_url = false ) {
	if ( ! isset( $_POST[ $key ] ) ) {
		return;
	}

	$raw   = wp_unslash( $_POST[ $key ] );
	$value = $is_url ? esc_url_raw( $raw ) : sanitize_text_field( $raw );

	if ( '' === $value ) {
		delete_post_meta( $post_id, $key );
	} else {
		update_post_meta( $post_id, $key, $value );
	}
}

/**
 * Save handler for product meta.
 *
 * @param int $post_id Post ID.
 */
function pmp_save_product_meta( $post_id ) {
	if ( ! isset( $_POST['pmp_product_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_key( $_POST['pmp_product_meta_nonce'] ), 'pmp_product_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	pmp_save_choice_meta( $post_id, '_pmp_park', pmp_meta_park_options() );
	pmp_save_choice_meta( $post_id, '_pmp_category', pmp_meta_category_options() );
	pmp_save_choice_meta( $post_id, '_pmp_type', pmp_meta_type_options() );
	pmp_save_text_meta( $post_id, '_pmp_price_immediate' );
	pmp_save_text_meta( $post_id, '_pmp_price_preplan' );
	pmp_save_text_meta( $post_id, '_pmp_price_instalment' );
	pmp_save_text_meta( $post_id, '_pmp_name_zh' );
	pmp_save_text_meta( $post_id, '_pmp_status' );
	pmp_save_text_meta( $post_id, '_pmp_source_url', true );
}
add_action( 'save_post_pmp_product', 'pmp_save_product_meta' );

/**
 * Save handler for promotion meta.
 *
 * @param int $post_id Post ID.
 */
function pmp_save_promotion_meta( $post_id ) {
	if ( ! isset( $_POST['pmp_promotion_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_key( $_POST['pmp_promotion_meta_nonce'] ), 'pmp_promotion_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	pmp_save_choice_meta( $post_id, '_pmp_park', pmp_meta_park_options() );
}
add_action( 'save_post_pmp_promotion', 'pmp_save_promotion_meta' );

/**
 * Add park, category and price columns to the product list table.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function pmp_product_admin_columns( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;

		if ( 'title' === $key ) {
			$new['pmp_park']     = __( 'Park', 'pmp' );
			$new['pmp_category'] = __( 'Category', 'pmp' );
			$new['pmp_price']    = __( 'Price (Immediate)', 'pmp' );
		}
	}

	return $new;
}
add_filter( 'manage_pmp_product_posts_columns', 'pmp_product_admin_columns' );

/**
 * Render the custom product list table columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function pmp_product_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'pmp_park':
			$park    = get_post_meta( $post_id, '_pmp_park', true );
			$options = pmp_meta_park_options();
			echo isset( $options[ $park ] ) ? esc_html( $options[ $park ] ) : '&mdash;';
			break;

		case 'pmp_category':
			$category = get_post_meta( $post_id, '_pmp_category', true );
			$options  = pmp_meta_category_options();
			echo isset( $options[ $category ] ) ? esc_html( $options[ $category ] ) : '&mdash;';
			break;

		case 'pmp_price':
			$price = get_post_meta( $post_id, '_pmp_price_immediate', true );
			echo '' !== $price ? esc_html( $price ) : '&mdash;';
			break;
	}
}
add_action( 'manage_pmp_product_posts_custom_column', 'pmp_product_admin_column_content', 10, 2 );

/**
 * Make the park and category product columns sortable.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function pmp_product_sortable_columns( $columns ) {
	$columns['pmp_park']     = 'pmp_park';
	$columns['pmp_category'] = 'pmp_category';

	return $columns;
}
add_filter( 'manage_edit-pmp_product_sortable_columns', 'pmp_product_sortable_columns' );

/**
 * Order the product list table by park or category when requested.
 *
 * @param WP_Query $query Current admin query.
 */
function pmp_product_column_orderby( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$orderby = $query->get( 'orderby' );

	if ( 'pmp_park' === $orderby ) {
		$query->set( 'meta_key', '_pmp_park' );
		$query->set( 'orderby', 'meta_value' );
	} elseif ( 'pmp_category' === $orderby ) {
		$query->set( 'meta_key', '_pmp_category' );
		$query->set( 'orderby', 'meta_value' );
	}
}
add_action( 'pre_get_posts', 'pmp_product_column_orderby' );

/**
 * Add a park column to the promotion list table.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function pmp_promotion_admin_columns( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;

		if ( 'title' === $key ) {
			$new['pmp_park'] = __( 'Park', 'pmp' );
		}
	}

	return $new;
}
add_filter( 'manage_pmp_promotion_posts_columns', 'pmp_promotion_admin_columns' );

/**
 * Render the custom promotion list table column.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function pmp_promotion_admin_column_content( $column, $post_id ) {
	if ( 'pmp_park' === $column ) {
		$park    = get_post_meta( $post_id, '_pmp_park', true );
		$options = pmp_meta_park_options();
		echo isset( $options[ $park ] ) ? esc_html( $options[ $park ] ) : '&mdash;';
	}
}
add_action( 'manage_pmp_promotion_posts_custom_column', 'pmp_promotion_admin_column_content', 10, 2 );

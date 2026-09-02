<?php
/**
 * Classic meta boxes for the theme's custom post types.
 *
 * Handles the detail fields shown on product cards (park, category, type,
 * pricing, Chinese name, status, source URL), the park assignment for
 * promotions, the park visiting details, the columbarium hall details and the
 * FAQ grouping, plus the matching admin list columns.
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
 * FAQ group choices.
 *
 * @return array Slug => label pairs.
 */
function pmp_meta_faq_group_options() {
	return array(
		'getting-started' => __( 'Getting Started', 'pmp' ),
		'visiting'        => __( 'Visiting', 'pmp' ),
		'pricing'         => __( 'Pricing', 'pmp' ),
		'services'        => __( 'Services', 'pmp' ),
	);
}

/**
 * Split a stored comma-separated meta list into slugs.
 *
 * @param string $value Stored meta value.
 * @return array Slugs.
 */
function pmp_meta_list_values( $value ) {
	if ( ! is_string( $value ) || '' === $value ) {
		return array();
	}

	return array_values( array_filter( array_map( 'trim', explode( ',', $value ) ) ) );
}

/**
 * Register the meta boxes for the theme post types.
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

	add_meta_box(
		'pmp_park_details',
		__( 'Park Details', 'pmp' ),
		'pmp_render_park_meta_box',
		'pmp_park',
		'normal',
		'high'
	);

	add_meta_box(
		'pmp_hall_details',
		__( 'Hall Details', 'pmp' ),
		'pmp_render_hall_meta_box',
		'pmp_hall',
		'normal',
		'high'
	);

	add_meta_box(
		'pmp_faq_details',
		__( 'FAQ Details', 'pmp' ),
		'pmp_render_faq_meta_box',
		'pmp_faq',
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
 * Print a checkbox group for a meta field holding several slugs.
 *
 * @param string $key     Meta key.
 * @param string $label   Field label.
 * @param array  $options Slug => label pairs.
 * @param string $value   Current comma-separated value.
 * @param string $help    Optional help text shown under the group.
 */
function pmp_meta_checkbox_group_field( $key, $label, $options, $value, $help = '' ) {
	$field_id = ltrim( $key, '_' );
	$checked  = pmp_meta_list_values( $value );
	?>
	<p>
		<strong><?php echo esc_html( $label ); ?></strong><br>
		<?php foreach ( $options as $slug => $option_label ) : ?>
			<label for="<?php echo esc_attr( $field_id . '-' . $slug ); ?>" style="display:inline-block;margin:6px 18px 0 0">
				<input type="checkbox" id="<?php echo esc_attr( $field_id . '-' . $slug ); ?>" name="<?php echo esc_attr( $key ); ?>[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, $checked, true ) ); ?>>
				<?php echo esc_html( $option_label ); ?>
			</label>
		<?php endforeach; ?>
		<?php if ( '' !== $help ) : ?>
			<br><span class="description"><?php echo esc_html( $help ); ?></span>
		<?php endif; ?>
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
 * Render the park details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function pmp_render_park_meta_box( $post ) {
	wp_nonce_field( 'pmp_park_meta', 'pmp_park_meta_nonce' );

	$est_year = get_post_meta( $post->ID, '_pmp_est_year', true );
	$acreage  = get_post_meta( $post->ID, '_pmp_acreage', true );
	$address  = get_post_meta( $post->ID, '_pmp_address', true );
	$maps_url = get_post_meta( $post->ID, '_pmp_maps_url', true );
	$waze_url = get_post_meta( $post->ID, '_pmp_waze_url', true );
	$hours    = get_post_meta( $post->ID, '_pmp_hours', true );
	$name_zh  = get_post_meta( $post->ID, '_pmp_name_zh', true );
	$short    = get_post_meta( $post->ID, '_pmp_short_name', true );
	$tenure   = get_post_meta( $post->ID, '_pmp_tenure', true );
	$note     = get_post_meta( $post->ID, '_pmp_note', true );
	$products = get_post_meta( $post->ID, '_pmp_products', true );
	$video    = get_post_meta( $post->ID, '_pmp_video', true );

	pmp_meta_text_field( '_pmp_name_zh', __( 'Chinese Name', 'pmp' ), $name_zh, '万富山庄' );
	pmp_meta_text_field( '_pmp_est_year', __( 'Established Year', 'pmp' ), $est_year, __( 'e.g. 1994', 'pmp' ) );
	pmp_meta_text_field( '_pmp_acreage', __( 'Acreage', 'pmp' ), $acreage, __( 'e.g. 100 acres', 'pmp' ) );
	pmp_meta_text_field( '_pmp_tenure', __( 'Tenure', 'pmp' ), $tenure, __( 'e.g. Freehold — leave blank when it does not apply', 'pmp' ) );
	pmp_meta_text_field( '_pmp_note', __( 'Descriptor', 'pmp' ), $note, __( 'Opens the eyebrow line, e.g. Flagship park', 'pmp' ) );
	pmp_meta_text_field( '_pmp_short_name', __( 'Short Name', 'pmp' ), $short, __( 'Used in the WhatsApp button, e.g. Kulai', 'pmp' ) );
	pmp_meta_text_field( '_pmp_address', __( 'Address', 'pmp' ), $address, __( 'e.g. Lot 785, Jalan Kota Tinggi (6km), 81000 Kulai, Johor', 'pmp' ) );
	pmp_meta_text_field( '_pmp_hours', __( 'Opening Hours', 'pmp' ), $hours, __( 'e.g. Open 9am–5pm every day', 'pmp' ) );
	pmp_meta_text_field( '_pmp_maps_url', __( 'Google Maps URL', 'pmp' ), $maps_url, 'https://maps.app.goo.gl/', 'url' );
	pmp_meta_text_field( '_pmp_waze_url', __( 'Waze URL', 'pmp' ), $waze_url, 'https://waze.com/ul/', 'url' );
	pmp_meta_checkbox_group_field(
		'_pmp_products',
		__( 'Product Lines Offered', 'pmp' ),
		pmp_meta_category_options(),
		$products,
		__( 'Only the lines ticked here are shown for this park.', 'pmp' )
	);
	pmp_meta_text_field( '_pmp_video', __( 'YouTube Video ID', 'pmp' ), $video, __( 'e.g. 6v907V5MJZk — a full YouTube link is accepted too', 'pmp' ) );
}

/**
 * Render the hall details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function pmp_render_hall_meta_box( $post ) {
	wp_nonce_field( 'pmp_hall_meta', 'pmp_hall_meta_nonce' );

	$park       = get_post_meta( $post->ID, '_pmp_park', true );
	$name_zh    = get_post_meta( $post->ID, '_pmp_name_zh', true );
	$note       = get_post_meta( $post->ID, '_pmp_note', true );

	pmp_meta_select_field( '_pmp_park', __( 'Park', 'pmp' ), pmp_meta_park_options(), $park );
	pmp_meta_text_field( '_pmp_name_zh', __( 'Chinese Name', 'pmp' ), $name_zh, '恒定楼' );
	pmp_meta_text_field( '_pmp_note', __( 'Note', 'pmp' ), $note, __( 'e.g. Now in pre-launch', 'pmp' ) );
}

/**
 * Render the FAQ details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function pmp_render_faq_meta_box( $post ) {
	wp_nonce_field( 'pmp_faq_meta', 'pmp_faq_meta_nonce' );

	$group = get_post_meta( $post->ID, '_pmp_faq_group', true );

	pmp_meta_select_field( '_pmp_faq_group', __( 'Group', 'pmp' ), pmp_meta_faq_group_options(), $group );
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
 * Save a checkbox group as a comma-separated list of allowed slugs.
 *
 * Call only from a nonce-verified handler: an absent key means every box was
 * unticked, so the stored value is cleared.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param array  $options Allowed slug => label pairs.
 */
function pmp_save_choice_list_meta( $post_id, $key, $options ) {
	$raw    = isset( $_POST[ $key ] ) ? (array) wp_unslash( $_POST[ $key ] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$values = array();

	foreach ( $raw as $item ) {
		$item = sanitize_text_field( $item );

		if ( array_key_exists( $item, $options ) && ! in_array( $item, $values, true ) ) {
			$values[] = $item;
		}
	}

	if ( empty( $values ) ) {
		delete_post_meta( $post_id, $key );
	} else {
		update_post_meta( $post_id, $key, implode( ',', $values ) );
	}
}

/**
 * Save a YouTube video id, accepting a pasted watch, share or embed link.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 */
function pmp_save_video_meta( $post_id, $key ) {
	if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return;
	}

	$raw = trim( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing

	if ( preg_match( '#(?:youtu\.be/|/embed/|/shorts/|/live/|[?&]v=)([A-Za-z0-9_-]{11})#', $raw, $matches ) ) {
		$raw = $matches[1];
	}

	$value = preg_replace( '/[^A-Za-z0-9_-]/', '', $raw );

	if ( '' === $value ) {
		delete_post_meta( $post_id, $key );
	} else {
		update_post_meta( $post_id, $key, $value );
	}
}

/**
 * Shared guard for the meta save handlers.
 *
 * @param int    $post_id     Post ID.
 * @param string $nonce_field Nonce field name.
 * @param string $action      Nonce action.
 * @return bool Whether the meta may be written.
 */
function pmp_can_save_meta( $post_id, $nonce_field, $action ) {
	if ( ! isset( $_POST[ $nonce_field ] ) ) {
		return false;
	}

	if ( ! wp_verify_nonce( sanitize_key( $_POST[ $nonce_field ] ), $action ) ) {
		return false;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return false;
	}

	return current_user_can( 'edit_post', $post_id );
}

/**
 * Save handler for park meta.
 *
 * @param int $post_id Post ID.
 */
function pmp_save_park_meta( $post_id ) {
	if ( ! pmp_can_save_meta( $post_id, 'pmp_park_meta_nonce', 'pmp_park_meta' ) ) {
		return;
	}

	pmp_save_text_meta( $post_id, '_pmp_name_zh' );
	pmp_save_text_meta( $post_id, '_pmp_est_year' );
	pmp_save_text_meta( $post_id, '_pmp_acreage' );
	pmp_save_text_meta( $post_id, '_pmp_tenure' );
	pmp_save_text_meta( $post_id, '_pmp_note' );
	pmp_save_text_meta( $post_id, '_pmp_short_name' );
	pmp_save_text_meta( $post_id, '_pmp_address' );
	pmp_save_text_meta( $post_id, '_pmp_hours' );
	pmp_save_text_meta( $post_id, '_pmp_maps_url', true );
	pmp_save_text_meta( $post_id, '_pmp_waze_url', true );
	pmp_save_choice_list_meta( $post_id, '_pmp_products', pmp_meta_category_options() );
	pmp_save_video_meta( $post_id, '_pmp_video' );
}
add_action( 'save_post_pmp_park', 'pmp_save_park_meta' );

/**
 * Save handler for hall meta.
 *
 * @param int $post_id Post ID.
 */
function pmp_save_hall_meta( $post_id ) {
	if ( ! pmp_can_save_meta( $post_id, 'pmp_hall_meta_nonce', 'pmp_hall_meta' ) ) {
		return;
	}

	pmp_save_choice_meta( $post_id, '_pmp_park', pmp_meta_park_options() );
	pmp_save_text_meta( $post_id, '_pmp_name_zh' );
	pmp_save_text_meta( $post_id, '_pmp_note' );
}
add_action( 'save_post_pmp_hall', 'pmp_save_hall_meta' );

/**
 * Save handler for FAQ meta.
 *
 * @param int $post_id Post ID.
 */
function pmp_save_faq_meta( $post_id ) {
	if ( ! pmp_can_save_meta( $post_id, 'pmp_faq_meta_nonce', 'pmp_faq_meta' ) ) {
		return;
	}

	pmp_save_choice_meta( $post_id, '_pmp_faq_group', pmp_meta_faq_group_options() );
}
add_action( 'save_post_pmp_faq', 'pmp_save_faq_meta' );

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

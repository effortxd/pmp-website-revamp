<?php
/**
 * Product importer for the Perpetual Memorial Park theme.
 *
 * Reads the products.json export (research/products.json format) and
 * creates or updates pmp_product posts, keyed by the _pmp_source_url meta
 * field. Exposes both a WP-CLI command and an admin fallback under Tools.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Map of JSON keys to post meta keys.
 *
 * @return array
 */
function pmp_import_meta_map() {
	return array(
		'park'             => '_pmp_park',
		'category'         => '_pmp_category',
		'type'             => '_pmp_type',
		'price_immediate'  => '_pmp_price_immediate',
		'price_preplan'    => '_pmp_price_preplan',
		'price_instalment' => '_pmp_price_instalment',
		'name_zh'          => '_pmp_name_zh',
		'status'           => '_pmp_status',
	);
}

/**
 * Find an existing pmp_product post by its source URL.
 *
 * @param string $url Source URL used as the import key.
 * @return int Post ID, or 0 when no match exists.
 */
function pmp_import_find_product( $url ) {
	$ids = get_posts(
		array(
			'post_type'      => 'pmp_product',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_pmp_source_url',
			'meta_value'     => $url,
		)
	);

	return $ids ? (int) $ids[0] : 0;
}

/**
 * Import a single decoded product row.
 *
 * @param array $row     Associative array from the JSON file.
 * @param bool  $dry_run When true, nothing is written.
 * @return string One of 'created', 'updated', 'skipped'.
 */
function pmp_import_product_row( $row, $dry_run = false ) {
	$url  = isset( $row['url'] ) ? esc_url_raw( trim( (string) $row['url'] ) ) : '';
	$name = isset( $row['name'] ) ? sanitize_text_field( (string) $row['name'] ) : '';

	if ( '' === $url || '' === $name ) {
		return 'skipped';
	}

	$existing_id = pmp_import_find_product( $url );

	if ( $dry_run ) {
		return $existing_id ? 'updated' : 'created';
	}

	$meta = array( '_pmp_source_url' => $url );
	foreach ( pmp_import_meta_map() as $json_key => $meta_key ) {
		$meta[ $meta_key ] = isset( $row[ $json_key ] ) ? sanitize_text_field( (string) $row[ $json_key ] ) : '';
	}

	if ( $existing_id ) {
		wp_update_post(
			array(
				'ID'         => $existing_id,
				'post_title' => $name,
			)
		);
		foreach ( $meta as $key => $value ) {
			update_post_meta( $existing_id, $key, $value );
		}
		return 'updated';
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'pmp_product',
			'post_status' => 'publish',
			'post_title'  => $name,
			'meta_input'  => $meta,
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return 'skipped';
	}

	return 'created';
}

/**
 * Import products from a JSON file on disk.
 *
 * @param string $file    Absolute path to the JSON file.
 * @param bool   $dry_run When true, report counts without writing.
 * @return array|WP_Error Result counts (created, updated, skipped, total) or an error.
 */
function pmp_import_products_from_file( $file, $dry_run = false ) {
	if ( ! is_readable( $file ) ) {
		return new WP_Error( 'pmp_import_unreadable', __( 'The import file could not be read.', 'pmp' ) );
	}

	$json = file_get_contents( $file );
	if ( false === $json || '' === trim( $json ) ) {
		return new WP_Error( 'pmp_import_empty', __( 'The import file is empty.', 'pmp' ) );
	}

	$rows = json_decode( $json, true );
	if ( ! is_array( $rows ) ) {
		return new WP_Error( 'pmp_import_invalid_json', __( 'The import file is not valid JSON.', 'pmp' ) );
	}

	if ( ! post_type_exists( 'pmp_product' ) ) {
		return new WP_Error( 'pmp_import_no_cpt', __( 'The pmp_product post type is not registered. Activate the Perpetual Memorial Park theme first.', 'pmp' ) );
	}

	$result = array(
		'created' => 0,
		'updated' => 0,
		'skipped' => 0,
		'total'   => 0,
	);

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			$result['skipped']++;
			$result['total']++;
			continue;
		}
		$outcome = pmp_import_product_row( $row, $dry_run );
		$result[ $outcome ]++;
		$result['total']++;
	}

	return $result;
}

/*
 * WP-CLI command: wp pmp import-products <file>
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Imports Perpetual Memorial Park products from a JSON export file.
	 *
	 * ## OPTIONS
	 *
	 * <file>
	 * : Path to the products JSON file (research/products.json format).
	 *
	 * [--dry-run]
	 * : Report what would be created or updated without writing anything.
	 *
	 * ## EXAMPLES
	 *
	 *     wp pmp import-products research/products.json
	 *     wp pmp import-products research/products.json --dry-run
	 *
	 * @param array $args       Positional arguments.
	 * @param array $assoc_args Associative arguments.
	 */
	function pmp_cli_import_products( $args, $assoc_args ) {
		$file    = $args[0];
		$dry_run = ! empty( $assoc_args['dry-run'] );

		$result = pmp_import_products_from_file( $file, $dry_run );

		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}

		$summary = sprintf(
			'%d row(s) read: %d created, %d updated, %d skipped.',
			$result['total'],
			$result['created'],
			$result['updated'],
			$result['skipped']
		);

		if ( $dry_run ) {
			WP_CLI::success( 'Dry run - ' . $summary );
		} else {
			WP_CLI::success( $summary );
		}
	}
	WP_CLI::add_command( 'pmp import-products', 'pmp_cli_import_products' );
}

/*
 * Admin fallback: Tools > PMP Product Import.
 */

/**
 * Register the import screen under the Tools menu.
 */
function pmp_import_register_tools_page() {
	add_management_page(
		__( 'PMP Product Import', 'pmp' ),
		__( 'PMP Product Import', 'pmp' ),
		'manage_options',
		'pmp-product-import',
		'pmp_import_render_tools_page'
	);
}
add_action( 'admin_menu', 'pmp_import_register_tools_page' );

/**
 * Handle the upload (if submitted) and render the Tools screen.
 */
function pmp_import_render_tools_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'pmp' ) );
	}

	$notice = '';
	$error  = '';

	if ( isset( $_POST['pmp_import_submit'] ) ) {
		check_admin_referer( 'pmp_import_products', 'pmp_import_nonce' );

		if ( empty( $_FILES['pmp_import_file']['tmp_name'] ) || ! is_uploaded_file( $_FILES['pmp_import_file']['tmp_name'] ) ) {
			$error = __( 'Please choose a JSON file to upload.', 'pmp' );
		} elseif ( ! empty( $_FILES['pmp_import_file']['error'] ) ) {
			$error = __( 'The upload failed. Please try again.', 'pmp' );
		} else {
			$filename = isset( $_FILES['pmp_import_file']['name'] ) ? sanitize_file_name( wp_unslash( $_FILES['pmp_import_file']['name'] ) ) : '';
			$ext      = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );

			if ( 'json' !== $ext ) {
				$error = __( 'Only .json files are accepted.', 'pmp' );
			} else {
				$result = pmp_import_products_from_file( $_FILES['pmp_import_file']['tmp_name'] );

				if ( is_wp_error( $result ) ) {
					$error = $result->get_error_message();
				} else {
					$notice = sprintf(
						/* translators: 1: rows read, 2: created count, 3: updated count, 4: skipped count. */
						__( 'Import complete. %1$d row(s) read: %2$d created, %3$d updated, %4$d skipped.', 'pmp' ),
						$result['total'],
						$result['created'],
						$result['updated'],
						$result['skipped']
					);
				}
			}
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'PMP Product Import', 'pmp' ); ?></h1>

		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<?php if ( $error ) : ?>
			<div class="notice notice-error is-dismissible"><p><?php echo esc_html( $error ); ?></p></div>
		<?php endif; ?>

		<p><?php esc_html_e( 'Upload a products JSON file (the research/products.json format). Products are matched by their source URL: existing products are updated, new ones are created.', 'pmp' ); ?></p>
		<p><?php esc_html_e( 'On servers with WP-CLI you can run the same import from the command line: wp pmp import-products <file>', 'pmp' ); ?></p>

		<form method="post" enctype="multipart/form-data">
			<?php wp_nonce_field( 'pmp_import_products', 'pmp_import_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="pmp_import_file"><?php esc_html_e( 'Products JSON file', 'pmp' ); ?></label>
					</th>
					<td>
						<input type="file" name="pmp_import_file" id="pmp_import_file" accept=".json,application/json" required>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Import products', 'pmp' ), 'primary', 'pmp_import_submit' ); ?>
		</form>
	</div>
	<?php
}

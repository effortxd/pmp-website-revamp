<?php
/**
 * Media importer for the Perpetual Memorial Park theme.
 *
 * Sideloads the remote images listed in inc/media-manifest.json into the
 * Media Library, keeps an old-URL to new-URL map in the pmp_media_map
 * option, and can rewrite those URLs across post content and post meta.
 * Exposes two WP-CLI commands and an admin fallback under Tools.
 *
 * Sideloading uses media_sideload_image() with the 'id' return type, which
 * requires WordPress 5.3 or newer.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option name holding the old-URL to new-URL map.
 */
define( 'PMP_MEDIA_MAP_OPTION', 'pmp_media_map' );

/**
 * Attachment meta key recording the remote URL an attachment was imported from.
 */
define( 'PMP_MEDIA_SOURCE_META', '_pmp_media_source_url' );

/**
 * Host the manifest images are served from.
 */
define( 'PMP_MEDIA_HOST', 'cms.perpetual.com.my' );

/**
 * Number of images the Tools screen imports per submission.
 *
 * Sideloading downloads each file, so the admin fallback works in small
 * batches to stay inside the PHP execution limit. WP-CLI imports everything.
 */
define( 'PMP_MEDIA_ADMIN_BATCH', 5 );

/**
 * Absolute path to the media manifest shipped with the theme.
 *
 * @return string
 */
function pmp_media_manifest_path() {
	return get_template_directory() . '/inc/media-manifest.json';
}

/**
 * Read and normalise the media manifest.
 *
 * Accepts either a list of URL strings or a list of objects with a "url"
 * key (and optional "alt"). Duplicate URLs are collapsed.
 *
 * @return array|WP_Error List of array( 'url' => string, 'alt' => string ), or an error.
 */
function pmp_media_manifest() {
	$file = pmp_media_manifest_path();

	if ( ! is_readable( $file ) ) {
		return new WP_Error( 'pmp_media_unreadable', __( 'The media manifest could not be read.', 'pmp' ) );
	}

	$json = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

	if ( false === $json || '' === trim( $json ) ) {
		return new WP_Error( 'pmp_media_empty', __( 'The media manifest is empty.', 'pmp' ) );
	}

	$rows = json_decode( $json, true );

	if ( ! is_array( $rows ) ) {
		return new WP_Error( 'pmp_media_invalid_json', __( 'The media manifest is not valid JSON.', 'pmp' ) );
	}

	$items = array();

	foreach ( $rows as $row ) {
		$url = '';
		$alt = '';

		if ( is_string( $row ) ) {
			$url = $row;
		} elseif ( is_array( $row ) && isset( $row['url'] ) ) {
			$url = (string) $row['url'];
			$alt = isset( $row['alt'] ) ? (string) $row['alt'] : '';
		}

		$url = esc_url_raw( trim( $url ) );

		if ( '' === $url ) {
			continue;
		}

		$items[ $url ] = array(
			'url' => $url,
			'alt' => sanitize_text_field( $alt ),
		);
	}

	return array_values( $items );
}

/**
 * Read the stored old-URL to new-URL map.
 *
 * @return array Map of remote URL => local attachment URL.
 */
function pmp_media_map() {
	$map = get_option( PMP_MEDIA_MAP_OPTION, array() );

	return is_array( $map ) ? $map : array();
}

/**
 * Store one entry in the old-URL to new-URL map.
 *
 * @param string $old_url Remote source URL.
 * @param string $new_url Local attachment URL.
 */
function pmp_media_map_set( $old_url, $new_url ) {
	$map             = pmp_media_map();
	$map[ $old_url ] = $new_url;

	update_option( PMP_MEDIA_MAP_OPTION, $map, false );
}

/**
 * Resolve a remote manifest URL to its imported local URL.
 *
 * Templates can pass a cms.perpetual.com.my URL through this helper: once the
 * image has been imported the local copy is returned, otherwise the original.
 *
 * @param string $url Remote URL.
 * @return string
 */
function pmp_media_url( $url ) {
	$map = pmp_media_map();

	return isset( $map[ $url ] ) && $map[ $url ] ? $map[ $url ] : $url;
}

/**
 * Find an attachment previously imported from a given remote URL.
 *
 * @param string $url Remote source URL.
 * @return int Attachment ID, or 0 when none exists.
 */
function pmp_media_find_attachment( $url ) {
	$ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => PMP_MEDIA_SOURCE_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $url, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);

	return $ids ? (int) $ids[0] : 0;
}

/**
 * Import a single manifest image into the Media Library.
 *
 * Already-imported images are skipped: an attachment carrying the source URL
 * in its meta is reused and the map refreshed from it.
 *
 * @param array $item    Manifest row with 'url' and optional 'alt'.
 * @param bool  $dry_run When true, nothing is downloaded or written.
 * @return array Result with 'status' (imported|skipped|failed), 'url', 'new_url' and 'message'.
 */
function pmp_media_import_item( $item, $dry_run = false ) {
	$url = isset( $item['url'] ) ? $item['url'] : '';
	$alt = isset( $item['alt'] ) ? $item['alt'] : '';

	$result = array(
		'status'  => 'failed',
		'url'     => $url,
		'new_url' => '',
		'message' => '',
	);

	if ( '' === $url ) {
		$result['message'] = __( 'Empty URL in the manifest.', 'pmp' );
		return $result;
	}

	$existing_id = pmp_media_find_attachment( $url );

	if ( $existing_id ) {
		$new_url = wp_get_attachment_url( $existing_id );

		if ( $new_url ) {
			$result['status']  = 'skipped';
			$result['new_url'] = $new_url;
			$result['message'] = __( 'Already in the Media Library.', 'pmp' );

			if ( ! $dry_run ) {
				pmp_media_map_set( $url, $new_url );
			}

			return $result;
		}
	}

	if ( $dry_run ) {
		$result['status']  = 'imported';
		$result['message'] = __( 'Would be sideloaded.', 'pmp' );
		return $result;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$path        = (string) wp_parse_url( $url, PHP_URL_PATH );
	$description = '' !== $alt ? $alt : wp_basename( $path );

	$attachment_id = media_sideload_image( $url, 0, $description, 'id' );

	if ( is_wp_error( $attachment_id ) ) {
		$result['message'] = $attachment_id->get_error_message();
		return $result;
	}

	$attachment_id = (int) $attachment_id;

	if ( ! $attachment_id ) {
		$result['message'] = __( 'The file was downloaded but no attachment was created.', 'pmp' );
		return $result;
	}

	$new_url = wp_get_attachment_url( $attachment_id );

	if ( ! $new_url ) {
		$result['message'] = __( 'The attachment has no URL.', 'pmp' );
		return $result;
	}

	update_post_meta( $attachment_id, PMP_MEDIA_SOURCE_META, $url );

	if ( '' !== $alt ) {
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
	}

	pmp_media_map_set( $url, $new_url );

	$result['status']  = 'imported';
	$result['new_url'] = $new_url;

	return $result;
}

/**
 * Import every image listed in the manifest.
 *
 * @param bool $dry_run When true, report what would happen without writing.
 * @param int  $limit   Maximum number of images to sideload in this run; 0 for no limit.
 *                      Already-imported images do not count towards the limit.
 * @return array|WP_Error Counts plus per-image details, or an error.
 */
function pmp_media_import_all( $dry_run = false, $limit = 0 ) {
	$manifest = pmp_media_manifest();

	if ( is_wp_error( $manifest ) ) {
		return $manifest;
	}

	$limit    = max( 0, (int) $limit );
	$attempts = 0;
	$result   = array(
		'total'     => count( $manifest ),
		'imported'  => 0,
		'skipped'   => 0,
		'failed'    => 0,
		'remaining' => 0,
		'items'     => array(),
	);

	foreach ( $manifest as $item ) {
		if ( $limit && $attempts >= $limit ) {
			if ( pmp_media_find_attachment( $item['url'] ) ) {
				$result['skipped']++;
				continue;
			}
			$result['remaining']++;
			continue;
		}

		$outcome = pmp_media_import_item( $item, $dry_run );

		if ( isset( $result[ $outcome['status'] ] ) ) {
			$result[ $outcome['status'] ]++;
		}

		// Only a download attempt counts against the batch limit; images
		// already in the library are cheap and must not consume it.
		if ( 'skipped' !== $outcome['status'] ) {
			$attempts++;
		}

		$result['items'][] = $outcome;
	}

	return $result;
}

/**
 * Build the search and replace pairs used when rewriting content.
 *
 * Each mapped URL is matched in its https, http and protocol-relative form.
 * Pairs are ordered longest-first so a shorter form never matches inside a
 * longer one that has not been replaced yet.
 *
 * @return array Map of search string => replacement string.
 */
function pmp_media_rewrite_pairs() {
	$pairs = array();

	foreach ( pmp_media_map() as $old_url => $new_url ) {
		$old_url = (string) $old_url;
		$new_url = (string) $new_url;

		if ( '' === $old_url || '' === $new_url || $old_url === $new_url ) {
			continue;
		}

		$bare = preg_replace( '#^https?://#i', '', $old_url );

		if ( '' === $bare ) {
			continue;
		}

		$pairs[ 'https://' . $bare ] = $new_url;
		$pairs[ 'http://' . $bare ]  = $new_url;
		$pairs[ '//' . $bare ]       = $new_url;
	}

	uksort(
		$pairs,
		function ( $a, $b ) {
			return strlen( $b ) - strlen( $a );
		}
	);

	return $pairs;
}

/**
 * Replace URLs inside a value of any depth, unserialised.
 *
 * @param mixed $value   String, array or object to walk.
 * @param array $search  Search strings.
 * @param array $replace Replacement strings.
 * @param bool  $changed Set to true when at least one replacement was made.
 * @return mixed The value with replacements applied.
 */
function pmp_media_replace_deep( $value, $search, $replace, &$changed ) {
	if ( is_string( $value ) ) {
		$new = str_replace( $search, $replace, $value );

		if ( $new !== $value ) {
			$changed = true;
		}

		return $new;
	}

	if ( is_array( $value ) ) {
		foreach ( $value as $key => $item ) {
			$value[ $key ] = pmp_media_replace_deep( $item, $search, $replace, $changed );
		}

		return $value;
	}

	if ( is_object( $value ) ) {
		foreach ( get_object_vars( $value ) as $key => $item ) {
			$value->$key = pmp_media_replace_deep( $item, $search, $replace, $changed );
		}

		return $value;
	}

	return $value;
}

/**
 * Meta key the content export uses to name a record's prototype image.
 *
 * Parks, promotions and the other post-type records arrive from the WXR file
 * carrying the remote URL of the picture the prototype showed. Once that
 * picture is in the Media Library the record wants it as a featured image,
 * which is what pmp_media_link_thumbnails() does with this key.
 */
const PMP_MEDIA_RECORD_META = '_pmp_source_image';

/**
 * Hang imported images on the records that named them.
 *
 * Runs before the URL rewrite: the lookup is by remote source URL, and the
 * rewrite would turn those into local ones. The key is deleted once it has
 * been honoured, so a second pass has nothing left to do.
 *
 * @param bool $dry_run When true, nothing is written.
 * @return array Result with 'records_scanned', 'thumbnails_set' and 'unresolved'.
 */
function pmp_media_link_thumbnails( $dry_run = false ) {
	$result = array(
		'records_scanned' => 0,
		'thumbnails_set'  => 0,
		'unresolved'      => 0,
	);

	$posts = get_posts(
		array(
			'post_type'      => 'any',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => PMP_MEDIA_RECORD_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		)
	);

	foreach ( (array) $posts as $post_id ) {
		$result['records_scanned']++;

		$source = (string) get_post_meta( $post_id, PMP_MEDIA_RECORD_META, true );
		$found  = '' === $source ? 0 : pmp_media_find_attachment( $source );

		if ( ! $found ) {
			$result['unresolved']++;
			continue;
		}

		$result['thumbnails_set']++;

		if ( $dry_run ) {
			continue;
		}

		set_post_thumbnail( $post_id, $found );
		delete_post_meta( $post_id, PMP_MEDIA_RECORD_META );
	}

	return $result;
}

/**
 * Rewrite imported image URLs across post content and post meta.
 *
 * @param bool $dry_run When true, report what would change without writing.
 * @return array|WP_Error Counts, or an error when the map is empty.
 */
function pmp_media_rewrite_all( $dry_run = false ) {
	global $wpdb;

	$pairs = pmp_media_rewrite_pairs();

	if ( ! $pairs ) {
		return new WP_Error( 'pmp_media_no_map', __( 'No imported images are recorded yet. Run the import first.', 'pmp' ) );
	}

	$search  = array_keys( $pairs );
	$replace = array_values( $pairs );
	$like    = '%' . $wpdb->esc_like( PMP_MEDIA_HOST ) . '%';

	$result = array_merge(
		pmp_media_link_thumbnails( $dry_run ),
		array(
			'posts_scanned' => 0,
			'posts_updated' => 0,
			'meta_scanned'  => 0,
			'meta_updated'  => 0,
		)
	);

	$posts = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_content FROM {$wpdb->posts} WHERE post_content LIKE %s", $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	foreach ( (array) $posts as $post ) {
		$result['posts_scanned']++;

		$changed = false;
		$content = pmp_media_replace_deep( $post->post_content, $search, $replace, $changed );

		if ( ! $changed ) {
			continue;
		}

		$result['posts_updated']++;

		if ( $dry_run ) {
			continue;
		}

		$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => (int) $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_post_cache( (int) $post->ID );
	}

	$meta_rows = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE %s", $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	foreach ( (array) $meta_rows as $row ) {
		$result['meta_scanned']++;

		$changed = false;
		$value   = pmp_media_replace_deep( maybe_unserialize( $row->meta_value ), $search, $replace, $changed );

		if ( ! $changed ) {
			continue;
		}

		$result['meta_updated']++;

		if ( $dry_run ) {
			continue;
		}

		$wpdb->update( $wpdb->postmeta, array( 'meta_value' => maybe_serialize( $value ) ), array( 'meta_id' => (int) $row->meta_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_cache_delete( (int) $row->post_id, 'post_meta' );
	}

	return $result;
}

/*
 * WP-CLI commands: wp pmp import-media and wp pmp rewrite-media.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Sideloads the images listed in inc/media-manifest.json into the Media Library.
	 *
	 * Images already imported are skipped. Every imported image is recorded in
	 * the pmp_media_map option as remote URL => local URL.
	 *
	 * ## OPTIONS
	 *
	 * [--limit=<number>]
	 * : Sideload at most this many new images in this run.
	 *
	 * [--dry-run]
	 * : Report what would be imported without downloading anything.
	 *
	 * ## EXAMPLES
	 *
	 *     wp pmp import-media
	 *     wp pmp import-media --limit=5
	 *     wp pmp import-media --dry-run
	 *
	 * @param array $args       Positional arguments.
	 * @param array $assoc_args Associative arguments.
	 */
	function pmp_cli_import_media( $args, $assoc_args ) {
		unset( $args );

		$dry_run = ! empty( $assoc_args['dry-run'] );
		$limit   = isset( $assoc_args['limit'] ) ? (int) $assoc_args['limit'] : 0;

		$result = pmp_media_import_all( $dry_run, $limit );

		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}

		foreach ( $result['items'] as $item ) {
			if ( 'failed' === $item['status'] ) {
				WP_CLI::warning( sprintf( '%s - %s', $item['url'], $item['message'] ) );
			}
		}

		$summary = sprintf(
			'%d image(s) in the manifest: %d imported, %d already present, %d failed, %d left for a later run.',
			$result['total'],
			$result['imported'],
			$result['skipped'],
			$result['failed'],
			$result['remaining']
		);

		if ( $dry_run ) {
			WP_CLI::success( 'Dry run - ' . $summary );
		} else {
			WP_CLI::success( $summary );
		}
	}
	WP_CLI::add_command( 'pmp import-media', 'pmp_cli_import_media' );

	/**
	 * Rewrites imported image URLs across post content and post meta.
	 *
	 * Uses the pmp_media_map option written by wp pmp import-media, so run the
	 * import first. Serialised meta values are unserialised before replacement.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Report how many rows would change without writing anything.
	 *
	 * ## EXAMPLES
	 *
	 *     wp pmp rewrite-media
	 *     wp pmp rewrite-media --dry-run
	 *
	 * @param array $args       Positional arguments.
	 * @param array $assoc_args Associative arguments.
	 */
	function pmp_cli_rewrite_media( $args, $assoc_args ) {
		unset( $args );

		$dry_run = ! empty( $assoc_args['dry-run'] );

		$result = pmp_media_rewrite_all( $dry_run );

		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}

		$summary = sprintf(
			'%d post(s) scanned, %d rewritten; %d meta row(s) scanned, %d rewritten.',
			$result['posts_scanned'],
			$result['posts_updated'],
			$result['meta_scanned'],
			$result['meta_updated']
		);

		if ( $dry_run ) {
			WP_CLI::success( 'Dry run - ' . $summary );
		} else {
			WP_CLI::success( $summary );
		}
	}
	WP_CLI::add_command( 'pmp rewrite-media', 'pmp_cli_rewrite_media' );
}

/*
 * Admin fallback: Tools > PMP Media Import.
 */

/**
 * Register the media import screen under the Tools menu.
 */
function pmp_media_register_tools_page() {
	add_management_page(
		__( 'PMP Media Import', 'pmp' ),
		__( 'PMP Media Import', 'pmp' ),
		'manage_options',
		'pmp-media-import',
		'pmp_media_render_tools_page'
	);
}
add_action( 'admin_menu', 'pmp_media_register_tools_page' );

/**
 * Handle the submitted action (if any) and render the Tools screen.
 */
function pmp_media_render_tools_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'pmp' ) );
	}

	$notice   = '';
	$error    = '';
	$failures = array();

	if ( isset( $_POST['pmp_media_import_submit'] ) ) {
		check_admin_referer( 'pmp_media_import', 'pmp_media_import_nonce' );

		if ( ! current_user_can( 'upload_files' ) ) {
			$error = __( 'You do not have permission to add files to the Media Library.', 'pmp' );
		} else {
			$result = pmp_media_import_all( false, PMP_MEDIA_ADMIN_BATCH );

			if ( is_wp_error( $result ) ) {
				$error = $result->get_error_message();
			} else {
				foreach ( $result['items'] as $item ) {
					if ( 'failed' === $item['status'] ) {
						$failures[] = $item['url'] . ' - ' . $item['message'];
					}
				}

				$notice = sprintf(
					/* translators: 1: images in manifest, 2: imported count, 3: already present count, 4: failed count, 5: remaining count. */
					__( '%1$d image(s) in the manifest: %2$d imported, %3$d already present, %4$d failed, %5$d left. Run the import again to continue.', 'pmp' ),
					$result['total'],
					$result['imported'],
					$result['skipped'],
					$result['failed'],
					$result['remaining']
				);
			}
		}
	}

	if ( isset( $_POST['pmp_media_rewrite_submit'] ) ) {
		check_admin_referer( 'pmp_media_rewrite', 'pmp_media_rewrite_nonce' );

		$result = pmp_media_rewrite_all( false );

		if ( is_wp_error( $result ) ) {
			$error = $result->get_error_message();
		} else {
			$notice = sprintf(
				/* translators: 1: posts scanned, 2: posts rewritten, 3: meta rows scanned, 4: meta rows rewritten. */
				__( 'Rewrite complete. %1$d post(s) scanned, %2$d rewritten; %3$d meta row(s) scanned, %4$d rewritten.', 'pmp' ),
				$result['posts_scanned'],
				$result['posts_updated'],
				$result['meta_scanned'],
				$result['meta_updated']
			);
		}
	}

	$manifest       = pmp_media_manifest();
	$manifest_error = is_wp_error( $manifest ) ? $manifest->get_error_message() : '';
	$manifest_count = is_wp_error( $manifest ) ? 0 : count( $manifest );
	$mapped_count   = count( pmp_media_map() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'PMP Media Import', 'pmp' ); ?></h1>

		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<?php if ( $error ) : ?>
			<div class="notice notice-error is-dismissible"><p><?php echo esc_html( $error ); ?></p></div>
		<?php endif; ?>

		<?php if ( $manifest_error ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $manifest_error ); ?></p></div>
		<?php endif; ?>

		<?php if ( $failures ) : ?>
			<div class="notice notice-warning">
				<p><?php esc_html_e( 'These images could not be imported:', 'pmp' ); ?></p>
				<ul>
					<?php foreach ( $failures as $failure ) : ?>
						<li><?php echo esc_html( $failure ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<p>
			<?php
			printf(
				/* translators: 1: number of images in the manifest, 2: number already imported. */
				esc_html__( 'The manifest lists %1$d image(s); %2$d have been imported so far.', 'pmp' ),
				(int) $manifest_count,
				(int) $mapped_count
			);
			?>
		</p>

		<h2><?php esc_html_e( 'Step 1 - Import images', 'pmp' ); ?></h2>
		<p>
			<?php
			printf(
				/* translators: %d: number of images imported per submission. */
				esc_html__( 'Downloads the images listed in the theme media manifest into the Media Library and records where each one now lives. Images already imported are skipped. Up to %d image(s) are imported per submission, so keep submitting until none are left.', 'pmp' ),
				(int) PMP_MEDIA_ADMIN_BATCH
			);
			?>
		</p>
		<form method="post">
			<?php wp_nonce_field( 'pmp_media_import', 'pmp_media_import_nonce' ); ?>
			<?php submit_button( __( 'Import images', 'pmp' ), 'primary', 'pmp_media_import_submit' ); ?>
		</form>

		<h2><?php esc_html_e( 'Step 2 - Rewrite URLs', 'pmp' ); ?></h2>
		<p><?php esc_html_e( 'Replaces the old image URLs with the imported Media Library URLs across post content and post meta. Back up the database before running this: it edits content directly and cannot be undone from here.', 'pmp' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'pmp_media_rewrite', 'pmp_media_rewrite_nonce' ); ?>
			<?php submit_button( __( 'Rewrite URLs', 'pmp' ), 'secondary', 'pmp_media_rewrite_submit' ); ?>
		</form>

		<h2><?php esc_html_e( 'Command line', 'pmp' ); ?></h2>
		<p><?php esc_html_e( 'On servers with WP-CLI the same steps run as: wp pmp import-media, then wp pmp rewrite-media. Both accept --dry-run.', 'pmp' ); ?></p>
	</div>
	<?php
}

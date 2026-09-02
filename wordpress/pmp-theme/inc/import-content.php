<?php
/**
 * Tidy-up that runs after the content export is imported.
 *
 * WordPress gives a post a numbered slug when the one it asked for is taken:
 * import pmp-content.xml and every Chinese page lands on about-2, faq-2 and so
 * on, because its English twin claimed the slug first. Polylang is happy for a
 * translation pair to share one slug — it tells them apart by language — but
 * the filter that permits it is not in place while the importer is running.
 *
 * So the suffix is undone afterwards, once the language terms the import
 * created are there to make the pair unambiguous.
 *
 * @package PMP
 */

defined( 'ABSPATH' ) || exit;

/**
 * Post types whose slugs are worth reclaiming.
 *
 * @return string[]
 */
function pmp_import_slug_post_types() {
	return array( 'page', 'pmp_park', 'pmp_faq', 'pmp_promotion', 'pmp_hall', 'pmp_product', 'post' );
}

/**
 * The language slug a post is tagged with.
 *
 * @param int $post_id Post ID.
 * @return string Language slug, or an empty string when untagged.
 */
function pmp_import_post_language( $post_id ) {
	if ( ! taxonomy_exists( 'language' ) ) {
		return '';
	}

	$terms = wp_get_object_terms( $post_id, 'language', array( 'fields' => 'slugs' ) );

	return ( is_array( $terms ) && $terms ) ? (string) $terms[0] : '';
}

/**
 * Give numbered slugs back their unsuffixed form where a translation took it.
 *
 * A suffix is only removed when the post holding the base slug is of the same
 * post type and a different language — that is the collision the importer
 * caused. Anything else keeps the number it was given, because there the
 * number is doing real work.
 *
 * @param bool $dry_run When true, nothing is written.
 * @return array Result with 'scanned', 'restored' and 'skipped'.
 */
function pmp_import_restore_slugs( $dry_run = false ) {
	global $wpdb;

	$result = array(
		'scanned'  => 0,
		'restored' => 0,
		'skipped'  => 0,
	);

	$types        = pmp_import_slug_post_types();
	$placeholders = implode( ', ', array_fill( 0, count( $types ), '%s' ) );

	// Slugs the importer numbered: "about-2", "faq-gs-1-3" and so on.
	$candidates = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_type, post_name FROM {$wpdb->posts}
			 WHERE post_status = 'publish'
			   AND post_type IN ( {$placeholders} )
			   AND post_name REGEXP '-[0-9]+$'", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Placeholders built above.
			$types
		)
	); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	foreach ( (array) $candidates as $row ) {
		$result['scanned']++;

		$base = preg_replace( '/-\d+$/', '', $row->post_name );

		if ( '' === $base || $base === $row->post_name ) {
			$result['skipped']++;
			continue;
		}

		$holders = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts}
				 WHERE post_name = %s AND post_type = %s AND post_status = 'publish'",
				$base,
				$row->post_type
			)
		); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

		// Nothing holds the base slug, so the number is the slug the content
		// actually asked for -- faq-gs-2 is the second getting-started
		// question, not a collision. Leave it alone.
		if ( empty( $holders ) ) {
			$result['skipped']++;
			continue;
		}

		$language = pmp_import_post_language( (int) $row->ID );
		$clash    = false;

		foreach ( (array) $holders as $holder ) {
			// Same language on the base slug is a real clash: leave the number.
			if ( pmp_import_post_language( (int) $holder->ID ) === $language ) {
				$clash = true;
				break;
			}
		}

		if ( $clash || '' === $language ) {
			$result['skipped']++;
			continue;
		}

		$result['restored']++;

		if ( $dry_run ) {
			continue;
		}

		$wpdb->update( $wpdb->posts, array( 'post_name' => $base ), array( 'ID' => (int) $row->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_post_cache( (int) $row->ID );
	}

	if ( ! $dry_run && $result['restored'] ) {
		flush_rewrite_rules( false );
	}

	return $result;
}

/**
 * Run the tidy-up as soon as an import finishes.
 *
 * Keeps the common path a single step: Tools > Import > WordPress, and the
 * slugs are already right when it reports done.
 */
function pmp_import_after_import() {
	pmp_import_restore_slugs();
}
add_action( 'import_end', 'pmp_import_after_import' );

/*
 * WP-CLI command: wp pmp fix-slugs, for re-running the tidy-up on its own.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {

	/**
	 * Give imported translations back the slug their numbered one replaced.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Report what would change without writing anything.
	 *
	 * ## EXAMPLES
	 *
	 *     wp pmp fix-slugs
	 *     wp pmp fix-slugs --dry-run
	 *
	 * @param array $args       Positional arguments.
	 * @param array $assoc_args Associative arguments.
	 */
	function pmp_cli_fix_slugs( $args, $assoc_args ) {
		$dry_run = isset( $assoc_args['dry-run'] );
		$result  = pmp_import_restore_slugs( $dry_run );

		WP_CLI::log(
			sprintf(
				'Scanned %d numbered slugs, %s %d, left %d alone.',
				$result['scanned'],
				$dry_run ? 'would restore' : 'restored',
				$result['restored'],
				$result['skipped']
			)
		);

		WP_CLI::success( $dry_run ? 'Dry run complete.' : 'Slugs restored.' );
	}

	WP_CLI::add_command( 'pmp fix-slugs', 'pmp_cli_fix_slugs' );
}

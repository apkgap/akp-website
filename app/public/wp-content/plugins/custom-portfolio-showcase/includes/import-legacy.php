<?php
/**
 * One-time import of the legacy Fonfon portfolio catalog.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Catalog captured from the public portfolio archive.
 *
 * @return array<int, array<string, mixed>>
 */
function cps_legacy_catalog() {
	$path = CPS_PATH . 'includes/data/legacy-portfolio.json';
	if ( ! file_exists( $path ) ) {
		return array();
	}
	$decoded = json_decode( (string) file_get_contents( $path ), true );
	return is_array( $decoded ) ? $decoded : array();
}

/**
 * Industry term from the project name and live URL.
 *
 * @param string $title Project title.
 * @param string $url   Live URL.
 * @return string
 */
function cps_legacy_category( $title, $url ) {
	$haystack = strtolower( $title . ' ' . $url );
	$groups   = array(
		'Education & Organization' => array( 'education', 'edentopia', '.org' ),
		'E-Commerce'               => array( 'jewelry', 'woodstore', 'cosmetic', 'shop' ),
		'Service & Agency'         => array( 'massage', 'clinic', 'spa', 'doctor', 'skin', 'florist', 'cafe', 'bistro', 'golf', 'matching', 'tour', 'travel', 'limousine', 'maldives', 'film', 'vision', 'modeling' ),
		'Corporate & Business'     => array( 'energy', 'industrial', 'marine', 'logistic', 'express', 'filter', 'refractory', 'accounting', 'land', 'property', 'group', 'solution' ),
	);
	foreach ( $groups as $term => $needles ) {
		foreach ( $needles as $needle ) {
			if ( false !== strpos( $haystack, $needle ) ) {
				return $term;
			}
		}
	}
	return 'Corporate & Business';
}

/**
 * Build term from the homepage signals stored in the catalog.
 *
 * @param array<string, mixed> $item Catalog row.
 * @return string
 */
function cps_legacy_type( array $item ) {
	$url = strtolower( (string) ( $item['url'] ?? '' ) );
	if ( false !== strpos( $url, '.app' ) ) {
		return 'Custom System / Web App';
	}
	if ( ! empty( $item['woocommerce'] ) ) {
		return 'WooCommerce';
	}
	if ( ! empty( $item['elementor'] ) ) {
		return 'Page Builder (Elementor)';
	}
	if ( ! empty( $item['wordpress'] ) ) {
		return 'Custom Theme / Full Custom';
	}
	return 'WordPress (unverified)';
}

/**
 * Import the catalog.
 *
 * @param bool $dry_run Skip writes when true.
 * @return array<string, int>
 */
function cps_import_legacy_catalog( $dry_run = false ) {
	$counts = array(
		'created' => 0,
		'skipped' => 0,
		'images'  => 0,
		'failed'  => 0,
	);

	foreach ( cps_legacy_catalog() as $index => $item ) {
		$title = sanitize_text_field( (string) ( $item['title'] ?? '' ) );
		$url   = esc_url_raw( (string) ( $item['url'] ?? '' ) );
		if ( '' === $title || '' === $url ) {
			++$counts['failed'];
			continue;
		}
		if ( cps_legacy_exists( $title, $url ) ) {
			++$counts['skipped'];
			continue;
		}
		if ( $dry_run ) {
			++$counts['created'];
			continue;
		}

		$category = cps_legacy_category( $title, $url );
		$type     = cps_legacy_type( $item );
		cps_legacy_ensure_term( $category, 'portfolio_category' );
		cps_legacy_ensure_term( $type, 'portfolio_type' );

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'portfolio',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => '',
				'menu_order'   => (int) $index,
			),
			true
		);
		if ( is_wp_error( $post_id ) ) {
			++$counts['failed'];
			continue;
		}

		update_post_meta( $post_id, '_portfolio_url', $url );
		update_post_meta( $post_id, '_portfolio_client', sanitize_text_field( (string) ( $item['client'] ?? $title ) ) );
		update_post_meta( $post_id, '_portfolio_year', sanitize_text_field( (string) ( $item['year'] ?? '' ) ) );
		wp_set_object_terms( $post_id, $category, 'portfolio_category' );
		wp_set_object_terms( $post_id, $type, 'portfolio_type' );

		$image = esc_url_raw( (string) ( $item['image'] ?? '' ) );
		if ( '' !== $image ) {
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$attachment_id = media_sideload_image( $image, $post_id, $title, 'id' );
			if ( ! is_wp_error( $attachment_id ) ) {
				set_post_thumbnail( $post_id, (int) $attachment_id );
				++$counts['images'];
			}
		}
		++$counts['created'];
	}

	return $counts;
}

/**
 * Whether this title or live URL is already stored.
 *
 * @param string $title Project title.
 * @param string $url   Live URL.
 * @return bool
 */
function cps_legacy_exists( $title, $url ) {
	global $wpdb;
	$by_title = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status <> 'trash' AND post_title = %s LIMIT 1",
			'portfolio',
			$title
		)
	);
	if ( $by_title ) {
		return true;
	}
	$by_url = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_portfolio_url' AND ( meta_value = %s OR meta_value = %s ) LIMIT 1",
			$url,
			untrailingslashit( $url )
		)
	);
	return $by_url > 0;
}

/**
 * Create a taxonomy term when it is missing.
 *
 * @param string $name     Term name.
 * @param string $taxonomy Taxonomy.
 */
function cps_legacy_ensure_term( $name, $taxonomy ) {
	if ( ! term_exists( $name, $taxonomy ) ) {
		wp_insert_term( $name, $taxonomy );
	}
}

/**
 * Admin tool page.
 */
function cps_legacy_admin_menu() {
	add_submenu_page(
		'edit.php?post_type=portfolio',
		__( 'Import legacy portfolio', 'custom-portfolio-showcase' ),
		__( 'Import legacy', 'custom-portfolio-showcase' ),
		'manage_options',
		'cps-import-legacy',
		'cps_legacy_admin_page'
	);
}
add_action( 'admin_menu', 'cps_legacy_admin_menu' );

/**
 * Render and handle the import form.
 */
function cps_legacy_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$message = '';
	if ( isset( $_POST['cps_import_legacy'] ) ) {
		check_admin_referer( 'cps_import_legacy' );
		$dry_run = isset( $_POST['cps_dry_run'] );
		$result  = cps_import_legacy_catalog( $dry_run );
		$message = sprintf(
			/* translators: 1: created, 2: skipped, 3: images, 4: failed */
			__( 'Created %1$d, skipped %2$d, images %3$d, failed %4$d.', 'custom-portfolio-showcase' ),
			(int) $result['created'],
			(int) $result['skipped'],
			(int) $result['images'],
			(int) $result['failed']
		);
		if ( $dry_run ) {
			$message = __( 'Dry run. ', 'custom-portfolio-showcase' ) . $message;
		}
	}
	echo '<div id="cps-import-legacy" class="wrap">';
	echo '<h1>' . esc_html__( 'Import legacy portfolio', 'custom-portfolio-showcase' ) . '</h1>';
	if ( $message ) {
		echo '<div class="notice notice-success"><p>' . esc_html( $message ) . '</p></div>';
	}
	echo '<p>' . esc_html( sprintf( /* translators: %d: catalog size */ __( '%d projects are ready in the catalog.', 'custom-portfolio-showcase' ), count( cps_legacy_catalog() ) ) ) . '</p>';
	echo '<form method="post">';
	wp_nonce_field( 'cps_import_legacy' );
	echo '<input type="hidden" name="cps_import_legacy" value="1" />';
	echo '<p><label><input type="checkbox" name="cps_dry_run" value="1" /> ' . esc_html__( 'Dry run', 'custom-portfolio-showcase' ) . '</label></p>';
	submit_button( __( 'Import projects', 'custom-portfolio-showcase' ) );
	echo '</form></div>';
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'cps import-legacy',
		static function ( $args, $assoc ) {
			unset( $args );
			$dry_run = isset( $assoc['dry-run'] );
			$result  = cps_import_legacy_catalog( $dry_run );
			WP_CLI::success( wp_json_encode( $result ) );
		}
	);
}

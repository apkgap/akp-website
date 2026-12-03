<?php
/**
 * Public portfolio query endpoint.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register GET /cps/v1/items.
 */
function cps_register_rest_routes() {
	register_rest_route(
		'cps/v1',
		'/items',
		array(
			'methods'             => 'GET',
			'callback'            => 'cps_rest_items',
			'permission_callback' => '__return_true',
			'args'                => array(
				'category' => array(
					'type'              => 'string',
					'sanitize_callback' => 'cps_sanitize_slug_list',
				),
				'type'     => array(
					'type'              => 'string',
					'sanitize_callback' => 'cps_sanitize_slug_list',
				),
				'company'  => array(
					'type'              => 'string',
					'sanitize_callback' => 'cps_sanitize_text_list',
				),
				'search'   => array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				),
				'paged'    => array(
					'type'              => 'integer',
					'default'           => 1,
					'sanitize_callback' => 'absint',
				),
				'per_page' => array(
					'type'              => 'integer',
					'default'           => 9,
					'sanitize_callback' => 'absint',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'cps_register_rest_routes' );

/**
 * Split a comma list and sanitize each part.
 *
 * @param string   $value    Raw list.
 * @param callable $sanitize Sanitizer.
 * @return string[]
 */
function cps_list_values( $value, $sanitize ) {
	$parts = array_map( 'trim', explode( ',', (string) $value ) );
	$parts = array_map( $sanitize, $parts );
	return array_values( array_filter( $parts, static function ( $part ) {
		return '' !== $part;
	} ) );
}

/**
 * Sanitize a comma-separated slug list.
 *
 * @param string $value Raw value.
 * @return string
 */
function cps_sanitize_slug_list( $value ) {
	return implode( ',', cps_list_values( $value, 'sanitize_title' ) );
}

/**
 * Sanitize a comma-separated text list.
 *
 * @param string $value Raw value.
 * @return string
 */
/**
 * Turn stored HTML entities back into readable text.
 *
 * @param string $value Raw text.
 * @return string
 */
function cps_plain_text( $value ) {
	return html_entity_decode( (string) $value, ENT_QUOTES, 'UTF-8' );
}

function cps_sanitize_text_list( $value ) {
	return implode( ',', cps_list_values( $value, 'sanitize_text_field' ) );
}

/**
 * Query portfolio items.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function cps_rest_items( WP_REST_Request $request ) {
	$category = (string) $request->get_param( 'category' );
	$type     = (string) $request->get_param( 'type' );
	$company  = (string) $request->get_param( 'company' );
	$search   = (string) $request->get_param( 'search' );
	$paged    = max( 1, (int) $request->get_param( 'paged' ) );
	$per_page = max( 1, min( 24, (int) $request->get_param( 'per_page' ) ) );

	$query = cps_query_items( $category, $type, $paged, $per_page, $company, $search );
	$items = array();

	foreach ( $query->posts as $post ) {
		if ( $post instanceof WP_Post ) {
			$items[] = cps_format_item( $post );
		}
	}

	$response = new WP_REST_Response(
		array(
			'items' => $items,
			'total' => (int) $query->found_posts,
			'pages' => (int) $query->max_num_pages,
			'page'  => $paged,
		)
	);
	$response->header( 'Cache-Control', 'public, max-age=60' );
	return $response;
}

/**
 * Build a filtered portfolio query.
 *
 * @param string $category Category slug.
 * @param string $type     Type slug.
 * @param int    $paged    Page number.
 * @param int    $per_page Items per page.
 * @return WP_Query
 */
function cps_query_items( $category, $type, $paged, $per_page, $company = '', $search = '' ) {
	$args = array(
		'post_type'      => 'portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $paged,
		'no_found_rows'  => false,
		'cps_pin'        => true,
	);

	$tax = array();
	$categories = cps_list_values( $category, 'sanitize_title' );
	$categories = array_values( array_filter( $categories, static function ( $slug ) {
		return term_exists( $slug, 'portfolio_category' );
	} ) );
	if ( $categories ) {
		$tax[] = array(
			'taxonomy' => 'portfolio_category',
			'field'    => 'slug',
			'terms'    => $categories,
			'operator' => 'IN',
		);
	}
	$types = cps_list_values( $type, 'sanitize_title' );
	$types = array_values( array_filter( $types, static function ( $slug ) {
		return term_exists( $slug, 'portfolio_type' );
	} ) );
	if ( $types ) {
		$tax[] = array(
			'taxonomy' => 'portfolio_type',
			'field'    => 'slug',
			'terms'    => $types,
			'operator' => 'IN',
		);
	}
	if ( count( $tax ) > 1 ) {
		$tax['relation'] = 'AND';
	}
	if ( $tax ) {
		$args['tax_query'] = $tax;
	}
	$companies = cps_list_values( $company, 'sanitize_text_field' );
	if ( $companies ) {
		$meta = array( 'relation' => 'OR' );
		foreach ( $companies as $name ) {
			$meta[] = array(
				'key'   => '_portfolio_company',
				'value' => $name,
			);
		}
		$args['meta_query'] = $meta;
	}
	$search = sanitize_text_field( $search );
	if ( '' !== $search ) {
		$args['s'] = $search;
	}

	return new WP_Query( $args );
}

/**
 * Keep pinned projects ahead of the normal order.
 *
 * @param array<string, string> $clauses Query clauses.
 * @param WP_Query              $query   Query.
 * @return array<string, string>
 */
function cps_pin_posts_clauses( $clauses, $query ) {
	if ( ! $query instanceof WP_Query || ! $query->get( 'cps_pin' ) ) {
		return $clauses;
	}
	global $wpdb;
	$clauses['join']   .= " LEFT JOIN {$wpdb->postmeta} AS cps_pin_meta ON ({$wpdb->posts}.ID = cps_pin_meta.post_id AND cps_pin_meta.meta_key = '_portfolio_pinned')";
	$clauses['orderby'] = "CASE WHEN cps_pin_meta.meta_value = '1' THEN 0 ELSE 1 END ASC, " . $clauses['orderby'];
	return $clauses;
}
add_filter( 'posts_clauses', 'cps_pin_posts_clauses', 10, 2 );

/**
 * Show pinned projects first in the portfolio admin list.
 *
 * @param WP_Query $query Query.
 */
function cps_admin_pin_order( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'portfolio' !== $query->get( 'post_type' ) ) {
		return;
	}
	$query->set( 'cps_pin', true );
}
add_action( 'pre_get_posts', 'cps_admin_pin_order' );

/**
 * Shape one project for the front end.
 *
 * @param WP_Post $post Post.
 * @return array<string, mixed>
 */
function cps_format_item( WP_Post $post ) {
	$gallery_ids = get_post_meta( $post->ID, '_portfolio_gallery', true );
	$gallery     = array();
	if ( is_array( $gallery_ids ) ) {
		foreach ( $gallery_ids as $attachment_id ) {
			$src = wp_get_attachment_image_url( (int) $attachment_id, 'large' );
			if ( $src ) {
				$gallery[] = $src;
			}
		}
	}

	$thumb = get_the_post_thumbnail_url( $post, 'large' );
	if ( ! $thumb && $gallery ) {
		$thumb = $gallery[0];
	}

	return array(
		'id'           => $post->ID,
		'title'        => cps_plain_text( get_the_title( $post ) ),
		'excerpt'      => cps_plain_text( wp_strip_all_tags( get_the_excerpt( $post ) ) ),
		'content'      => cps_plain_text( wp_strip_all_tags( $post->post_content ) ),
		'permalink'    => get_permalink( $post ),
		'thumb'        => $thumb ? $thumb : '',
		'client'       => cps_plain_text( (string) get_post_meta( $post->ID, '_portfolio_client', true ) ),
		'company'      => cps_plain_text( (string) get_post_meta( $post->ID, '_portfolio_company', true ) ),
		'company_logo' => (string) wp_get_attachment_image_url( absint( get_post_meta( $post->ID, '_portfolio_company_logo', true ) ), 'thumbnail' ),
		'url'          => (string) get_post_meta( $post->ID, '_portfolio_url', true ),
		'year'         => (string) get_post_meta( $post->ID, '_portfolio_year', true ),
		'pinned'       => '1' === (string) get_post_meta( $post->ID, '_portfolio_pinned', true ),
		'categories'   => array_map( 'cps_plain_text', wp_list_pluck( get_the_terms( $post, 'portfolio_category' ) ?: array(), 'name' ) ),
		'types'        => array_map( 'cps_plain_text', wp_list_pluck( get_the_terms( $post, 'portfolio_type' ) ?: array(), 'name' ) ),
		'tech_stacks'  => function_exists( 'cps_get_portfolio_tech_stacks' ) ? cps_get_portfolio_tech_stacks( (int) $post->ID ) : array(),
		'gallery'      => $gallery,
	);
}

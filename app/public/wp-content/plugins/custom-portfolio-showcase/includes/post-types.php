<?php
/**
 * Portfolio post type, taxonomies, and meta.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the portfolio post type.
 */
function cps_register_post_type() {
	register_post_type(
		'portfolio',
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio', 'custom-portfolio-showcase' ),
				'singular_name' => __( 'Project', 'custom-portfolio-showcase' ),
				'add_new_item'  => __( 'Add Project', 'custom-portfolio-showcase' ),
				'edit_item'     => __( 'Edit Project', 'custom-portfolio-showcase' ),
				'menu_name'     => __( 'Portfolio', 'custom-portfolio-showcase' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-portfolio',
			'rewrite'      => array( 'slug' => 'portfolio' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		)
	);
}
add_action( 'init', 'cps_register_post_type' );

/**
 * Register both portfolio taxonomies.
 */
function cps_register_taxonomies() {
	register_taxonomy(
		'portfolio_category',
		'portfolio',
		array(
			'labels'            => array(
				'name'          => __( 'Categories', 'custom-portfolio-showcase' ),
				'singular_name' => __( 'Category', 'custom-portfolio-showcase' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'portfolio-category' ),
		)
	);

	register_taxonomy(
		'portfolio_type',
		'portfolio',
		array(
			'labels'            => array(
				'name'          => __( 'Types', 'custom-portfolio-showcase' ),
				'singular_name' => __( 'Type', 'custom-portfolio-showcase' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'portfolio-type' ),
		)
	);
}
add_action( 'init', 'cps_register_taxonomies' );

/**
 * Expose project meta to the REST API and block editor.
 */
function cps_register_meta() {
	$auth = static function () {
		return current_user_can( 'edit_posts' );
	};

	register_post_meta(
		'portfolio',
		'_portfolio_client',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => $auth,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	register_post_meta(
		'portfolio',
		'_portfolio_url',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => $auth,
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	register_post_meta(
		'portfolio',
		'_portfolio_company',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => $auth,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	register_post_meta(
		'portfolio',
		'_portfolio_company_logo',
		array(
			'type'              => 'integer',
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => $auth,
			'sanitize_callback' => 'absint',
		)
	);

	register_post_meta(
		'portfolio',
		'_portfolio_year',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => $auth,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	register_post_meta(
		'portfolio',
		'_portfolio_pinned',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => $auth,
			'sanitize_callback' => static function ( $value ) {
				return '1' === (string) $value ? '1' : '0';
			},
		)
	);

	register_post_meta(
		'portfolio',
		'_portfolio_gallery',
		array(
			'type'              => 'array',
			'single'            => true,
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'integer' ),
				),
			),
			'auth_callback'     => $auth,
			'sanitize_callback' => static function ( $value ) {
				if ( ! is_array( $value ) ) {
					return array();
				}
				return array_values( array_filter( array_map( 'absint', $value ) ) );
			},
		)
	);
}
add_action( 'init', 'cps_register_meta' );

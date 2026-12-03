<?php
/**
 * Portfolio settings screen.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the option for the REST settings endpoint.
 */
function cps_register_settings() {
	register_setting(
		'cps',
		'cps_settings',
		array(
			'type'              => 'object',
			'default'           => cps_default_settings(),
			'show_in_rest'      => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'columns'       => array( 'type' => 'integer' ),
						'per_page'      => array( 'type' => 'integer' ),
						'accent'        => array( 'type' => 'string' ),
						'show_category' => array( 'type' => 'boolean' ),
						'show_type'     => array( 'type' => 'boolean' ),
					),
				),
			),
			'sanitize_callback' => 'cps_sanitize_settings',
		)
	);
}
add_action( 'rest_api_init', 'cps_register_settings' );
add_action( 'admin_init', 'cps_register_settings' );

/**
 * Whitelist settings before save.
 *
 * @param mixed $value Raw value.
 * @return array<string, mixed>
 */
function cps_sanitize_settings( $value ) {
	$value   = is_array( $value ) ? $value : array();
	$columns = isset( $value['columns'] ) ? (int) $value['columns'] : 3;
	return array(
		'columns'       => in_array( $columns, array( 2, 3, 4 ), true ) ? $columns : 3,
		'per_page'      => max( 1, min( 24, isset( $value['per_page'] ) ? (int) $value['per_page'] : 9 ) ),
		'accent'        => sanitize_hex_color( isset( $value['accent'] ) ? (string) $value['accent'] : '' ) ?: '#111111',
		'show_category' => ! empty( $value['show_category'] ),
		'show_type'     => ! empty( $value['show_type'] ),
	);
}

/**
 * Settings submenu.
 */
function cps_settings_menu() {
	add_submenu_page(
		'edit.php?post_type=portfolio',
		__( 'Portfolio Settings', 'custom-portfolio-showcase' ),
		__( 'Portfolio Settings', 'custom-portfolio-showcase' ),
		'manage_options',
		'cps-settings',
		'cps_render_settings_page'
	);
}
add_action( 'admin_menu', 'cps_settings_menu' );

/**
 * Settings screen root.
 */
function cps_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div id="cps-settings" class="wrap"></div>';
}

/**
 * Enqueue the settings app.
 *
 * @param string $hook Current admin page.
 */
function cps_settings_assets( $hook ) {
	if ( 'portfolio_page_cps-settings' !== $hook ) {
		return;
	}
	$script = CPS_PATH . 'assets/js/admin.js';
	wp_enqueue_style( 'wp-components' );
	wp_enqueue_script(
		'cps-admin',
		CPS_URL . 'assets/js/admin.js',
		array( 'wp-element', 'wp-components', 'wp-api-fetch', 'wp-i18n' ),
		file_exists( $script ) ? (string) filemtime( $script ) : CPS_VERSION,
		true
	);
	wp_add_inline_script(
		'cps-admin',
		'window.cpsSettingsBoot = ' . wp_json_encode( cps_get_settings() ) . ';',
		'before'
	);
}
add_action( 'admin_enqueue_scripts', 'cps_settings_assets' );

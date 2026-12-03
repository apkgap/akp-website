<?php
/**
 * Plugin Name: Custom Portfolio Showcase
 * Description: Portfolio grid with dual-taxonomy filters, a shortcode, and a block.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Text Domain: custom-portfolio-showcase
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CPS_VERSION', '1.0.0' );
define( 'CPS_FILE', __FILE__ );
define( 'CPS_PATH', plugin_dir_path( __FILE__ ) );
define( 'CPS_URL', plugin_dir_url( __FILE__ ) );

require_once CPS_PATH . 'includes/post-types.php';
require_once CPS_PATH . 'includes/tech-stack.php';
require_once CPS_PATH . 'includes/meta-box.php';
require_once CPS_PATH . 'includes/rest-api.php';
require_once CPS_PATH . 'includes/settings.php';
require_once CPS_PATH . 'includes/shortcode.php';
require_once CPS_PATH . 'includes/template.php';
require_once CPS_PATH . 'includes/import-legacy.php';
require_once CPS_PATH . 'includes/work-process-cpt.php';

/**
 * Load the Elementor widget only after Elementor itself is loaded.
 */
function cps_elementor_boot() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	add_action( 'elementor/elements/categories_registered', 'cps_register_elementor_category' );
	add_action( 'elementor/widgets/register', 'cps_register_elementor_widgets' );
}
add_action( 'plugins_loaded', 'cps_elementor_boot' );

/**
 * Portfolio widget category.
 *
 * @param \Elementor\Elements_Manager $elements Elementor elements manager.
 */
function cps_register_elementor_category( $elements ) {
	$elements->add_category(
		'cps-portfolio-widgets',
		array(
			'title' => __( 'Portfolio Showcase', 'custom-portfolio-showcase' ),
			'icon'  => 'dashicons-portfolio',
		)
	);
}

/**
 * Register grouped portfolio widget.
 *
 * @param \Elementor\Widgets_Manager $widgets Elementor widgets manager.
 */
function cps_register_elementor_widgets( $widgets ) {
	require_once CPS_PATH . 'includes/elementor/class-grouped-portfolio-widget.php';
	require_once CPS_PATH . 'includes/elementor/class-grouped-work-process-widget.php';
	require_once CPS_PATH . 'includes/elementor/class-work-process-widget.php';
	$widgets->register( new CPS_Grouped_Portfolio_Widget() );
	$widgets->register( new CPS_Grouped_Work_Process_Widget() );
	$widgets->register( new CPS_Work_Process_Repeater_Widget() );
}

/**
 * Default settings.
 *
 * @return array<string, mixed>
 */
function cps_default_settings() {
	return array(
		'columns'       => 3,
		'per_page'      => 9,
		'accent'        => '#111111',
		'show_category' => true,
		'show_type'     => true,
	);
}

/**
 * Saved settings merged with defaults.
 *
 * @return array<string, mixed>
 */
function cps_get_settings() {
	$saved = get_option( 'cps_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$settings = wp_parse_args( $saved, cps_default_settings() );
	$columns  = (int) $settings['columns'];
	$settings['columns']       = in_array( $columns, array( 2, 3, 4 ), true ) ? $columns : 3;
	$settings['per_page']      = max( 1, min( 24, (int) $settings['per_page'] ) );
	$settings['accent']        = sanitize_hex_color( (string) $settings['accent'] ) ?: '#111111';
	$settings['show_category'] = (bool) $settings['show_category'];
	$settings['show_type']     = (bool) $settings['show_type'];
	return $settings;
}

/**
 * Register front-end assets. Enqueue only when a view needs them.
 */
function cps_register_assets() {
	$css = CPS_PATH . 'assets/css/frontend.css';
	$js  = CPS_PATH . 'assets/js/frontend.js';

	wp_register_style(
		'cps-front',
		CPS_URL . 'assets/css/frontend.css',
		array(),
		file_exists( $css ) ? (string) filemtime( $css ) : CPS_VERSION
	);

	wp_register_script(
		'cps-front',
		CPS_URL . 'assets/js/frontend.js',
		array(),
		file_exists( $js ) ? (string) filemtime( $js ) : CPS_VERSION,
		true
	);

	$process_css = CPS_PATH . 'assets/css/work-process.css';
	wp_register_style(
		'cps-work-process',
		CPS_URL . 'assets/css/work-process.css',
		array(),
		file_exists( $process_css ) ? (string) filemtime( $process_css ) : CPS_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'cps_register_assets' );

/**
 * Print the registered front-end assets.
 */
function cps_enqueue_front() {
	wp_enqueue_style( 'cps-front' );
	wp_enqueue_script( 'cps-front' );
}

add_action(
	'wp',
	static function () {
		if ( is_singular( 'portfolio' ) || is_post_type_archive( 'portfolio' ) ) {
			cps_enqueue_front();
			return;
		}
		if ( is_singular( 'work_process' ) || is_post_type_archive( 'work_process' ) ) {
			wp_enqueue_style( 'cps-work-process' );
			return;
		}
		if ( ! is_singular() ) {
			return;
		}
		$post = get_post();
		if ( ! $post instanceof WP_Post ) {
			return;
		}
		if ( has_shortcode( $post->post_content, 'custom_portfolio' ) || has_block( 'cps/portfolio-grid', $post ) ) {
			cps_enqueue_front();
		}
	}
);

register_activation_hook(
	CPS_FILE,
	static function () {
		cps_register_post_type();
		cps_register_taxonomies();
		if ( function_exists( 'cps_register_tech_stack_taxonomy' ) ) {
			cps_register_tech_stack_taxonomy();
		}
		cps_register_work_process();
		flush_rewrite_rules();
	}
);

register_deactivation_hook(
	CPS_FILE,
	static function () {
		flush_rewrite_rules();
	}
);

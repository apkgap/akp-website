<?php
/**
 * Enqueue scripts and styles.
 *
 * @package apk_theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

function apk_theme_scripts()
{
    // Roboto (Local)
    $roboto_css_path = get_template_directory() . '/assets/fonts/roboto/font.css';
    if (file_exists($roboto_css_path)) {
        wp_enqueue_style(
            'roboto-local',
            get_template_directory_uri() . '/assets/fonts/roboto/font.css',
            array(),
            filemtime($roboto_css_path)
        );
    }

    // Noto Sans Thai (Local)
    $noto_css_path = get_template_directory() . '/assets/fonts/noto-sans-thai/font.css';
    if (file_exists($noto_css_path)) {
        wp_enqueue_style(
            'noto-sans-thai',
            get_template_directory_uri() . '/assets/fonts/noto-sans-thai/font.css',
            array(),
            filemtime($noto_css_path)
        );
    }

    // Enqueue Tailwind CSS (Load First)
    $tailwind_css_path = get_template_directory() . '/dist/tailwind.css';
    $tailwind_css_ver = file_exists($tailwind_css_path) ? filemtime($tailwind_css_path) : _S_VERSION;
    wp_enqueue_style(
        'apk-theme-tailwind',
        get_template_directory_uri() . '/dist/tailwind.css',
        array('roboto-local', 'noto-sans-thai'),
        $tailwind_css_ver
    );

    $footer_css_path = get_template_directory() . '/assets/css/footer.css';
    if ( file_exists( $footer_css_path ) ) {
        wp_enqueue_style(
            'apk-theme-footer',
            get_template_directory_uri() . '/assets/css/footer.css',
            array( 'apk-theme-tailwind' ),
            (string) filemtime( $footer_css_path )
        );
    }

    // Remix Icon (Local); prefer the esbuild-minified copy when available
    $remix_min_path = get_template_directory() . '/assets/remixicon/fonts/remixicon.min.css';
    $remix_css_path = get_template_directory() . '/assets/remixicon/fonts/remixicon.css';
    $remix_path = file_exists($remix_min_path) ? $remix_min_path : $remix_css_path;
    if (file_exists($remix_path)) {
        wp_enqueue_style(
            'apk-theme-remixicon',
            get_template_directory_uri() . '/assets/remixicon/fonts/' . basename($remix_path),
            array(),
            filemtime($remix_path)
        );
    }

    // Enqueue Main JS Bundle (Alpine.js, etc.)
    $app_js_path = get_template_directory() . '/dist/app.js';
    $app_js_ver = file_exists($app_js_path) ? filemtime($app_js_path) : _S_VERSION;

    // app.js guards $.fn.datepicker internally, so jQuery UI is only needed
    // on screens that render [data-datepicker="true"] inputs.
    $app_js_deps = array();
    if (is_post_type_archive('procurement') || is_tax('procurement_category')) {
        $app_js_deps[] = 'jquery-ui-datepicker';
        wp_enqueue_style('jquery-ui-datepicker');
    }

    wp_enqueue_script(
        'apk-theme-app-js',
        get_template_directory_uri() . '/dist/app.js',
        $app_js_deps,
        $app_js_ver,
        true
    );

    wp_style_add_data('apk-theme-style', 'rtl', 'replace');

    $nav_js_path = get_template_directory() . '/js/navigation.js';
    $nav_js_ver = file_exists($nav_js_path) ? filemtime($nav_js_path) : _S_VERSION;
    wp_enqueue_script(
        'apk-theme-navigation',
        get_template_directory_uri() . '/js/navigation.js',
        array(),
        $nav_js_ver,
        true
    );

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'apk_theme_scripts');

function apk_theme_admin_scripts($hook) {
    // Noto Sans Thai for admin
    $noto_css_path = get_template_directory() . '/assets/fonts/noto-sans-thai/font.css';
    if (file_exists($noto_css_path)) {
        wp_enqueue_style(
            'noto-sans-thai-admin',
            get_template_directory_uri() . '/assets/fonts/noto-sans-thai/font.css',
            array(),
            filemtime($noto_css_path)
        );
    }

    // Remix Icon (Local) for admin screens
    $remix_css_path = get_template_directory() . '/assets/remixicon/fonts/remixicon.css';
    if (file_exists($remix_css_path)) {
        wp_enqueue_style(
            'apk-theme-remixicon-admin',
            get_template_directory_uri() . '/assets/remixicon/fonts/remixicon.css',
            array(),
            filemtime($remix_css_path)
        );
    }
}
add_action('admin_enqueue_scripts', 'apk_theme_admin_scripts');

/**
 * Styles for the shared error screen. Call before get_header().
 */
function apk_theme_error_body_class( array $classes ): array {
	$classes[] = 'apk-theme-is-error';
	return $classes;
}

/**
 * Elementor loads full Google Roboto while the theme ships local Roboto
 * (assets/fonts/roboto/font.css). Drop only the duplicate Roboto handles;
 * other families from the kit (e.g. Roboto Slab) stay untouched.
 *
 * Runs on wp_print_styles because Elementor enqueues fonts on wp_head(7).
 */
function apk_theme_dequeue_duplicate_google_fonts(): void
{
    if (wp_styles()->query('elementor-gf-roboto')) {
        wp_dequeue_style('elementor-gf-roboto');
    }
    if (wp_styles()->query('elementor-gf-local-roboto')) {
        wp_dequeue_style('elementor-gf-local-roboto');
    }
}
add_action('wp_print_styles', 'apk_theme_dequeue_duplicate_google_fonts', 5);

function apk_theme_enqueue_error_screen(): void {
	add_filter( 'body_class', 'apk_theme_error_body_class' );

	$path = get_template_directory() . '/assets/css/error-screen.css';
	if ( ! file_exists( $path ) ) {
		return;
	}

	wp_enqueue_style(
		'apk-theme-error-screen',
		get_template_directory_uri() . '/assets/css/error-screen.css',
		array( 'apk-theme-tailwind' ),
		(string) filemtime( $path )
	);
}

<?php
/**
 * Single project template loader.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Use the plugin single template when the theme does not provide one.
 *
 * @param string $template Current template.
 * @return string
 */
function cps_template_include( $template ) {
	foreach ( array( 'portfolio', 'work_process' ) as $type ) {
		if ( is_post_type_archive( $type ) ) {
			$file = 'archive-' . $type . '.php';
			$theme = locate_template( array( $file ) );
			$archive = CPS_PATH . 'templates/' . $file;
			return $theme ?: ( file_exists( $archive ) ? $archive : $template );
		}
	}
	$map = array(
		'portfolio'    => 'single-portfolio.php',
		'work_process' => 'single-work_process.php',
	);
	foreach ( $map as $type => $file ) {
		if ( ! is_singular( $type ) ) {
			continue;
		}
		$theme = locate_template( array( $file ) );
		if ( $theme ) {
			return $theme;
		}
		$plugin = CPS_PATH . 'templates/' . $file;
		return file_exists( $plugin ) ? $plugin : $template;
	}
	return $template;
}
add_filter( 'template_include', 'cps_template_include' );

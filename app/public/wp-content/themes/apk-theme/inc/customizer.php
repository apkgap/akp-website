<?php
/**
 * apk_theme Theme Customizer
 *
 * @package apk_theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function apk_theme_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'apk_theme_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'apk_theme_customize_partial_blogdescription',
			)
		);
	}
}
add_action( 'customize_register', 'apk_theme_customize_register' );

/**
 * Footer contact, social links, and detail copy.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function apk_theme_customize_footer( $wp_customize ) {
	$wp_customize->add_section(
		'apk_theme_footer',
		array(
			'title'    => __( 'Footer', 'apk-theme' ),
			'priority' => 90,
		)
	);

	$fields = array(
		'apk_footer_detail'    => array( 'label' => __( 'รายละเอียด', 'apk-theme' ), 'sanitize' => 'sanitize_textarea_field' ),
		'apk_footer_email'     => array( 'label' => __( 'อีเมล', 'apk-theme' ), 'sanitize' => 'sanitize_email' ),
		'apk_footer_phone'     => array( 'label' => __( 'โทรศัพท์', 'apk-theme' ), 'sanitize' => 'sanitize_text_field' ),
		'apk_footer_address'   => array( 'label' => __( 'ที่อยู่', 'apk-theme' ), 'sanitize' => 'sanitize_text_field' ),
		'apk_footer_facebook'  => array( 'label' => __( 'Facebook', 'apk-theme' ), 'sanitize' => 'esc_url_raw' ),
		'apk_footer_instagram' => array( 'label' => __( 'Instagram', 'apk-theme' ), 'sanitize' => 'esc_url_raw' ),
		'apk_footer_line'      => array( 'label' => __( 'LINE', 'apk-theme' ), 'sanitize' => 'esc_url_raw' ),
		'apk_footer_linkedin'  => array( 'label' => __( 'LinkedIn', 'apk-theme' ), 'sanitize' => 'esc_url_raw' ),
		'apk_footer_github'    => array( 'label' => __( 'GitHub', 'apk-theme' ), 'sanitize' => 'esc_url_raw' ),
		'apk_footer_jobtopgun' => array( 'label' => __( 'JobTopGun', 'apk-theme' ), 'sanitize' => 'esc_url_raw' ),
		'apk_footer_jobdb'     => array( 'label' => __( 'JobDB', 'apk-theme' ), 'sanitize' => 'esc_url_raw' ),
		'apk_footer_youtube'   => array( 'label' => __( 'YouTube', 'apk-theme' ), 'sanitize' => 'esc_url_raw' ),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => '',
				'sanitize_callback' => $field['sanitize'],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field['label'],
				'section' => 'apk_theme_footer',
				'type'    => 'apk_footer_detail' === $id ? 'textarea' : 'text',
			)
		);
	}
}
add_action( 'customize_register', 'apk_theme_customize_footer' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function apk_theme_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function apk_theme_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function apk_theme_customize_preview_js() {
	wp_enqueue_script( 'apk-theme-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), _S_VERSION, true );
}
add_action( 'customize_preview_init', 'apk_theme_customize_preview_js' );

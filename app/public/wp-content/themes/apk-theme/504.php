<?php
/**
 * 504 template.
 *
 * @package apk_theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

apk_theme_enqueue_error_screen();
get_header();

set_query_var(
	'apk_theme_error',
	array(
		'code'      => '504',
		'title'     => __( 'เซิร์ฟเวอร์ตอบช้า', 'apk-theme' ),
		'message'   => __( 'ต้นทางใช้เวลานานเกินไป น่าจะเป็นปัญหาชั่วคราว ลองโหลดหน้านี้อีกครั้งได้', 'apk-theme' ),
		'secondary' => 'reload',
	)
);
get_template_part( 'template-parts/error-screen' );

get_footer();

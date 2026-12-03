<?php
/**
 * 404 template.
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
		'code'        => '404',
		'title'       => __( 'ไม่พบหน้านี้', 'apk-theme' ),
		'message'     => __( 'หน้าที่ต้องการอาจถูกย้าย เปลี่ยนชื่อ หรือไม่มีอยู่แล้ว ลองค้นหาใหม่หรือกลับไปหน้าแรกได้เลย', 'apk-theme' ),
		'show_search' => true,
		'secondary'   => 'back',
	)
);
get_template_part( 'template-parts/error-screen' );

get_footer();

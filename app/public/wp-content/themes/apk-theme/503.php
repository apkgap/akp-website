<?php
/**
 * 503 template.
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
		'code'      => '503',
		'title'     => __( 'ปิดปรับปรุงชั่วคราว', 'apk-theme' ),
		'message'   => __( 'กำลังปรับปรุงระบบอยู่ เดี๋ยวกลับมาให้ใช้งานได้ตามปกติ ขอบคุณที่รอ', 'apk-theme' ),
		'secondary' => 'back',
	)
);
get_template_part( 'template-parts/error-screen' );

get_footer();

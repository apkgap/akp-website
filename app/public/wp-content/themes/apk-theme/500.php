<?php
/**
 * 500 template.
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
		'code'      => '500',
		'title'     => __( 'ระบบขัดข้อง', 'apk-theme' ),
		'message'   => __( 'เกิดปัญหาฝั่งเซิร์ฟเวอร์ รอสักครู่แล้วลองใหม่ได้ ถ้ายังไม่หายให้กลับไปหน้าแรกก่อน', 'apk-theme' ),
		'secondary' => 'back',
	)
);
get_template_part( 'template-parts/error-screen' );

get_footer();

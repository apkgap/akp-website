<?php
/**
 * 401 template.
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
		'code'       => '401',
		'title'      => __( 'ยังไม่ได้เข้าสู่ระบบ', 'apk-theme' ),
		'message'    => __( 'หน้านี้ต้องใช้บัญชีที่เข้าสู่ระบบแล้ว ลองเข้าสู่ระบบอีกครั้ง หรือกลับไปหน้าแรก', 'apk-theme' ),
		'show_login' => true,
		'secondary'  => 'back',
	)
);
get_template_part( 'template-parts/error-screen' );

get_footer();

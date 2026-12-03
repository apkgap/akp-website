<?php
/**
 * 403 template.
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
		'code'      => '403',
		'title'     => __( 'ไม่มีสิทธิ์เข้าหน้านี้', 'apk-theme' ),
		'message'   => __( 'บัญชีนี้ยังเข้าหน้าหรือไฟล์นี้ไม่ได้ หากคิดว่าเป็นความผิดพลาด แจ้งผู้ดูแลระบบได้เลย', 'apk-theme' ),
		'secondary' => 'back',
	)
);
get_template_part( 'template-parts/error-screen' );

get_footer();

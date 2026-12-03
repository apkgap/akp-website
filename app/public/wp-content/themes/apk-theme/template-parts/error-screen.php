<?php
/**
 * Shared error screen.
 *
 * Expects the apk_theme_error query var:
 * code, title, message, show_search, show_login, secondary (back|reload|).
 *
 * @package apk_theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$error = get_query_var( 'apk_theme_error' );
$error = is_array( $error ) ? $error : array();

$allowed_codes = array( '401', '403', '404', '500', '503', '504' );
$code          = isset( $error['code'] ) ? (string) $error['code'] : '404';
if ( ! in_array( $code, $allowed_codes, true ) ) {
	$code = '404';
}

$title   = isset( $error['title'] ) ? (string) $error['title'] : '';
$message = isset( $error['message'] ) ? (string) $error['message'] : '';
$secondary = isset( $error['secondary'] ) ? (string) $error['secondary'] : '';
if ( ! in_array( $secondary, array( 'back', 'reload', '' ), true ) ) {
	$secondary = '';
}

$show_search = ! empty( $error['show_search'] );
$show_login  = ! empty( $error['show_login'] );
$referer     = wp_get_referer();
$reload_url  = add_query_arg( array() );

$home_icon = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>';
$back_icon = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 6 9 12l6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$reload_icon = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 12a8 8 0 1 1-2.2-5.5M20 4v5h-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$search_icon = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';

$icons = array(
	'401' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 11V8a4 4 0 0 1 8 0v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
	'403' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 5 6v6c0 4.2 2.8 7.2 7 8.5 4.2-1.3 7-4.3 7-8.5V6l-7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9.5 12.5 11 14l3.5-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	'404' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4 4M9 11h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
	'500' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v5M12 16.5h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M10.2 4.8 3.6 17a2 2 0 0 0 1.8 3h13.2a2 2 0 0 0 1.8-3L13.8 4.8a2 2 0 0 0-3.6 0Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
	'503' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v4.5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	'504' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="13" r="7" stroke="currentColor" stroke-width="1.8"/><path d="M12 10v3.5l2.5 1.5M9 4h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
);
?>
<main id="apk-theme-error" class="apk-theme-error">
	<div class="apk-theme-error__layout">
		<div class="apk-theme-error__intro">
			<p class="apk-theme-error__eyebrow"><?php esc_html_e( 'เกิดข้อผิดพลาด', 'apk-theme' ); ?></p>
			<p id="apk-theme-error-code" class="apk-theme-error__code" aria-hidden="true"><?php echo esc_html( $code ); ?></p>
			<p class="apk-theme-error__status"><?php echo esc_html( $title ); ?></p>
		</div>

		<section id="apk-theme-error-card" class="apk-theme-error__card" aria-labelledby="apk-theme-error-title">
			<div class="apk-theme-error__icon">
				<?php echo $icons[ $code ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>
			</div>
			<h1 id="apk-theme-error-title" class="apk-theme-error__title"><?php echo esc_html( $title ); ?></h1>
			<p class="apk-theme-error__message"><?php echo esc_html( $message ); ?></p>

			<?php if ( $show_search ) : ?>
				<form id="apk-theme-error-search" class="apk-theme-error__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="apk-theme-error-search-input"><?php esc_html_e( 'ค้นหา', 'apk-theme' ); ?></label>
					<input id="apk-theme-error-search-input" class="apk-theme-error__search-input" type="search" name="s" placeholder="<?php esc_attr_e( 'ลองค้นหาสิ่งที่ต้องการ', 'apk-theme' ); ?>" />
					<button class="apk-theme-error__button apk-theme-error__button--primary" type="submit">
						<?php echo $search_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>
						<span><?php esc_html_e( 'ค้นหา', 'apk-theme' ); ?></span>
					</button>
				</form>
			<?php endif; ?>

			<div class="apk-theme-error__actions">
				<a id="apk-theme-error-home" class="apk-theme-error__button apk-theme-error__button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo $home_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>
					<span><?php esc_html_e( 'กลับหน้าแรก', 'apk-theme' ); ?></span>
				</a>

				<?php if ( $show_login ) : ?>
					<a id="apk-theme-error-login" class="apk-theme-error__button apk-theme-error__button--ghost" href="<?php echo esc_url( wp_login_url() ); ?>">
						<span><?php esc_html_e( 'เข้าสู่ระบบ', 'apk-theme' ); ?></span>
					</a>
				<?php endif; ?>

				<?php if ( 'back' === $secondary && $referer ) : ?>
					<a id="apk-theme-error-back" class="apk-theme-error__button apk-theme-error__button--ghost" href="<?php echo esc_url( $referer ); ?>">
						<?php echo $back_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>
						<span><?php esc_html_e( 'ย้อนกลับ', 'apk-theme' ); ?></span>
					</a>
				<?php elseif ( 'reload' === $secondary && $reload_url ) : ?>
					<a id="apk-theme-error-reload" class="apk-theme-error__button apk-theme-error__button--ghost" href="<?php echo esc_url( $reload_url ); ?>">
						<?php echo $reload_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>
						<span><?php esc_html_e( 'โหลดอีกครั้ง', 'apk-theme' ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</section>
	</div>
</main>

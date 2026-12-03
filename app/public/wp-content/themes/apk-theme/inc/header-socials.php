<?php
/**
 * Repeater for header social links and QR codes.
 *
 * @package apk_theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allowed icon keys.
 *
 * @return array<string, string>
 */
function apk_theme_social_icon_choices() {
	return array(
		'linkedin'  => 'LinkedIn',
		'line'      => 'LINE',
		'facebook'  => 'Facebook',
		'github'    => 'GitHub',
		'jobtopgun' => 'JobTopGun',
		'jobdb'     => 'JobDB',
		'mail'      => 'Email',
		'phone'     => 'Phone',
		'link'      => 'Link',
	);
}

/**
 * Static icon markup.
 *
 * @param string $key Icon key.
 * @return string
 */
function apk_theme_social_icon_svg( $key ) {
	$icons = array(
		'linkedin'  => '<svg class="size-[1.05rem]" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.5 9H4v11h2.5V9ZM5.2 4A1.6 1.6 0 1 0 5.2 7.2 1.6 1.6 0 0 0 5.2 4ZM20 13.4c0-2.8-1.5-4.4-3.8-4.4-1.6 0-2.5.8-3 1.6V9H11v11h2.4v-6.1c0-1.6.3-3.1 2.2-3.1s1.9 1.7 1.9 3.2V20H20v-6.6Z"/></svg>',
		'line'      => '<svg class="size-[1.05rem]" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 5C7.6 5 4 8 4 11.7c0 3.3 2.9 6.1 6.9 6.6.3.1.6.2.7.5.1.2.1.6 0 .8l-.2.9c0 .2-.1.7.6.4.7-.3 3.8-2.2 5.2-3.8 1-.9 1.8-2.1 1.8-3.4C19.9 8 16.4 5 12 5Z"/></svg>',
		'facebook'  => '<svg class="size-[1.05rem]" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1Z"/></svg>',
		'github'    => '<svg class="size-[1.05rem]" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 3a9 9 0 0 0-2.8 17.6c.4.1.6-.2.6-.4v-1.5c-2.5.5-3-1.1-3-1.1-.4-1-1-1.3-1-1.3-.8-.6.1-.6.1-.6.9.1 1.4.9 1.4.9.8 1.4 2.1 1 2.6.8.1-.6.3-1 .6-1.2-2-.2-4.1-1-4.1-4.4 0-1 .3-1.8.9-2.4-.1-.2-.4-1.2.1-2.4 0 0 .8-.3 2.6 1a9 9 0 0 1 4.8 0c1.8-1.3 2.6-1 2.6-1 .5 1.2.2 2.2.1 2.4.6.6.9 1.4.9 2.4 0 3.4-2.1 4.2-4.1 4.4.3.3.6.8.6 1.6v2.4c0 .2.2.5.6.4A9 9 0 0 0 12 3Z"/></svg>',
		'jobtopgun' => '<svg class="size-[1.05rem]" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M9 4.5h6l.8 2H19a2 2 0 0 1 2 2v9.2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8.5a2 2 0 0 1 2-2h3.2L9 4.5Zm1.2 2 .6-1.5h2.4l.6 1.5H10.2ZM8.2 13.2h2.3l.7 2.2h1.6l.7-2.2h2.3l-2.2 5.4H10.4l-2.2-5.4Z"/></svg>',
		'jobdb'     => '<svg class="size-[1.05rem]" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M8 3.5h8a2 2 0 0 1 2 2V8h2.2a1.8 1.8 0 0 1 1.8 1.8v8.9a1.8 1.8 0 0 1-1.8 1.8H3.8A1.8 1.8 0 0 1 2 18.7v-8.9A1.8 1.8 0 0 1 3.8 8H6V5.5a2 2 0 0 1 2-2Zm0 4.5h8V5.8H8V8Zm1.1 5.1h2.1v1.4H9.1v-1.4Zm3.7 0h2.1v1.4h-2.1v-1.4Zm-3.7 2.6h2.1V17H9.1v-1.3Zm3.7 0h2.1V17h-2.1v-1.3Z"/></svg>',
		'mail'      => '<svg class="size-[1.05rem]" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.6" d="M4 7h16v10H4z"/><path fill="none" stroke="currentColor" stroke-width="1.6" d="m4 8 8 6 8-6"/></svg>',
		'phone'     => '<svg class="size-[1.05rem]" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.6" d="M8 4.5h2.2l1.2 3-1.6 1a12 12 0 0 0 5.7 5.7l1-1.6 3 1.2V16a2 2 0 0 1-2.2 2A14.5 14.5 0 0 1 6 7.7 2 2 0 0 1 8 4.5Z"/></svg>',
		'link'      => '<svg class="size-[1.05rem]" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" d="M10 13a5 5 0 0 0 7.1.1l2-2a5 5 0 0 0-7.1-7.1l-1.1 1.1"/><path fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" d="M14 11a5 5 0 0 0-7.1-.1l-2 2a5 5 0 0 0 7.1 7.1l1.1-1.1"/></svg>',
	);
	$choices = apk_theme_social_icon_choices();
	if ( ! isset( $choices[ $key ], $icons[ $key ] ) ) {
		$key = 'link';
	}
	return $icons[ $key ];
}

/**
 * Saved social rows.
 *
 * @return array<int, array<string, string>>
 */
function apk_theme_header_socials() {
	$options = get_option( 'apk_theme_theme_options', array() );
	$rows    = isset( $options['header_socials'] ) && is_array( $options['header_socials'] ) ? $options['header_socials'] : array();
	$clean   = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
		$url   = esc_url_raw( (string) ( $row['url'] ?? '' ) );
		$icon  = sanitize_key( (string) ( $row['icon'] ?? 'link' ) );
		$qr    = absint( $row['qr'] ?? 0 );
		if ( '' === $label && '' === $url && 0 === $qr ) {
			continue;
		}
		if ( ! isset( apk_theme_social_icon_choices()[ $icon ] ) ) {
			$icon = 'link';
		}
		$clean[] = array(
			'label' => $label,
			'url'   => $url,
			'icon'  => $icon,
			'qr'    => (string) $qr,
		);
	}
	return $clean;
}

/**
 * Settings screen.
 */
function apk_theme_header_socials_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions.', 'apk-theme' ) );
	}
	$rows    = apk_theme_header_socials();
	$choices = apk_theme_social_icon_choices();
	if ( ! $rows ) {
		$rows = array(
			array(
				'label' => '',
				'url'   => '',
				'icon'  => 'link',
				'qr'    => '0',
			),
		);
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Header Socials', 'apk-theme' ); ?></h1>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'apk_theme_save_header_socials', 'apk_theme_header_socials_nonce' ); ?>
			<input type="hidden" name="action" value="apk_theme_save_header_socials" />
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'ไอคอน', 'apk-theme' ); ?></th>
						<th><?php esc_html_e( 'ข้อความ', 'apk-theme' ); ?></th>
						<th><?php esc_html_e( 'ลิงก์', 'apk-theme' ); ?></th>
						<th><?php esc_html_e( 'QR', 'apk-theme' ); ?></th>
						<th></th>
					</tr>
				</thead>
				<tbody id="apk-theme-social-rows">
					<?php foreach ( $rows as $index => $row ) : ?>
						<tr class="apk-theme-social-row">
							<td>
								<select name="header_socials[<?php echo esc_attr( (string) $index ); ?>][icon]">
									<?php foreach ( $choices as $value => $label ) : ?>
										<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $row['icon'], $value ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
							<td><input class="regular-text" type="text" name="header_socials[<?php echo esc_attr( (string) $index ); ?>][label]" value="<?php echo esc_attr( $row['label'] ); ?>" /></td>
							<td><input class="regular-text" type="url" name="header_socials[<?php echo esc_attr( (string) $index ); ?>][url]" value="<?php echo esc_attr( $row['url'] ); ?>" /></td>
							<td>
								<input class="apk-theme-social-qr" type="hidden" name="header_socials[<?php echo esc_attr( (string) $index ); ?>][qr]" value="<?php echo esc_attr( $row['qr'] ); ?>" />
								<button class="button apk-theme-social-qr-pick" type="button"><?php esc_html_e( 'เลือก QR', 'apk-theme' ); ?></button>
								<?php if ( (int) $row['qr'] > 0 ) : ?>
									<?php echo wp_get_attachment_image( (int) $row['qr'], 'thumbnail' ); ?>
								<?php endif; ?>
							</td>
							<td><button class="button-link-delete apk-theme-social-remove" type="button"><?php esc_html_e( 'ลบ', 'apk-theme' ); ?></button></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p><button id="apk-theme-social-add" class="button" type="button"><?php esc_html_e( 'เพิ่มช่อง', 'apk-theme' ); ?></button></p>
			<?php submit_button(); ?>
		</form>
	</div>
	<template id="apk-theme-social-template">
		<tr class="apk-theme-social-row">
			<td>
				<select data-name="icon">
					<?php foreach ( $choices as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
			<td><input class="regular-text" type="text" data-name="label" value="" /></td>
			<td><input class="regular-text" type="url" data-name="url" value="" /></td>
			<td>
				<input class="apk-theme-social-qr" type="hidden" data-name="qr" value="0" />
				<button class="button apk-theme-social-qr-pick" type="button"><?php esc_html_e( 'เลือก QR', 'apk-theme' ); ?></button>
			</td>
			<td><button class="button-link-delete apk-theme-social-remove" type="button"><?php esc_html_e( 'ลบ', 'apk-theme' ); ?></button></td>
		</tr>
	</template>
	<script>
		(function () {
			var body = document.getElementById('apk-theme-social-rows');
			var template = document.getElementById('apk-theme-social-template');
			function nameRows() {
				Array.prototype.forEach.call(body.querySelectorAll('.apk-theme-social-row'), function (row, index) {
					row.querySelectorAll('[name],[data-name]').forEach(function (field) {
						var key = field.getAttribute('data-name') || (field.name.match(/\[([a-z]+)\]$/) || [])[1];
						if (key) {
							field.name = 'header_socials[' + index + '][' + key + ']';
						}
					});
				});
			}
			document.getElementById('apk-theme-social-add').addEventListener('click', function () {
				body.appendChild(template.content.cloneNode(true));
				nameRows();
			});
			body.addEventListener('click', function (event) {
				var remove = event.target.closest('.apk-theme-social-remove');
				if (remove) {
					event.preventDefault();
					var row = remove.closest('.apk-theme-social-row');
					if (body.querySelectorAll('.apk-theme-social-row').length > 1) {
						row.remove();
						nameRows();
					}
					return;
				}
				var pick = event.target.closest('.apk-theme-social-qr-pick');
				if (!pick || !window.wp || !wp.media) {
					return;
				}
				event.preventDefault();
				var frame = wp.media({ title: 'QR', button: { text: 'Use image' }, multiple: false, library: { type: 'image' } });
				frame.on('select', function () {
					var data = frame.state().get('selection').first().toJSON();
					var cell = pick.parentNode;
					cell.querySelector('.apk-theme-social-qr').value = String(data.id);
					var img = cell.querySelector('img');
					if (!img) {
						img = document.createElement('img');
						img.width = 60;
						cell.appendChild(img);
					}
					img.src = data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url;
				});
				frame.open();
			});
		})();
	</script>
	<?php
}

/**
 * Register the settings screen.
 */
function apk_theme_header_socials_menu() {
	add_submenu_page(
		'apk-theme-theme-options',
		__( 'Header Socials', 'apk-theme' ),
		__( 'Header Socials', 'apk-theme' ),
		'manage_options',
		'apk-theme-header-socials',
		'apk_theme_header_socials_page'
	);
}
add_action( 'admin_menu', 'apk_theme_header_socials_menu', 20 );

/**
 * Load the media frame on this screen.
 *
 * @param string $hook Current screen hook.
 */
function apk_theme_header_socials_assets( $hook ) {
	if ( false === strpos( (string) $hook, 'apk-theme-header-socials' ) ) {
		return;
	}
	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'apk_theme_header_socials_assets' );

/**
 * Save the repeater.
 */
function apk_theme_save_header_socials() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions.', 'apk-theme' ) );
	}
	check_admin_referer( 'apk_theme_save_header_socials', 'apk_theme_header_socials_nonce' );
	$raw  = isset( $_POST['header_socials'] ) ? wp_unslash( $_POST['header_socials'] ) : array();
	$rows = array();
	if ( is_array( $raw ) ) {
		foreach ( $raw as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$rows[] = array(
				'label' => sanitize_text_field( (string) ( $row['label'] ?? '' ) ),
				'url'   => esc_url_raw( (string) ( $row['url'] ?? '' ) ),
				'icon'  => sanitize_key( (string) ( $row['icon'] ?? 'link' ) ),
				'qr'    => (string) absint( $row['qr'] ?? 0 ),
			);
		}
	}
	$options                   = get_option( 'apk_theme_theme_options', array() );
	$options                   = is_array( $options ) ? $options : array();
	$options['header_socials'] = apk_theme_header_socials_from( $rows );
	update_option( 'apk_theme_theme_options', $options );
	wp_safe_redirect( admin_url( 'admin.php?page=apk-theme-header-socials&updated=1' ) );
	exit;
}
add_action( 'admin_post_apk_theme_save_header_socials', 'apk_theme_save_header_socials' );

/**
 * Normalize rows before storage.
 *
 * @param array<int, array<string, string>> $rows Rows.
 * @return array<int, array<string, string>>
 */
function apk_theme_header_socials_from( $rows ) {
	$options                   = get_option( 'apk_theme_theme_options', array() );
	$options                   = is_array( $options ) ? $options : array();
	$options['header_socials'] = $rows;
	update_option( 'apk_theme_theme_options', $options );
	$clean = apk_theme_header_socials();
	return $clean;
}

<?php
/**
 * Site footer: contact details, social links, and the works menu.
 *
 * @package apk_theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$site_name = get_bloginfo( 'name' );
$detail    = get_theme_mod( 'apk_footer_detail', '' );
if ( '' === $detail ) {
	$detail = get_bloginfo( 'description' );
}

$email   = get_theme_mod( 'apk_footer_email', '' );
$phone   = get_theme_mod( 'apk_footer_phone', '' );
$address = get_theme_mod( 'apk_footer_address', '' );

$socials = array(
	'facebook'  => array(
		'label' => 'Facebook',
		'url'   => get_theme_mod( 'apk_footer_facebook', '' ),
	),
	'instagram' => array(
		'label' => 'Instagram',
		'url'   => get_theme_mod( 'apk_footer_instagram', '' ),
	),
	'line'      => array(
		'label' => 'LINE',
		'url'   => get_theme_mod( 'apk_footer_line', '' ),
	),
	'youtube'   => array(
		'label' => 'YouTube',
		'url'   => get_theme_mod( 'apk_footer_youtube', '' ),
	),
);

$phone_href = preg_replace( '/[^0-9+]/', '', (string) $phone );
$year       = (string) wp_date( 'Y' );
$apk_theme_footer_extra = false;

$icons = array(
	'facebook'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1Z"/></svg>',
	'instagram' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="4" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3.5" stroke="currentColor" stroke-width="1.8"/><circle cx="17.2" cy="6.8" r="0.8" fill="currentColor"/></svg>',
	'line'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 5C7.6 5 4 8 4 11.7c0 3.3 2.9 6.1 6.9 6.6.3.1.6.2.7.5.1.2.1.6 0 .8l-.2.9c0 .2-.1.7.6.4.7-.3 3.8-2.2 5.2-3.8 1-.9 1.8-2.1 1.8-3.4C19.9 8 16.4 5 12 5Z"/></svg>',
	'youtube'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M21 8.2a3 3 0 0 0-2.1-2.1C17.2 5.7 12 5.7 12 5.7s-5.2 0-6.9.4A3 3 0 0 0 3 8.2 31 31 0 0 0 2.6 12 31 31 0 0 0 3 15.8a3 3 0 0 0 2.1 2.1c1.7.4 6.9.4 6.9.4s5.2 0 6.9-.4a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .4-3.8 31 31 0 0 0-.4-3.8ZM10.5 14.8V9.2L15.4 12l-4.9 2.8Z"/></svg>',
	'mail'      => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="m5 8 7 5 7-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	'phone'     => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 4.5h2.2l1.2 3-1.6 1a12 12 0 0 0 5.7 5.7l1-1.6 3 1.2V16a2 2 0 0 1-2.2 2A14.5 14.5 0 0 1 6 7.7 2 2 0 0 1 8 4.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
	'pin'       => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s6-5.2 6-10a6 6 0 1 0-12 0c0 4.8 6 10 6 10Z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="11" r="2" stroke="currentColor" stroke-width="1.8"/></svg>',
);
?>
<footer id="apk-theme-footer" class="apk-theme-footer<?php echo $apk_theme_footer_extra ? '' : ' apk-theme-footer--copy-only'; ?>" role="contentinfo">
	<div id="apk-theme-footer-inner" class="apk-theme-footer__inner">
		<?php if ( $apk_theme_footer_extra ) : ?>
		<div id="apk-theme-footer-grid" class="apk-theme-footer__grid">
			<section id="apk-theme-footer-about" class="apk-theme-footer__about" aria-labelledby="apk-theme-footer-name">
				<p class="apk-theme-footer__eyebrow"><?php esc_html_e( 'ติดต่อ', 'apk-theme' ); ?></p>
				<h2 id="apk-theme-footer-name" class="apk-theme-footer__name"><?php echo esc_html( $site_name ); ?></h2>
				<?php if ( '' !== $detail ) : ?>
					<p class="apk-theme-footer__detail"><?php echo esc_html( $detail ); ?></p>
				<?php endif; ?>

				<?php
				$visible_socials = array_filter(
					$socials,
					static function ( $social ) {
						return isset( $social['url'] ) && '' !== $social['url'];
					}
				);
				?>
				<?php if ( ! empty( $visible_socials ) ) : ?>
					<ul id="apk-theme-footer-social" class="apk-theme-footer__social">
						<?php foreach ( $visible_socials as $key => $social ) : ?>
							<li class="apk-theme-footer__social-item">
								<a id="apk-theme-footer-<?php echo esc_attr( $key ); ?>" class="apk-theme-footer__social-link" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo $icons[ $key ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
									<span class="screen-reader-text"><?php echo esc_html( $social['label'] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</section>

			<section id="apk-theme-footer-contact" class="apk-theme-footer__contact" aria-labelledby="apk-theme-footer-contact-title">
				<h2 id="apk-theme-footer-contact-title" class="apk-theme-footer__title"><?php esc_html_e( 'รายละเอียด', 'apk-theme' ); ?></h2>
				<ul id="apk-theme-footer-details" class="apk-theme-footer__details">
					<?php if ( '' !== $email ) : ?>
						<li class="apk-theme-footer__detail-item">
							<?php echo $icons['mail']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							<a href="<?php echo esc_url( 'mailto:' . sanitize_email( $email ) ); ?>"><?php echo esc_html( $email ); ?></a>
						</li>
					<?php endif; ?>
					<?php if ( '' !== $phone && '' !== $phone_href ) : ?>
						<li class="apk-theme-footer__detail-item">
							<?php echo $icons['phone']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							<a href="<?php echo esc_url( 'tel:' . $phone_href ); ?>"><?php echo esc_html( $phone ); ?></a>
						</li>
					<?php endif; ?>
					<?php if ( '' !== $address ) : ?>
						<li class="apk-theme-footer__detail-item">
							<?php echo $icons['pin']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							<span><?php echo esc_html( $address ); ?></span>
						</li>
					<?php endif; ?>
				</ul>
			</section>

			<nav id="apk-theme-footer-works" class="apk-theme-footer__works" aria-labelledby="apk-theme-footer-works-title">
				<h2 id="apk-theme-footer-works-title" class="apk-theme-footer__title"><?php esc_html_e( 'ผลงาน', 'apk-theme' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-works',
						'container'      => false,
						'menu_id'        => 'apk-theme-footer-works-menu',
						'menu_class'     => 'apk-theme-footer__menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
		<?php endif; ?>

		<p id="apk-theme-footer-copy" class="apk-theme-footer__copy">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: year, 2: site name */
					__( '© %1$s %2$s', 'apk-theme' ),
					$year,
					$site_name
				)
			);
			?>
		</p>
	</div>
</footer>

<?php
/**
 * Project details meta box.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the details box on the portfolio edit screen.
 */
function cps_add_meta_box() {
	add_meta_box(
		'cps-details',
		__( 'Project details', 'custom-portfolio-showcase' ),
		'cps_render_meta_box',
		'portfolio',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'cps_add_meta_box' );

/**
 * Render the meta box fields.
 *
 * @param WP_Post $post Current post.
 */
function cps_render_meta_box( $post ) {
	wp_nonce_field( 'cps_save_meta', 'cps_meta_nonce' );
	wp_enqueue_media();

	$client  = (string) get_post_meta( $post->ID, '_portfolio_client', true );
	$url     = (string) get_post_meta( $post->ID, '_portfolio_url', true );
	$year    = (string) get_post_meta( $post->ID, '_portfolio_year', true );
	$company = (string) get_post_meta( $post->ID, '_portfolio_company', true );
	$logo_id = absint( get_post_meta( $post->ID, '_portfolio_company_logo', true ) );
	$gallery = get_post_meta( $post->ID, '_portfolio_gallery', true );
	$gallery = is_array( $gallery ) ? array_map( 'absint', $gallery ) : array();

	$script = CPS_PATH . 'assets/js/meta-box.js';
	wp_enqueue_script(
		'cps-meta-box',
		CPS_URL . 'assets/js/meta-box.js',
		array( 'jquery' ),
		file_exists( $script ) ? (string) filemtime( $script ) : CPS_VERSION,
		true
	);
	?>
	<p>
		<label for="cps-pinned">
			<input id="cps-pinned" type="checkbox" name="cps_pinned" value="1" <?php checked( get_post_meta( $post->ID, '_portfolio_pinned', true ), '1' ); ?> />
			<?php esc_html_e( 'ปักหมุดให้อยู่ด้านบน', 'custom-portfolio-showcase' ); ?>
		</label>
	</p>
	<p>
		<label for="cps-client"><?php esc_html_e( 'Client', 'custom-portfolio-showcase' ); ?></label>
		<input id="cps-client" class="widefat" type="text" name="cps_client" value="<?php echo esc_attr( $client ); ?>" />
	</p>
	<p>
		<label for="cps-url"><?php esc_html_e( 'Project URL', 'custom-portfolio-showcase' ); ?></label>
		<input id="cps-url" class="widefat" type="url" name="cps_url" value="<?php echo esc_attr( $url ); ?>" />
	</p>
	<p>
		<label for="cps-company"><?php esc_html_e( 'บริษัท / เว็บที่มา', 'custom-portfolio-showcase' ); ?></label>
		<input id="cps-company" class="widefat" type="text" name="cps_company" value="<?php echo esc_attr( $company ); ?>" placeholder="<?php esc_attr_e( 'Your Plans', 'custom-portfolio-showcase' ); ?>" />
	</p>
	<p>
		<button id="cps-logo-add" class="button" type="button"><?php esc_html_e( 'เลือกโลโก้บริษัท', 'custom-portfolio-showcase' ); ?></button>
		<button id="cps-logo-remove" class="button-link" type="button"><?php esc_html_e( 'Remove', 'custom-portfolio-showcase' ); ?></button>
	</p>
	<div id="cps-logo-preview"><?php echo $logo_id ? wp_get_attachment_image( $logo_id, 'thumbnail' ) : ''; ?></div>
	<input id="cps-logo-id" type="hidden" name="cps_company_logo" value="<?php echo esc_attr( (string) $logo_id ); ?>" />
	<p>
		<label for="cps-year"><?php esc_html_e( 'Year', 'custom-portfolio-showcase' ); ?></label>
		<input id="cps-year" class="widefat" type="text" name="cps_year" value="<?php echo esc_attr( $year ); ?>" />
	</p>
	<p>
		<button id="cps-gallery-add" class="button" type="button"><?php esc_html_e( 'Add gallery images', 'custom-portfolio-showcase' ); ?></button>
	</p>
	<ul id="cps-gallery" class="cps-gallery">
		<?php foreach ( $gallery as $attachment_id ) : ?>
			<li class="cps-gallery__item">
				<?php echo wp_get_attachment_image( $attachment_id, 'thumbnail' ); ?>
				<input type="hidden" name="cps_gallery[]" value="<?php echo esc_attr( (string) $attachment_id ); ?>" />
				<button class="button-link cps-gallery__remove" type="button"><?php esc_html_e( 'Remove', 'custom-portfolio-showcase' ); ?></button>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * Save project meta.
 *
 * @param int $post_id Post ID.
 */
function cps_save_meta( $post_id ) {
	if ( ! isset( $_POST['cps_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cps_meta_nonce'] ) ), 'cps_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$client = isset( $_POST['cps_client'] ) ? sanitize_text_field( wp_unslash( $_POST['cps_client'] ) ) : '';
	$url    = isset( $_POST['cps_url'] ) ? esc_url_raw( wp_unslash( $_POST['cps_url'] ) ) : '';
	$year    = isset( $_POST['cps_year'] ) ? sanitize_text_field( wp_unslash( $_POST['cps_year'] ) ) : '';
	$company = isset( $_POST['cps_company'] ) ? sanitize_text_field( wp_unslash( $_POST['cps_company'] ) ) : '';
	$logo_id = isset( $_POST['cps_company_logo'] ) ? absint( $_POST['cps_company_logo'] ) : 0;
	$raw    = isset( $_POST['cps_gallery'] ) ? wp_unslash( $_POST['cps_gallery'] ) : array();
	$ids    = is_array( $raw ) ? array_values( array_filter( array_map( 'absint', $raw ) ) ) : array();

	$pinned = isset( $_POST['cps_pinned'] ) ? '1' : '0';

	update_post_meta( $post_id, '_portfolio_client', $client );
	update_post_meta( $post_id, '_portfolio_url', $url );
	update_post_meta( $post_id, '_portfolio_year', $year );
	update_post_meta( $post_id, '_portfolio_company', $company );
	update_post_meta( $post_id, '_portfolio_company_logo', $logo_id );
	update_post_meta( $post_id, '_portfolio_gallery', $ids );
	update_post_meta( $post_id, '_portfolio_pinned', $pinned );
}
add_action( 'save_post_portfolio', 'cps_save_meta' );

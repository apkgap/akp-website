<?php
/**
 * Work process post type, meta, and media helpers.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the workflow post type and category.
 */
function cps_register_work_process() {
	register_post_type(
		'work_process',
		array(
			'labels'       => array(
				'name'          => __( 'ขั้นตอนการทำงาน', 'custom-portfolio-showcase' ),
				'singular_name' => __( 'Work Process', 'custom-portfolio-showcase' ),
				'add_new_item'  => __( 'Add Work Process', 'custom-portfolio-showcase' ),
				'edit_item'     => __( 'Edit Work Process', 'custom-portfolio-showcase' ),
				'menu_name'     => __( 'Work Processes', 'custom-portfolio-showcase' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-editor-ol',
			'rewrite'      => array( 'slug' => 'work-process' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'process_category',
		'work_process',
		array(
			'labels'            => array(
				'name'          => __( 'Process categories', 'custom-portfolio-showcase' ),
				'singular_name' => __( 'Process category', 'custom-portfolio-showcase' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'process-category' ),
		)
	);
}
add_action( 'init', 'cps_register_work_process' );

/**
 * Flush rewrite rules once after the post type is added.
 */
function cps_flush_work_process_rules() {
	if ( '1' === get_option( 'cps_work_process_rewrite' ) ) {
		return;
	}
	cps_register_work_process();
	flush_rewrite_rules( false );
	update_option( 'cps_work_process_rewrite', '1', false );
}
add_action( 'admin_init', 'cps_flush_work_process_rules' );

/**
 * Register workflow meta for the editor and REST API.
 */
function cps_register_work_process_meta() {
	$auth = static function () {
		return current_user_can( 'edit_posts' );
	};
	$fields = array(
		'_wp_linked_portfolio_id' => 'absint',
		'_wp_audio_id'            => 'absint',
		'_wp_audio_url'           => 'esc_url_raw',
		'_wp_video_source_type'   => 'sanitize_text_field',
		'_wp_video_value'         => 'sanitize_text_field',
		'_wp_step_number'         => 'sanitize_text_field',
		'_wp_duration'            => 'sanitize_text_field',
		'_wp_tech_stack'          => 'sanitize_text_field',
	);
	foreach ( $fields as $key => $sanitize ) {
		register_post_meta(
			'work_process',
			$key,
			array(
				'single'            => true,
				'type'              => 'string',
				'show_in_rest'      => true,
				'auth_callback'     => $auth,
				'sanitize_callback' => $sanitize,
			)
		);
	}
}
add_action( 'init', 'cps_register_work_process_meta' );

/**
 * Details box on the workflow edit screen.
 */
function cps_add_work_process_box() {
	add_meta_box(
		'cps-work-process',
		__( 'Workflow media', 'custom-portfolio-showcase' ),
		'cps_render_work_process_box',
		'work_process',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'cps_add_work_process_box' );

/**
 * Render the workflow meta box.
 *
 * @param WP_Post $post Current post.
 */
function cps_render_work_process_box( $post ) {
	wp_nonce_field( 'cps_save_work_process', 'cps_work_process_nonce' );
	wp_enqueue_media();

	$linked   = absint( get_post_meta( $post->ID, '_wp_linked_portfolio_id', true ) );
	$audio_id = absint( get_post_meta( $post->ID, '_wp_audio_id', true ) );
	$audio    = (string) get_post_meta( $post->ID, '_wp_audio_url', true );
	$type     = (string) get_post_meta( $post->ID, '_wp_video_source_type', true );
	$value    = (string) get_post_meta( $post->ID, '_wp_video_value', true );
	$step       = (string) get_post_meta( $post->ID, '_wp_step_number', true );
	$duration   = (string) get_post_meta( $post->ID, '_wp_duration', true );
	$tech_stack = (string) get_post_meta( $post->ID, '_wp_tech_stack', true );
	$allowed  = array( 'none', 'youtube', 'vimeo', 'self_hosted', 'custom_embed' );
	if ( ! in_array( $type, $allowed, true ) ) {
		$type = 'none';
	}

	$projects = get_posts(
		array(
			'post_type'      => 'portfolio',
			'post_status'    => 'publish',
			'posts_per_page' => 200,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);

	$script = CPS_PATH . 'assets/js/admin-process-media.js';
	wp_enqueue_script(
		'cps-process-media',
		CPS_URL . 'assets/js/admin-process-media.js',
		array(),
		file_exists( $script ) ? (string) filemtime( $script ) : CPS_VERSION,
		true
	);
	wp_localize_script(
		'cps-process-media',
		'cpsProcessMedia',
		array(
			'ajax'   => admin_url( 'admin-ajax.php' ),
			'nonce'  => wp_create_nonce( 'cps_process_audio' ),
			'postId' => $post->ID,
		)
	);
	?>
	<p>
		<label for="cps-step"><?php esc_html_e( 'Step', 'custom-portfolio-showcase' ); ?></label>
		<input id="cps-step" class="widefat" type="text" name="cps_step_number" value="<?php echo esc_attr( $step ); ?>" />
	</p>
	<p>
		<label for="cps-duration"><?php esc_html_e( 'Duration', 'custom-portfolio-showcase' ); ?></label>
		<input id="cps-duration" class="widefat" type="text" name="cps_duration" value="<?php echo esc_attr( $duration ); ?>" />
	</p>
	<?php
	wp_enqueue_style( 'cps-select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', array(), '4.1.0-rc.0' );
	wp_enqueue_script( 'cps-select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', array( 'jquery' ), '4.1.0-rc.0', true );
	$selected_stacks = array_values( array_filter( array_map( 'trim', explode( ',', $tech_stack ) ) ) );
	$catalog_keys    = function_exists( 'cps_tech_stack_catalog' ) ? array_keys( cps_tech_stack_catalog() ) : array();
	$tax_terms       = taxonomy_exists( 'tech_stack' ) ? get_terms( array( 'taxonomy' => 'tech_stack', 'hide_empty' => false, 'fields' => 'names' ) ) : array();
	$tax_names       = ! is_wp_error( $tax_terms ) && is_array( $tax_terms ) ? $tax_terms : array();
	$all_stacks      = array_values( array_unique( array_merge( $tax_names, $catalog_keys, $selected_stacks ) ) );
	?>
	<p>
		<label for="cps-tech-stack"><?php esc_html_e( 'Tech Stack (ค้นหาและกดเลือกได้)', 'custom-portfolio-showcase' ); ?></label>
		<select id="cps-tech-stack" name="cps_tech_stack[]" multiple="multiple" style="width:100%;">
			<?php foreach ( $all_stacks as $stack_opt ) : ?>
				<option value="<?php echo esc_attr( $stack_opt ); ?>" <?php selected( in_array( $stack_opt, $selected_stacks, true ) ); ?>><?php echo esc_html( $stack_opt ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<script>
		jQuery(function($){
			if ($.fn.select2) {
				$('#cps-tech-stack').select2({
					width: '100%',
					placeholder: 'ค้นหาและเลือก Tech Stack...',
					allowClear: true,
					tags: true
				});
			}
		});
	</script>
	<p>
		<label for="cps-portfolio-search"><?php esc_html_e( 'Linked portfolio', 'custom-portfolio-showcase' ); ?></label>
		<input id="cps-portfolio-search" class="widefat" type="search" placeholder="<?php esc_attr_e( 'Search projects', 'custom-portfolio-showcase' ); ?>" />
		<select id="cps-linked-portfolio" class="widefat" name="cps_linked_portfolio">
			<option value="0"><?php esc_html_e( 'None', 'custom-portfolio-showcase' ); ?></option>
			<?php foreach ( $projects as $project ) : ?>
				<?php if ( ! $project instanceof WP_Post ) { continue; } ?>
				<option value="<?php echo esc_attr( (string) $project->ID ); ?>" data-thumb="<?php echo esc_url( (string) get_the_post_thumbnail_url( $project, 'thumbnail' ) ); ?>" <?php selected( $linked, $project->ID ); ?>><?php echo esc_html( $project->post_title ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p id="cps-portfolio-preview"></p>

	<p>
		<button id="cps-audio-pick" class="button" type="button"><?php esc_html_e( 'Select audio', 'custom-portfolio-showcase' ); ?></button>
		<button id="cps-audio-record" class="button" type="button"><?php esc_html_e( 'Record audio', 'custom-portfolio-showcase' ); ?></button>
		<button id="cps-audio-stop" class="button" type="button" style="display:none"><?php esc_html_e( 'Stop and save', 'custom-portfolio-showcase' ); ?></button>
		<button id="cps-audio-remove" class="button-link" type="button"><?php esc_html_e( 'Remove', 'custom-portfolio-showcase' ); ?></button>
	</p>
	<p id="cps-audio-status"></p>
	<input id="cps-audio-id" type="hidden" name="cps_audio_id" value="<?php echo esc_attr( (string) $audio_id ); ?>" />
	<input id="cps-audio-url" type="hidden" name="cps_audio_url" value="<?php echo esc_attr( $audio ); ?>" />
	<audio id="cps-audio-player" controls <?php echo $audio ? '' : 'hidden'; ?> src="<?php echo esc_url( $audio ); ?>"></audio>

	<p>
		<label for="cps-video-type"><?php esc_html_e( 'Video source', 'custom-portfolio-showcase' ); ?></label>
		<select id="cps-video-type" name="cps_video_type">
			<?php
			$labels = array(
				'none'         => __( 'No video', 'custom-portfolio-showcase' ),
				'youtube'      => __( 'YouTube URL', 'custom-portfolio-showcase' ),
				'vimeo'        => __( 'Vimeo URL', 'custom-portfolio-showcase' ),
				'self_hosted'  => __( 'MP4 from the media library', 'custom-portfolio-showcase' ),
				'custom_embed' => __( 'Embed URL', 'custom-portfolio-showcase' ),
			);
			foreach ( $labels as $key => $label ) {
				echo '<option value="' . esc_attr( $key ) . '" ' . selected( $type, $key, false ) . '>' . esc_html( $label ) . '</option>';
			}
			?>
		</select>
	</p>
	<p id="cps-video-url-row">
		<label for="cps-video-url"><?php esc_html_e( 'Video URL', 'custom-portfolio-showcase' ); ?></label>
		<input id="cps-video-url" class="widefat" type="url" name="cps_video_url" value="<?php echo esc_attr( 'self_hosted' === $type ? '' : $value ); ?>" />
	</p>
	<p id="cps-video-file-row">
		<button id="cps-video-pick" class="button" type="button"><?php esc_html_e( 'Select MP4', 'custom-portfolio-showcase' ); ?></button>
		<input id="cps-video-file" type="hidden" name="cps_video_file" value="<?php echo esc_attr( 'self_hosted' === $type ? $value : '' ); ?>" />
	</p>
	<div id="cps-video-preview"><?php echo cps_work_video_html( $type, $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	<?php
}

/**
 * Save workflow meta.
 *
 * @param int $post_id Post ID.
 */
function cps_save_work_process( $post_id ) {
	if ( ! isset( $_POST['cps_work_process_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cps_work_process_nonce'] ) ), 'cps_save_work_process' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$linked = isset( $_POST['cps_linked_portfolio'] ) ? absint( $_POST['cps_linked_portfolio'] ) : 0;
	if ( $linked && 'portfolio' !== get_post_type( $linked ) ) {
		$linked = 0;
	}
	update_post_meta( $post_id, '_wp_linked_portfolio_id', $linked );
	update_post_meta( $post_id, '_wp_step_number', sanitize_text_field( wp_unslash( $_POST['cps_step_number'] ?? '' ) ) );
	update_post_meta( $post_id, '_wp_duration', sanitize_text_field( wp_unslash( $_POST['cps_duration'] ?? '' ) ) );
	$raw_stacks = $_POST['cps_tech_stack'] ?? array();
	if ( is_array( $raw_stacks ) ) {
		$clean_stacks = array_values( array_filter( array_map( static fn( $v ) => sanitize_text_field( wp_unslash( (string) $v ) ), $raw_stacks ) ) );
		$stack_value  = implode( ', ', $clean_stacks );
	} else {
		$stack_value = sanitize_text_field( wp_unslash( (string) $raw_stacks ) );
	}
	update_post_meta( $post_id, '_wp_tech_stack', $stack_value );

	$audio_id = isset( $_POST['cps_audio_id'] ) ? absint( $_POST['cps_audio_id'] ) : 0;
	$audio    = $audio_id ? (string) wp_get_attachment_url( $audio_id ) : '';
	update_post_meta( $post_id, '_wp_audio_id', $audio_id );
	update_post_meta( $post_id, '_wp_audio_url', esc_url_raw( $audio ) );

	$type = sanitize_key( wp_unslash( $_POST['cps_video_type'] ?? 'none' ) );
	if ( ! in_array( $type, array( 'none', 'youtube', 'vimeo', 'self_hosted', 'custom_embed' ), true ) ) {
		$type = 'none';
	}
	if ( 'self_hosted' === $type ) {
		$value = (string) absint( $_POST['cps_video_file'] ?? 0 );
	} elseif ( 'none' === $type ) {
		$value = '';
	} else {
		$value = esc_url_raw( wp_unslash( $_POST['cps_video_url'] ?? '' ) );
	}
	update_post_meta( $post_id, '_wp_video_source_type', $type );
	update_post_meta( $post_id, '_wp_video_value', $value );
}
add_action( 'save_post_work_process', 'cps_save_work_process' );

/**
 * Store a microphone recording in the media library.
 */
function cps_ajax_save_process_audio() {
	check_ajax_referer( 'cps_process_audio', 'nonce' );
	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_send_json_error( array( 'message' => __( 'You cannot attach audio to this process.', 'custom-portfolio-showcase' ) ), 403 );
	}
	if ( empty( $_FILES['audio']['tmp_name'] ) ) {
		wp_send_json_error( array( 'message' => __( 'No audio was received.', 'custom-portfolio-showcase' ) ), 400 );
	}
	if ( ! empty( $_FILES['audio']['size'] ) && (int) $_FILES['audio']['size'] > 20 * MB_IN_BYTES ) {
		wp_send_json_error( array( 'message' => __( 'The recording is larger than 20 MB.', 'custom-portfolio-showcase' ) ), 400 );
	}

	add_filter( 'upload_mimes', 'cps_process_audio_mimes' );
	$filename = 'work-process-voice-' . $post_id . '-' . gmdate( 'Ymd-His' ) . '.webm';
	$file     = array(
		'name'     => $filename,
		'type'     => 'audio/webm',
		'tmp_name' => $_FILES['audio']['tmp_name'],
		'error'    => (int) $_FILES['audio']['error'],
		'size'     => (int) $_FILES['audio']['size'],
	);
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$upload = wp_handle_upload(
		$file,
		array(
			'test_form' => false,
			'mimes'     => cps_process_audio_mimes( array() ),
		)
	);
	remove_filter( 'upload_mimes', 'cps_process_audio_mimes' );
	if ( isset( $upload['error'] ) ) {
		wp_send_json_error( array( 'message' => sanitize_text_field( $upload['error'] ) ), 400 );
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'audio/webm',
			'post_title'     => sanitize_file_name( $filename ),
			'post_status'    => 'inherit',
			'post_parent'    => $post_id,
		),
		$upload['file'],
		$post_id
	);
	if ( is_wp_error( $attachment_id ) ) {
		wp_send_json_error( array( 'message' => $attachment_id->get_error_message() ), 500 );
	}
	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $post_id, '_wp_audio_id', $attachment_id );
	update_post_meta( $post_id, '_wp_audio_url', esc_url_raw( $upload['url'] ) );
	wp_send_json_success(
		array(
			'id'  => $attachment_id,
			'url' => $upload['url'],
		)
	);
}
add_action( 'wp_ajax_cps_save_process_audio', 'cps_ajax_save_process_audio' );

/**
 * Audio types accepted by the recorder and the media button.
 *
 * @param array<string, string> $mimes Existing mime map.
 * @return array<string, string>
 */
function cps_process_audio_mimes( $mimes ) {
	$mimes['mp3']  = 'audio/mpeg';
	$mimes['wav']  = 'audio/wav';
	$mimes['m4a']  = 'audio/mp4';
	$mimes['ogg']  = 'audio/ogg';
	$mimes['webm'] = 'audio/webm';
	return $mimes;
}

/**
 * Safe video markup for a stored source.
 *
 * @param string $type  Source type.
 * @param string $value URL or attachment ID.
 * @return string
 */
function cps_work_video_html( $type, $value ) {
	$type = sanitize_key( $type );
	if ( 'youtube' === $type ) {
		$id = '';
		if ( preg_match( '/(?:youtu\.be\/|v=|embed\/)([A-Za-z0-9_-]{11})/', $value, $match ) ) {
			$id = $match[1];
		} elseif ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $value ) ) {
			$id = $value;
		}
		if ( ! $id ) {
			return '';
		}
		return '<div class="cps-process-video"><iframe src="' . esc_url( 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $id ) ) . '" title="YouTube" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>';
	}
	if ( 'vimeo' === $type && preg_match( '/(\d{6,12})/', $value, $match ) ) {
		return '<div class="cps-process-video"><iframe src="' . esc_url( 'https://player.vimeo.com/video/' . $match[1] ) . '" title="Vimeo" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>';
	}
	if ( 'self_hosted' === $type ) {
		$url = wp_get_attachment_url( absint( $value ) );
		if ( ! $url ) {
			return '';
		}
		return '<div class="cps-process-video"><video controls src="' . esc_url( $url ) . '"></video></div>';
	}
	if ( 'custom_embed' === $type ) {
		$url = esc_url_raw( $value );
		if ( ! $url || ! wp_http_validate_url( $url ) ) {
			return '';
		}
		return '<div class="cps-process-video"><iframe src="' . esc_url( $url ) . '" title="' . esc_attr__( 'Video', 'custom-portfolio-showcase' ) . '" allowfullscreen loading="lazy"></iframe></div>';
	}
	return '';
}

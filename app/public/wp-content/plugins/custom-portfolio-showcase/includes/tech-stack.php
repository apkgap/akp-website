<?php
/**
 * Centralized Tech Stack Manager (Custom Taxonomy + Term Meta + Select2 Meta Box).
 *
 * @package custom-portfolio-showcase
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * 1. Register the tech_stack taxonomy attached to portfolio.
 */
function cps_register_tech_stack_taxonomy(): void {
	register_taxonomy(
		'tech_stack',
		array( 'portfolio' ),
		array(
			'labels'            => array(
				'name'          => __( 'Tech Stacks', 'custom-portfolio-showcase' ),
				'singular_name' => __( 'Tech Stack', 'custom-portfolio-showcase' ),
				'search_items'  => __( 'Search Tech Stacks', 'custom-portfolio-showcase' ),
				'all_items'     => __( 'All Tech Stacks', 'custom-portfolio-showcase' ),
				'edit_item'     => __( 'Edit Tech Stack', 'custom-portfolio-showcase' ),
				'update_item'   => __( 'Update Tech Stack', 'custom-portfolio-showcase' ),
				'add_new_item'  => __( 'Add New Tech Stack', 'custom-portfolio-showcase' ),
				'new_item_name' => __( 'New Tech Stack Name', 'custom-portfolio-showcase' ),
				'menu_name'     => __( 'Tech Stacks', 'custom-portfolio-showcase' ),
			),
			'hierarchical'      => false,
			'public'            => true,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'meta_box_cb'       => false,
			'rewrite'           => array( 'slug' => 'tech-stack' ),
		)
	);

	register_term_meta(
		'tech_stack',
		'stack_icon',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	register_term_meta(
		'tech_stack',
		'stack_icon_id',
		array(
			'type'              => 'integer',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
		)
	);

	register_post_meta(
		'portfolio',
		'_portfolio_tech_stacks',
		array(
			'type'              => 'array',
			'single'            => true,
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'integer' ),
				),
			),
			'auth_callback'     => static function (): bool {
				return current_user_can( 'edit_posts' );
			},
			'sanitize_callback' => static function ( $value ): array {
				if ( ! is_array( $value ) ) {
					return array();
				}
				return array_values( array_filter( array_map( 'absint', $value ) ) );
			},
		)
	);
}
add_action( 'init', 'cps_register_tech_stack_taxonomy' );

/**
 * Seed default tech stacks from the master catalog once so the dropdown is ready out of the box.
 */
function cps_seed_default_tech_stacks(): void {
	if ( '1' === get_option( 'cps_tech_stack_seeded' ) ) {
		return;
	}
	if ( ! taxonomy_exists( 'tech_stack' ) ) {
		return;
	}

	$defaults = array(
		'WordPress'          => 'https://cdn.simpleicons.org/wordpress/21759B',
		'React'              => 'https://cdn.simpleicons.org/react/0284C7',
		'@wordpress/scripts' => 'https://cdn.simpleicons.org/webpack/6D28D9',
		'@wordpress/element' => 'https://cdn.simpleicons.org/react/0369A1',
		'Tailwind CSS'       => 'https://cdn.simpleicons.org/tailwindcss/0F766E',
		'PHP'                => 'https://cdn.simpleicons.org/php/4338CA',
		'JavaScript'         => 'https://cdn.simpleicons.org/javascript/A16207',
		'TypeScript'         => 'https://cdn.simpleicons.org/typescript/1D4ED8',
		'Next.js'            => 'https://cdn.simpleicons.org/nextdotjs/18181B',
		'Node.js'            => 'https://cdn.simpleicons.org/nodedotjs/15803D',
		'MySQL'              => 'https://cdn.simpleicons.org/mysql/C2410C',
		'Elementor'          => 'https://cdn.simpleicons.org/elementor/BE185D',
		'WooCommerce'        => 'https://cdn.simpleicons.org/woocommerce/7E22CE',
		'Alpine.js'          => 'https://cdn.simpleicons.org/alpinedotjs/0369A1',
		'Swiper'             => 'https://cdn.simpleicons.org/swiper/2563EB',
		'Docker'             => 'https://cdn.simpleicons.org/docker/0284C7',
		'GitHub Actions'     => 'https://cdn.simpleicons.org/githubactions/1E40AF',
	);

	foreach ( $defaults as $name => $icon_url ) {
		$existing = term_exists( $name, 'tech_stack' );
		if ( ! $existing ) {
			$inserted = wp_insert_term( $name, 'tech_stack' );
			if ( ! is_wp_error( $inserted ) && ! empty( $inserted['term_id'] ) ) {
				update_term_meta( (int) $inserted['term_id'], 'stack_icon', esc_url_raw( $icon_url ) );
			}
		}
	}

	update_option( 'cps_tech_stack_seeded', '1', false );
}
add_action( 'admin_init', 'cps_seed_default_tech_stacks' );

/**
 * Resolve term icon data (icon_url, icon_class, icon_id) for a tech_stack term.
 *
 * @param int    $term_id   Term ID.
 * @param string $term_name Term name for catalog fallback.
 * @return array{icon_id: int, icon_url: string, icon_class: string, raw: string}
 */
function cps_resolve_tech_stack_icon( int $term_id, string $term_name = '' ): array {
	$icon_id    = absint( get_term_meta( $term_id, 'stack_icon_id', true ) );
	$raw_icon   = trim( (string) get_term_meta( $term_id, 'stack_icon', true ) );
	$icon_url   = '';
	$icon_class = '';

	if ( $icon_id > 0 ) {
		$media_url = wp_get_attachment_image_url( $icon_id, 'thumbnail' );
		if ( ! $media_url ) {
			$media_url = wp_get_attachment_url( $icon_id );
		}
		if ( $media_url ) {
			$icon_url = (string) $media_url;
		}
	}

	if ( '' === $icon_url && '' !== $raw_icon ) {
		if ( is_numeric( $raw_icon ) && absint( $raw_icon ) > 0 ) {
			$att_id    = absint( $raw_icon );
			$media_url = wp_get_attachment_image_url( $att_id, 'thumbnail' ) ?: wp_get_attachment_url( $att_id );
			if ( $media_url ) {
				$icon_id  = $att_id;
				$icon_url = (string) $media_url;
			}
		} elseif ( filter_var( $raw_icon, FILTER_VALIDATE_URL ) || 0 === strpos( $raw_icon, 'http' ) || 0 === strpos( $raw_icon, '/' ) || 0 === strpos( $raw_icon, 'data:image/' ) ) {
			$icon_url = $raw_icon;
		} else {
			$icon_class = $raw_icon;
		}
	}

	// Fallback to master catalog if no custom icon was uploaded/set.
	if ( '' === $icon_url && '' === $icon_class && '' !== $term_name && function_exists( 'cps_tech_stack_catalog' ) ) {
		$catalog = cps_tech_stack_catalog();
		foreach ( $catalog as $entry ) {
			if ( strtolower( $entry['label'] ) === strtolower( trim( $term_name ) ) ) {
				if ( preg_match( '/src="([^"]+)"/', (string) ( $entry['icon'] ?? '' ), $m ) ) {
					$icon_url = $m[1];
				}
				break;
			}
		}
	}

	return array(
		'icon_id'    => $icon_id,
		'icon_url'   => $icon_url,
		'icon_class' => $icon_class,
		'raw'        => $raw_icon,
	);
}

/**
 * Render custom Term Meta field on "Add New Tech Stack" screen.
 */
function cps_tech_stack_add_form_fields(): void {
	wp_nonce_field( 'cps_save_tech_stack_term', 'cps_tech_stack_term_nonce' );
	?>
	<div id="cps-stack-icon-wrap" class="form-field term-stack-icon-wrap">
		<label for="cps-stack-icon"><?php esc_html_e( 'Stack Icon (Image / SVG URL / Icon Class)', 'custom-portfolio-showcase' ); ?></label>
		<div id="cps-stack-icon-preview" class="cps-stack-admin-preview" style="margin-bottom:8px;min-height:36px;display:flex;align-items:center;"></div>
		<input id="cps-stack-icon-id" type="hidden" name="stack_icon_id" value="0" />
		<input id="cps-stack-icon" type="text" name="stack_icon" value="" placeholder="<?php esc_attr_e( 'https://cdn.simpleicons.org/react/0284C7 or ri-reactjs-line', 'custom-portfolio-showcase' ); ?>" />
		<p style="margin-top:8px;">
			<button id="cps-stack-icon-upload" type="button" class="button"><?php esc_html_e( 'เลือกไอคอนจากคลังสื่อ (Media)', 'custom-portfolio-showcase' ); ?></button>
			<button id="cps-stack-icon-remove" type="button" class="button-link" style="margin-left:8px;display:none;"><?php esc_html_e( 'ลบไอคอน', 'custom-portfolio-showcase' ); ?></button>
		</p>
		<p class="description"><?php esc_html_e( 'อัปโหลดรูป/SVG จากคลังสื่อ หรือใส่ URL ของไอคอน / Icon Class (เช่น ri-code-s-slash-line, dashicons-wordpress)', 'custom-portfolio-showcase' ); ?></p>
	</div>
	<?php
}
add_action( 'tech_stack_add_form_fields', 'cps_tech_stack_add_form_fields' );

/**
 * Render custom Term Meta field on "Edit Tech Stack" screen.
 *
 * @param WP_Term $term Current term object.
 */
function cps_tech_stack_edit_form_fields( WP_Term $term ): void {
	wp_nonce_field( 'cps_save_tech_stack_term', 'cps_tech_stack_term_nonce' );
	$resolved   = cps_resolve_tech_stack_icon( (int) $term->term_id, $term->name );
	$icon_id    = $resolved['icon_id'];
	$icon_url   = $resolved['icon_url'];
	$icon_class = $resolved['icon_class'];
	$raw_value  = '' !== $resolved['raw'] ? $resolved['raw'] : $icon_url;
	?>
	<tr id="cps-stack-icon-row" class="form-field term-stack-icon-wrap">
		<th scope="row">
			<label for="cps-stack-icon"><?php esc_html_e( 'Stack Icon', 'custom-portfolio-showcase' ); ?></label>
		</th>
		<td>
			<div id="cps-stack-icon-preview" class="cps-stack-admin-preview" style="margin-bottom:8px;min-height:36px;display:flex;align-items:center;">
				<?php if ( '' !== $icon_url ) : ?>
					<img src="<?php echo esc_url( $icon_url ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" style="width:36px;height:36px;object-fit:contain;border:1px solid #ddd;border-radius:6px;padding:4px;background:#fff;" />
				<?php elseif ( '' !== $icon_class ) : ?>
					<i class="<?php echo esc_attr( $icon_class ); ?>" style="font-size:24px;"></i>
				<?php endif; ?>
			</div>
			<input id="cps-stack-icon-id" type="hidden" name="stack_icon_id" value="<?php echo esc_attr( (string) $icon_id ); ?>" />
			<input id="cps-stack-icon" type="text" name="stack_icon" value="<?php echo esc_attr( $raw_value ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'https://cdn.simpleicons.org/react/0284C7 or ri-reactjs-line', 'custom-portfolio-showcase' ); ?>" />
			<p style="margin-top:8px;">
				<button id="cps-stack-icon-upload" type="button" class="button"><?php esc_html_e( 'เลือกไอคอนจากคลังสื่อ (Media)', 'custom-portfolio-showcase' ); ?></button>
				<button id="cps-stack-icon-remove" type="button" class="button-link" style="margin-left:8px;<?php echo ( '' !== $raw_value || $icon_id > 0 ) ? '' : 'display:none;'; ?>"><?php esc_html_e( 'ลบไอคอน', 'custom-portfolio-showcase' ); ?></button>
			</p>
			<p class="description"><?php esc_html_e( 'อัปโหลดรูป/SVG จากคลังสื่อ หรือใส่ URL ของไอคอน / Icon Class', 'custom-portfolio-showcase' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'tech_stack_edit_form_fields', 'cps_tech_stack_edit_form_fields' );

/**
 * Save stack_icon term meta when a tech_stack term is created or updated.
 *
 * @param int $term_id Term ID.
 */
function cps_save_tech_stack_term_meta( int $term_id ): void {
	if ( ! isset( $_POST['cps_tech_stack_term_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cps_tech_stack_term_nonce'] ) ), 'cps_save_tech_stack_term' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	$icon_id  = isset( $_POST['stack_icon_id'] ) ? absint( $_POST['stack_icon_id'] ) : 0;
	$raw_icon = isset( $_POST['stack_icon'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['stack_icon'] ) ) ) : '';

	if ( '' !== $raw_icon && ( 0 === strpos( $raw_icon, 'http://' ) || 0 === strpos( $raw_icon, 'https://' ) ) ) {
		$raw_icon = esc_url_raw( $raw_icon );
	}

	update_term_meta( $term_id, 'stack_icon_id', $icon_id );
	update_term_meta( $term_id, 'stack_icon', $raw_icon );
}
add_action( 'created_tech_stack', 'cps_save_tech_stack_term_meta' );
add_action( 'edited_tech_stack', 'cps_save_tech_stack_term_meta' );

/**
 * Add Icon column to the tech_stack taxonomy admin table.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function cps_tech_stack_admin_columns( array $columns ): array {
	$new_columns = array();
	foreach ( $columns as $key => $label ) {
		if ( 'name' === $key ) {
			$new_columns['stack_icon'] = __( 'Icon', 'custom-portfolio-showcase' );
		}
		$new_columns[ $key ] = $label;
	}
	return $new_columns;
}
add_filter( 'manage_edit-tech_stack_columns', 'cps_tech_stack_admin_columns' );

/**
 * Render Icon preview in the tech_stack taxonomy admin table.
 *
 * @param string $content     Column content.
 * @param string $column_name Column slug.
 * @param int    $term_id     Term ID.
 * @return string
 */
function cps_tech_stack_admin_column_content( string $content, string $column_name, int $term_id ): string {
	if ( 'stack_icon' !== $column_name ) {
		return $content;
	}
	$term = get_term( $term_id, 'tech_stack' );
	$name = $term instanceof WP_Term ? $term->name : '';
	$icon = cps_resolve_tech_stack_icon( $term_id, $name );
	if ( '' !== $icon['icon_url'] ) {
		return '<img src="' . esc_url( $icon['icon_url'] ) . '" alt="' . esc_attr( $name ) . '" style="width:28px;height:28px;object-fit:contain;border-radius:6px;background:#f8fafc;padding:3px;border:1px solid #e2e8f0;" />';
	}
	if ( '' !== $icon['icon_class'] ) {
		return '<i class="' . esc_attr( $icon['icon_class'] ) . '" style="font-size:20px;"></i>';
	}
	return '<span style="color:#94a3b8;">—</span>';
}
add_filter( 'manage_tech_stack_custom_column', 'cps_tech_stack_admin_column_content', 10, 3 );

/**
 * 2. Custom Meta Box with Select2 on the Portfolio Edit Screen.
 */
function cps_add_portfolio_tech_stack_meta_box(): void {
	add_meta_box(
		'cps-portfolio-tech-stacks',
		__( 'Tech Stacks Used', 'custom-portfolio-showcase' ),
		'cps_render_portfolio_tech_stack_meta_box',
		'portfolio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_portfolio', 'cps_add_portfolio_tech_stack_meta_box' );

/**
 * Enqueue Select2 and Tech Stack admin scripts strictly on portfolio post edit and tech_stack taxonomy screens.
 *
 * @param string $hook Current admin page hook.
 */
function cps_enqueue_tech_stack_admin_assets( string $hook ): void {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}

	$is_portfolio_edit = in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && 'portfolio' === $screen->post_type;
	$is_tech_stack_tax = in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) && 'tech_stack' === $screen->taxonomy;

	if ( ! $is_portfolio_edit && ! $is_tech_stack_tax ) {
		return;
	}

	wp_enqueue_media();

	if ( $is_portfolio_edit ) {
		wp_enqueue_style(
			'cps-select2',
			'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css',
			array(),
			'4.1.0-rc.0'
		);
		wp_enqueue_script(
			'cps-select2',
			'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js',
			array( 'jquery' ),
			'4.1.0-rc.0',
			true
		);
	}

	$script_path = CPS_PATH . 'assets/js/admin-tech-stack.js';
	$deps        = $is_portfolio_edit ? array( 'jquery', 'cps-select2' ) : array( 'jquery' );

	wp_register_script(
		'cps-admin-tech-stack',
		CPS_URL . 'assets/js/admin-tech-stack.js',
		$deps,
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : CPS_VERSION,
		true
	);
	wp_enqueue_script( 'cps-admin-tech-stack' );
}
add_action( 'admin_enqueue_scripts', 'cps_enqueue_tech_stack_admin_assets' );

/**
 * Render the "Tech Stacks Used" Select2 meta box on the portfolio edit screen.
 *
 * @param WP_Post $post Current portfolio post.
 */
function cps_render_portfolio_tech_stack_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'cps_save_portfolio_tech_stacks', 'cps_portfolio_tech_stacks_nonce' );

	$saved_ids = get_post_meta( $post->ID, '_portfolio_tech_stacks', true );
	if ( ! is_array( $saved_ids ) || empty( $saved_ids ) ) {
		$assigned  = wp_get_object_terms( $post->ID, 'tech_stack', array( 'fields' => 'ids' ) );
		$saved_ids = ! is_wp_error( $assigned ) && is_array( $assigned ) ? $assigned : array();
	}
	$saved_ids = array_values( array_filter( array_map( 'absint', $saved_ids ) ) );

	$terms = get_terms(
		array(
			'taxonomy'   => 'tech_stack',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);
	if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
		$terms = array();
	}

	// Order selected terms first according to saved order, followed by unselected terms.
	$terms_by_id = array();
	foreach ( $terms as $term ) {
		if ( $term instanceof WP_Term ) {
			$terms_by_id[ (int) $term->term_id ] = $term;
		}
	}

	$ordered_terms = array();
	foreach ( $saved_ids as $sid ) {
		if ( isset( $terms_by_id[ $sid ] ) ) {
			$ordered_terms[] = $terms_by_id[ $sid ];
			unset( $terms_by_id[ $sid ] );
		}
	}
	foreach ( $terms_by_id as $term ) {
		$ordered_terms[] = $term;
	}

	$manage_url = admin_url( 'edit-tags.php?taxonomy=tech_stack&post_type=portfolio' );
	?>
	<div id="cps-portfolio-tech-stacks-box" class="cps-tech-stacks-metabox">
		<p class="description" style="margin-bottom:8px;">
			<?php esc_html_e( 'เลือก Tech Stack ที่ใช้ในโปรเจกต์นี้ (ค้นหา เลือกได้หลายรายการ หรือพิมพ์ชื่อใหม่แล้วกด Enter เพื่อเพิ่มทันที)', 'custom-portfolio-showcase' ); ?>
			— <a href="<?php echo esc_url( $manage_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'จัดการรายการ Tech Stack และไอคอนทั้งหมด', 'custom-portfolio-showcase' ); ?></a>
		</p>
		<input type="hidden" name="portfolio_tech_stacks_present" value="1" />
		<select
			id="cps-portfolio-tech-stacks-select"
			class="widefat"
			name="portfolio_tech_stacks[]"
			multiple="multiple"
			data-placeholder="<?php esc_attr_e( 'ค้นหาและเลือก Tech Stack...', 'custom-portfolio-showcase' ); ?>"
			style="width:100%;"
		>
			<?php foreach ( $ordered_terms as $term ) : ?>
				<?php
				$term_id  = (int) $term->term_id;
				$resolved = cps_resolve_tech_stack_icon( $term_id, $term->name );
				$selected = in_array( $term_id, $saved_ids, true );
				?>
				<option
					value="<?php echo esc_attr( (string) $term_id ); ?>"
					data-icon-url="<?php echo esc_url( $resolved['icon_url'] ); ?>"
					data-icon-class="<?php echo esc_attr( $resolved['icon_class'] ); ?>"
					<?php selected( $selected ); ?>
				>
					<?php echo esc_html( $term->name ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</div>
	<?php
}

/**
 * Save selected Tech Stacks on save_post_portfolio.
 *
 * @param int $post_id Portfolio post ID.
 */
function cps_save_portfolio_tech_stacks( int $post_id ): void {
	if ( ! isset( $_POST['cps_portfolio_tech_stacks_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cps_portfolio_tech_stacks_nonce'] ) ), 'cps_save_portfolio_tech_stacks' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['portfolio_tech_stacks_present'] ) ) {
		return;
	}

	$raw_values = isset( $_POST['portfolio_tech_stacks'] ) && is_array( $_POST['portfolio_tech_stacks'] )
		? wp_unslash( $_POST['portfolio_tech_stacks'] )
		: array();

	$term_ids = array();
	foreach ( $raw_values as $raw_val ) {
		$clean_val = sanitize_text_field( (string) $raw_val );
		if ( '' === $clean_val ) {
			continue;
		}

		// Existing numeric term ID vs newly tagged term name via Select2 tags:true.
		if ( ctype_digit( $clean_val ) && absint( $clean_val ) > 0 ) {
			$maybe_term = get_term( absint( $clean_val ), 'tech_stack' );
			if ( $maybe_term instanceof WP_Term && ! is_wp_error( $maybe_term ) ) {
				$term_ids[] = (int) $maybe_term->term_id;
				continue;
			}
		}

		$existing = term_exists( $clean_val, 'tech_stack' );
		if ( is_array( $existing ) && ! empty( $existing['term_id'] ) ) {
			$term_ids[] = (int) $existing['term_id'];
		} elseif ( is_int( $existing ) && $existing > 0 ) {
			$term_ids[] = $existing;
		} else {
			$created = wp_insert_term( $clean_val, 'tech_stack' );
			if ( ! is_wp_error( $created ) && ! empty( $created['term_id'] ) ) {
				$new_tid  = (int) $created['term_id'];
				$resolved = cps_resolve_tech_stack_icon( $new_tid, $clean_val );
				if ( '' !== $resolved['icon_url'] ) {
					update_term_meta( $new_tid, 'stack_icon', esc_url_raw( $resolved['icon_url'] ) );
				}
				$term_ids[] = $new_tid;
			}
		}
	}

	$term_ids = array_values( array_unique( array_filter( array_map( 'absint', $term_ids ) ) ) );

	update_post_meta( $post_id, '_portfolio_tech_stacks', $term_ids );
	wp_set_object_terms( $post_id, $term_ids, 'tech_stack', false );
}
add_action( 'save_post_portfolio', 'cps_save_portfolio_tech_stacks' );

/**
 * 3. Frontend Helper Function: Retrieve Tech Stacks for a portfolio post.
 *
 * @param int|null $post_id Optional post ID. Defaults to current global post.
 * @return array<int, array{id: int, name: string, slug: string, icon_url: string, icon_class: string, icon_id: int}>
 */
function cps_get_portfolio_tech_stacks( ?int $post_id = null ): array {
	$post_id = $post_id ? absint( $post_id ) : (int) get_the_ID();
	if ( ! $post_id ) {
		return array();
	}

	$saved_ids = get_post_meta( $post_id, '_portfolio_tech_stacks', true );
	$terms     = array();

	if ( is_array( $saved_ids ) && ! empty( $saved_ids ) ) {
		$clean_ids = array_values( array_filter( array_map( 'absint', $saved_ids ) ) );
		if ( $clean_ids ) {
			$fetched = get_terms(
				array(
					'taxonomy'   => 'tech_stack',
					'include'    => $clean_ids,
					'hide_empty' => false,
					'orderby'    => 'include',
				)
			);
			if ( ! is_wp_error( $fetched ) && is_array( $fetched ) ) {
				$terms = $fetched;
			}
		}
	}

	if ( empty( $terms ) ) {
		$obj_terms = wp_get_object_terms( $post_id, 'tech_stack' );
		if ( ! is_wp_error( $obj_terms ) && is_array( $obj_terms ) ) {
			$terms = $obj_terms;
		}
	}

	$stacks = array();
	foreach ( $terms as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}
		$resolved = cps_resolve_tech_stack_icon( (int) $term->term_id, $term->name );
		$stacks[] = array(
			'id'         => (int) $term->term_id,
			'name'       => cps_plain_text( $term->name ),
			'slug'       => $term->slug,
			'icon_url'   => $resolved['icon_url'],
			'icon_class' => $resolved['icon_class'],
			'icon_id'    => $resolved['icon_id'],
		);
	}

	return $stacks;
}

if ( ! function_exists( 'get_portfolio_tech_stacks' ) ) {
	/**
	 * Public alias requested by specification: get_portfolio_tech_stacks( $post_id = null ).
	 *
	 * @param int|null $post_id Optional portfolio post ID.
	 * @return array<int, array{id: int, name: string, slug: string, icon_url: string, icon_class: string, icon_id: int}>
	 */
	function get_portfolio_tech_stacks( $post_id = null ): array {
		return cps_get_portfolio_tech_stacks( null !== $post_id ? absint( $post_id ) : null );
	}
}

/**
 * Render a single Tech Stack badge (supports custom term icon_url, icon_class, or catalog fallback).
 *
 * @param array{id?: int, name?: string, slug?: string, icon_url?: string, icon_class?: string, icon_id?: int}|string $stack     Stack item array or label.
 * @param bool                                                                                                         $with_name Whether to display the stack name alongside the icon.
 * @return string
 */
function cps_render_tech_stack_item_html( $stack, bool $with_name = false ): string {
	if ( is_string( $stack ) ) {
		$stack = array(
			'name'       => $stack,
			'icon_url'   => '',
			'icon_class' => '',
			'icon_id'    => 0,
		);
	}

	$name       = trim( (string) ( $stack['name'] ?? '' ) );
	$icon_url   = trim( (string) ( $stack['icon_url'] ?? '' ) );
	$icon_class = trim( (string) ( $stack['icon_class'] ?? '' ) );
	$icon_id    = absint( $stack['icon_id'] ?? 0 );

	if ( '' === $name ) {
		return '';
	}

	// Check catalog for brand background/text colors if matching.
	$bg    = '#F1F5F9';
	$color = '#334155';
	if ( function_exists( 'cps_tech_stack_catalog' ) ) {
		foreach ( cps_tech_stack_catalog() as $entry ) {
			if ( strtolower( $entry['label'] ) === strtolower( $name ) ) {
				$bg    = $entry['bg'];
				$color = $entry['color'];
				if ( '' === $icon_url && '' === $icon_class && preg_match( '/src="([^"]+)"/', (string) ( $entry['icon'] ?? '' ), $m ) ) {
					$icon_url = $m[1];
				}
				break;
			}
		}
	}

	$icon_html = '';
	if ( $icon_id > 0 ) {
		$icon_html = wp_get_attachment_image(
			$icon_id,
			'thumbnail',
			false,
			array(
				'class'   => 'size-4 shrink-0 object-contain',
				'alt'     => $name,
				'loading' => 'lazy',
			)
		);
	}
	if ( '' === $icon_html && '' !== $icon_url ) {
		$abbr      = strtoupper( substr( (string) preg_replace( '/[^a-zA-Z0-9]/', '', $name ), 0, 3 ) ?: 'DEV' );
		$icon_html = '<img src="' . esc_url( $icon_url ) . '" width="16" height="16" alt="' . esc_attr( $name ) . '" class="size-4 shrink-0 object-contain" loading="lazy" onerror="this.outerHTML=\'<span style=\\\'font-weight:800;font-size:10px;line-height:1;\\\'>' . esc_js( $abbr ) . '</span>\'" />';
	} elseif ( '' === $icon_html && '' !== $icon_class ) {
		$icon_html = '<i class="' . esc_attr( $icon_class ) . ' text-sm leading-none" aria-hidden="true"></i>';
	} elseif ( '' === $icon_html ) {
		$abbr      = strtoupper( substr( (string) preg_replace( '/[^a-zA-Z0-9]/', '', $name ), 0, 3 ) ?: 'DEV' );
		$icon_html = '<span style="font-weight:800;font-size:10px;line-height:1;">' . esc_html( $abbr ) . '</span>';
	}

	$style = 'background-color:' . $bg . ';color:' . $color . ';';

	if ( $with_name ) {
		return '<span class="cps__stack-pill inline-flex items-center gap-2 rounded-xl border border-zinc-200/80 bg-white px-3 py-1.5 text-xs font-medium text-zinc-800 shadow-2xs transition hover:-translate-y-0.5">'
			. '<span class="cps__stack-icon inline-flex size-6 shrink-0 items-center justify-center rounded-md" style="' . esc_attr( $style ) . '" aria-hidden="true">' . $icon_html . '</span>'
			. '<span class="cps__stack-label">' . esc_html( $name ) . '</span>'
			. '</span>';
	}

	return '<span class="cps__stack-icon inline-flex size-7 items-center justify-center rounded-lg transition hover:scale-110" style="' . esc_attr( $style ) . '" title="' . esc_attr( $name ) . '" aria-label="' . esc_attr( $name ) . '">' . $icon_html . '</span>';
}

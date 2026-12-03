<?php
/**
 * Shortcode and dynamic block.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * [custom_portfolio columns="3" per_page="9"]
 *
 * @param array<string, string>|string $atts Attributes.
 * @return string
 */
function cps_shortcode( $atts ) {
	$settings = cps_get_settings();
	$atts     = shortcode_atts(
		array(
			'columns'  => (string) $settings['columns'],
			'per_page' => (string) $settings['per_page'],
		),
		$atts,
		'custom_portfolio'
	);

	$columns  = (int) $atts['columns'];
	$columns  = in_array( $columns, array( 2, 3, 4 ), true ) ? $columns : 3;
	$per_page = max( 1, min( 24, (int) $atts['per_page'] ) );

	cps_enqueue_front();
	return cps_render_showcase( $columns, $per_page, $settings );
}
add_shortcode( 'custom_portfolio', 'cps_shortcode' );

/**
 * Register the portfolio grid block.
 */
function cps_register_block() {
	$script = CPS_PATH . 'assets/js/block.js';
	wp_register_script(
		'cps-block',
		CPS_URL . 'assets/js/block.js',
		array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor', 'wp-components' ),
		file_exists( $script ) ? (string) filemtime( $script ) : CPS_VERSION,
		true
	);

	register_block_type(
		'cps/portfolio-grid',
		array(
			'api_version'     => 2,
			'title'           => __( 'Portfolio grid', 'custom-portfolio-showcase' ),
			'category'        => 'widgets',
			'editor_script'   => 'cps-block',
			'render_callback' => static function ( $attributes ) {
				$columns  = isset( $attributes['columns'] ) ? (int) $attributes['columns'] : 3;
				$per_page = isset( $attributes['perPage'] ) ? (int) $attributes['perPage'] : 9;
				$columns  = in_array( $columns, array( 2, 3, 4 ), true ) ? $columns : 3;
				$per_page = max( 1, min( 24, $per_page ) );
				cps_enqueue_front();
				return cps_render_showcase( $columns, $per_page, cps_get_settings() );
			},
			'attributes'      => array(
				'columns' => array(
					'type'    => 'number',
					'default' => 3,
				),
				'perPage' => array(
					'type'    => 'number',
					'default' => 9,
				),
			),
		)
	);
}
add_action( 'init', 'cps_register_block' );

/**
 * Server-rendered grid and filter controls.
 *
 * @param int                  $columns  Column count.
 * @param int                  $per_page Items per page.
 * @param array<string, mixed> $settings Plugin settings.
 * @return string
 */
function cps_render_showcase( $columns, $per_page, $settings ) {
	$category = isset( $_GET['p_cat'] ) ? cps_sanitize_slug_list( wp_unslash( $_GET['p_cat'] ) ) : '';
	$type     = isset( $_GET['p_type'] ) ? cps_sanitize_slug_list( wp_unslash( $_GET['p_type'] ) ) : '';
	$company  = isset( $_GET['p_company'] ) ? cps_sanitize_text_list( wp_unslash( $_GET['p_company'] ) ) : '';
	$search   = isset( $_GET['p_q'] ) ? sanitize_text_field( wp_unslash( $_GET['p_q'] ) ) : '';
	$paged    = isset( $_GET['p_page'] ) ? max( 1, absint( wp_unslash( $_GET['p_page'] ) ) ) : 1;
	$query    = cps_query_items( $category, $type, $paged, $per_page, $company, $search );
	$items    = array();

	foreach ( $query->posts as $post ) {
		if ( $post instanceof WP_Post ) {
			$items[] = cps_format_item( $post );
		}
	}

	$uid     = wp_unique_id( 'cps-' );
	$config  = array(
		'rest'          => rest_url( 'cps/v1/items' ),
		'columns'       => $columns,
		'perPage'       => $per_page,
		'category'      => $category,
		'type'          => $type,
		'company'       => $company,
		'search'        => $search,
		'page'          => $paged,
		'pages'         => (int) $query->max_num_pages,
		'total'         => (int) $query->found_posts,
		'showCategory'  => ! empty( $settings['show_category'] ),
		'showType'      => ! empty( $settings['show_type'] ),
		'accent'        => $settings['accent'],
	);

	ob_start();
	?>
	<section id="<?php echo esc_attr( $uid ); ?>" class="cps grid items-start gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]" style="--cps-accent: <?php echo esc_attr( $settings['accent'] ); ?>; --cps-cols: <?php echo esc_attr( (string) $columns ); ?>;" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
		<div id="<?php echo esc_attr( $uid ); ?>-pop" class="max-lg:fixed max-lg:inset-0 max-lg:z-[80] max-lg:hidden max-lg:items-end max-lg:bg-black/50 lg:contents" data-filter-pop>
		<aside id="<?php echo esc_attr( $uid ); ?>-sidebar" class="cps__sidebar grid max-h-[88vh] content-start gap-1 overflow-auto rounded-t-3xl border border-zinc-200 bg-white p-4 shadow-[0_12px_32px_rgba(17,17,17,0.05)] max-lg:w-full lg:sticky lg:top-5 lg:max-h-none lg:rounded-2xl lg:p-3.5">
		<div id="<?php echo esc_attr( $uid ); ?>-pop-head" class="mb-3 flex items-center justify-between lg:hidden">
			<p id="<?php echo esc_attr( $uid ); ?>-pop-title" class="m-0 text-base font-semibold"><?php esc_html_e( 'Filters', 'custom-portfolio-showcase' ); ?></p>
			<button id="<?php echo esc_attr( $uid ); ?>-pop-close" class="inline-flex size-9 items-center justify-center rounded-full border border-zinc-200" type="button" data-filter-close aria-label="<?php esc_attr_e( 'Close filters', 'custom-portfolio-showcase' ); ?>">
				<svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
			</button>
		</div>
		<label id="<?php echo esc_attr( $uid ); ?>-search-label" class="cps__search m-0 grid gap-2 pb-3 text-[0.68rem] font-semibold uppercase tracking-[0.14em] text-zinc-500" for="<?php echo esc_attr( $uid ); ?>-search">
			<span><?php esc_html_e( 'Search', 'custom-portfolio-showcase' ); ?></span>
			<input id="<?php echo esc_attr( $uid ); ?>-search" class="m-0 w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2.5 text-sm font-normal normal-case tracking-normal text-zinc-900 outline-none focus:bg-white focus:ring-2 focus:ring-zinc-900" type="search" value="<?php echo esc_attr( $search ); ?>" data-filter-search />
		</label>
		<div id="<?php echo esc_attr( $uid ); ?>-filters" class="cps__filters grid">
			<?php if ( ! empty( $settings['show_category'] ) ) : ?>
				<div id="<?php echo esc_attr( $uid ); ?>-cats" class="cps__checks m-0 grid gap-0 border-t border-zinc-100 py-3 first:border-t-0 first:pt-0">
					<p id="<?php echo esc_attr( $uid ); ?>-cats-label" class="cps__label m-0 mb-2 text-[0.68rem] font-semibold uppercase tracking-[0.14em] text-zinc-500"><?php esc_html_e( 'Category', 'custom-portfolio-showcase' ); ?></p>
					<?php cps_render_checks( 'category', cps_showcase_terms( 'portfolio_category' ), cps_list_values( $category, 'sanitize_title' ), $uid ); ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $settings['show_type'] ) ) : ?>
				<div id="<?php echo esc_attr( $uid ); ?>-types" class="cps__checks m-0 grid gap-0 border-t border-zinc-100 py-3">
					<p id="<?php echo esc_attr( $uid ); ?>-types-label" class="cps__label m-0 mb-2 text-[0.68rem] font-semibold uppercase tracking-[0.14em] text-zinc-500"><?php esc_html_e( 'Type', 'custom-portfolio-showcase' ); ?></p>
					<?php cps_render_checks( 'type', cps_showcase_terms( 'portfolio_type' ), cps_list_values( $type, 'sanitize_title' ), $uid ); ?>
				</div>
			<?php endif; ?>
		</div>

		<div id="<?php echo esc_attr( $uid ); ?>-more" class="cps__filters grid">
			<?php
			global $wpdb;
			$companies = $wpdb->get_col( "SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_portfolio_company' AND meta_value <> '' ORDER BY meta_value ASC" );
			?>
			<div id="<?php echo esc_attr( $uid ); ?>-companies" class="cps__checks m-0 grid gap-0 border-t border-zinc-100 py-3">
				<p id="<?php echo esc_attr( $uid ); ?>-companies-label" class="cps__label m-0 mb-2 text-[0.68rem] font-semibold uppercase tracking-[0.14em] text-zinc-500"><?php esc_html_e( 'Studio', 'custom-portfolio-showcase' ); ?></p>
				<?php
				$company_terms = array();
				foreach ( $companies as $name ) {
					$name = (string) $name;
					$company_terms[] = array(
						'slug' => $name,
						'name' => $name,
					);
				}
				cps_render_checks( 'company', $company_terms, cps_list_values( $company, 'sanitize_text_field' ), $uid );
				?>
			</div>
		</div>

			<button id="<?php echo esc_attr( $uid ); ?>-reset" class="cps__reset mt-2 w-full rounded-lg border border-zinc-200 bg-white px-3 py-2.5 text-center text-sm text-zinc-900" type="button" <?php echo ( '' === $category && '' === $type && '' === $company && '' === $search ) ? 'hidden' : ''; ?>><?php esc_html_e( 'Reset filters', 'custom-portfolio-showcase' ); ?></button>
			<button id="<?php echo esc_attr( $uid ); ?>-apply" class="mt-2 w-full rounded-lg bg-zinc-900 px-3 py-2.5 text-center text-sm text-white lg:hidden" type="button" data-filter-close><?php esc_html_e( 'Show results', 'custom-portfolio-showcase' ); ?></button>
		</aside>
		</div>

		<div id="<?php echo esc_attr( $uid ); ?>-main" class="cps__main min-w-0">
		<div id="<?php echo esc_attr( $uid ); ?>-bar" class="cps__bar mb-4 flex items-center justify-between gap-3">
			<button id="<?php echo esc_attr( $uid ); ?>-filter-open" class="inline-flex items-center gap-2 rounded-full bg-zinc-900 px-4 py-2 text-sm text-white lg:hidden" type="button" data-filter-open>
				<svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
				<?php esc_html_e( 'Filters', 'custom-portfolio-showcase' ); ?>
			</button>
			<p id="<?php echo esc_attr( $uid ); ?>-count" class="cps__count m-0 text-sm text-zinc-500"><?php echo esc_html( sprintf( /* translators: 1: visible count, 2: total */ __( 'Showing %1$d of %2$d projects', 'custom-portfolio-showcase' ), count( $items ), (int) $query->found_posts ) ); ?></p>
		</div>

		<div id="<?php echo esc_attr( $uid ); ?>-skeleton" class="cps__skeleton mb-4 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-[repeat(var(--cps-cols,3),minmax(0,1fr))]" hidden aria-hidden="true">
			<?php for ( $slot = 1; $slot <= 6; $slot++ ) : ?>
				<article id="<?php echo esc_attr( $uid . '-skeleton-' . $slot ); ?>" class="flex animate-pulse flex-col gap-3">
					<div class="aspect-video rounded-xl bg-zinc-200"></div>
					<div class="h-3 w-24 rounded-full bg-zinc-200"></div>
					<div class="h-5 w-4/5 rounded-full bg-zinc-300"></div>
					<div class="h-3 w-1/2 rounded-full bg-zinc-200"></div>
					<div class="mt-2 h-8 w-28 rounded-full border border-zinc-200 bg-zinc-100"></div>
				</article>
			<?php endfor; ?>
		</div>

		<div id="<?php echo esc_attr( $uid ); ?>-grid" class="cps__grid grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-[repeat(var(--cps-cols,3),minmax(0,1fr))]">
			<?php echo cps_render_cards( $items, $uid ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
		</div>

		<p id="<?php echo esc_attr( $uid ); ?>-empty" class="cps__empty m-0 text-sm text-zinc-500" <?php echo $items ? 'hidden' : ''; ?>><?php esc_html_e( 'No projects match these filters.', 'custom-portfolio-showcase' ); ?></p>
		<nav id="<?php echo esc_attr( $uid ); ?>-pages" class="cps__pages mt-10 flex flex-col items-center justify-between gap-4 border-t border-zinc-100 pt-6 sm:flex-row" aria-label="<?php esc_attr_e( 'Pagination', 'custom-portfolio-showcase' ); ?>"></nav>
		</div>
		<script type="application/json" class="cps-data"><?php echo wp_json_encode( $items ); ?></script>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Card markup.
 *
 * @param array<int, array<string, mixed>> $items Items.
 * @param string                            $uid   Instance id.
 * @return string
 */
/**
 * Term options for a filter group.
 *
 * @param string $taxonomy Taxonomy name.
 * @return array<int, array{slug: string, name: string}>
 */
function cps_showcase_terms( $taxonomy ) {
	$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	$options = array();
	foreach ( $terms as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}
		$options[] = array(
			'slug' => $term->slug,
			'name' => cps_plain_text( $term->name ),
		);
	}
	return $options;
}

/**
 * Checkbox list. Several boxes in one group can be checked together.
 *
 * @param string                               $filter  Filter key.
 * @param array<int, array{slug: string, name: string}> $options Options.
 * @param string[]                             $active  Selected values.
 * @param string                               $uid     Instance id.
 */
function cps_render_checks( $filter, array $options, array $active, $uid ) {
	foreach ( $options as $option ) {
		$id      = $uid . '-' . $filter . '-' . sanitize_title( $option['slug'] );
		$checked = in_array( $option['slug'], $active, true );
		?>
		<label id="<?php echo esc_attr( $id ); ?>-label" class="cps__check m-0 flex min-h-9 cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1.5 text-xs font-normal normal-case leading-snug tracking-normal text-zinc-800 hover:bg-zinc-100 has-checked:bg-zinc-100 has-checked:text-zinc-900" for="<?php echo esc_attr( $id ); ?>">
			<input id="<?php echo esc_attr( $id ); ?>" class="m-0 size-4 shrink-0 accent-zinc-900" type="checkbox" data-filter="<?php echo esc_attr( $filter ); ?>" value="<?php echo esc_attr( $option['slug'] ); ?>" <?php checked( $checked ); ?> />
			<span><?php echo esc_html( cps_plain_text( $option['name'] ) ); ?></span>
		</label>
		<?php
	}
}

function cps_render_cards( array $items, $uid, array $options = array() ) {
	$show_badges = ! isset( $options['show_badges'] ) || $options['show_badges'];
	$show_client = ! isset( $options['show_client'] ) || $options['show_client'];
	$lightbox    = ! isset( $options['lightbox'] ) || $options['lightbox'];
	$html        = '';

	foreach ( $items as $item ) {
		$id     = (int) $item['id'];
		$badges = array_merge( (array) $item['categories'], (array) $item['types'] );
		$html  .= '<article id="' . esc_attr( $uid . '-item-' . $id ) . '" class="cps__card group flex flex-col gap-4" data-post-id="' . esc_attr( (string) $id ) . '">';
		$html  .= '<a id="' . esc_attr( $uid . '-media-' . $id ) . '" class="cps__media relative block aspect-video overflow-hidden rounded-2xl bg-zinc-200" href="' . esc_url( (string) $item['permalink'] ) . '">';
		if ( $item['thumb'] ) {
			$html .= '<img class="h-full w-full object-cover transition duration-300 group-hover:scale-105" src="' . esc_url( (string) $item['thumb'] ) . '" alt="' . esc_attr( (string) $item['title'] ) . '" />';
		}
		if ( ! empty( $item['company_logo'] ) || ! empty( $item['company'] ) ) {
			$html .= '<span class="cps__source absolute left-3 top-3 z-10 m-0 inline-flex w-fit items-center gap-1.5 rounded-full bg-zinc-900 px-2.5 py-1 text-xs text-white">';
			if ( ! empty( $item['company_logo'] ) ) {
				$html .= '<img class="size-4 object-contain" src="' . esc_url( (string) $item['company_logo'] ) . '" alt="" />';
			}
			if ( ! empty( $item['company'] ) ) {
				$html .= '<span>' . esc_html( (string) $item['company'] ) . '</span>';
			}
			$html .= '</span>';
		}
		if ( ! empty( $item['pinned'] ) ) {
			$html .= '<span class="cps__pin absolute right-3 top-3 z-10 inline-flex size-8 items-center justify-center rounded-full bg-zinc-900 text-white" aria-label="' . esc_attr__( 'ปักหมุด', 'custom-portfolio-showcase' ) . '">';
			$html .= '<svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="m12 3 2.4 5.4 5.9.6-4.5 3.9 1.3 5.8L12 16.2 6.9 18.7l1.3-5.8L3.7 9l5.9-.6L12 3Z"/></svg>';
			$html .= '</span>';
		}
		$html .= '</a>';
		$html .= '<div id="' . esc_attr( $uid . '-body-' . $id ) . '" class="cps__body flex flex-col gap-2 px-1">';
		if ( $show_badges && $badges ) {
			$html .= '<p class="cps__badges m-0 text-[0.68rem] uppercase leading-relaxed tracking-[0.12em] text-zinc-400">' . esc_html( implode( ' · ', $badges ) ) . '</p>';
		}
		$html .= '<h3 class="cps__title m-0 text-base font-semibold leading-snug"><a class="text-inherit no-underline" href="' . esc_url( (string) $item['permalink'] ) . '">' . esc_html( (string) $item['title'] ) . '</a></h3>';
		$tech_stacks = ! empty( $item['tech_stacks'] ) && is_array( $item['tech_stacks'] )
			? $item['tech_stacks']
			: ( function_exists( 'cps_get_portfolio_tech_stacks' ) ? cps_get_portfolio_tech_stacks( $id ) : array() );
		if ( ! empty( $tech_stacks ) && function_exists( 'cps_render_tech_stack_item_html' ) ) {
			$html .= '<div id="' . esc_attr( $uid . '-stacks-' . $id ) . '" class="cps__stacks flex flex-nowrap items-center gap-1.5 overflow-hidden pt-0.5">';
			foreach ( $tech_stacks as $stack_item ) {
				$html .= cps_render_tech_stack_item_html( $stack_item, false );
			}
			$html .= '</div>';
		}
		if ( $show_client && $item['client'] ) {
			$html .= '<p class="cps__client m-0 text-sm leading-relaxed text-zinc-500">' . esc_html( (string) $item['client'] ) . '</p>';
		}
		if ( $lightbox ) {
			$html .= '<button id="' . esc_attr( $uid . '-view-' . $id ) . '" class="cps__quick ml-auto mt-1 w-fit border-0 bg-transparent p-0 text-xs font-normal text-zinc-900 underline decoration-1 underline-offset-4" type="button" data-post-id="' . esc_attr( (string) $id ) . '" data-id="' . esc_attr( (string) $id ) . '">';
			$html .= esc_html__( 'Quick view', 'custom-portfolio-showcase' ) . '</button>';
		}
		$html .= '</div></article>';
	}
	return $html;
}

/**
 * Master tech stack catalog with signature colors and SVG icon paths (16x16 / 24x24 viewBox).
 *
 * @return array<string, array{label: string, bg: string, color: string, svg: string}>
 */
function cps_tech_stack_catalog() {
	$icon_img = static function ( string $slug, string $hex, string $alt ): string {
		$url = 'https://cdn.simpleicons.org/' . rawurlencode( $slug ) . '/' . rawurlencode( $hex );
		return '<img src="' . esc_url( $url ) . '" width="16" height="16" alt="' . esc_attr( $alt ) . '" class="size-4 shrink-0 object-contain" loading="lazy" />';
	};

	return array(
		'WordPress'          => array(
			'label' => 'WordPress',
			'bg'    => '#E8F3F8',
			'color' => '#21759B',
			'icon'  => $icon_img( 'wordpress', '21759B', 'WordPress' ),
		),
		'React'              => array(
			'label' => 'React',
			'bg'    => '#E0F7FE',
			'color' => '#0284C7',
			'icon'  => $icon_img( 'react', '0284C7', 'React' ),
		),
		'@wordpress/scripts' => array(
			'label' => '@wordpress/scripts',
			'bg'    => '#EDE9FE',
			'color' => '#6D28D9',
			'icon'  => $icon_img( 'webpack', '6D28D9', '@wordpress/scripts' ),
		),
		'@wordpress/element' => array(
			'label' => '@wordpress/element',
			'bg'    => '#E0F2FE',
			'color' => '#0369A1',
			'icon'  => $icon_img( 'react', '0369A1', '@wordpress/element' ),
		),
		'Zustand'            => array(
			'label' => 'Zustand',
			'bg'    => '#FEF3C7',
			'color' => '#B45309',
			'icon'  => '<span style="font-weight:800;font-size:12px;line-height:1;letter-spacing:-0.03em;">Z</span>',
		),
		'Tailwind CSS'       => array(
			'label' => 'Tailwind CSS',
			'bg'    => '#CCFBF1',
			'color' => '#0F766E',
			'icon'  => $icon_img( 'tailwindcss', '0F766E', 'Tailwind CSS' ),
		),
		'PHP'                => array(
			'label' => 'PHP',
			'bg'    => '#E0E7FF',
			'color' => '#4338CA',
			'icon'  => $icon_img( 'php', '4338CA', 'PHP' ),
		),
		'JavaScript'         => array(
			'label' => 'JavaScript',
			'bg'    => '#FEF9C3',
			'color' => '#A16207',
			'icon'  => $icon_img( 'javascript', 'A16207', 'JavaScript' ),
		),
		'TypeScript'         => array(
			'label' => 'TypeScript',
			'bg'    => '#DBEAFE',
			'color' => '#1D4ED8',
			'icon'  => $icon_img( 'typescript', '1D4ED8', 'TypeScript' ),
		),
		'Next.js'            => array(
			'label' => 'Next.js',
			'bg'    => '#F4F4F5',
			'color' => '#18181B',
			'icon'  => $icon_img( 'nextdotjs', '18181B', 'Next.js' ),
		),
		'Node.js'            => array(
			'label' => 'Node.js',
			'bg'    => '#DCFCE7',
			'color' => '#15803D',
			'icon'  => $icon_img( 'nodedotjs', '15803D', 'Node.js' ),
		),
		'MySQL'              => array(
			'label' => 'MySQL',
			'bg'    => '#FFEDD5',
			'color' => '#C2410C',
			'icon'  => $icon_img( 'mysql', 'C2410C', 'MySQL' ),
		),
		'Elementor'          => array(
			'label' => 'Elementor',
			'bg'    => '#FCE7F3',
			'color' => '#BE185D',
			'icon'  => $icon_img( 'elementor', 'BE185D', 'Elementor' ),
		),
		'WooCommerce'        => array(
			'label' => 'WooCommerce',
			'bg'    => '#F3E8FF',
			'color' => '#7E22CE',
			'icon'  => $icon_img( 'woocommerce', '7E22CE', 'WooCommerce' ),
		),
		'ACF'                => array(
			'label' => 'ACF',
			'bg'    => '#DCFCE7',
			'color' => '#047857',
			'icon'  => '<span style="font-weight:800;font-size:10px;line-height:1;">ACF</span>',
		),
		'Alpine.js'          => array(
			'label' => 'Alpine.js',
			'bg'    => '#E0F2FE',
			'color' => '#0369A1',
			'icon'  => $icon_img( 'alpinedotjs', '0369A1', 'Alpine.js' ),
		),
		'Swiper'             => array(
			'label' => 'Swiper',
			'bg'    => '#DBEAFE',
			'color' => '#2563EB',
			'icon'  => $icon_img( 'swiper', '2563EB', 'Swiper' ),
		),
		'Docker'             => array(
			'label' => 'Docker',
			'bg'    => '#E0F2FE',
			'color' => '#0284C7',
			'icon'  => $icon_img( 'docker', '0284C7', 'Docker' ),
		),
		'GitHub Actions'     => array(
			'label' => 'GitHub Actions',
			'bg'    => '#DBEAFE',
			'color' => '#1E40AF',
			'icon'  => $icon_img( 'githubactions', '1E40AF', 'GitHub Actions' ),
		),
		'REST API'           => array(
			'label' => 'REST API',
			'bg'    => '#F1F5F9',
			'color' => '#334155',
			'icon'  => '<span style="font-weight:800;font-size:10px;line-height:1;">API</span>',
		),
	);
}

/**
 * Render an icon-only tech stack badge with tooltip and signature colors.
 *
 * @param string $label Stack name.
 * @return string
 */
function cps_stack_badge_html( $label ) {
	$clean = trim( (string) $label );
	if ( '' === $clean ) {
		return '';
	}

	// 0. Check centralized tech_stack taxonomy term first so custom icons apply everywhere.
	if ( taxonomy_exists( 'tech_stack' ) && function_exists( 'cps_resolve_tech_stack_icon' ) && function_exists( 'cps_render_tech_stack_item_html' ) ) {
		$term = get_term_by( 'name', $clean, 'tech_stack' );
		if ( ! $term instanceof WP_Term ) {
			$term = get_term_by( 'slug', sanitize_title( $clean ), 'tech_stack' );
		}
		if ( $term instanceof WP_Term ) {
			$resolved = cps_resolve_tech_stack_icon( (int) $term->term_id, $term->name );
			return cps_render_tech_stack_item_html(
				array(
					'id'         => (int) $term->term_id,
					'name'       => $term->name,
					'slug'       => $term->slug,
					'icon_url'   => $resolved['icon_url'],
					'icon_class' => $resolved['icon_class'],
					'icon_id'    => $resolved['icon_id'],
				),
				false
			);
		}
	}

	$key     = strtolower( $clean );
	$catalog = cps_tech_stack_catalog();
	$matched = null;

	// 1. Exact match first (prevents "@wordpress/scripts" from matching "WordPress")
	foreach ( $catalog as $entry ) {
		if ( strtolower( $entry['label'] ) === $key ) {
			$matched = $entry;
			break;
		}
	}

	// 2. Fallback substring match
	if ( ! $matched ) {
		foreach ( $catalog as $entry ) {
			if ( false !== strpos( $key, strtolower( $entry['label'] ) ) ) {
				$matched = $entry;
				break;
			}
		}
	}

	if ( ! $matched ) {
		$abbr    = strtoupper( substr( preg_replace( '/[^a-zA-Z0-9]/', '', $clean ), 0, 3 ) ?: 'DEV' );
		$matched = array(
			'label' => $clean,
			'bg'    => '#F1F5F9',
			'color' => '#334155',
			'icon'  => '<span style="font-weight:800;font-size:10px;line-height:1;">' . esc_html( $abbr ) . '</span>',
		);
	}

	$style = 'background-color:' . $matched['bg'] . ';color:' . $matched['color'] . ';';
	return '<span class="cps__stack-icon inline-flex size-7 items-center justify-center rounded-lg transition hover:scale-110" style="' . esc_attr( $style ) . '" title="' . esc_attr( $clean ) . '" aria-label="' . esc_attr( $clean ) . '">' . $matched['icon'] . '</span>';
}

/**
 * Dedicated card renderer for work_process posts (keeps portfolio cards untouched).
 */
function cps_render_work_process_cards( array $items, $uid ) {
	$html = '';
	foreach ( $items as $item ) {
		$id     = (int) $item['id'];
		$badges = array_merge( (array) $item['categories'], (array) $item['types'] );
		$stacks = ! empty( $item['stacks'] ) && is_array( $item['stacks'] ) ? $item['stacks'] : array();
		$html  .= '<article id="' . esc_attr( $uid . '-item-' . $id ) . '" class="cps__card group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md" data-post-id="' . esc_attr( (string) $id ) . '">';
		$html  .= '<a id="' . esc_attr( $uid . '-media-' . $id ) . '" class="cps__media relative block aspect-video overflow-hidden bg-zinc-100" href="' . esc_url( (string) $item['permalink'] ) . '">';
		if ( $item['thumb'] ) {
			$html .= '<img class="h-full w-full object-cover transition duration-300 group-hover:scale-105" src="' . esc_url( (string) $item['thumb'] ) . '" alt="' . esc_attr( (string) $item['title'] ) . '" />';
		}
		if ( ! empty( $item['company'] ) ) {
			$html .= '<span class="cps__source absolute left-3 top-3 z-10 m-0 inline-flex w-fit items-center rounded-full bg-zinc-900 px-2.5 py-1 text-xs font-medium text-white">' . esc_html( (string) $item['company'] ) . '</span>';
		}
		$html .= '</a>';
		$html .= '<div id="' . esc_attr( $uid . '-body-' . $id ) . '" class="cps__body flex flex-1 flex-col gap-2.5 p-4">';
		if ( $badges ) {
			$html .= '<p class="cps__badges m-0 text-[0.68rem] uppercase leading-relaxed tracking-[0.12em] text-zinc-400">' . esc_html( implode( ' · ', $badges ) ) . '</p>';
		}
		$html .= '<h3 class="cps__title m-0 text-base font-semibold leading-snug text-zinc-900"><a class="text-inherit no-underline transition hover:text-sky-600" href="' . esc_url( (string) $item['permalink'] ) . '">' . esc_html( (string) $item['title'] ) . '</a></h3>';
		if ( ! empty( $item['excerpt'] ) ) {
			$html .= '<p class="cps__excerpt m-0 line-clamp-2 text-xs leading-relaxed text-zinc-500">' . esc_html( (string) $item['excerpt'] ) . '</p>';
		}
		if ( $stacks ) {
			$html .= '<div class="cps__stacks mt-auto flex flex-wrap gap-1.5 pt-1">';
			foreach ( $stacks as $stack_label ) {
				$html .= cps_stack_badge_html( (string) $stack_label );
			}
			$html .= '</div>';
		}
		if ( ! empty( $item['client'] ) ) {
			$html .= '<p class="cps__client m-0 text-xs leading-relaxed text-zinc-400">' . esc_html( (string) $item['client'] ) . '</p>';
		}
		$html .= '</div></article>';
	}
	return $html;
}

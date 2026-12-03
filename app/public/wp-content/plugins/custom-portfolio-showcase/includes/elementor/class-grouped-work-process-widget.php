<?php
/**
 * Grouped work-process Elementor widget.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stacks work-process sections in repeater order, using the portfolio card grid.
 */
class CPS_Grouped_Work_Process_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 */
	public function get_name() {
		return 'cps-grouped-work-process';
	}

	/**
	 * Widget label.
	 */
	public function get_title() {
		return __( 'ขั้นตอนการทำงานแบบกลุ่ม', 'custom-portfolio-showcase' );
	}

	/**
	 * Widget icon.
	 */
	public function get_icon() {
		return 'eicon-flow';
	}

	/**
	 * Widget category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'cps-portfolio-widgets' );
	}

	/**
	 * Shared card stylesheet.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'cps-front' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'groups_section',
			array(
				'label' => __( 'กลุ่มขั้นตอน', 'custom-portfolio-showcase' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'group_title',
			array(
				'label'   => __( 'หัวข้อกลุ่ม', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'ขั้นตอนการทำงาน', 'custom-portfolio-showcase' ),
			)
		);

		$repeater->add_control(
			'group_subtitle',
			array(
				'label' => __( 'คำอธิบาย', 'custom-portfolio-showcase' ),
				'type'  => \Elementor\Controls_Manager::TEXTAREA,
			)
		);

		$repeater->add_control(
			'term_category',
			array(
				'label'   => __( 'หมวดขั้นตอน', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => $this->term_options(),
			)
		);

		$repeater->add_control(
			'posts_per_page',
			array(
				'label'   => __( 'จำนวน', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 6,
				'min'     => -1,
			)
		);

		$repeater->add_control(
			'orderby',
			array(
				'label'   => __( 'เรียงตาม', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'menu_order',
				'options' => array(
					'menu_order' => __( 'ลำดับที่กำหนด', 'custom-portfolio-showcase' ),
					'date'       => __( 'วันที่', 'custom-portfolio-showcase' ),
					'title'      => __( 'ชื่อ', 'custom-portfolio-showcase' ),
				),
			)
		);

		$repeater->add_control(
			'order',
			array(
				'label'   => __( 'ทิศทาง', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'ASC',
				'options' => array(
					'ASC'  => 'ASC',
					'DESC' => 'DESC',
				),
			)
		);

		$repeater->add_control(
			'selected_posts',
			array(
				'label'       => __( 'เลือกขั้นตอน', 'custom-portfolio-showcase' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => $this->post_options(),
				'description' => __( 'ถ้าเลือกขั้นตอนเอง กลุ่มนี้จะไม่ใช้หมวดด้านบน', 'custom-portfolio-showcase' ),
			)
		);

		$this->add_control(
			'process_groups',
			array(
				'label'       => __( 'กลุ่ม', 'custom-portfolio-showcase' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ group_title }}}',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'layout_section',
			array(
				'label' => __( 'การแสดงผล', 'custom-portfolio-showcase' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'view_all_text',
			array(
				'label'   => __( 'ข้อความปุ่มดูทั้งหมด', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'ดูทั้งหมด', 'custom-portfolio-showcase' ),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => __( 'คอลัมน์', 'custom-portfolio-showcase' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'selectors'      => array(
					'{{WRAPPER}} .cps-grouped-section .cps__grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Term choices.
	 *
	 * @return array<string, string>
	 */
	private function term_options() {
		$options = array( '' => __( 'เลือกหมวด', 'custom-portfolio-showcase' ) );
		$terms   = get_terms(
			array(
				'taxonomy'   => 'process_category',
				'hide_empty' => false,
			)
		);
		if ( is_wp_error( $terms ) ) {
			return $options;
		}
		foreach ( $terms as $term ) {
			if ( $term instanceof WP_Term ) {
				$options[ (string) $term->term_id ] = $term->name;
			}
		}
		return $options;
	}

	/**
	 * Published process posts for the picker.
	 *
	 * @return array<string, string>
	 */
	private function post_options() {
		$options = array();
		$posts   = get_posts(
			array(
				'post_type'      => 'work_process',
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			)
		);
		foreach ( $posts as $post ) {
			if ( $post instanceof WP_Post ) {
				$options[ (string) $post->ID ] = cps_plain_text( $post->post_title );
			}
		}
		return $options;
	}

	/**
	 * Frontend markup.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$groups   = isset( $settings['process_groups'] ) && is_array( $settings['process_groups'] ) ? $settings['process_groups'] : array();
		$widget   = $this->get_id();
		$options  = array(
			'show_badges' => true,
			'show_client' => true,
			'lightbox'    => false,
		);
		$editing = class_exists( '\Elementor\Plugin' )
			&& isset( \Elementor\Plugin::$instance->editor )
			&& \Elementor\Plugin::$instance->editor->is_edit_mode();

		echo '<div id="cps-process-grouped-' . esc_attr( $widget ) . '" class="cps cps-grouped">';

		foreach ( $groups as $index => $group ) {
			$items = $this->group_items( $group );
			$uid   = $widget . '-g' . (int) $index;
			if ( ! $items && ! $editing ) {
				continue;
			}
			echo '<section id="cps-process-section-' . esc_attr( $uid ) . '" class="cps-grouped-section">';
			echo '<header id="cps-process-header-' . esc_attr( $uid ) . '" class="cps-grouped-section__header">';
			echo '<h2 id="cps-process-title-' . esc_attr( $uid ) . '" class="cps-grouped-section__title">' . esc_html( (string) ( $group['group_title'] ?? '' ) ) . '</h2>';
			if ( ! empty( $group['group_subtitle'] ) ) {
				echo '<p id="cps-process-subtitle-' . esc_attr( $uid ) . '" class="cps-grouped-section__subtitle">' . esc_html( (string) $group['group_subtitle'] ) . '</p>';
			}
			echo '</header>';
			if ( $items ) {
				echo '<div id="cps-process-grid-' . esc_attr( $uid ) . '" class="cps__grid grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">';
				echo cps_render_work_process_cards( $items, 'cps-process-' . $uid ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</div>';
			} else {
				echo '<p id="cps-process-empty-' . esc_attr( $uid ) . '" class="cps-grouped-section__notice">' . esc_html__( 'กลุ่มนี้ยังไม่มีขั้นตอนที่เผยแพร่', 'custom-portfolio-showcase' ) . '</p>';
			}
			echo '</section>';
		}

		$archive = get_post_type_archive_link( 'work_process' );
		if ( ! is_string( $archive ) || '' === $archive ) {
			$archive = home_url( '/work-process/' );
		}
		$view_all = trim( (string) ( $settings['view_all_text'] ?? '' ) );
		if ( '' === $view_all ) {
			$view_all = __( 'ดูทั้งหมด', 'custom-portfolio-showcase' );
		}
		echo '<p id="cps-process-more-' . esc_attr( $widget ) . '" class="m-0 mt-10 flex justify-center">';
		echo '<a id="cps-process-all-' . esc_attr( $widget ) . '" class="inline-flex items-center gap-2 rounded-full bg-zinc-900 px-5 py-2.5 text-sm font-normal text-white no-underline" href="' . esc_url( $archive ) . '">';
		echo esc_html( $view_all );
		echo '<svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		echo '</a></p>';
		echo '</div>';
	}

	/**
	 * Published steps for one repeater row.
	 *
	 * @param array<string, mixed> $group Repeater item.
	 * @return array<int, array<string, mixed>>
	 */
	private function group_items( array $group ) {
		$picked = array();
		if ( ! empty( $group['selected_posts'] ) && is_array( $group['selected_posts'] ) ) {
			$picked = array_values( array_filter( array_map( 'absint', $group['selected_posts'] ) ) );
		}

		$term_id = absint( $group['term_category'] ?? 0 );
		if ( ! $term_id && ! $picked ) {
			return array();
		}

		$orderby = (string) ( $group['orderby'] ?? 'menu_order' );
		if ( ! in_array( $orderby, array( 'menu_order', 'date', 'title' ), true ) ) {
			$orderby = 'menu_order';
		}
		$order = strtoupper( (string) ( $group['order'] ?? 'ASC' ) );
		if ( ! in_array( $order, array( 'ASC', 'DESC' ), true ) ) {
			$order = 'ASC';
		}
		$per_page = isset( $group['posts_per_page'] ) ? (int) $group['posts_per_page'] : 6;
		if ( $per_page < -1 || 0 === $per_page ) {
			$per_page = 6;
		}

		$args = array(
			'post_type'      => 'work_process',
			'post_status'    => 'publish',
			'posts_per_page' => $picked ? count( $picked ) : $per_page,
			'orderby'        => $picked ? 'post__in' : $orderby,
			'order'          => $order,
			'no_found_rows'  => true,
		);
		if ( $picked ) {
			$args['post__in'] = $picked;
		} else {
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'process_category',
					'field'    => 'term_id',
					'terms'    => $term_id,
				),
			);
		}

		$query = new WP_Query( $args );
		$items = array();
		foreach ( $query->posts as $post ) {
			if ( $post instanceof WP_Post ) {
				$items[] = $this->format_item( $post );
			}
		}
		wp_reset_postdata();
		return $items;
	}

	/**
	 * Card data for one workflow post.
	 *
	 * @param WP_Post $post Process post.
	 * @return array<string, mixed>
	 */
	private function format_item( WP_Post $post ) {
		$thumb     = get_the_post_thumbnail_url( $post, 'large' );
		$step      = (string) get_post_meta( $post->ID, '_wp_step_number', true );
		$raw_stack = (string) get_post_meta( $post->ID, '_wp_tech_stack', true );
		$stacks    = array_values( array_filter( array_map( 'trim', explode( ',', $raw_stack ) ) ) );
		$terms     = get_the_terms( $post, 'process_category' );
		$names     = array();
		if ( is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( $term instanceof WP_Term ) {
					$names[] = cps_plain_text( $term->name );
				}
			}
		}

		return array(
			'id'           => $post->ID,
			'title'        => cps_plain_text( get_the_title( $post ) ),
			'excerpt'      => cps_plain_text( wp_strip_all_tags( get_the_excerpt( $post ) ) ),
			'permalink'    => get_permalink( $post ),
			'thumb'        => $thumb ? $thumb : '',
			'client'       => cps_plain_text( (string) get_post_meta( $post->ID, '_wp_duration', true ) ),
			'company'      => '' !== $step ? $step : '',
			'company_logo' => '',
			'pinned'       => false,
			'categories'   => $names,
			'types'        => array(),
			'stacks'       => $stacks,
		);
	}
}

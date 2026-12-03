<?php
/**
 * Grouped portfolio Elementor widget.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stacks portfolio sections in repeater order.
 */
class CPS_Grouped_Portfolio_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 */
	public function get_name() {
		return 'cps-grouped-portfolio';
	}

	/**
	 * Widget label.
	 */
	public function get_title() {
		return __( 'Grouped Portfolio', 'custom-portfolio-showcase' );
	}

	/**
	 * Widget icon.
	 */
	public function get_icon() {
		return 'eicon-gallery-grid';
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
	 * Shared portfolio stylesheet.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'cps-front' );
	}

	/**
	 * Shared lightbox script.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'cps-front' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'groups_section',
			array(
				'label' => __( 'Grouped Portfolio Sections', 'custom-portfolio-showcase' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'group_title',
			array(
				'label'   => __( 'Section heading', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'System Development', 'custom-portfolio-showcase' ),
			)
		);

		$repeater->add_control(
			'group_subtitle',
			array(
				'label' => __( 'Description', 'custom-portfolio-showcase' ),
				'type'  => \Elementor\Controls_Manager::TEXTAREA,
			)
		);

		$repeater->add_control(
			'taxonomy_source',
			array(
				'label'   => __( 'Taxonomy', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'portfolio_category',
				'options' => array(
					'portfolio_category' => __( 'Category', 'custom-portfolio-showcase' ),
					'portfolio_type'     => __( 'Type', 'custom-portfolio-showcase' ),
				),
			)
		);

		$repeater->add_control(
			'term_category',
			array(
				'label'     => __( 'Category', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => $this->term_options( 'portfolio_category' ),
				'condition' => array(
					'taxonomy_source' => 'portfolio_category',
				),
			)
		);

		$repeater->add_control(
			'term_type',
			array(
				'label'     => __( 'Type', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => $this->term_options( 'portfolio_type' ),
				'condition' => array(
					'taxonomy_source' => 'portfolio_type',
				),
			)
		);

		$repeater->add_control(
			'posts_per_page',
			array(
				'label'   => __( 'Items', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 6,
				'min'     => -1,
			)
		);

		$repeater->add_control(
			'orderby',
			array(
				'label'   => __( 'Order by', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'menu_order',
				'options' => array(
					'menu_order' => __( 'Manual order', 'custom-portfolio-showcase' ),
					'date'       => __( 'Date', 'custom-portfolio-showcase' ),
					'title'      => __( 'Title', 'custom-portfolio-showcase' ),
				),
			)
		);

		$repeater->add_control(
			'order',
			array(
				'label'   => __( 'Order', 'custom-portfolio-showcase' ),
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
				'label'       => __( 'เลือกเว็บไซต์', 'custom-portfolio-showcase' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => $this->post_options(),
				'description' => __( 'ติ๊กเว็บที่ต้องการในกลุ่มนี้ ถ้าไม่ติ๊ก กลุ่มนี้จะใช้หมวดด้านบน', 'custom-portfolio-showcase' ),
			)
		);

		$this->add_control(
			'portfolio_groups',
			array(
				'label'       => __( 'Sections', 'custom-portfolio-showcase' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ group_title }}}',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'layout_section',
			array(
				'label' => __( 'Layout & Display Settings', 'custom-portfolio-showcase' ),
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
				'label'          => __( 'Columns', 'custom-portfolio-showcase' ),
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

		$this->add_control(
			'section_gap',
			array(
				'label'      => __( 'Space between sections', 'custom-portfolio-showcase' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 160,
					),
				),
				'default'    => array(
					'size' => 64,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}}' => '--cps-group-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'show_badges',
			array(
				'label'        => __( 'Taxonomy badges', 'custom-portfolio-showcase' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_client_meta',
			array(
				'label'        => __( 'Client name', 'custom-portfolio-showcase' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'enable_lightbox',
			array(
				'label'        => __( 'Quick view', 'custom-portfolio-showcase' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'header_style',
			array(
				'label' => __( 'Group header', 'custom-portfolio-showcase' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .cps-grouped-section__title',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'Title color', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .cps-grouped-section__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .cps-grouped-section__subtitle',
			)
		);

		$this->add_control(
			'subtitle_color',
			array(
				'label'     => __( 'Subtitle color', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .cps-grouped-section__subtitle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'header_spacing',
			array(
				'label'      => __( 'Header bottom spacing', 'custom-portfolio-showcase' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}}' => '--cps-header-space: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'divider_color',
			array(
				'label'     => __( 'Divider color', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}}' => '--cps-divider-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'divider_width',
			array(
				'label'      => __( 'Divider width', 'custom-portfolio-showcase' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 8,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}}' => '--cps-divider-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'card_style',
			array(
				'label' => __( 'Grid and cards', 'custom-portfolio-showcase' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'column_gap',
			array(
				'label'      => __( 'Column gap', 'custom-portfolio-showcase' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'selectors'  => array(
					'{{WRAPPER}}' => '--cps-col-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'row_gap',
			array(
				'label'      => __( 'Row gap', 'custom-portfolio-showcase' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'selectors'  => array(
					'{{WRAPPER}}' => '--cps-row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'card_background',
			array(
				'label'     => __( 'Card background', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}}' => '--cps-card-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'card_radius',
			array(
				'label'      => __( 'Card radius', 'custom-portfolio-showcase' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'selectors'  => array(
					'{{WRAPPER}}' => '--cps-card-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .cps__card',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'card_title_typography',
				'selector' => '{{WRAPPER}} .cps__title',
			)
		);

		$this->add_control(
			'card_title_color',
			array(
				'label'     => __( 'Card title color', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .cps__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'badge_typography',
				'selector' => '{{WRAPPER}} .cps__badges',
			)
		);

		$this->add_control(
			'badge_color',
			array(
				'label'     => __( 'Badge color', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .cps__badges' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Term choices for a taxonomy select.
	 *
	 * @param string $taxonomy Taxonomy name.
	 * @return array<string, string>
	 */
	private function term_options( $taxonomy ) {
		$options = array( '' => __( 'Select a term', 'custom-portfolio-showcase' ) );
		$terms   = get_terms(
			array(
				'taxonomy'   => $taxonomy,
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
	 * Frontend and editor markup.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$groups   = isset( $settings['portfolio_groups'] ) && is_array( $settings['portfolio_groups'] ) ? $settings['portfolio_groups'] : array();
		$widget   = $this->get_id();
		$options  = array(
			'show_badges' => 'yes' === ( $settings['show_badges'] ?? 'yes' ),
			'show_client' => 'yes' === ( $settings['show_client_meta'] ?? 'yes' ),
			'lightbox'    => 'yes' === ( $settings['enable_lightbox'] ?? 'yes' ),
		);
		$all      = array();
		$editing = class_exists( '\Elementor\Plugin' )
			&& isset( \Elementor\Plugin::$instance->editor )
			&& \Elementor\Plugin::$instance->editor->is_edit_mode();

		echo '<div id="cps-grouped-' . esc_attr( $widget ) . '" class="cps cps-grouped">';

		foreach ( $groups as $index => $group ) {
			$items = $this->group_items( $group );
			$uid   = $widget . '-g' . (int) $index;
			if ( ! $items && ! $editing ) {
				continue;
			}
			echo '<section id="cps-grouped-section-' . esc_attr( $uid ) . '" class="cps-grouped-section">';
			echo '<header id="cps-grouped-header-' . esc_attr( $uid ) . '" class="cps-grouped-section__header">';
			echo '<h2 id="cps-grouped-title-' . esc_attr( $uid ) . '" class="cps-grouped-section__title">' . esc_html( (string) ( $group['group_title'] ?? '' ) ) . '</h2>';
			if ( ! empty( $group['group_subtitle'] ) ) {
				echo '<p id="cps-grouped-subtitle-' . esc_attr( $uid ) . '" class="cps-grouped-section__subtitle">' . esc_html( (string) $group['group_subtitle'] ) . '</p>';
			}
			echo '</header>';
			if ( $items ) {
				echo '<div id="cps-grouped-grid-' . esc_attr( $uid ) . '" class="cps__grid grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">';
				echo cps_render_cards( $items, 'cps-' . $uid, $options ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</div>';
				$all = array_merge( $all, $items );
			} else {
				echo '<p id="cps-grouped-empty-' . esc_attr( $uid ) . '" class="cps-grouped-section__notice">' . esc_html__( 'This section has no published projects.', 'custom-portfolio-showcase' ) . '</p>';
			}
			echo '</section>';
		}

		echo '<p id="cps-grouped-more-' . esc_attr( $widget ) . '" class="m-0 mt-10 flex justify-center">';
		echo '<a id="cps-grouped-all-' . esc_attr( $widget ) . '" class="inline-flex items-center gap-2 rounded-full bg-zinc-900 px-5 py-2.5 text-sm font-normal text-white no-underline" href="' . esc_url( get_post_type_archive_link( 'portfolio' ) ) . '">';
		$view_all = trim( (string) ( $settings['view_all_text'] ?? '' ) );
		if ( '' === $view_all ) {
			$view_all = __( 'ดูทั้งหมด', 'custom-portfolio-showcase' );
		}
		echo esc_html( $view_all );
		echo '<svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		echo '</a></p>';

		echo '<script type="application/json" class="cps-data">' . wp_json_encode( $all ) . '</script>';
		echo '</div>';
	}

	/**
	 * Published projects for one repeater row.
	 *
	 * @param array<string, mixed> $group Repeater item.
	 * @return array<int, array<string, mixed>>
	 */
	/**
	 * Published portfolio posts for the picker.
	 *
	 * @return array<string, string>
	 */
	private function post_options() {
		$options = array();
		$posts   = get_posts(
			array(
				'post_type'      => 'portfolio',
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		foreach ( $posts as $post ) {
			if ( $post instanceof WP_Post ) {
				$options[ (string) $post->ID ] = $post->post_title;
			}
		}
		return $options;
	}

	private function group_items( array $group ) {
		$picked = array();
		if ( ! empty( $group['selected_posts'] ) && is_array( $group['selected_posts'] ) ) {
			$picked = array_values( array_filter( array_map( 'absint', $group['selected_posts'] ) ) );
		}

		$taxonomy = ( $group['taxonomy_source'] ?? '' ) === 'portfolio_type' ? 'portfolio_type' : 'portfolio_category';
		$term_id  = 'portfolio_type' === $taxonomy ? absint( $group['term_type'] ?? 0 ) : absint( $group['term_category'] ?? 0 );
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
			'post_type'      => 'portfolio',
			'post_status'    => 'publish',
			'posts_per_page' => $picked ? count( $picked ) : $per_page,
			'orderby'        => $picked ? 'post__in' : $orderby,
			'order'          => $order,
			'no_found_rows'  => true,
			'cps_pin'        => true,
		);
		if ( $picked ) {
			$args['post__in'] = $picked;
		}
		if ( $term_id && ! $picked ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => $taxonomy,
					'field'    => 'term_id',
					'terms'    => $term_id,
				),
			);
		}

		$query = new WP_Query( $args );

		$items = array();
		foreach ( $query->posts as $post ) {
			if ( $post instanceof WP_Post ) {
				$items[] = cps_format_item( $post );
			}
		}
		wp_reset_postdata();
		usort(
			$items,
			static function ( $left, $right ) {
				$left_pin  = ! empty( $left['pinned'] ) ? 0 : 1;
				$right_pin = ! empty( $right['pinned'] ) ? 0 : 1;
				return $left_pin <=> $right_pin;
			}
		);
		return $items;
	}
}

<?php
/**
 * Ordered work-process Elementor widget.
 *
 * @package custom-portfolio-showcase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lists workflow posts in repeater order.
 */
class CPS_Work_Process_Repeater_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 */
	public function get_name() {
		return 'cps-work-process';
	}

	/**
	 * Widget label.
	 */
	public function get_title() {
		return __( 'Work Process', 'custom-portfolio-showcase' );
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
	 * Workflow stylesheet.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'cps-front', 'cps-work-process' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls() {
		$posts = $this->process_options();

		$this->start_controls_section(
			'items_section',
			array(
				'label' => __( 'Work Process Items', 'custom-portfolio-showcase' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'process_post_id',
			array(
				'label'   => __( 'Process', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => $posts,
			)
		);
		$repeater->add_control(
			'custom_step_label',
			array(
				'label' => __( 'Step label', 'custom-portfolio-showcase' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);
		$repeater->add_control(
			'custom_title_override',
			array(
				'label' => __( 'Title override', 'custom-portfolio-showcase' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);
		$repeater->add_control(
			'show_media_badges',
			array(
				'label'        => __( 'Media badges', 'custom-portfolio-showcase' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
		$this->add_control(
			'process_list',
			array(
				'label'       => __( 'Steps', 'custom-portfolio-showcase' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ custom_title_override || process_post_id }}}',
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
			'layout_style',
			array(
				'label'   => __( 'Layout', 'custom-portfolio-showcase' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'timeline',
				'options' => array(
					'timeline' => __( 'Timeline', 'custom-portfolio-showcase' ),
					'grid'     => __( 'Grid', 'custom-portfolio-showcase' ),
				),
			)
		);
		$this->add_responsive_control(
			'columns',
			array(
				'label'     => __( 'Columns', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '2',
				'options'   => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
				),
				'condition' => array( 'layout_style' => 'grid' ),
				'selectors' => array(
					'{{WRAPPER}}' => '--cps-work-cols: {{VALUE}};',
				),
			)
		);
		foreach ( array(
			'show_excerpt'          => __( 'Excerpt', 'custom-portfolio-showcase' ),
			'show_linked_portfolio' => __( 'Linked portfolio', 'custom-portfolio-showcase' ),
			'show_inline_audio'     => __( 'Inline audio', 'custom-portfolio-showcase' ),
		) as $key => $label ) {
			$this->add_control(
				$key,
				array(
					'label'        => $label,
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
				)
			);
		}
		$this->end_controls_section();

		$this->start_controls_section(
			'style_section',
			array(
				'label' => __( 'Steps', 'custom-portfolio-showcase' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'step_color',
			array(
				'label'     => __( 'Step color', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}}' => '--cps-step: {{VALUE}};',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'step_typography',
				'selector' => '{{WRAPPER}} .cps-work__step',
			)
		);
		$this->add_control(
			'card_background',
			array(
				'label'     => __( 'Card background', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}}' => '--cps-card: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'card_radius',
			array(
				'label'      => __( 'Radius', 'custom-portfolio-showcase' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'selectors'  => array(
					'{{WRAPPER}}' => '--cps-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);
		$this->add_control(
			'line_color',
			array(
				'label'     => __( 'Timeline line', 'custom-portfolio-showcase' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}}' => '--cps-line: {{VALUE}};',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .cps-work__title',
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'excerpt_typography',
				'selector' => '{{WRAPPER}} .cps-work__excerpt',
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Published workflow choices.
	 *
	 * @return array<string, string>
	 */
	private function process_options() {
		$options = array( '' => __( 'Select a process', 'custom-portfolio-showcase' ) );
		$posts   = get_posts(
			array(
				'post_type'      => 'work_process',
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
			)
		);
		foreach ( $posts as $post ) {
			if ( $post instanceof WP_Post ) {
				$options[ (string) $post->ID ] = $post->post_title;
			}
		}
		return $options;
	}

	/**
	 * Frontend and editor markup (renders work_process cards via cps_render_cards).
	 */
	protected function render() {
		$settings     = $this->get_settings_for_display();
		$rows         = isset( $settings['process_list'] ) && is_array( $settings['process_list'] ) ? $settings['process_list'] : array();
		$widget       = $this->get_id();
		$show_excerpt = 'yes' === ( $settings['show_excerpt'] ?? 'yes' );
		$items        = array();

		foreach ( $rows as $row ) {
			$post = get_post( absint( $row['process_post_id'] ?? 0 ) );
			if ( ! $post instanceof WP_Post || 'work_process' !== $post->post_type || 'publish' !== $post->post_status ) {
				continue;
			}
			$step = trim( (string) ( $row['custom_step_label'] ?? '' ) );
			if ( '' === $step ) {
				$step = (string) get_post_meta( $post->ID, '_wp_step_number', true );
			}
			$title = trim( (string) ( $row['custom_title_override'] ?? '' ) );
			if ( '' === $title ) {
				$title = get_the_title( $post );
			}
			$thumb     = get_the_post_thumbnail_url( $post, 'large' );
			$terms     = get_the_terms( $post, 'process_category' );
			$raw_stack = (string) get_post_meta( $post->ID, '_wp_tech_stack', true );
			$stacks    = array_values( array_filter( array_map( 'trim', explode( ',', $raw_stack ) ) ) );
			$names     = array();
			if ( is_array( $terms ) ) {
				foreach ( $terms as $term ) {
					if ( $term instanceof WP_Term ) {
						$names[] = cps_plain_text( $term->name );
					}
				}
			}
			$items[] = array(
				'id'           => $post->ID,
				'title'        => cps_plain_text( $title ),
				'excerpt'      => $show_excerpt ? cps_plain_text( wp_strip_all_tags( get_the_excerpt( $post ) ) ) : '',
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

		echo '<div id="cps-work-' . esc_attr( $widget ) . '" class="cps cps-work cps-work--cards">';
		if ( $items ) {
			echo '<div id="cps-work-grid-' . esc_attr( $widget ) . '" class="cps__grid grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">';
			echo cps_render_work_process_cards( $items, 'cps-work-' . $widget ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</div>';
		}
		echo '</div>';
	}
}

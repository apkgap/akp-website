<?php
/**
 * Portfolio hero widget.
 *
 * @package starter-elementor-addon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class STARTER_Widget_Starter_Portfolio_Hero extends \Elementor\Widget_Base {

	public function get_name() {
		return 'starter-portfolio-hero';
	}

	public function get_title() {
		return esc_html__( 'Portfolio Hero', 'starter-elementor-addon' );
	}

	public function get_icon() {
		return 'eicon-person';
	}

	public function get_categories() {
		return array( 'starter-elementor-addon' );
	}

	public function get_keywords() {
		return array( 'portfolio', 'hero', 'designer', 'about' );
	}

	public function get_style_depends() {
		return array( 'starter-portfolio-hero' );
	}

	public function get_script_depends() {
		return array( 'starter-portfolio-hero' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'เนื้อหา', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'index_label',
			array(
				'label'   => esc_html__( 'เลขลำดับ', 'starter-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '1/08',
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => esc_html__( 'หัวเรื่อง', 'starter-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Creative Designer',
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'แท็กหัวเรื่อง', 'starter-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => array(
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
				),
			)
		);

		$this->add_control(
			'place',
			array(
				'label'   => esc_html__( 'บรรทัดสถานที่', 'starter-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Based in Thailand',
			)
		);

		$this->add_control(
			'portrait',
			array(
				'label' => esc_html__( 'รูป', 'starter-elementor-addon' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$role = new \Elementor\Repeater();
		$role->add_control(
			'label',
			array(
				'label'   => esc_html__( 'รายการ', 'starter-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Art Direction',
			)
		);

		$role->add_control(
			'icon',
			array(
				'label' => esc_html__( 'ไอคอน', 'starter-elementor-addon' ),
				'type'  => \Elementor\Controls_Manager::ICONS,
			)
		);

		$role->add_control(
			'link',
			array(
				'label' => esc_html__( 'ลิงก์', 'starter-elementor-addon' ),
				'type'  => \Elementor\Controls_Manager::URL,
			)
		);

		$this->add_control(
			'roles',
			array(
				'label'       => esc_html__( 'บริการ', 'starter-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $role->get_controls(),
				'default'     => array(
					array( 'label' => 'Art Direction' ),
					array( 'label' => 'Web Design (UX/UI)' ),
					array( 'label' => 'Web Development' ),
				),
				'title_field' => '{{{ label }}}',
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'   => esc_html__( 'ข้อความแนะนำ', 'starter-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "I'm an experienced web and UX/UI designer, who designs memorable web experiences for brands of all sizes",
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_recent',
			array(
				'label' => esc_html__( 'งานล่าสุด', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'recent_label',
			array(
				'label'   => esc_html__( 'ป้าย', 'starter-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Recent Work',
			)
		);

		$this->add_control(
			'recent_name',
			array(
				'label'   => esc_html__( 'ชื่อ', 'starter-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Selected Project',
			)
		);

		$this->add_control(
			'recent_url',
			array(
				'label' => esc_html__( 'ลิงก์', 'starter-elementor-addon' ),
				'type'  => \Elementor\Controls_Manager::URL,
			)
		);

		$this->end_controls_section();

		$this->register_style_controls();
	}

	private function register_style_controls() {
		$this->start_controls_section(
			'style_title',
			array(
				'label' => esc_html__( 'หัวเรื่อง', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'สี', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'           => 'title_typography',
				'selector'       => '{{WRAPPER}} .starter-portfolio-hero__title',
				'fields_options' => array(
					'font_weight' => array( 'default' => '800' ),
					'font_size'   => array(
						'default' => array(
							'size' => 8.6,
							'unit' => 'rem',
						),
					),
					'line_height' => array(
						'default' => array(
							'size' => 0.82,
							'unit' => 'em',
						),
					),
					'letter_spacing' => array(
						'default' => array(
							'size' => -0.055,
							'unit' => 'em',
						),
					),
					'text_transform' => array( 'default' => 'uppercase' ),
				),
			)
		);

		$this->add_responsive_control(
			'title_align',
			array(
				'label'     => esc_html__( 'จัดแนว', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'ซ้าย', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'กลาง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'ขวา', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__title' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'title_spacing',
			array(
				'label'      => esc_html__( 'ระยะด้านล่าง', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 120 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_place',
			array(
				'label' => esc_html__( 'สถานที่', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'place_color',
			array(
				'label'     => esc_html__( 'สี', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__place' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'           => 'place_typography',
				'selector'       => '{{WRAPPER}} .starter-portfolio-hero__place',
				'fields_options' => array(
					'font_size'      => array( 'default' => array( 'size' => 11, 'unit' => 'px' ) ),
					'font_weight'    => array( 'default' => '600' ),
					'letter_spacing' => array( 'default' => array( 'size' => 0.34, 'unit' => 'em' ) ),
					'text_transform' => array( 'default' => 'uppercase' ),
				),
			)
		);

		$this->add_responsive_control(
			'place_align',
			array(
				'label'     => esc_html__( 'จัดแนว', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'ซ้าย', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'กลาง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'ขวา', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__place' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'place_justify',
			array(
				'label'     => esc_html__( 'จัดแนวตั้ง', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'บน', 'starter-elementor-addon' ),
						'icon'  => 'eicon-v-align-top',
					),
					'center'     => array(
						'title' => esc_html__( 'กลาง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-v-align-middle',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'ล่าง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-v-align-bottom',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__place' => 'align-self: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'place_spacing',
			array(
				'label'      => esc_html__( 'ระยะด้านบน', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 160 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero__place' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_portrait',
			array(
				'label' => esc_html__( 'รูป', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'portrait_width',
			array(
				'label'      => esc_html__( 'ความกว้าง', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem', '%' ),
				'range'      => array(
					'px' => array( 'min' => 120, 'max' => 640 ),
				),
				'default'    => array(
					'size' => 288,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero__portrait' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'portrait_offset',
			array(
				'label'      => esc_html__( 'ดึงรูปทับหัวเรื่อง', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px' => array( 'min' => -200, 'max' => 80 ),
				),
				'default'        => array(
					'size' => -88,
					'unit' => 'px',
				),
				'tablet_default' => array(
					'size' => 20,
					'unit' => 'px',
				),
				'mobile_default' => array(
					'size' => 20,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero__portrait' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'portrait_justify',
			array(
				'label'     => esc_html__( 'จัดแนวตั้ง', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'บน', 'starter-elementor-addon' ),
						'icon'  => 'eicon-v-align-top',
					),
					'center'     => array(
						'title' => esc_html__( 'กลาง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-v-align-middle',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'ล่าง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-v-align-bottom',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__portrait' => 'align-self: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'portrait_radius',
			array(
				'label'      => esc_html__( 'มุมโค้ง', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 80 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero__portrait, {{WRAPPER}} .starter-portfolio-hero__portrait img' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'portrait_border',
				'selector' => '{{WRAPPER}} .starter-portfolio-hero__portrait',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_roles',
			array(
				'label' => esc_html__( 'บริการ', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'roles_color',
			array(
				'label'     => esc_html__( 'สี', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__roles' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'roles_gap',
			array(
				'label'     => esc_html__( 'ระยะห่างรายการ', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array( 'min' => 0, 'max' => 40 ),
				),
				'default'   => array(
					'size' => 6,
					'unit' => 'px',
				),
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__roles' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'           => 'roles_typography',
				'selector'       => '{{WRAPPER}} .starter-portfolio-hero__role',
				'fields_options' => array(
					'font_weight'    => array( 'default' => '800' ),
					'font_size'      => array( 'default' => array( 'size' => 13, 'unit' => 'px' ) ),
					'text_transform' => array( 'default' => 'uppercase' ),
				),
			)
		);

		$this->add_responsive_control(
			'roles_align',
			array(
				'label'     => esc_html__( 'จัดแนว', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'ซ้าย', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'กลาง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'ขวา', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__roles' => 'align-items: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'roles_justify',
			array(
				'label'     => esc_html__( 'จัดแนวตั้ง', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'บน', 'starter-elementor-addon' ),
						'icon'  => 'eicon-v-align-top',
					),
					'center'     => array(
						'title' => esc_html__( 'กลาง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-v-align-middle',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'ล่าง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-v-align-bottom',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__roles' => 'align-self: {{VALUE}}; justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'roles_spacing',
			array(
				'label'      => esc_html__( 'ระยะด้านบน', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 160 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero__roles' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_intro',
			array(
				'label' => esc_html__( 'ข้อความแนะนำ', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'intro_color',
			array(
				'label'     => esc_html__( 'สี', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__intro' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'intro_width',
			array(
				'label'      => esc_html__( 'ความกว้าง', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem', '%' ),
				'range'      => array(
					'px' => array( 'min' => 180, 'max' => 800 ),
				),
				'default'    => array(
					'size' => 448,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero__intro' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'           => 'intro_typography',
				'selector'       => '{{WRAPPER}} .starter-portfolio-hero__intro',
				'fields_options' => array(
					'font_weight'    => array( 'default' => '600' ),
					'font_size'      => array( 'default' => array( 'size' => 12, 'unit' => 'px' ) ),
					'text_transform' => array( 'default' => 'uppercase' ),
				),
			)
		);

		$this->add_responsive_control(
			'intro_align',
			array(
				'label'     => esc_html__( 'จัดแนว', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'ซ้าย', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'กลาง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'ขวา', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__intro' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'intro_spacing',
			array(
				'label'      => esc_html__( 'ระยะด้านบน', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 160 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero__intro' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_recent',
			array(
				'label' => esc_html__( 'งานล่าสุด', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'recent_color',
			array(
				'label'     => esc_html__( 'สี', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__recent' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'           => 'recent_name_typography',
				'label'          => esc_html__( 'ตัวอักษรชื่องาน', 'starter-elementor-addon' ),
				'selector'       => '{{WRAPPER}} .starter-portfolio-hero__recent-name',
				'fields_options' => array(
					'font_weight'    => array( 'default' => '800' ),
					'font_size'      => array( 'default' => array( 'size' => 38, 'unit' => 'px' ) ),
					'text_transform' => array( 'default' => 'uppercase' ),
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'recent_label_typography',
				'label'    => esc_html__( 'ตัวอักษรป้าย', 'starter-elementor-addon' ),
				'selector' => '{{WRAPPER}} .starter-portfolio-hero__recent-label',
			)
		);

		$this->add_responsive_control(
			'recent_align',
			array(
				'label'     => esc_html__( 'จัดตำแหน่ง', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'ซ้าย', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'กลาง', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'ขวา', 'starter-elementor-addon' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'right',
				'selectors_dictionary' => array(
					'left'   => 'margin-left: 0; margin-right: auto; align-items: flex-start; text-align: left;',
					'center' => 'margin-left: auto; margin-right: auto; align-items: center; text-align: center;',
					'right'  => 'margin-left: auto; margin-right: 0; align-items: flex-end; text-align: right;',
				),
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__recent' => '{{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'recent_spacing',
			array(
				'label'      => esc_html__( 'ระยะด้านบน', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 160 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero__recent' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_index',
			array(
				'label' => esc_html__( 'เลขลำดับ', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'index_color',
			array(
				'label'     => esc_html__( 'สี', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero__index' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'index_typography',
				'selector' => '{{WRAPPER}} .starter-portfolio-hero__index',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_box',
			array(
				'label' => esc_html__( 'พื้นหลัง', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'box_background',
			array(
				'label'     => esc_html__( 'สีพื้น', 'starter-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .starter-portfolio-hero' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_spacing',
			array(
				'label' => esc_html__( 'ระยะห่าง', 'starter-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'widget_padding',
			array(
				'label'      => esc_html__( 'ระยะขอบ', 'starter-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .starter-portfolio-hero' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * @param string $tag Requested heading tag.
	 */
	private function title_tag( $tag ) {
		$allowed = array( 'h1', 'h2', 'h3' );
		return in_array( $tag, $allowed, true ) ? $tag : 'h1';
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$tag      = $this->title_tag( isset( $settings['title_tag'] ) ? (string) $settings['title_tag'] : 'h1' );
		$widget_id = $this->get_id();
		$image_id  = isset( $settings['portrait']['id'] ) ? (int) $settings['portrait']['id'] : 0;
		$url       = isset( $settings['recent_url']['url'] ) ? $settings['recent_url']['url'] : '';
		$arrow     = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		?>
		<section id="starter-portfolio-hero-<?php echo esc_attr( $widget_id ); ?>" class="starter-portfolio-hero">
			<?php if ( ! empty( $settings['index_label'] ) ) : ?>
				<p id="starter-portfolio-hero-index-<?php echo esc_attr( $widget_id ); ?>" class="starter-portfolio-hero__index"><?php echo esc_html( $settings['index_label'] ); ?></p>
			<?php endif; ?>
			<div class="starter-portfolio-hero__stage">
				<<?php echo esc_attr( $tag ); ?> id="starter-portfolio-hero-title-<?php echo esc_attr( $widget_id ); ?>" class="starter-portfolio-hero__title"><?php echo esc_html( $settings['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
				<?php if ( ! empty( $settings['place'] ) ) : ?>
					<p class="starter-portfolio-hero__place"><?php echo esc_html( $settings['place'] ); ?></p>
				<?php endif; ?>
				<div class="starter-portfolio-hero__portrait">
					<?php
					if ( $image_id ) {
					// Hero portrait is the LCP element; eager + high priority hint.
						echo wp_get_attachment_image( $image_id, 'large', false, array( 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high' ) );
					}
					?>
				</div>
				<?php if ( ! empty( $settings['roles'] ) && is_array( $settings['roles'] ) ) : ?>
					<ul class="starter-portfolio-hero__roles">
						<?php foreach ( $settings['roles'] as $index => $role ) : ?>
							<?php
							if ( empty( $role['label'] ) ) {
								continue;
							}
							$role_url  = isset( $role['link']['url'] ) ? $role['link']['url'] : '';
							$role_rel  = array();
							if ( ! empty( $role['link']['is_external'] ) ) {
								$role_rel[] = 'noopener';
								$role_rel[] = 'noreferrer';
							}
							if ( ! empty( $role['link']['nofollow'] ) ) {
								$role_rel[] = 'nofollow';
							}
							?>
							<li id="starter-portfolio-hero-role-<?php echo esc_attr( $widget_id . '-' . $index ); ?>" class="starter-portfolio-hero__role">
								<?php if ( $role_url ) : ?>
									<a class="starter-portfolio-hero__role-link" href="<?php echo esc_url( $role_url ); ?>"<?php echo ! empty( $role['link']['is_external'] ) ? ' target="_blank"' : ''; ?><?php echo $role_rel ? ' rel="' . esc_attr( implode( ' ', $role_rel ) ) . '"' : ''; ?>><?php echo $this->role_icon_html( $role ); ?><?php echo esc_html( $role['label'] ); ?></a>
								<?php else : ?>
									<span class="starter-portfolio-hero__role-link"><?php echo $this->role_icon_html( $role ); ?><?php echo esc_html( $role['label'] ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $settings['intro'] ) ) : ?>
				<p class="starter-portfolio-hero__intro"><?php echo esc_html( $settings['intro'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $settings['recent_name'] ) ) : ?>
				<?php if ( $url ) : ?>
					<a id="starter-portfolio-hero-recent-<?php echo esc_attr( $widget_id ); ?>" class="starter-portfolio-hero__recent" href="<?php echo esc_url( $url ); ?>">
				<?php else : ?>
					<div id="starter-portfolio-hero-recent-<?php echo esc_attr( $widget_id ); ?>" class="starter-portfolio-hero__recent">
				<?php endif; ?>
					<span class="starter-portfolio-hero__recent-label">
						<?php echo esc_html( $settings['recent_label'] ); ?>
						<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</span>
					<span class="starter-portfolio-hero__recent-name"><?php echo esc_html( $settings['recent_name'] ); ?></span>
				<?php if ( $url ) : ?>
					</a>
				<?php else : ?>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</section>
		<?php
	}

	/**
	 * Renders the optional role icon.
	 *
	 * @param array $role Repeater row.
	 */
	private function role_icon_html( $role ) {
		if ( empty( $role['icon']['value'] ) || empty( $role['icon']['library'] ) ) {
			return '';
		}

		$attributes = array(
			'aria-hidden' => 'true',
			'class'       => 'starter-portfolio-hero__role-icon',
		);

		if ( 'svg' === $role['icon']['library'] ) {
			$svg = \Elementor\Icons_Manager::render_uploaded_svg_icon( $role['icon']['value'] );
			if ( ! is_string( $svg ) || '' === $svg ) {
				return '';
			}
			return '<span class="starter-portfolio-hero__role-icon" aria-hidden="true">' . $svg . '</span>';
		}

		$html = \Elementor\Icons_Manager::render_font_icon( $role['icon'], $attributes, 'span' );
		return is_string( $html ) ? $html : '';
	}

	protected function content_template() {
		?>
		<#
		var tags = ['h1', 'h2', 'h3'];
		var tag = tags.indexOf(settings.title_tag) !== -1 ? settings.title_tag : 'h1';
		var image = settings.portrait && settings.portrait.url ? settings.portrait.url : '';
		var recentUrl = settings.recent_url && settings.recent_url.url ? settings.recent_url.url : '';
		#>
		<section id="starter-portfolio-hero-{{ view.getID() }}" class="starter-portfolio-hero">
			<# if (settings.index_label) { #>
				<p id="starter-portfolio-hero-index-{{ view.getID() }}" class="starter-portfolio-hero__index">{{ settings.index_label }}</p>
			<# } #>
			<div class="starter-portfolio-hero__stage">
				<{{ tag }} id="starter-portfolio-hero-title-{{ view.getID() }}" class="starter-portfolio-hero__title">{{ settings.title }}</{{ tag }}>
				<# if (settings.place) { #>
					<p class="starter-portfolio-hero__place">{{ settings.place }}</p>
				<# } #>
				<div class="starter-portfolio-hero__portrait">
					<# if (image) { #>
						<img src="{{ image }}" alt="" loading="eager" fetchpriority="high" />
					<# } #>
				</div>
				<# if (settings.roles && settings.roles.length) { #>
					<ul class="starter-portfolio-hero__roles">
						<# _.each(settings.roles, function(role, index) { #>
							<# if (role.label) { #>
								<#
								var roleUrl = role.link && role.link.url ? role.link.url : '';
								var roleRel = [];
								if (role.link && role.link.is_external) { roleRel.push('noopener', 'noreferrer'); }
								if (role.link && role.link.nofollow) { roleRel.push('nofollow'); }
								#>
								<li id="starter-portfolio-hero-role-{{ view.getID() }}-{{ index }}" class="starter-portfolio-hero__role">
									<#
									var roleIcon = '';
									if (role.icon && role.icon.value && elementor.helpers && elementor.helpers.renderIcon) {
										var renderedIcon = elementor.helpers.renderIcon(view, role.icon, { 'aria-hidden': true, 'class': 'starter-portfolio-hero__role-icon' }, 'span', 'object');
										if (renderedIcon && renderedIcon.rendered) {
											roleIcon = renderedIcon.value;
										}
									}
									#>
									<# if (roleUrl) { #>
										<a class="starter-portfolio-hero__role-link" href="{{ roleUrl }}"<# if (role.link.is_external) { #> target="_blank"<# } #><# if (roleRel.length) { #> rel="{{ roleRel.join(' ') }}"<# } #>>{{{ roleIcon }}}{{ role.label }}</a>
									<# } else { #>
										<span class="starter-portfolio-hero__role-link">{{{ roleIcon }}}{{ role.label }}</span>
									<# } #>
								</li>
							<# } #>
						<# }); #>
					</ul>
				<# } #>
			</div>
			<# if (settings.intro) { #>
				<p class="starter-portfolio-hero__intro">{{ settings.intro }}</p>
			<# } #>
			<# if (settings.recent_name) { #>
				<# if (recentUrl) { #>
					<a id="starter-portfolio-hero-recent-{{ view.getID() }}" class="starter-portfolio-hero__recent" href="{{ recentUrl }}">
				<# } else { #>
					<div id="starter-portfolio-hero-recent-{{ view.getID() }}" class="starter-portfolio-hero__recent">
				<# } #>
					<span class="starter-portfolio-hero__recent-label">
						{{ settings.recent_label }}
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</span>
					<span class="starter-portfolio-hero__recent-name">{{ settings.recent_name }}</span>
				<# if (recentUrl) { #>
					</a>
				<# } else { #>
					</div>
				<# } #>
			<# } #>
		</section>
		<?php
	}
}

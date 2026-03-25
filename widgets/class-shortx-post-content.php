<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor ShortX Post Content Widget.
 *
 * Elementor widget that displays post content with truncation options.
 *
 * @since 1.0.0
 */
class ShortX_Post_Content extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * Retrieve ShortX Post Content widget name.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'shortx_post_content';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve ShortX Post Content widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'ShortX Post Content', 'shortx' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve ShortX Post Content widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-post-content';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the ShortX Post Content widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'general' ];
	}

	/**
	 * Register ShortX Post Content widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'shortx' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'custom_character_count',
			[
				'label' => esc_html__( 'Character Count', 'shortx' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 1,
				'step' => 1,
				'description' => esc_html__( 'Limit the number of characters. Leave empty for no limit.', 'shortx' ),
			]
		);

		$this->add_control(
			'custom_line_count',
			[
				'label' => esc_html__( 'Line Count', 'shortx' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 1,
				'step' => 1,
				'description' => esc_html__( 'Limit the number of visible lines (CSS line-clamp). Leave empty for no limit.', 'shortx' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Style', 'shortx' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'text_color',
			[
				'label' => esc_html__( 'Text Color', 'shortx' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .shortx-post-content' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'typography',
				'selector' => '{{WRAPPER}} .shortx-post-content',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'text_shadow',
				'selector' => '{{WRAPPER}} .shortx-post-content',
			]
		);

		$this->add_responsive_control(
			'text_align',
			[
				'label' => esc_html__( 'Alignment', 'shortx' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'shortx' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'shortx' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'shortx' ),
						'icon' => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justify', 'shortx' ),
						'icon' => 'eicon-text-align-justify',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .shortx-post-content' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'text_justify_type',
			[
				'label' => esc_html__( 'Text Justify (Distribution)', 'shortx' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'' => esc_html__( 'Default', 'shortx' ),
					'inter-word' => esc_html__( 'Inter-Word', 'shortx' ),
					'inter-character' => esc_html__( 'Inter-Character', 'shortx' ),
					'auto' => esc_html__( 'Auto', 'shortx' ),
				],
				'condition' => [
					'text_align' => 'justify',
				],
				'selectors' => [
					'{{WRAPPER}} .shortx-post-content' => 'text-justify: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'text_hyphens',
			[
				'label' => esc_html__( 'Hyphens', 'shortx' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'' => esc_html__( 'None', 'shortx' ),
					'auto' => esc_html__( 'Auto', 'shortx' ),
					'manual' => esc_html__( 'Manual', 'shortx' ),
				],
				'description' => esc_html__( 'Useful for better text distribution when justified.', 'shortx' ),
				'selectors' => [
					'{{WRAPPER}} .shortx-post-content' => '-webkit-hyphens: {{VALUE}}; -moz-hyphens: {{VALUE}}; -ms-hyphens: {{VALUE}}; hyphens: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

	}

	/**
	 * Render ShortX Post Content widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		
		// Get post content
		$content = get_the_content();
		
		// Strip tags to prevent broken HTML when truncating
		$content = wp_strip_all_tags( $content );

		// Character Truncation
		if ( ! empty( $settings['custom_character_count'] ) ) {
			$limit = $settings['custom_character_count'];
			if ( mb_strlen( $content ) > $limit ) {
				$content = mb_substr( $content, 0, $limit ) . '...';
			}
		}

		// Line Truncation Logic (CSS)
		$wrapper_style = '';
		$wrapper_class = 'shortx-post-content';
		
		if ( ! empty( $settings['custom_line_count'] ) ) {
			$lines = $settings['custom_line_count'];
			$wrapper_style = "display: -webkit-box; -webkit-line-clamp: {$lines}; -webkit-box-orient: vertical; overflow: hidden;";
		}

		?>
		<div class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
			<?php echo esc_html( $content ); ?>
		</div>
		<?php
	}

}

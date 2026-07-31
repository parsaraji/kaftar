<?php
/**
 * Elementor Widget: Breed Info Table
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Widget_Breed_Info extends \Elementor\Widget_Base {

	public function get_name() {
		return 'pbm_breed_info';
	}

	public function get_title() {
		return __( 'جدول اطلاعات نژاد (Breed Info)', 'pigeon-breed-manager' );
	}

	public function get_icon() {
		return 'eicon-table';
	}

	public function get_categories() {
		return [ 'pbm-category' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'تنظیمات محتوا', 'pigeon-breed-manager' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'breed_id',
			[
				'label'   => __( 'انتخاب نژاد کبوتر', 'pigeon-breed-manager' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => $this->get_pigeon_options(),
			]
		);

		$this->add_control(
			'info_group',
			[
				'label'   => __( 'گروه اطلاعاتی', 'pigeon-breed-manager' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'physical',
				'options' => [
					'physical'   => 'ویژگی‌های ظاهری (فیزیکی)',
					'behavioral' => 'ویژگی‌های رفتاری',
					'care'       => 'پرورش و مراقبت',
				],
			]
		);

		$this->end_controls_section();
	}

	private function get_pigeon_options() {
		$options = [];
		$posts   = get_posts( [ 'post_type' => 'pigeon_breed', 'numberposts' => -1 ] );
		foreach ( $posts as $post ) {
			$options[ $post->ID ] = $post->post_title;
		}
		return $options;
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$post_id  = intval( $settings['breed_id'] );
		$group    = sanitize_text_field( $settings['info_group'] );

		if ( ! $post_id ) {
			// Fallback to global post if available inside Single Template builder
			$post_id = get_the_ID();
		}

		if ( ! $post_id || get_post_type( $post_id ) !== 'pigeon_breed' ) {
			echo '<p class="description">' . __( 'لطفاً این ویجت را در صفحه تک نژاد قرار دهید یا یک نژاد کبوتر انتخاب کنید.', 'pigeon-breed-manager' ) . '</p>';
			return;
		}

		echo '<div style="direction:rtl;">';
		echo PBM_Template_Loader::get_template_part( 'breed-meta-table', [ 'post_id' => $post_id, 'group' => $group ] );
		echo '</div>';
	}
}

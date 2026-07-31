<?php
/**
 * Elementor Widget: Taxonomy List Widget
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Widget_Taxonomy_List extends \Elementor\Widget_Base {

	public function get_name() {
		return 'pbm_taxonomy_list';
	}

	public function get_title() {
		return __( 'لیست طبقه‌بندی‌ها (Breed Taxonomy List)', 'pigeon-breed-manager' );
	}

	public function get_icon() {
		return 'eicon-bullet-list';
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
			'taxonomy',
			[
				'label'   => __( 'انتخاب طبقه‌بندی (Taxonomy)', 'pigeon-breed-manager' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'breed_type',
				'options' => [
					'breed_type'   => 'نوع نژادها',
					'breed_origin' => 'خاستگاه‌ها',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$taxonomy = sanitize_text_field( $settings['taxonomy'] );

		$terms = get_terms( [
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
		] );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			echo '<p class="description">' . __( 'موردی یافت نشد.', 'pigeon-breed-manager' ) . '</p>';
			return;
		}

		echo '<ul class="pbm-elementor-taxonomy-list" style="direction:rtl; padding-right:20px; line-height:2;">';
		foreach ( $terms as $term ) {
			$link = get_term_link( $term );
			$color = '';
			if ( $taxonomy === 'breed_type' ) {
				$t_color = get_term_meta( $term->term_id, 'pbm_type_color', true );
				if ( $t_color ) {
					$color = 'color:' . $t_color . ';';
				}
			}
			echo '<li>';
			echo '<a href="' . esc_url( $link ) . '" style="text-decoration:none; font-weight:bold; ' . esc_attr( $color ) . '">' . esc_html( $term->name ) . '</a>';
			echo ' <span style="font-size:12px; color:#999;">(' . esc_html( $term->count ) . ' ' . __( 'نژاد', 'pigeon-breed-manager' ) . ')</span>';
			echo '</li>';
		}
		echo '</ul>';
	}
}

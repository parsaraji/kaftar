<?php
/**
 * Elementor Widget: Related Breeds
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Widget_Related_Breeds extends \Elementor\Widget_Base {

	public function get_name() {
		return 'pbm_related_breeds';
	}

	public function get_title() {
		return __( 'نژادهای مرتبط (Related Breeds)', 'pigeon-breed-manager' );
	}

	public function get_icon() {
		return 'eicon-sync';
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
			'posts_per_page',
			[
				'label'   => __( 'تعداد آیتم', 'pigeon-breed-manager' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 3,
			]
		);

		$this->add_control(
			'columns',
			[
				'label'   => __( 'تعداد ستون', 'pigeon-breed-manager' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '3',
				'options' => [
					'1' => '۱ ستون',
					'2' => '۲ ستون',
					'3' => '۳ ستون',
					'4' => '۴ ستون',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$post_id  = get_the_ID();

		$args = [
			'post_type'      => 'pigeon_breed',
			'posts_per_page' => intval( $settings['posts_per_page'] ),
			'post_status'    => 'publish',
		];

		if ( $post_id ) {
			$args['post__not_in'] = [ $post_id ];

			$types = get_the_terms( $post_id, 'breed_type' );
			if ( $types && ! is_wp_error( $types ) ) {
				$args['tax_query'] = [
					[
						'taxonomy' => 'breed_type',
						'field'    => 'term_id',
						'terms'    => $types[0]->term_id,
					]
				];
			}
		}

		$query = new \WP_Query( $args );

		if ( $query->have_posts() ) {
			echo '<div class="pbm-elementor-widget pbm-related-breeds pbm-cols-' . esc_attr( $settings['columns'] ) . ' pbm-grid-container" style="direction:rtl;">';
			while ( $query->have_posts() ) {
				$query->the_post();
				echo PBM_Template_Loader::get_template_part( 'breed-card', [ 'post_id' => get_the_ID() ] );
			}
			echo '</div>';
			wp_reset_postdata();
		} else {
			echo '<p class="description" style="direction:rtl;">' . __( 'هیچ نژاد مشابهی یافت نشد.', 'pigeon-breed-manager' ) . '</p>';
		}
	}
}

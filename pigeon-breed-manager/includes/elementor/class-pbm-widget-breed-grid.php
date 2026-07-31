<?php
/**
 * Elementor Widget: Breed Grid
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Widget_Breed_Grid extends \Elementor\Widget_Base {

	public function get_name() {
		return 'pbm_breed_grid';
	}

	public function get_title() {
		return __( 'شبکه نژادها کبوتر (Breed Grid)', 'pigeon-breed-manager' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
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
				'default' => 6,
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

		$this->add_control(
			'breed_type',
			[
				'label'   => __( 'فیلتر براساس نوع نژاد', 'pigeon-breed-manager' ),
				'type'    => \Elementor\Controls_Manager::SELECT2,
				'multiple'=> true,
				'options' => $this->get_taxonomy_options( 'breed_type' ),
			]
		);

		$this->add_control(
			'breed_origin',
			[
				'label'   => __( 'فیلتر براساس خاستگاه', 'pigeon-breed-manager' ),
				'type'    => \Elementor\Controls_Manager::SELECT2,
				'multiple'=> true,
				'options' => $this->get_taxonomy_options( 'breed_origin' ),
			]
		);

		$this->add_control(
			'show_thumbnail',
			[
				'label'        => __( 'نمایش تصویر شاخص', 'pigeon-breed-manager' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'بله', 'pigeon-breed-manager' ),
				'label_off'    => __( 'خیر', 'pigeon-breed-manager' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'show_excerpt',
			[
				'label'        => __( 'نمایش توضیح کوتاه (خلاصه)', 'pigeon-breed-manager' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'بله', 'pigeon-breed-manager' ),
				'label_off'    => __( 'خیر', 'pigeon-breed-manager' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();
	}

	private function get_taxonomy_options( $taxonomy ) {
		$options = [];
		$terms   = get_terms( [ 'taxonomy' => $taxonomy, 'hide_empty' => false ] );
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->slug ] = $term->name;
			}
		}
		return $options;
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$args = [
			'post_type'      => 'pigeon_breed',
			'posts_per_page' => intval( $settings['posts_per_page'] ),
			'post_status'    => 'publish',
		];

		$tax_query = [];

		if ( ! empty( $settings['breed_type'] ) ) {
			$tax_query[] = [
				'taxonomy' => 'breed_type',
				'field'    => 'slug',
				'terms'    => $settings['breed_type'],
			];
		}

		if ( ! empty( $settings['breed_origin'] ) ) {
			$tax_query[] = [
				'taxonomy' => 'breed_origin',
				'field'    => 'slug',
				'terms'    => $settings['breed_origin'],
			];
		}

		if ( count( $tax_query ) > 1 ) {
			$tax_query['relation'] = 'AND';
		}

		if ( ! empty( $tax_query ) ) {
			$args['tax_query'] = $tax_query;
		}

		$query = new \WP_Query( $args );

		if ( $query->have_posts() ) {
			echo '<div class="pbm-elementor-widget pbm-breed-grid pbm-cols-' . esc_attr( $settings['columns'] ) . ' pbm-grid-container" style="direction:rtl;">';
			while ( $query->have_posts() ) {
				$query->the_post();
				echo PBM_Template_Loader::get_template_part( 'breed-card', [
					'post_id'        => get_the_ID(),
					'show_thumbnail' => $settings['show_thumbnail'],
					'show_excerpt'   => $settings['show_excerpt'],
				] );
			}
			echo '</div>';
			wp_reset_postdata();
		} else {
			echo '<p class="description" style="direction:rtl;">' . __( 'هیچ نژادی یافت نشد.', 'pigeon-breed-manager' ) . '</p>';
		}
	}
}

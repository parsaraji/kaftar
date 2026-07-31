<?php
/**
 * Elementor Extension Bootstrap Loader
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Elementor {

	/**
	 * Constructor
	 */
	public function __construct() {
		// Only load if Elementor is active
		add_action( 'init', array( $this, 'maybe_init_elementor' ) );
	}

	/**
	 * Init Hook Check
	 */
	public function maybe_init_elementor() {
		if ( PBM_Settings::get_option( 'enable_elementor_widgets', 'yes' ) !== 'yes' ) {
			return;
		}

		if ( did_action( 'elementor/loaded' ) ) {
			add_action( 'elementor/elements/categories_registered', array( $this, 'register_widget_category' ) );
			add_action( 'elementor/widgets/register', array( $this, 'register_pbm_widgets' ) );
			add_action( 'elementor/frontend/after_enqueue_styles', array( $this, 'enqueue_elementor_styles' ) );
		}
	}

	/**
	 * Register Custom Category in Elementor
	 */
	public function register_widget_category( $elements_manager ) {
		$elements_manager->add_category(
			'pbm-category',
			array(
				'title' => __( 'نژادهای کبوتر', 'pigeon-breed-manager' ),
				'icon'  => 'fa fa-paw',
			)
		);
	}

	/**
	 * Register All 7 Custom Widgets
	 */
	public function register_pbm_widgets( $widgets_manager ) {
		require_once PBM_PLUGIN_DIR . 'includes/elementor/class-pbm-widget-breed-grid.php';
		require_once PBM_PLUGIN_DIR . 'includes/elementor/class-pbm-widget-breed-card.php';
		require_once PBM_PLUGIN_DIR . 'includes/elementor/class-pbm-widget-breed-info.php';
		require_once PBM_PLUGIN_DIR . 'includes/elementor/class-pbm-widget-breed-infographic.php';
		require_once PBM_PLUGIN_DIR . 'includes/elementor/class-pbm-widget-taxonomy-list.php';
		require_once PBM_PLUGIN_DIR . 'includes/elementor/class-pbm-widget-search-filter.php';
		require_once PBM_PLUGIN_DIR . 'includes/elementor/class-pbm-widget-related-breeds.php';

		$widgets_manager->register( new PBM_Widget_Breed_Grid() );
		$widgets_manager->register( new PBM_Widget_Breed_Card() );
		$widgets_manager->register( new PBM_Widget_Breed_Info() );
		$widgets_manager->register( new PBM_Widget_Breed_Infographic() );
		$widgets_manager->register( new PBM_Widget_Taxonomy_List() );
		$widgets_manager->register( new PBM_Widget_Search_Filter() );
		$widgets_manager->register( new PBM_Widget_Related_Breeds() );
	}

	/**
	 * Load Elementor-specific frontend styles
	 */
	public function enqueue_elementor_styles() {
		wp_enqueue_style( 'pbm-elementor', PBM_PLUGIN_URL . 'assets/css/elementor.css', array(), PBM_VERSION );
	}
}

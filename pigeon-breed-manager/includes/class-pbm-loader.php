<?php
/**
 * Core Loader Class
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Loader {

	/**
	 * Singleton Instance
	 *
	 * @var PBM_Loader|null
	 */
	private static $instance = null;

	/**
	 * Get Class Instance
	 *
	 * @return PBM_Loader
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	private function __construct() {
		$this->load_dependencies();
	}

	/**
	 * Load all core dependencies of the plugin
	 */
	private function load_dependencies() {
		require_once PBM_PLUGIN_DIR . 'includes/class-pbm-settings.php';
		require_once PBM_PLUGIN_DIR . 'includes/class-pbm-post-types.php';
		require_once PBM_PLUGIN_DIR . 'includes/class-pbm-taxonomies.php';
		require_once PBM_PLUGIN_DIR . 'includes/class-pbm-meta-boxes.php';
		require_once PBM_PLUGIN_DIR . 'includes/class-pbm-admin.php';
		require_once PBM_PLUGIN_DIR . 'includes/class-pbm-importer.php';
		require_once PBM_PLUGIN_DIR . 'includes/class-pbm-shortcodes.php';
		require_once PBM_PLUGIN_DIR . 'includes/class-pbm-template-loader.php';
		require_once PBM_PLUGIN_DIR . 'includes/class-pbm-elementor.php';
	}

	/**
	 * Initialize/Run the plugin components
	 */
	public function run() {
		// Initialize internationalization
		add_action( 'init', array( $this, 'load_textdomain' ) );

		// Load/initialize classes
		$post_types      = new PBM_Post_Types();
		$taxonomies      = new PBM_Taxonomies();
		$meta_boxes      = new PBM_Meta_Boxes();
		$admin           = new PBM_Admin();
		$importer        = new PBM_Importer();
		$shortcodes      = new PBM_Shortcodes();
		$template_loader = new PBM_Template_Loader();
		$elementor       = new PBM_Elementor();

		// Hook asset loading
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	/**
	 * Load local translation textdomain
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'pigeon-breed-manager', false, dirname( PBM_PLUGIN_BASENAME ) . '/languages/' );
	}

	/**
	 * Enqueue Frontend Assets
	 */
	public function enqueue_frontend_assets() {
		wp_enqueue_style( 'pbm-frontend', PBM_PLUGIN_URL . 'assets/css/frontend.css', array(), PBM_VERSION );
		wp_enqueue_script( 'pbm-frontend', PBM_PLUGIN_URL . 'assets/js/frontend.js', array( 'jquery' ), PBM_VERSION, true );

		// Localize frontend variables
		wp_localize_script( 'pbm-frontend', 'pbm_ajax', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'pbm-frontend-nonce' ),
		) );
	}

	/**
	 * Enqueue Admin Assets
	 */
	public function enqueue_admin_assets( $hook ) {
		// Enqueue admin assets globally or only for our specific pages
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'pbm-admin', PBM_PLUGIN_URL . 'assets/css/admin.css', array( 'wp-color-picker' ), PBM_VERSION );

		wp_enqueue_media();
		wp_enqueue_script( 'pbm-admin', PBM_PLUGIN_URL . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), PBM_VERSION, true );
		wp_enqueue_script( 'pbm-importer', PBM_PLUGIN_URL . 'assets/js/importer.js', array( 'jquery' ), PBM_VERSION, true );

		wp_localize_script( 'pbm-admin', 'pbm_admin_vars', array(
			'media_title' => __( 'انتخاب تصویر', 'pigeon-breed-manager' ),
			'media_button'=> __( 'استفاده از این تصویر', 'pigeon-breed-manager' ),
			'nonce'       => wp_create_nonce( 'pbm-admin-nonce' ),
		) );
	}
}
